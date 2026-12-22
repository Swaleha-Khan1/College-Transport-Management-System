<?php
require "auth.php";

// label => [SQL count query, page to open (or null)]
$items = [
    "Buses"          => ["SELECT COUNT(*) FROM buses", "buses.php"],
    "Drivers"        => ["SELECT COUNT(*) FROM drivers", "drivers.php"],
    "Routes"         => ["SELECT COUNT(*) FROM routes", "routes.php"],
    "Students"       => ["SELECT COUNT(*) FROM users WHERE role = 'student'", null],
    "Pending Passes" => ["SELECT COUNT(*) FROM passes WHERE status = 'pending'", "passes.php"],
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <?php include "nav.php"; ?>
    <h2>Admin Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</p>

    <div class="cards">
        <?php foreach ($items as $label => $item):
            $count = $conn->query($item[0])->fetch_row()[0];
            $tag = $item[1] ? "a href='" . $item[1] . "'" : "div";
            $end = $item[1] ? "a" : "div";
        ?>
            <<?php echo $tag; ?> class="card">
                <div class="num"><?php echo $count; ?></div>
                <div class="label"><?php echo $label; ?></div>
            </<?php echo $end; ?>>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>