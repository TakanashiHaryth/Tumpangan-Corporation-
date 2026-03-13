<?php
include '../includes/db_connect.php';
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_admin.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM admins WHERE id=$id";
$result = mysqli_query($conn, $sql);
$admin = mysqli_fetch_assoc($result);

if(isset($_POST['edit_btn'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql_update = "UPDATE admins 
            SET username='$username', email='$email', password='$password' 
            WHERE id=$id";

    mysqli_query($conn, $sql_update);
    header("Location: manage_admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
    <h1>Edit Admin</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="manage_catalogue.php">Manage Catalogue</a>
        <a href="manage_admin.php">Manage Admin</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Edit Admin</h2>
        <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" value="<?php echo $admin['username']; ?>">

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $admin['email']; ?>">

        <label>Password:</label>
        <input type="password" name="password" value="<?php echo $admin['password']; ?>">

        <input type="submit" name="edit_btn" value="Update">
        </form>
    </div>
</body>
</html>