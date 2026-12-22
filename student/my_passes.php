<?php
require "auth.php";

$msg = "";
if (isset($_SESSION["flash"])) {
    $msg = $_SESSION["flash"];
    unset($_SESSION["flash"]);
}

$user_id = (int)$_SESSION["user_id"];
$stmt = $conn->prepare(
    "SELECT p.id, p.status, p.applied_on, r.route_name, r.fare
     FROM passes p JOIN routes r ON p.route_id = r.id
     WHERE p.user_id = ?
     ORDER BY p.id DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$passes = $stmt->get_result();

$colors = ["pending" => "orange", "approved" => "green", "rejected" => "red"];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"><title>My Passes</title>    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <?php include "nav.php"; ?>
    <h2>My Bus Passes</h2>

    <?php if ($msg) echo "<p class='alert info'>" . htmlspecialchars($msg) . "</p>"; ?>

    <div class="table-wrap"><table>
        <tr><th>Pass ID</th><th>Route</th><th>Fare</th><th>Applied On</th><th>Status</th></tr>
        <?php if ($passes->num_rows === 0): ?>
            <tr><td colspan="5">You have not applied for any pass yet.</td></tr>
        <?php endif; ?>
        <?php while ($p = $passes->fetch_assoc()): ?>
        <tr>
            <td><?php echo $p["id"]; ?></td>
            <td><?php echo htmlspecialchars($p["route_name"]); ?></td>
            <td>Rs. <?php echo number_format($p["fare"], 2); ?></td>
            <td><?php echo $p["applied_on"]; ?></td>
            <td class="status-<?php echo $p['status']; ?>">
                <?php echo ucfirst($p["status"]); ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table></div>
</div>
</body>
</html>