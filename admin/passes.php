<?php
require "auth.php";

$msg = "";
if (isset($_SESSION["flash"])) {
    $msg = $_SESSION["flash"];
    unset($_SESSION["flash"]);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id     = (int)$_POST["id"];
    $action = $_POST["action"] ?? "";

    // Only accept these two values
    $statuses = ["approve" => "approved", "reject" => "rejected"];

    if (isset($statuses[$action])) {
        $status = $statuses[$action];
        // Only pending passes can be changed
        $stmt = $conn->prepare("UPDATE passes SET status = ? WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $_SESSION["flash"] = "Pass " . $status . ".";
    }
    header("Location: passes.php");
    exit;
}

// Pending passes first, then newest
$passes = $conn->query(
    "SELECT p.id, p.status, p.applied_on, u.name, u.email, r.route_name, r.fare
     FROM passes p
     JOIN users u  ON p.user_id  = u.id
     JOIN routes r ON p.route_id = r.id
     ORDER BY (p.status = 'pending') DESC, p.id DESC"
);

$colors = ["pending" => "orange", "approved" => "green", "rejected" => "red"];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Passes</title>
    <script src="../js/validate.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <?php include "nav.php"; ?>
    <h2>Bus Pass Applications</h2>

    <?php if ($msg) echo "<p class='alert success'>" . htmlspecialchars($msg) . "</p>"; ?>

    <input type="text" id="search" placeholder="Search by student, route or status..." onkeyup="filterTable('search', 'passTable')">
    <br><br>

    <div class="table-wrap"><table id="passTable">
        <tr>
            <th>ID</th><th>Student</th><th>Email</th><th>Route</th><th>Fare</th><th>Applied On</th><th>Status</th><th>Actions</th>
        </tr>
        <?php while ($p = $passes->fetch_assoc()): ?>
        <tr>
            <td><?php echo $p["id"]; ?></td>
            <td><?php echo htmlspecialchars($p["name"]); ?></td>
            <td><?php echo htmlspecialchars($p["email"]); ?></td>
            <td><?php echo htmlspecialchars($p["route_name"]); ?></td>
            <td>Rs. <?php echo number_format($p["fare"], 2); ?></td>
            <td><?php echo $p["applied_on"]; ?></td>
            <td class="status-<?php echo $p['status']; ?>"><?php echo ucfirst($p["status"]); ?></td>
            <td>
                <?php if ($p["status"] === "pending"): ?>
                    <?php $student = htmlspecialchars(addslashes($p["name"])); ?>
                    <form method="post" style="display:inline" onsubmit="return confirmPass('approve', '<?php echo $student; ?>')">
        <?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <input type="hidden" name="action" value="approve">
                        <button type="submit" class="btn-success">Approve</button>
                    </form>
                    <form method="post" style="display:inline" onsubmit="return confirmPass('reject', '<?php echo $student; ?>')">
        <?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <input type="hidden" name="action" value="reject">
                        <button type="submit" class="btn-danger">Reject</button>
                    </form>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table></div>
</div>
</body>
</html>