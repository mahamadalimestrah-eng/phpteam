<?php
session_start();
include "../connect.php";

if (!isset($_SESSION["login"]) || $_SESSION["login"] != true) {
    header("Location: ../login2.php"); // FIX: correct path
    exit();
}

if (!isset($_SESSION['cid'])) {
    die("Coach session missing");
}
/* 🔧 MINIMAL SECURITY FIX */
$coachid = (int) $_SESSION['cid']; // cast to int

$query1 = "SELECT * FROM coach WHERE cid=$coachid";
$sql1 = mysqli_query($conn, $query1);

if (!$row1 = mysqli_fetch_assoc($sql1)) {
    die("Coach not found");
}

$members_query = "SELECT COUNT(*) AS total_members FROM member WHERE cid=$coachid";
$members_result = mysqli_query($conn, $members_query);
$members_data = mysqli_fetch_assoc($members_result);

$total_members = $members_data['total_members'];
?>



<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Trainer Page — Fresh Trainer</title>

<style>


/* Root Variables */
:root {
    --yellow: #ffcc00;
    --black: #0b0b0b;
    --dark: #111111;
    --muted: #f4f4f6;
    --accent: #ffd84d;
    --glass: rgba(255,255,255,0.06);
}

/* Global Styles */
* {
    box-sizing: border-box;
}

html, body {
    height: 100%;
    margin: 0;
    font-family: 'Cairo', system-ui, Segoe UI, Roboto, "Helvetica Neue", Arial;
}

