
<?php
session_start();
include("db.php");

if (isset($_POST['username']) && isset($_POST['password'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Secure database query
    $stmt = $conn->prepare(
        "SELECT * FROM admin WHERE username = ? LIMIT 1"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {

        $admin = $result->fetch_assoc();

        // Verify hashed password
        if (password_verify($password, $admin['password'])) {

            $_SESSION['admin'] = $username;

            header("Location: admin_dashboard.php");
            exit();

        } else {
            echo "<script>
            alert('Invalid Admin Username or Password');
            window.location.href='admin_login.php';
            </script>";
        }

    } else {
        echo "<script>
        alert('Invalid Admin Username or Password');
        window.location.href='admin_login.php';
        </script>";
    }

    $stmt->close();
    $conn->close();

} else {
    header("Location: admin_login.php");
    exit();
}
?>
