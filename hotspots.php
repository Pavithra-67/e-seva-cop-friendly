<?php
include "db.php";
include "kmeans.php";

/* =========================
   STEP 1: FETCH DATA
========================= */
$result = mysqli_query($conn, "
SELECT latitude, longitude 
FROM complaints 
WHERE latitude IS NOT NULL
");

$points = [];

while($row = mysqli_fetch_assoc($result)){
    $points[] = [
        'lat' => (float)$row['latitude'],
        'lng' => (float)$row['longitude']
    ];
}

/* =========================
   STEP 2: APPLY K-MEANS
========================= */
$k = 3; // number of clusters
$clusters = kmeans($points, $k);

/* =========================
   STEP 3: CALCULATE CENTROID + RISK SCORE
========================= */
function getCentroid($cluster){
    $lat = 0;
    $lng = 0;
    $count = count($cluster);

    foreach($cluster as $p){
        $lat += $p['lat'];
        $lng += $p['lng'];
    }

    return [
        'lat' => $count ? $lat / $count : 0,
        'lng' => $count ? $lng / $count : 0
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Crime Hotspots - eSeva</title>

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
}

/* HEADER */
.header{
background:#111;
padding:15px 40px;
display:flex;
justify-content:space-between;
box-shadow:0 3px 10px rgba(0,0,0,0.5);
}

/* CONTAINER */
.container{
width:90%;
max-width:1100px;
margin:40px auto;
text-align:center;
}

.title{
margin-bottom:30px;
}

/* GRID */
.grid{
display:flex;
flex-wrap:wrap;
justify-content:center;
gap:25px;
}

/* CARD */
.card{
background:rgba(255,255,255,0.1);
padding:25px;
width:280px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.5);
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
}

/* HOT */
.high{
border:2px solid red;
}
.medium{
border:2px solid orange;
}
.low{
border:2px solid green;
}

.count{
font-size:22px;
margin:10px 0;
color:#fcd34d;
}

.coord{
font-size:12px;
color:#ccc;
}

.back{
display:inline-block;
margin-top:30px;
padding:10px 20px;
background:#22c55e;
color:white;
text-decoration:none;
border-radius:6px;
}

.footer{
margin-top:60px;
padding:15px;
background:#111;
text-align:center;
color:#aaa;
}
</style>
</head>

<body>

<div class="header">
<h2>🚔 Cop Friendly e-Seva</h2>
<div>Smart Crime Analysis</div>
</div>

<div class="container">

<h1 class="title">🔥 Smart Crime Hotspots</h1>

<div class="grid">

<?php
foreach($clusters as $i => $cluster){

    $count = count($cluster);

    // 📊 Risk Score (Improved Logic)
    $riskScore = $count * 10;

    // 🎯 Determine level
    if($riskScore > 60){
        $level = "HIGH RISK 🚨";
        $class = "high";
        $color = "red";
    }
    elseif($riskScore > 30){
        $level = "MEDIUM RISK ⚠️";
        $class = "medium";
        $color = "orange";
    }
    else{
        $level = "LOW RISK ✅";
        $class = "low";
        $color = "lightgreen";
    }

    // 📍 Centroid
    $center = getCentroid($cluster);

    echo "<div class='card $class'>";
    echo "<h3>Cluster ".($i+1)."</h3>";
    echo "<div class='count'>$count Complaints</div>";
    echo "<p style='color:$color;font-weight:bold;'>$level</p>";

    echo "<div class='coord'>
            📍 Lat: ".round($center['lat'],5)."<br>
            📍 Lng: ".round($center['lng'],5)."
          </div>";

    echo "</div>";
}
?>

</div>

<a href="admin_dashboard.php" class="back">⬅ Back to Dashboard</a>

</div>

<div class="footer">
© 2026 Cop Friendly e-Seva | Smart Policing System
</div>

</body>
</html>