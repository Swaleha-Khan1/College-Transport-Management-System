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
            $stmt = $conn->prepare("DELETE FROM routes WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $_SESSION["flash"] = "Route deleted.";
            header("Location: routes.php");
            exit;
        }

        $route_name = trim($_POST["route_name"]);
        $stops      = trim($_POST["stops"]);
        $fare       = (float)$_POST["fare"];
        $bus_id     = ($_POST["bus_id"] === "") ? null : (int)$_POST["bus_id"];

        if ($route_name === "" || $stops === "" || $fare <= 0) {
            $error = "Fill all fields. Fare must be greater than 0.";
        } elseif ($action === "add") {
            $stmt = $conn->prepare("INSERT INTO routes (route_name, stops, fare, bus_id) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssdi", $route_name, $stops, $fare, $bus_id);
            $stmt->execute();
            $_SESSION["flash"] = "Route added.";
            header("Location: routes.php");
            exit;
        } elseif ($action === "update") {
            $id = (int)$_POST["id"];
            $stmt = $conn->prepare("UPDATE routes SET route_name = ?, stops = ?, fare = ?, bus_id = ? WHERE id = ?");
            $stmt->bind_param("ssdii", $route_name, $stops, $fare, $bus_id, $id);
            $stmt->execute();
            $_SESSION["flash"] = "Route updated.";
            header("Location: routes.php");
            exit;
        }
    } catch (mysqli_sql_exception $e) {
        $error = "Database error. Please try again.";
    }
}

// Load a route into the form when editing
$edit = null;
if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM routes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

// Buses for the dropdown
$buses = $conn->query("SELECT id, bus_no FROM buses ORDER BY bus_no");

// Routes with their bus number
$routes = $conn->query(
    "SELECT r.id, r.route_name, r.stops, r.fare, b.bus_no
     FROM routes r LEFT JOIN buses b ON r.bus_id = b.id
     ORDER BY r.id DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Routes</title>
    <script src="../js/validate.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <?php include "nav.php"; ?>
    <h2>Manage Routes</h2>

    <?php if ($error) echo "<p class='alert error'>" . htmlspecialchars($error) . "</p>"; ?>
    <?php if ($msg)   echo "<p class='alert success'>" . htmlspecialchars($msg) . "</p>"; ?>

    <h3><?php echo $edit ? "Edit Route" : "Add Route"; ?></h3>
    <form method="post" onsubmit="return validateRoute(this)">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'add'; ?>">
        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
        <?php endif; ?>

        <label>Route Name</label><br>
        <input type="text" name="route_name" required value="<?php echo $edit ? htmlspecialchars($edit['route_name']) : ''; ?>"><br><br>

        <label>Stops (separated by commas)</label><br>
        <textarea name="stops" rows="3" cols="40" required placeholder="Railway Station, MP Nagar, New Market, College"><?php echo $edit ? htmlspecialchars($edit['stops']) : ''; ?></textarea><br><br>

        <label>Monthly Fare (Rs.)</label><br>
        <input type="number" name="fare" step="0.01" required value="<?php echo $edit ? $edit['fare'] : ''; ?>"><br><br>

        <label>Bus</label><br>
        <select name="bus_id">
            <option value="">-- No bus --</option>
            <?php while ($b = $buses->fetch_assoc()): ?>
                <option value="<?php echo $b['id']; ?>"
                    <?php echo ($edit && $edit['bus_id'] == $b['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($b['bus_no']); ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <button type="submit"><?php echo $edit ? "Update" : "Add"; ?></button>
        <?php if ($edit): ?> <a href="routes.php">Cancel</a> <?php endif; ?>
    </form>

    <h3>All Routes</h3>
    <input type="text" id="search" placeholder="Search routes..." onkeyup="filterTable('search', 'routeTable')">
    <br><br>

    <div class="table-wrap"><table id="routeTable">
        <tr>
            <th>ID</th><th>Route</th><th>Stops</th><th>Fare</th><th>Bus</th><th>Actions</th>
        </tr>
        <?php while ($r = $routes->fetch_assoc()): ?>
        <tr>
            <td><?php echo $r["id"]; ?></td>
            <td><?php echo htmlspecialchars($r["route_name"]); ?></td>
            <td><?php echo htmlspecialchars($r["stops"]); ?></td>
            <td><?php echo number_format($r["fare"], 2); ?></td>
            <td><?php echo $r["bus_no"] ? htmlspecialchars($r["bus_no"]) : "<em>Not assigned</em>"; ?></td>
            <td>
                <a href="routes.php?edit=<?php echo $r['id']; ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirmDelete('route')">
        <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                    <button type="submit" class="btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table></div>
</div>
</body>
</html>