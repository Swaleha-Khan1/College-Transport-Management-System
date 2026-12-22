<?php
require "auth.php";

$uid = (int)$_SESSION["user_id"];

// How many of this student's passes have a given status
function countPasses($conn, $uid, $status) {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM passes WHERE user_id = ? AND status = ?");
    $stmt->bind_param("is", $uid, $status);
    $stmt->execute();
    return $stmt->get_result()->fetch_row()[0];
}

$approved = countPasses($conn, $uid, "approved");
$pending  = countPasses($conn, $uid, "pending");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <?php include "nav.php"; ?>
    <h2>Student Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</p>

    <div class="cards">
        <a class="card" href="my_passes.php">
            <div class="num"><?php echo $approved; ?></div>
            <div class="label">Approved Passes</div>
        </a>
        <a class="card" href="my_passes.php">
            <div class="num"><?php echo $pending; ?></div>
            <div class="label">Pending Passes</div>
        </a>
        <a class="card" href="routes.php">
            <div class="num">&rarr;</div>
            <div class="label">Browse Routes &amp; Apply</div>
        </a>
    </div>
</div>
</body>
</html>