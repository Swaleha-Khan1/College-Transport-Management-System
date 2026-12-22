<?php
require "auth.php";

$error = "";
$msg = "";

if (isset($_SESSION["flash"])) {
    $msg = $_SESSION["flash"];
    unset($_SESSION["flash"]);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    try {
        if ($action === "delete") {
            $id = (int)$_POST["id"];
            $stmt = $conn->prepare("DELETE FROM buses WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $_SESSION["flash"] = "Bus deleted.";
            header("Location: buses.php");
            exit;
        }

        $bus_no   = trim($_POST["bus_no"]);
        $capacity = (int)$_POST["capacity"];
        // Empty dropdown value means "no driver assigned" -> store NULL
        $driver_id = ($_POST["driver_id"] === "") ? null : (int)$_POST["driver_id"];

        if ($bus_no === "" || $capacity < 1 || $capacity > 100) {
            $error = "Enter a bus number and a capacity between 1 and 100.";
        } elseif ($action === "add") {
            $stmt = $conn->prepare("INSERT INTO buses (bus_no, capacity, driver_id) VALUES (?, ?, ?)");
            $stmt->bind_param("sii", $bus_no, $capacity, $driver_id);
            $stmt->execute();
            $_SESSION["flash"] = "Bus added.";
            header("Location: buses.php");
            exit;
        } elseif ($action === "update") {
            $id = (int)$_POST["id"];
            $stmt = $conn->prepare("UPDATE buses SET bus_no = ?, capacity = ?, driver_id = ? WHERE id = ?");
            $stmt->bind_param("siii", $bus_no, $capacity, $driver_id, $id);
            $stmt->execute();
            $_SESSION["flash"] = "Bus updated.";
            header("Location: buses.php");
            exit;
        }
    } catch (mysqli_sql_exception $e) {
        $error = ($e->getCode() == 1062) ? "This bus number already exists." : "Database error. Please try again.";
    }
}

// Load a bus into the form when editing
$edit = null;
if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM buses WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

// Drivers for the dropdown
$drivers = $conn->query("SELECT id, name FROM drivers ORDER BY name");

// Buses with their driver's name (LEFT JOIN keeps buses that have no driver)
$buses = $conn->query(
    "SELECT b.id, b.bus_no, b.capacity, d.name AS driver_name
     FROM buses b LEFT JOIN drivers d ON b.driver_id = d.id
     ORDER BY b.id DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Buses</title>
    <script src="../js/validate.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <?php include "nav.php"; ?>
    <h2>Manage Buses</h2>

    <?php if ($error) echo "<p class='alert error'>" . htmlspecialchars($error) . "</p>"; ?>
    <?php if ($msg)   echo "<p class='alert success'>" . htmlspecialchars($msg) . "</p>"; ?>

    <h3><?php echo $edit ? "Edit Bus" : "Add Bus"; ?></h3>
    <form method="post" onsubmit="return validateBus(this)">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'add'; ?>">
        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
        <?php endif; ?>

        <label>Bus No.</label><br>
        <input type="text" name="bus_no" required value="<?php echo $edit ? htmlspecialchars($edit['bus_no']) : ''; ?>"><br><br>

        <label>Capacity (1-100)</label><br>
        <input type="number" name="capacity" required value="<?php echo $edit ? $edit['capacity'] : ''; ?>"><br><br>

        <label>Driver</label><br>
        <select name="driver_id">
            <option value="">-- No driver --</option>
            <?php while ($d = $drivers->fetch_assoc()): ?>
                <option value="<?php echo $d['id']; ?>"
                    <?php echo ($edit && $edit['driver_id'] == $d['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($d['name']); ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <button type="submit"><?php echo $edit ? "Update" : "Add"; ?></button>
        <?php if ($edit): ?> <a href="buses.php">Cancel</a> <?php endif; ?>
    </form>

    <h3>All Buses</h3>
    <div class="table-wrap"><table>
        <tr>
            <th>ID</th><th>Bus No.</th><th>Capacity</th><th>Driver</th><th>Actions</th>
        </tr>
        <?php while ($b = $buses->fetch_assoc()): ?>
        <tr>
            <td><?php echo $b["id"]; ?></td>
            <td><?php echo htmlspecialchars($b["bus_no"]); ?></td>
            <td><?php echo $b["capacity"]; ?></td>
            <td><?php echo $b["driver_name"] ? htmlspecialchars($b["driver_name"]) : "<em>Not assigned</em>"; ?></td>
            <td>
                <a href="buses.php?edit=<?php echo $b['id']; ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirmDelete('bus')">
        <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $b['id']; ?>">
                    <button type="submit" class="btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table></div>
</div>
</body>
</html>