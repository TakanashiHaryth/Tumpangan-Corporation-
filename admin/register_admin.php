<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <h2 style="text-align: center;">Register New Admin</h2>
    <form method="POST" action="">
        <label>Username:</label>
        <input type="text" name="username" required>
        <br>
        <br>
        
        <label>Email:</label>
        <input type="email" name="email" required>
        <br>
        <br>
        
        <label>Password:</label>
        <input type="password" name="password" required>
        <br>
        <br>
        
        <input type="submit" name="register_btn" value="Register">
    </form>
</div>
    
</body>
</html>

<?php
include '../includes/db_connect.php';
session_start();


if(isset($_POST['register_btn'])){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO admins (username, email, password) 
    VALUES ('$username', '$email', '$password')";
    
    if(mysqli_query($conn, $sql)){
        echo "<p style='color: green; text-align: center;'>Admin registered successfully!</p>";
    } else {
        echo "<p style='color: red; text-align: center;'>Error: " . mysqli_error($conn) . "</p>";
    }
}