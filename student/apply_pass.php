<?php
require "auth.php";

// This page only handles form submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: routes.php");
    exit;
}

$user_id  = (int)$_SESSION["user_id"];
$route_id = (int)$_POST["route_id"];

// Make sure the route exists
$stmt = $conn->prepare("SELECT id FROM routes WHERE id = ?");
$stmt->bind_param("i", $route_id);
$stmt->execute();
if ($stmt->get_result()->num_rows === 0) {
    $_SESSION["flash"] = "That route does not exist.";
    header("Location: my_passes.php");
    exit;
}

// Block a duplicate pending/approved application for the same route
$stmt = $conn->prepare("SELECT id FROM passes WHERE user_id = ? AND route_id = ? AND status IN ('pending','approved')");
$stmt->bind_param("ii", $user_id, $route_id);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    $_SESSION["flash"] = "You already have a pending or approved pass for this route.";
    header("Location: my_passes.php");
    exit;
}

$stmt = $conn->prepare("INSERT INTO passes (user_id, route_id) VALUES (?, ?)");
$stmt->bind_param("ii", $user_id, $route_id);
$stmt->execute();

$_SESSION["flash"] = "Application submitted. Wait for admin approval.";
header("Location: my_passes.php");
exit;