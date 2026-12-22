<?php
require "auth.php";

$routes = $conn->query(
    "SELECT r.id, r.route_name, r.stops, r.fare, b.bus_no, d.name AS driver_name
     FROM routes r
     LEFT JOIN buses b ON r.bus_id = b.id
     LEFT JOIN drivers d ON b.driver_id = d.id
     ORDER BY r.route_name"
);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bus Routes</title>
    <script src="../js/validate.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <?php include "nav.php"; ?>
    <h2>Bus Routes</h2>

    <input type="text" id="search" placeholder="Search by route or stop..." onkeyup="filterTable('search', 'routeTable')">
    <br><br>

    <div class="table-wrap"><table id="routeTable">
        <tr>
            <th>Route</th><th>Stops</th><th>Monthly Fare</th><th>Bus</th><th>Driver</th><th>Pass</th>
        </tr>
        <?php while ($r = $routes->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($r["route_name"]); ?></td>
            <td><?php echo htmlspecialchars($r["stops"]); ?></td>
            <td>Rs. <?php echo number_format($r["fare"], 2); ?></td>
            <td><?php echo $r["bus_no"] ? htmlspecialchars($r["bus_no"]) : "-"; ?></td>
            <td><?php echo $r["driver_name"] ? htmlspecialchars($r["driver_name"]) : "-"; ?></td>
            <td>
                <form method="post" action="apply_pass.php"
                      onsubmit="return confirmApply('<?php echo htmlspecialchars(addslashes($r['route_name'])); ?>')">
        <?php echo csrf_field(); ?>
                    <input type="hidden" name="route_id" value="<?php echo $r['id']; ?>">
                    <button type="submit">Apply</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table></div>
</div>
</body>
</html>