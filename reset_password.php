<?php
include "db.php";

/* =========================
   STEP 1: VERIFY TOKEN
========================= */
if (isset($_GET['token'])) {

    $token = mysqli_real_escape_string($conn, $_GET['token']);

    // 🔍 DEBUG (optional)
    // echo $token;

    $query = "SELECT * FROM users 
              WHERE token='$token' 
              AND token_expiry IS NOT NULL 
              AND token_expiry > NOW()";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>

<style>
body{
    font-family: Arial;
    background: linear-gradient(120deg,#0f2027,#203a43,#2c5364);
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
    width:300px;
}

input{
    width:90%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:5px;
}

button{
    padding:10px 20px;
    background:#28a745;
    border:none;
    color:white;
    border-radius:5px;
    cursor:pointer;
}
</style>

</head>

<body>

<div class="box">
<h2>Set New Password</h2>

<form method="POST">
    <input type="hidden" name="token" value="<?php echo $token; ?>">
    <input type="password" name="new_password" placeholder="Enter new password" required minlength="6">
    <br>
    <button type="submit">Update Password</button>
</form>

</div>

</body>
</html>

<?php
    } else {
        echo "<h3 style='color:red;text-align:center;'>❌ Invalid or Expired Token</h3>";
        exit();
    }
}


/* =========================
   STEP 2: UPDATE PASSWORD
========================= */
if (isset($_POST['new_password']) && isset($_POST['token'])) {

    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // 🔍 CHECK AGAIN TOKEN EXISTS
    $check = mysqli_query($conn, "SELECT * FROM users WHERE token='$token'");

    if(mysqli_num_rows($check) == 1){

        $update = mysqli_query($conn, 
        "UPDATE users 
         SET password='$new_password', token=NULL, token_expiry=NULL 
         WHERE token='$token'");

        if ($update) {
            echo "<script>
            alert('✅ Password Updated Successfully');
            window.location.href='login.html';
            </script>";
        } else {
            echo "<script>
            alert('❌ Database Error');
            window.location.href='forgot_password.html';
            </script>";
        }

    } else {
        echo "<h3>❌ Invalid Token</h3>";
    }
}
?>