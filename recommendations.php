<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Recommendations</title>

<style>
body{
    font-family:Arial;
    background:linear-gradient(to right,#0f2027,#203a43,#2c5364);
    color:white;
    text-align:center;
}

table{
    margin:40px auto;
    width:80%;
    border-collapse:collapse;
    background:white;
    color:black;
}

th,td{
    padding:12px;
    border:1px solid #ccc;
}

th{
    background:#28a745;
    color:white;
}
</style>
</head>

<body>

<h2>🤖 Smart Police Recommendations</h2>

<table>
<tr>
<th>Complaint Type</th>
<th>Recommendation</th>
</tr>

<?php

$result = mysqli_query($conn,"SELECT subject FROM complaints");

while($row = mysqli_fetch_assoc($result)){

$type = strtolower($row['subject']);

if($type == "theft"){
    $rec = "🚓 Alert Traffic Police";
}
elseif($type == "cyber crime"){
    $rec = "💻 Send to Cyber Cell";
}
elseif($type == "accident"){
    $rec = "🚑 Emergency Response";
}
else{
    $rec = "📌 General Investigation";
}

echo "<tr>
<td>{$row['subject']}</td>
<td>$rec</td>
</tr>";
}
?>

</table>

<br>
<a href="admin_dashboard.php" style="color:white;">⬅ Back</a>

</body>
</html>