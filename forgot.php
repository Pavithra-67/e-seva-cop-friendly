<?php
include "db.php";
include "mail_config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // ✅ Get and sanitize email
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));

    // ✅ Check empty
    if(empty($email)){
        echo "<script>
        alert('Please enter your email');
        window.location.href='forgot_password.html';
        </script>";
        exit();
    }

    // ✅ Check if email exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) == 1){

        // ✅ Generate secure token
        $token = bin2hex(random_bytes(16));

        // ✅ Token expiry (1 hour)
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // ✅ Update token in DB
        mysqli_query($conn, 
        "UPDATE users SET token='$token', token_expiry='$expiry' WHERE email='$email'");

        // ✅ Reset link
        $link = "http://localhost:8080/eseva/reset_password.php?token=$token";
        // ✅ Email content
        $subject = "Password Reset - Cop Friendly e-Seva";

        $message = "
        <h3>Password Reset Request</h3>
        <p>Hello,</p>
        <p>Click the link below to reset your password:</p>
        <a href='$link'>$link</a>
        <p>This link will expire in 1 hour.</p>
        <br>
        <p>If you did not request this, please ignore this email.</p>
        <p>Cop Friendly e-Seva Team</p>
        ";

        // ✅ Send email
        if(sendMail($email, $subject, $message)){

            echo "<script>
            alert('✅ Reset link sent to your email');
            window.location.href='login.html';
            </script>";

        } else {

            echo "<script>
            alert('❌ Email sending failed');
            window.location.href='forgot_password.html';
            </script>";
        }

    } else {

        echo "<script>
        alert('❌ Email not registered');
        window.location.href='forgot_password.html';
        </script>";
    }

} else {

    echo "<script>
    alert('Invalid Request');
    window.location.href='login.html';
    </script>";
}
?>