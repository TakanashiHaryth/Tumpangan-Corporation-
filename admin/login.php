<?php
session_start();
include '../includes/db_connect.php';

if(isset($_POST['login_btn'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username='$username'";
    $result = mysqli_query($conn,$sql);
    $user = mysqli_fetch_assoc($result);

        if($user && password_verify($password, $user['password'])){
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
           $error = "Invalid password";
        }
    } else {
        $error = "Admin not found";
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top: 100px;">
        <h2 style="text-align: center;">Admin Login</h2>
        <form method="POST" action="">
            <label>Username:</label>
            <input type="text" name="username" required>
            
            <label>Password:</label>
            <input type="password" name="password" required>
            
            <input type="submit" name="login_btn" value="Login">
        </form>
        <p style="text-align:center;"><a href="../index.php">Back to Home</a></p>
    </div>
</body>
</html>