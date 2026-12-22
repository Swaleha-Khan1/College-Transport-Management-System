<?php
require "db.php";

// Logged-in users go straight to their dashboard; visitors see the landing page
if (isset($_SESSION["role"])) {
    header("Location: " . ($_SESSION["role"] === "admin" ? "admin/dashboard.php" : "student/dashboard.php"));
    exit;
}

$routes = $conn->query(
    "SELECT r.route_name, r.stops, r.fare, b.bus_no
     FROM routes r LEFT JOIN buses b ON r.bus_id = b.id
     ORDER BY r.route_name"
)->fetch_all(MYSQLI_ASSOC);

function e($v) { return htmlspecialchars((string)$v); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>College Transport: routes and bus passes</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{--ink:#122b45;--blue:#1f4e79;--bus:#ffc43d;--paper:#f3f7fa;--dawn:#f6b48f}
*{box-sizing:border-box;margin:0}
html{scroll-behavior:smooth}
body{font:17px/1.6 Figtree,"Segoe UI",sans-serif;background:var(--paper);color:var(--ink)}
h1,h2,h3{font-family:"Bricolage Grotesque","Segoe UI",sans-serif;line-height:1.08}
h2{font-size:clamp(28px,4vw,42px);margin-bottom:28px}
a{color:inherit}
a:focus-visible{outline:3px solid var(--bus);outline-offset:3px}
.wrap{max-width:1080px;margin:auto;padding:0 22px}

nav{position:absolute;z-index:2;top:18px;left:50%;transform:translateX(-50%);width:min(860px,92%);display:flex;align-items:center;gap:22px;padding:8px 8px 8px 22px;background:#fffffff2;border-radius:40px;font-size:15px;font-weight:600}
nav b{margin-right:auto;font-family:"Bricolage Grotesque",sans-serif}
nav a{text-decoration:none}
.btn{display:inline-block;text-decoration:none;font-weight:600;background:var(--bus);color:var(--ink);padding:12px 26px;border-radius:40px;box-shadow:0 4px 0 #b98200}
.btn:active{transform:translateY(3px);box-shadow:0 1px 0 #b98200}
.btn:hover{filter:brightness(1.07)}
.ghost{background:#fff;box-shadow:0 4px 0 #9fb3c8}

.hero{position:relative;min-height:100vh;display:flex;flex-direction:column;overflow:hidden;color:#fff;background:linear-gradient(#0f2c4c,#2d5f89 45%,var(--dawn) 72%)}
.hero svg{display:block;width:100%;height:clamp(150px,30vh,300px);flex:none}
.hero .wrap{width:100%;flex:1;display:flex;flex-direction:column;justify-content:center;padding-top:96px;padding-bottom:20px}
h1{font-size:clamp(38px,min(6vw,10vh),82px);max-width:11em;margin-bottom:18px}
.hero p{max-width:30em;margin-bottom:28px;font-size:19px}
.actions{display:flex;flex-wrap:wrap;gap:12px}
.bus{animation:drive 18s linear infinite}
@keyframes drive{from{transform:translateX(-200px)}to{transform:translateX(1500px)}}
@media (prefers-reduced-motion:reduce){.bus{animation:none;transform:translateX(900px)}html{scroll-behavior:auto}}

section{padding:88px 0}
.route{display:grid;grid-template-columns:230px 1fr;gap:24px;padding:28px 0;border-top:2px solid #122b4522}
.route h3{font-size:24px}
.line{display:flex;list-style:none;padding:0;overflow-x:auto}
.line li{flex:1;min-width:110px;position:relative;padding:30px 10px 0 0;font-weight:600;font-size:15px;text-transform:capitalize}
.line li::before{content:"";position:absolute;top:9px;left:0;right:0;height:5px;background:var(--blue)}
.line li:last-child::before{right:auto;width:18px}
.line li::after{content:"";position:absolute;top:2px;left:0;width:11px;height:11px;border:4px solid var(--blue);border-radius:50%;background:#fff}
.line li:last-child::after{border-color:var(--bus)}

.dark{background:var(--ink);color:#fff}
.steps{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:36px;padding-left:22px}
.steps li::marker{font:800 24px "Bricolage Grotesque",sans-serif;color:var(--bus)}
.steps h3{margin-bottom:8px}
.admin{display:flex;flex-wrap:wrap;gap:24px;align-items:center;justify-content:space-between}
.admin p{max-width:34em}
footer{padding:28px 0;border-top:2px solid #122b4522;font-size:14px}
@media (max-width:700px){.route{grid-template-columns:1fr}nav .hide{display:none}section{padding:60px 0}}
</style>
</head>
<body>

<nav aria-label="Main">
    <b>College Transport</b>
    <a class="hide" href="#routes">Routes</a>
    <a class="hide" href="#pass">Get a pass</a>
    <a href="login.php">Log in</a>
    <a class="btn" href="register.php">Register</a>
</nav>

<header class="hero">
    <div class="wrap">
        <h1>Your seat to campus, sorted online.</h1>
        <p>Check your bus route and stops, apply for a pass and track its approval without standing in a queue.</p>
        <div class="actions">
            <a class="btn" href="register.php">Register as a student</a>
            <a class="btn ghost" href="#routes">See bus routes</a>
        </div>
    </div>
    <svg viewBox="0 0 1440 360" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
        <path fill="#47698a" d="M0 130Q180 40 390 115T800 90T1150 105T1440 60V360H0Z"/>
        <path fill="#6f9bb8" d="M0 150H1440V360H0Z"/>
        <path stroke="#ffd9bd" stroke-width="3" stroke-linecap="round" d="M820 178h190M900 196h90M300 188h120M1180 210h100"/>
        <path fill="#1c4060" d="M0 235Q260 190 560 255T1100 245T1440 215V360H0Z"/>
        <path fill="#0f2438" d="M0 300H1440V360H0Z"/>
        <path stroke="#ffc43d" stroke-width="4" stroke-dasharray="30 26" d="M0 334H1440"/>
        <g class="bus">
            <rect y="254" width="150" height="62" rx="12" fill="#ffc43d"/>
            <path fill="#122b45" d="M12 266h24v22H12zM44 266h24v22H44zM76 266h24v22H76zM108 266h30v22h-30z"/>
            <circle cx="34" cy="318" r="14" fill="#08131f" stroke="#fff" stroke-width="4"/>
            <circle cx="118" cy="318" r="14" fill="#08131f" stroke="#fff" stroke-width="4"/>
        </g>
    </svg>
</header>

<section id="routes">
    <div class="wrap">
        <h2>Find your stop</h2>
        <?php if (!$routes): ?>
            <p>No routes have been added yet. Check back soon.</p>
        <?php endif; ?>
        <?php foreach ($routes as $r): ?>
        <article class="route">
            <div>
                <h3><?php echo e($r["route_name"]); ?></h3>
                <p>Rs. <?php echo number_format($r["fare"]); ?> monthly fare<?php if ($r["bus_no"]) echo "<br>Bus " . e($r["bus_no"]); ?></p>
            </div>
            <ol class="line">
                <?php foreach (array_filter(array_map("trim", explode(",", $r["stops"]))) as $stop): ?>
                    <li><?php echo e($stop); ?></li>
                <?php endforeach; ?>
            </ol>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<section id="pass" class="dark">
    <div class="wrap">
        <h2>Get your bus pass</h2>
        <ol class="steps">
            <li><h3>Create an account</h3><p>Register with your name, email and a password.</p></li>
            <li><h3>Apply for a route</h3><p>Search by route or stop, then apply with one click.</p></li>
            <li><h3>Track approval</h3><p>The admin reviews your request. My Passes shows whether it is pending, approved or rejected.</p></li>
        </ol>
    </div>
</section>

<section>
    <div class="wrap admin">
        <div>
            <h2>Running the fleet?</h2>
            <p>Manage buses, drivers and routes, and approve pass requests from one dashboard.</p>
        </div>
        <a class="btn" href="login.php">Log in as admin</a>
    </div>
</section>

<footer><div class="wrap">College Transport Management System, built with PHP and MySQL.</div></footer>
</body>
</html>
