<?php
session_start();
include "db.php";

// ✅ Protect page
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/* ✅ QUICK STATS */
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM users"))['c'];
$totalComplaints = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM complaints"))['c'];
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM complaints WHERE status='Pending'"))['c'];
$resolved = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM complaints WHERE status='Resolved'"))['c'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard - Cop Friendly e-Seva</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

body{
background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
color:white;
}

/* NAVBAR */
.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 40px;
background:#111;
box-shadow:0 3px 10px rgba(0,0,0,0.5);
}

.logo{
font-size:20px;
font-weight:bold;
}

/* CONTAINER */
.container{
width:90%;
max-width:1200px;
margin:40px auto;
text-align:center;
}

h2{
margin-bottom:20px;
}

/* STATS */
.stats{
display:flex;
justify-content:center;
gap:20px;
flex-wrap:wrap;
margin-bottom:30px;
}

.stat-box{
background:rgba(255,255,255,0.1);
padding:20px;
border-radius:10px;
width:200px;
box-shadow:0 5px 10px rgba(0,0,0,0.4);
}

.stat-box h3{
margin-bottom:10px;
}

.stat-box p{
font-size:22px;
font-weight:bold;
color:#fcd34d;
}

/* CARDS */
.cards{
display:flex;
justify-content:center;
gap:25px;
flex-wrap:wrap;
}

.card{
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
padding:25px;
width:260px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.5);
transition:0.3s;
}

.card:hover{
transform:translateY(-8px) scale(1.04);
}

.card h3{
margin-bottom:10px;
}

.card p{
font-size:14px;
color:#ddd;
}

/* BUTTON */
.card a{
display:inline-block;
margin-top:15px;
padding:10px 18px;
color:white;
border-radius:6px;
text-decoration:none;
font-size:14px;
}

/* CATEGORY COLORS */
.users a{ background:#6366f1; }
.users a:hover{ background:#4f46e5; }

.complaints a{ background:#007BFF; }
.complaints a:hover{ background:#0056b3; }

.hotspot{ border:2px solid #ff4d4d; }
.hotspot a{ background:#ff4d4d; }
.hotspot a:hover{ background:#cc0000; }

.trend{ border:2px solid #00c6ff; }
.trend a{ background:#00c6ff; }
.trend a:hover{ background:#0090cc; }

.recommend{ border:2px solid #22c55e; }
.recommend a{ background:#22c55e; }
.recommend a:hover{ background:#16a34a; }

.fraud{ border:2px solid #ff00ff; }
.fraud a{ background:#ff00ff; }
.fraud a:hover{ background:#cc00cc; }

.combined{ border:2px solid #f97316; }
.combined a{ background:#f97316; }
.combined a:hover{ background:#ea580c; }

/* LOGOUT */
.logout{
margin-top:40px;
display:inline-block;
padding:10px 20px;
background:#dc3545;
color:white;
text-decoration:none;
border-radius:6px;
}

.logout:hover{
background:#a71d2a;
}

/* FOOTER */
.footer{
margin-top:100px;
text-align:center;
padding:15px;
background:#111;
font-size:14px;
color:#aaa;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
<div class="logo">🚔 Cop Friendly e-Seva Admin</div>
<div>
Welcome Admin |
<a href="logout.php" style="color:#fff;">Logout</a>
</div>
</div>

<!-- MAIN -->
<div class="container">

<h2>🚀 Smart Police Control Panel</h2>

<!-- ✅ QUICK STATS -->
<div class="stats">
<div class="stat-box">
<h3>👥 Users</h3>
<p><?php echo $totalUsers; ?></p>
</div>

<div class="stat-box">
<h3>📋 Complaints</h3>
<p><?php echo $totalComplaints; ?></p>
</div>

<div class="stat-box">
<h3>⏳ Pending</h3>
<p><?php echo $pending; ?></p>
</div>

<div class="stat-box">
<h3>✅ Resolved</h3>
<p><?php echo $resolved; ?></p>
</div>
</div>

<!-- FEATURES -->
<div class="cards">

<div class="card users">
<h3>👥 Users</h3>
<p>Manage all registered citizens and police users.</p>
<a href="view_users.php">View Users</a>
</div>

<div class="card complaints">
<h3>📋 Complaints</h3>
<p>Track, update, and manage complaints.</p>
<a href="view_complaints.php">View Complaints</a>
</div>

<div class="card hotspot">
<h3>🔥 Crime Hotspots</h3>
<p>K-Means clustering to detect high-risk areas.</p>
<a href="hotspots.php">View Hotspots</a>
</div>

<div class="card trend">
<h3>📈 Crime Trends</h3>
<p>Linear regression-based prediction system.</p>
<a href="trend.php">View Trends</a>
</div>

<div class="card recommend">
<h3>🤖 Smart Actions</h3>
<p>Rule-based police recommendation system.</p>
<a href="recommendations.php">View Suggestions</a>
</div>

<div class="card fraud">
<h3>🚨 Fraud Detection</h3>
<p>Detect suspicious users using anomaly detection.</p>
<a href="fraud.php">View Fraud Users</a>
</div>

<div class="card combined">
<h3>🧠 Smart Analysis</h3>
<p>Hotspots + fraud zones combined intelligence.</p>
<a href="hotspots_fraud.php">View Risk Zones</a>
</div>

</div>

<a href="logout.php" class="logout">🚪 Logout</a>

</div>

<div class="footer">
© 2026 Cop Friendly e-Seva | AI-Based Smart Policing System
</div>

</body>
</html>