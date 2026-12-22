<?php
require "db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($name === "" || $email === "" || strlen($password) < 6) {
        $error = "Fill all fields. Password must be at least 6 characters.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "This email is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'student')");
            $stmt->bind_param("sss", $name, $email, $hash);
            $stmt->execute();
            $success = "Registered successfully! You can now log in.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - College Transport</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
</head>
<body class="auth">
<aside>
    <a href="index.php">College Transport</a>
    <div><h1>Get your seat to campus.</h1><p>Create an account, pick a route and apply for your pass.</p></div>
    <svg viewBox="0 0 600 160" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
        <path fill="#6f9bb8" d="M0 70Q150 10 300 65T600 40V160H0Z"/>
        <path fill="#0f2438" d="M0 130H600V160H0Z"/>
        <rect x="220" y="80" width="150" height="55" rx="12" fill="#ffc43d"/>
        <path fill="#122b45" d="M232 92h24v20h-24zM264 92h24v20h-24zM296 92h24v20h-24zM328 92h30v20h-30z"/>
        <circle cx="254" cy="136" r="13" fill="#08131f" stroke="#fff" stroke-width="4"/>
        <circle cx="338" cy="136" r="13" fill="#08131f" stroke="#fff" stroke-width="4"/>
    </svg>
</aside>
<div class="container">
    <h2>Student Registration</h2>

    <?php if ($error)   echo "<p class='alert error'>" . htmlspecialchars($error) . "</p>"; ?>
    <?php if ($success) echo "<p class='alert success'>" . htmlspecialchars($success) . "</p>"; ?>

    <form method="post">
        <?php echo csrf_field(); ?>
        <label>Name</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>