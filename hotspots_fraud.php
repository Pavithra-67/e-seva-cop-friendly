<?php
include "db.php";
include "kmeans.php";

/* =========================
   STEP 1: GET DATA
========================= */

$result = mysqli_query($conn, "
SELECT user_id, latitude, longitude 
FROM complaints 
WHERE latitude IS NOT NULL
");

$points = [];
$userCounts = [];

// Count complaints per user
while($row = mysqli_fetch_assoc($result)){

    $points[] = [
        'lat' => $row['latitude'],
        'lng' => $row['longitude'],
        'user_id' => $row['user_id']
    ];

    if(!isset($userCounts[$row['user_id']])){
        $userCounts[$row['user_id']] = 0;
    }

    $userCounts[$row['user_id']]++;
}

/* =========================
   STEP 2: DETECT FRAUD USERS
========================= */

$suspiciousUsers = [];

foreach($userCounts as $uid => $count){
    if($count > 5){ // 🔴 threshold
        $suspiciousUsers[] = $uid;
    }
}

/* =========================
   STEP 3: K-MEANS CLUSTERING
========================= */

$cleanPoints = array_map(function($p){
    return ['lat'=>$p['lat'], 'lng'=>$p['lng']];
}, $points);

$clusters = kmeans($cleanPoints, 3);

/* =========================
   STEP 4: CHECK FRAUD ZONES
========================= */

$fraudZones = [];

foreach($clusters as $i => $cluster){

    $count = count($cluster);
    $fraudCount = 0;

    foreach($points as $p){
        if(in_array($p['user_id'], $suspiciousUsers)){
            $fraudCount++;
        }
    }

    if($count > 5 && $fraudCount > 2){
        $fraudZones[$i] = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Crime Analysis</title>

<style>
body{
    font-family:Arial;
    background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
    color:white;
    text-align:center;
}

.container{
    width:90%;
    margin:auto;
}

.card{
    background:rgba(255,255,255,0.1);
    margin:20px;
    padding:20px;
    border-radius:10px;
}

.fraud{
    border:2px solid red;
    background:rgba(255,0,0,0.2);
}
</style>

</head>

<body>

<h2>🔥 Smart Crime & Fraud Zone Detection</h2>

<div class="container">

<?php
foreach($clusters as $i => $cluster){

    $count = count($cluster);
    $isFraud = isset($fraudZones[$i]);

    echo "<div class='card ".($isFraud ? "fraud" : "")."'>";

    echo "<h3>Cluster ".($i+1)."</h3>";
    echo "<p>Total Complaints: $count</p>";

    if($isFraud){
        echo "<p style='color:red;'>🚨 FRAUD ZONE DETECTED</p>";
    }else{
        echo "<p style='color:lightgreen;'>✔ Normal Zone</p>";
    }

    echo "</div>";
}
?>

</div>

</body>
</html>