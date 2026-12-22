<?php
// Include at the top of every student page: connects to DB and blocks non-students.
require __DIR__ . "/../db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
    header("Location: ../login.php");
    exit;
}