body {
    background: linear-gradient(180deg, var(--muted) 0%, #ffffff 100%);
    color: var(--dark);
}

/* Header */
.hero {
    background: linear-gradient(90deg, rgba(11,11,11,0.88) 0%, rgba(10, 10, 9, 0.09) 100%), url('../coach.jpg') center/cover no-repeat;
    color: #e5e3e3ff;
    background-size: 100%;
      background-position: 20% 30%;
    padding: 48px 20px;
}

.container {
    max-width: 1100px;
    margin: 0 auto;
}

.hero-grid {
    display: grid;
  
    gap: 28px;
    align-items: center;
}

.brand {
    display: flex;
    gap: 12px;
    align-items: center;
}

.logo {
    width: 72px;
    height: 72px;
    border-radius: 14px;
    background: var(--yellow);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: var(--black);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}

.hero h1 {
    margin: 0 0 8px;
    font-size: 28px;
}

.hero p {
    margin: 0 0 18px;
    opacity: 0.95;
}

.cta-row {
    display: flex;
    gap: 12px;
}

.btn {
    background: var(--yellow);
    color: var(--black);
    padding: 10px 16px;
    border-radius: 10px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    box-shadow: 0 6px 18px rgba(0,0,0,0.18);
}

.btn.secondary {
    background: transparent;
    border: 2px solid rgba(255,255,255,0.18);
    color: #fff;
}

/* Trainer Card */
.card {
    background: linear-gradient(500deg, rgba(238, 237, 237, 0.21), rgba(232, 232, 9, 0.2));
    padding: 18px;
    border-radius: 14px;
    backdrop-filter: blur(6px);
}

.profile {
    display: flex;
    gap: 14px;
    align-items: center;
}

.avatar {
    width: 84px;
    height: 84px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
    border: 4px solid rgba(255,255,255,0.12);
}

.avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.meta h3 {
    margin: 0 0 2px;
}

.meta p {
    margin: 0;
    font-size: 13px;
    opacity: 0.9;
}

.stats {
    display: flex;
    gap: 10px;
    margin-top: 14px;
}

.stat {
    background: rgba(255,255,255,0.04);
    padding: 8px 10px;
    border-radius: 10px;
    text-align: center;
    flex: 1;
}

.stat strong {
    display: block;
    font-size: 18px;
}

.schedule {
    margin-top: 14px;
}

.times {
    display: grid;
 
    gap: 8px;
}

.time {
    background: rgba(255,255,255,0.03);
    padding: 10px;
    border-radius: 8px;
    font-size: 14px;
}

/* Main Section */
.main {
    display: grid;
  
    gap: 28px;
    padding: 28px 20px;
}

.card-big {
    background: #fff;
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 8px 30px rgba(12,12,12,0.06);
}

.programs {
    display: grid;
    
    gap: 14px;
}

.program {
    border-radius: 12px;
    padding: 14px;
    background: linear-gradient(180deg, var(--muted), #fff);
}







footer {
    padding: 20px;
    text-align: center;
    font-size: 13px;
    color: #ede6e6ff;
    background: var(--dark);
}
h1{


    text-align: center;
    margin-top: 40px;
    margin-left: 85px;
    font-size: 100px;
    font-weight: 850;
    white-space: nowrap;
    font-family:"Noto Sans", sans-serif;
    background-image: url(../coach.png);
    background-size: cover;
    background-clip: text;
    color: transparent;
    background-position: 20% 30%;
    animation: animate 20s linear infinite;




}
@keyframes animate {
  0% {
    background-position-x: 0;
  }
  100% {
    background-position-x:-500px;
  }
}


</style>
</head>
<body>
<header class="hero">
<div class="container">
<div class="hero-grid">
<div>
<div class="brand">
<div class="logo">FT</div>
<div>
<h2>Coach <?php echo $row1['fname']." ".$row1['lname']; ?> — Strength & Fitness</h2>
<p>Personal training, nutrition programs, and online coaching — customized for all levels.</p>
<div class="cta-row">
<button class="btn" onclick="window.location.href='schedule.php'">Book a Session</button>
<button class="btn secondary" onclick="window.location.href='home.php'">Back Home</button>
</div>
</div>
</div>
</div>

<aside class="card">
<div class="profile">
<div class="avatar"><img src="../gymimage/HandPaws.png" alt="avatar"></div>
<div class="meta">
<h3><?php echo $row1['fname']." ".$row1['lname']; ?></h3>
<p>Personal Trainer & Strength Coach</p>
</div>
</div>

<div class="stats">
<div class="stat"><strong><span><?php echo $total_members; ?> </strong>Members </span></div>
<div class="stat"><strong><?php echo $row1['rate']; ?></strong><span>Rating</span></div>
<div class="stat"><strong><?php echo $row1['experience']; ?></strong><span>Experience</span></div>
</div>
</aside>

</div>
</div>
</header>

<main class="main container">
<section>
<div class="card-big">

<div style="margin-top:14px">
<div class="card">
<h4>Recommended Equipment</h4>
<ul style="line-height:1.6;margin:8px 0 0;padding-left:14px">
<li>Small barbell & dumbbells</li>
<li>Jump rope</li>
<li>Exercise mat</li>
<li>Fuel Your Body Properly
</li>
<li>Balance Carbs, Fats, and Protein
</li>
<li>Listen to Your Body
</li>

</ul>
</div>
</div>

<!-- ✅ 3 EMPTY PROFESSIONAL CARDS -->
<div class="three-box-grid" style="
display:grid;
grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
gap:20px;
margin-top:25px;
">

<div class="card" style="padding:20px; min-height:140px;">

<h4>Training days:</h4>
<div class="stat" style="background: linear-gradient(180deg, #0f0e0ec8, #000000eb); color: #ffd84d;;">
<p style="opacity:0.7;"><?php echo $row1['trainingdays']; ?></p></div>
</div>

<div class="card" style="padding:20px; min-height:140px;">
<h4>Personal INFO</h4>
<div class="stat" style="background: linear-gradient(180deg, #0f0e0ec8, #000000eb); color: #ffd84d;;">
<p style="opacity:0.7;"><ul><li>fname : <?php echo $row1['fname']; ?></li><li>lname:<?php echo $row1['lname'];?> </li></li><li>Age: <?php echo $row1['age']; ?></li><li>Gender: <?php echo $row1['gender']; ?></li></ul></p></div>
</div>

<div class="card" style="padding:20px; min-height:140px;">
<h4>Total Salary</h4>
<div class="stat" style="background: linear-gradient(180deg, #0f0e0ec8, #000000eb); color: #ffd84d;;">
<p style="opacity:0.7;"><strong><?php echo $row1['salary']; ?>$</strong></p>
</div>
</div>



</section>
</main>
<h1>Coach = Hero !</h1>
<footer>
Winners are not people who never fail, but people who never quit.
</footer>
</body>
</html>