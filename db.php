<?php
$conn = mysqli_connect("localhost", "root", "", "eseva", 3306);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

