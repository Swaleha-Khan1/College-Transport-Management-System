<?php
// Include at the top of every admin page: connects to DB and blocks non-admins.
require __DIR__ . "/../db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}