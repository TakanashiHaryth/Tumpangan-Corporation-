<?php
include '../includes/db_connect.php';
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sql_delete = "DELETE FROM players WHERE id=$id";
    mysqli_query($conn, $sql_delete);
    header("Location: manage_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
    <h1>Manage Users</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="manage_catalogue.php">Manage Catalogue</a>
        <a href="manage_admin.php">Manage Admin</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
<h2>Registered Players</h2>
<table border="1" cellpadding="10" cellspacing="0" width="100%">
<thead>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Game</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php
    $sql = "SELECT * FROM players";
    $result = mysqli_query($conn, $sql);
        while($row=mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['game']."</td>";
        echo "<td>
        <a href='editor_players.php?id=".$row['id']."'>[Edit]</a>
        <a href='manage_users.php?delete_id=".$row['id']."' onclick='return confirm(\"Delete?\")'>[Delete]</a>
        </td>";
        echo "</tr>";
}
?>
</tbody>
</table>
</div>
</body>
</html>