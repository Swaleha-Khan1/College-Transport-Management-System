<?php
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"]    = $user["name"];
        $_SESSION["role"]    = $user["role"];

        if ($user["role"] === "admin") {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: student/dashboard.php");
        }
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - College Transport</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
</head>
<body class="auth">
<aside>
    <a href="index.php">College Transport</a>
    <div><h1>Welcome aboard.</h1><p>Log in to see your route and check your pass.</p></div>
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
    <h2>Login</h2>

    <?php if ($error) echo "<p class='alert error'>" . htmlspecialchars($error) . "</p>"; ?>

    <form method="post">
        <?php echo csrf_field(); ?>
        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p>New student? <a href="register.php">Register here</a></p>
</div>
</body>
</html>