<?php
// Database connection + session start. Include this at the top of every page.
session_start();

$conn = new mysqli("localhost", "root", "", "transport");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// CSRF protection: one secret token per session, checked on every POST
if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . $_SESSION["csrf"] . '">';
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sent = $_POST["csrf"] ?? "";
    if (!is_string($sent) || !hash_equals($_SESSION["csrf"], $sent)) {
        http_response_code(403);
        die("Your session expired or the request was invalid. Go back, refresh the page and try again.");
    }
}
