<?php
session_start();
include "db.php";

// ✅ Protect admin page
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// ✅ Threshold (you can change this)
$threshold = 3;

// ✅ Detect suspicious users
$sql = "
SELECT user_id, COUNT(*) as total, DATE(created_at) as date
FROM complaints
GROUP BY user_id, DATE(created_at)
HAVING total > $threshold
ORDER BY total DESC
";

$result = mysqli_query($conn, $sql);

// Count suspicious users
$totalSuspicious = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>🚨 Fraud Detection - Admin</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
color:white;
text-align:center;
}

/* HEADER */
.header{
background:#111;
padding:15px;
font-size:20px;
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
margin-bottom:20px;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
background:white;
color:black;
border-radius:10px;
overflow:hidden;
}

th,td{
padding:12px;
border:1px solid #ccc;
}

th{
background:#dc3545;
color:white;
}

/* BADGES */
.high{
color:red;
font-weight:bold;
}

.medium{
color:orange;
font-weight:bold;
}

/* BUTTON */
.back{
display:inline-block;
margin-top:20px;
padding:10px 20px;
background:#22c55e;
color:white;
text-decoration:none;
border-radius:6px;
}

.back:hover{
background:#16a34a;
}

</style>

</head>

<body>

<div class="header">🚔 Fraud Detection System</div>

<div class="container">

<div class="card">
<h2>🚨 Suspicious Users Overview</h2>
<p>Total Suspicious Users: <b><?php echo $totalSuspicious; ?></b></p>
<p>Threshold: More than <?php echo $threshold; ?> complaints/day</p>
</div>

<div class="card">

<table>
<tr>
<th>User ID</th>
<th>Complaints</th>
<th>Date</th>
<th>Risk Level</th>
</tr>

<?php
if($totalSuspicious > 0){
    mysqli_data_seek($result, 0); // reset pointer

    while($row = mysqli_fetch_assoc($result)){

        $risk = "";
        $class = "";

        if($row['total'] >= 6){
            $risk = "🔴 High Risk";
            $class = "high";
        } else {
            $risk = "🟠 Medium Risk";
            $class = "medium";
        }

        echo "<tr>";
        echo "<td>".$row['user_id']."</td>";
        echo "<td>".$row['total']."</td>";
        echo "<td>".$row['date']."</td>";
        echo "<td class='$class'>$risk</td>";
        echo "</tr>";
    }

}else{
    echo "<tr><td colspan='4'>✅ No suspicious users found</td></tr>";
}
?>

</table>

</div>

<a href="admin_dashboard.php" class="back">⬅ Back to Dashboard</a>

</div>

</body>
</html>