<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/* 🔥 Smart Recommendation Function */
function getRecommendation($type){
    switch(strtolower($type)){
        case "theft": return "🚓 Alert Traffic Police";
        case "cyber crime": return "💻 Send to Cyber Cell";
        case "harassment": return "👮 Assign Local Patrol";
        case "fraud": return "📊 Investigate Financial Records";
        case "accident": return "🚑 Alert Emergency Response";
        case "missing person": return "🔍 Start Search Operation";
        default: return "📌 General Investigation";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Complaints</title>

<style>
body{
    font-family:Arial;
    background:linear-gradient(to right,#0f2027,#203a43,#2c5364);
    color:white;
    text-align:center;
}

/* TABLE */
table{
    margin:40px auto;
    border-collapse:collapse;
    width:95%;
    background:white;
    color:black;
    border-radius:10px;
    overflow:hidden;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
}

th{
    background:#007BFF;
    color:white;
}

/* BUTTONS */
.btn{
    padding:5px 8px;
    background:red;
    color:white;
    text-decoration:none;
    border-radius:4px;
    font-size:13px;
}

.download{
    background:green;
}

.update{
    background:#28a745;
    color:white;
    border:none;
    padding:6px 10px;
    border-radius:5px;
    cursor:pointer;
}

.update:hover{
    background:#218838;
}

.back{
    padding:10px 20px;
    background:#28a745;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

img{
    width:80px;
    border-radius:5px;
}

/* ROW HOVER */
tr:hover{
    background:#f5f5f5;
}
</style>

</head>

<body>

<h2>📋 All Complaints (Smart View)</h2>

<table>

<tr>
<th>ID</th>
<th>User</th>
<th>Type</th>
<th>Location</th>
<th>Description</th>
<th>Priority</th>
<th>Status</th>
<th>Date</th>
<th>Evidence</th>
<th>🤖 Recommendation</th>
<th>Update</th>
<th>Action</th>
</tr>

<?php

$sql = "SELECT * FROM complaints 
        ORDER BY 
        CASE priority
            WHEN 'High' THEN 1
            WHEN 'Medium' THEN 2
            WHEN 'Low' THEN 3
        END,
        created_at DESC";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)){

$type = htmlspecialchars($row['subject']);
$recommendation = getRecommendation($type);
?>

<tr>

<td><?php echo $row['complaint_id']; ?></td>
<td><?php echo $row['user_id']; ?></td>

<td><?php echo $type; ?></td>

<td><?php echo htmlspecialchars($row['location']); ?></td>
<td><?php echo htmlspecialchars($row['description']); ?></td>

<td>
<?php
if($row['priority'] == "High"){
    echo "<span style='color:red;font-weight:bold;'>🔴 High</span>";
}
elseif($row['priority'] == "Medium"){
    echo "<span style='color:orange;font-weight:bold;'>🟠 Medium</span>";
}
else{
    echo "<span style='color:green;font-weight:bold;'>🟢 Low</span>";
}
?>
</td>

<td><?php echo htmlspecialchars($row['status']); ?></td>
<td><?php echo $row['created_at']; ?></td>

<td>
<?php
if($row['file']!=""){
?>
<img src="uploads/<?php echo $row['file']; ?>"><br>
<a class="download btn" href="uploads/<?php echo $row['file']; ?>" download>Download</a>
<?php
}else{
echo "No File";
}
?>
</td>

<!-- 🤖 Recommendation -->
<td style="font-weight:bold; color:#333;">
<?php echo $recommendation; ?>
</td>

<td>
<form action="update_status.php" method="POST">
<input type="hidden" name="id" value="<?php echo $row['complaint_id']; ?>">

<select name="status">
<option value="Pending" <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
<option value="In Progress" <?php if($row['status']=="In Progress") echo "selected"; ?>>In Progress</option>
<option value="Resolved" <?php if($row['status']=="Resolved") echo "selected"; ?>>Resolved</option>
</select>

<button class="update" type="submit">Update</button>
</form>
</td>

<td>
<a class="btn" href="delete_complaint.php?id=<?php echo $row['complaint_id']; ?>">
Delete
</a>

<br><br>

<a class="btn download" href="download_complaint.php?id=<?php echo $row['complaint_id']; ?>">
PDF
</a>
</td>

</tr>

<?php
}
}else{
echo "<tr><td colspan='12'>No Complaints Found</td></tr>";
}
?>

</table>

<br>

<a class="back" href="admin_dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>