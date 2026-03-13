<?php
include '../includes/db_connect.php';
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Get total players
$total_sql = "SELECT COUNT(*) as total FROM players";
$total = mysqli_fetch_assoc(mysqli_query($conn, $total_sql))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_users.php">Manage Users</a>
            <a href="manage_catalogue.php">Manage Catalogue</a>
            <a href="manage_admin.php">Manage Admin</a>
            <a href="logout.php" style="color: red;">Logout</a>
        </nav>
    </header>

    <div class="container">
        <h2>Statistics</h2>
        <div style="display: flex; gap: 20px;">
            <div style="background: #53079b; padding: 20px; flex: 1; text-align: center;">
                <h3>Total Users</h3>
                <h1><?php echo $total; ?></h1>
            </div>
        </div>
    </div>
</body>
</html>
