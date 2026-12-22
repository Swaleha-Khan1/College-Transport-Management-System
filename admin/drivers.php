<?php
require "auth.php";

$error = "";
$msg = "";

// Show a one-time message after a successful action
if (isset($_SESSION["flash"])) {
    $msg = $_SESSION["flash"];
    unset($_SESSION["flash"]);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    try {
        if ($action === "delete") {
            $id = (int)$_POST["id"];
            $stmt = $conn->prepare("DELETE FROM drivers WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $_SESSION["flash"] = "Driver deleted.";
            header("Location: drivers.php");
            exit;
        }

        $name    = trim($_POST["name"]);
        $phone   = trim($_POST["phone"]);
        $licence = trim($_POST["licence_no"]);

        if ($name === "" || $licence === "" || !preg_match('/^[0-9]{10}$/', $phone)) {
            $error = "Fill all fields. Phone must be exactly 10 digits.";
        } elseif ($action === "add") {
            $stmt = $conn->prepare("INSERT INTO drivers (name, phone, licence_no) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $phone, $licence);
            $stmt->execute();
            $_SESSION["flash"] = "Driver added.";
            header("Location: drivers.php");
            exit;
        } elseif ($action === "update") {
            $id = (int)$_POST["id"];
            $stmt = $conn->prepare("UPDATE drivers SET name = ?, phone = ?, licence_no = ? WHERE id = ?");
            $stmt->bind_param("sssi", $name, $phone, $licence, $id);
            $stmt->execute();
            $_SESSION["flash"] = "Driver updated.";
            header("Location: drivers.php");
            exit;
        }
    } catch (mysqli_sql_exception $e) {
        $error = ($e->getCode() == 1062) ? "This licence number already exists." : "Database error. Please try again.";
    }
}

// Load a driver into the form when editing
$edit = null;
if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM drivers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$drivers = $conn->query("SELECT * FROM drivers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Drivers</title>
    <script src="../js/validate.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <?php include "nav.php"; ?>
    <h2>Manage Drivers</h2>

    <?php if ($error) echo "<p class='alert error'>" . htmlspecialchars($error) . "</p>"; ?>
    <?php if ($msg)   echo "<p class='alert success'>" . htmlspecialchars($msg) . "</p>"; ?>

    <h3><?php echo $edit ? "Edit Driver" : "Add Driver"; ?></h3>
    <form method="post" onsubmit="return validateDriver(this)">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'add'; ?>">
        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
        <?php endif; ?>

        <label>Name</label><br>
        <input type="text" name="name" required value="<?php echo $edit ? htmlspecialchars($edit['name']) : ''; ?>"><br><br>

        <label>Phone (10 digits)</label><br>
        <input type="text" name="phone" required value="<?php echo $edit ? htmlspecialchars($edit['phone']) : ''; ?>"><br><br>

        <label>Licence No.</label><br>
        <input type="text" name="licence_no" required value="<?php echo $edit ? htmlspecialchars($edit['licence_no']) : ''; ?>"><br><br>

        <button type="submit"><?php echo $edit ? "Update" : "Add"; ?></button>
        <?php if ($edit): ?> <a href="drivers.php">Cancel</a> <?php endif; ?>
    </form>

    <h3>All Drivers</h3>
    <div class="table-wrap"><table>
        <tr>
            <th>ID</th><th>Name</th><th>Phone</th><th>Licence No.</th><th>Actions</th>
        </tr>
        <?php while ($d = $drivers->fetch_assoc()): ?>
        <tr>
            <td><?php echo $d["id"]; ?></td>
            <td><?php echo htmlspecialchars($d["name"]); ?></td>
            <td><?php echo htmlspecialchars($d["phone"]); ?></td>
            <td><?php echo htmlspecialchars($d["licence_no"]); ?></td>
            <td>
                <a href="drivers.php?edit=<?php echo $d['id']; ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirmDelete('driver')">
        <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                    <button type="submit" class="btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table></div>
</div>
</body>
</html>