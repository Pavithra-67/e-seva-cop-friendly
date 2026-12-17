<?php
session_start();
include "db.php";

/* Protect page */
if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard - Cop Friendly e-Seva</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}

body{
background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
color:white;
}

/* NAVBAR */
.navbar{
display:flex;
justify-content:space-between;
padding:15px 40px;
background:#111;
}

.logout{
background:red;
padding:6px 12px;
border-radius:5px;
color:white;
text-decoration:none;
}

/* CONTAINER */
.container{
width:90%;
max-width:1000px;
margin:30px auto;
}

/* CARD */
.card{
background:rgba(255,255,255,0.1);
padding:20px;
border-radius:10px;
margin-bottom:15px;
}

/* STATUS COLORS */
.pending{color:orange;}
.inprogress{color:#00c6ff;}
.resolved{color:lightgreen;}
.escalated{color:red;font-weight:bold;}

/* PRIORITY */
.high{color:red;}
.medium{color:orange;}
.low{color:lightgreen;}

/* WARNING */
.warning{color:#ffcc00;font-weight:bold;}

button{
background:#22c55e;
color:white;
border:none;
padding:10px;
border-radius:5px;
cursor:pointer;
}

input,textarea,select{
width:100%;
padding:10px;
margin:8px 0;
border-radius:5px;
border:none;
}
</style>
</head>

<body>

<div class="navbar">
<h3>Cop Friendly e-Seva</h3>
<div>
Welcome, <?php echo $_SESSION['name']; ?> |
<a href="logout.php" class="logout">Logout</a>
</div>
</div>

<div class="container">

<?php
if ($_SESSION['role'] == "police") {

/* QUICK STATS */
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM complaints"))['c'];
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM complaints WHERE status='Pending'"))['c'];
$resolved = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM complaints WHERE status='Resolved'"))['c'];
$escalated = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM complaints WHERE status='Escalated'"))['c'];
?>

<h2>🚔 Police Dashboard</h2>

<div class="card">
<b>Total:</b> <?php echo $total; ?><br>
<b>Pending:</b> <span class="pending"><?php echo $pending; ?></span><br>
<b>Resolved:</b> <span class="resolved"><?php echo $resolved; ?></span><br>
<b>Escalated:</b> <span class="escalated"><?php echo $escalated; ?></span>
</div>

<h3>All Complaints</h3>

<?php
$result = mysqli_query($conn,"SELECT *, TIMESTAMPDIFF(HOUR, created_at, NOW()) as hours_passed FROM complaints ORDER BY complaint_id DESC");

while($row = mysqli_fetch_assoc($result)){
?>

<div class="card">

<b>ID:</b> <?php echo $row['complaint_id']; ?><br>
<b>Type:</b> <?php echo $row['subject']; ?><br>
<b>Location:</b> <?php echo $row['location']; ?><br>
<b>Description:</b> <?php echo $row['description']; ?><br>

<!-- STATUS -->
<b>Status:</b>
<?php
$statusClass = strtolower(str_replace(' ','',$row['status']));
echo "<span class='$statusClass'>".$row['status']."</span>";

if($row['status'] == "Escalated"){
    echo " 🚨";
}
?>
<br>

<!-- TIME TRACK -->
<b>Time Passed:</b> <?php echo $row['hours_passed']; ?> hrs<br>

<?php
if($row['hours_passed'] >= 48 && $row['status'] != "Resolved"){
    echo "<span class='warning'>⏱️ Overdue (Needs Action)</span><br>";
}
?>

<!-- PRIORITY -->
<b>Priority:</b>
<?php
$p = $row['priority'] ?? 'Low';

if($p=="High") echo "<span class='high'>🔴 High</span>";
elseif($p=="Medium") echo "<span class='medium'>🟠 Medium</span>";
else echo "<span class='low'>🟢 Low</span>";
?>
<br>

<b>Date:</b> <?php echo $row['created_at']; ?><br>

<?php if($row['file']){ ?>
<a href="uploads/<?php echo $row['file']; ?>" download>📎 Download Evidence</a><br>
<?php } ?>

<a href="download_complaint.php?id=<?php echo $row['complaint_id']; ?>">📄 PDF</a>

</div>

<?php } ?>

<?php } else { ?>

<h2>👤 Citizen Dashboard</h2>

<h3>Register Complaint</h3>

<form action="add_complaint.php" method="post" enctype="multipart/form-data">

<select name="type">
<option value="">Auto Detect (AI)</option>
<option>Theft</option>
<option>Cyber Crime</option>
<option>Harassment</option>
<option>Fraud</option>
<option>Accident</option>
<option>Missing Person</option>
</select>

<input type="text" name="location" placeholder="Enter location" required>

<textarea name="description" placeholder="Describe complaint..." required></textarea>

<input type="file" name="file">

<input type="hidden" name="latitude" id="lat">
<input type="hidden" name="longitude" id="lng">

<button type="submit">Submit Complaint</button>
</form>

<script>
navigator.geolocation.getCurrentPosition(function(pos){
document.getElementById("lat").value = pos.coords.latitude;
document.getElementById("lng").value = pos.coords.longitude;
});
</script>

<hr>

<h3>Your Complaints</h3>

<?php
$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM complaints WHERE user_id='$user_id' ORDER BY complaint_id DESC");

while($row = mysqli_fetch_assoc($result)){
?>

<div class="card">

<b>ID:</b> <?php echo $row['complaint_id']; ?><br>
<b>Type:</b> <?php echo $row['subject']; ?><br>
<b>Status:</b> <?php echo $row['status']; ?><br>
<b>Date:</b> <?php echo $row['created_at']; ?><br>

<?php if($row['file']){ ?>
<a href="uploads/<?php echo $row['file']; ?>" download>📎 Download</a><br>
<?php } ?>

<a href="download_complaint.php?id=<?php echo $row['complaint_id']; ?>">📄 PDF</a>

</div>

<?php } ?>

<?php } ?>

</div>

</body>
</html>