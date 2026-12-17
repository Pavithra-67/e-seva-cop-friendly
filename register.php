<?php
include "db.php";

/* ✅ SHOW ERRORS (for debugging) */
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ✅ Prevent direct access */
if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location: register.html");
    exit();
}

$message = "";
$login_link = false;

/* =========================
   GET & VALIDATE INPUTS
========================= */
$name   = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';
$email  = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
$mobile = isset($_POST['mobile']) ? mysqli_real_escape_string($conn, $_POST['mobile']) : '';
$role   = isset($_POST['role']) ? mysqli_real_escape_string($conn, $_POST['role']) : '';
$password = $_POST['password'] ?? '';

/* ✅ Basic validation */
if(empty($name) || empty($email) || empty($mobile) || empty($password) || empty($role)){
    $message = "❌ All fields are required!";
}else{

    /* ✅ Hash password ONLY ONCE */
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    /* =========================
       CHECK EMAIL EXISTS
    ========================= */
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        $message = "❌ Email already registered!";

    } else {

        /* =========================
           INSERT USER
        ========================= */
        $sql = "INSERT INTO users (name, email, mobile, password, role)
                VALUES ('$name', '$email', '$mobile', '$hashed_password', '$role')";

        if(mysqli_query($conn, $sql)){

            $message = "✅ Registration Successful!";
            $login_link = true;

        } else {

            $message = "❌ Registration Failed: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register Status</title>

<style>
body{
font-family:Arial;
background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
color:white;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.box{
background:rgba(255,255,255,0.1);
padding:30px;
border-radius:10px;
text-align:center;
width:320px;
}

.success{color:#22c55e;}
.error{color:#ef4444;}

a{
color:#00c6ff;
text-decoration:none;
}

a:hover{
text-decoration:underline;
}
</style>

</head>

<body>

<div class="box">

<h2>Register Status</h2>

<?php
if($message != ""){

    if($login_link){
        echo "<p class='success'>$message</p>";
        echo "<br>";
        echo "<a href='login.html'>👉 Go to Login</a>";
    }else{
        echo "<p class='error'>$message</p>";
        echo "<br>";
        echo "<a href='register.html'>🔄 Try Again</a>";
    }

}else{
    echo "<p class='error'>Invalid Request</p>";
}
?>

</div>

</body>
</html>