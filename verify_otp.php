<?php
session_start();
include "db.php";

if(!isset($_SESSION['temp_user'])){
    header("Location: login.html");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $entered_otp = $_POST['otp'];
    $email = $_SESSION['temp_user']['email'];

    // ✅ Get OTP from DB
    $stmt = $conn->prepare("SELECT otp, otp_expiry FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // ✅ Check OTP
    if($entered_otp == $user['otp']){

        // ✅ Check expiry
        if(strtotime($user['otp_expiry']) >= time()){

            // ✅ Final login
            $_SESSION['user_id'] = $_SESSION['temp_user']['user_id'];
            $_SESSION['name']    = $_SESSION['temp_user']['name'];
            $_SESSION['role']    = $_SESSION['temp_user']['role'];

            unset($_SESSION['temp_user']);

            header("Location: dashboard.php");
            exit();

        } else {
            echo "<script>alert('OTP Expired'); window.location.href='login.html';</script>";
        }

    } else {
        echo "<script>alert('Invalid OTP');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>

<style>
body{
    font-family:Arial;
    background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
    color:white;
    text-align:center;
}

form{
    margin-top:100px;
}

input{
    padding:10px;
    width:250px;
    border-radius:5px;
    border:none;
}

button{
    padding:10px 20px;
    background:#22c55e;
    border:none;
    color:white;
    border-radius:5px;
    cursor:pointer;
}
</style>

</head>
<body>

<h2>🔐 Enter OTP</h2>

<form method="POST">
    <input type="text" name="otp" placeholder="Enter OTP" required><br><br>
    <button type="submit">Verify</button>
</form>

</body>
</html>