<?php
include '../includes/db_connect.php';
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_catalogue'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    
    mkdir("../assets/uploads/");

    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
        $image = $_FILES['image']['name'];
        $tmp   = $_FILES['image']['tmp_name'];
        
        
        $upload_path = "../assets/uploads/" . $image;
        
        if(move_uploaded_file($tmp, $upload_path)){
            mysqli_query($conn,"INSERT INTO catalogue (title,image) VALUES ('$title','$image')");
            header("Location: manage_catalogue.php");
            exit();
        } else {
            echo "Failed to upload image.";
        }
    }
}

if(isset($_GET['delete_id'])){
    $id = $_GET['delete_id'];
    $sql_delete = "DELETE FROM catalogue WHERE id=$id";
    mysqli_query($conn, $sql_delete);
    header("Location: manage_catalogue.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Catalogue</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Manage Catalogue</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="manage_catalogue.php">Manage Catalogue</a>
        <a href="manage_admin.php">Manage Admin</a>
        <a href="logout.php">Logout</a>
    </nav>
    </header>

    <div class="container">
    <h2>Add New Catalogue Item</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Game Title:</label>
        <input type="text" name="title" required>

        <label>Image:</label>
        <input type="file" name="image" required>

        <input type="submit" name="add_catalogue" value="Add Item">
</body>
</html>

<h3>Current Catalogue</h3>
    <table border="1" width="100%">
        <tr><th>Title</th><th>Image</th><th>Action</th></tr>
<?php
    $sql = "SELECT * FROM catalogue";
    $result = mysqli_query($conn, $sql);
        while($row=mysqli_fetch_assoc($result)){
            echo "<tr>";
            echo "<td>".$row['title']."</td>";
            echo "<td><img src='../assets/uploads/".$row['image']."' width='100'></td>";
            echo "<td>
            <a href='editor_catalogue.php?id=".$row['id']."'>[Edit]</a>
            <a href='manage_catalogue.php?delete_id=".$row['id']."' onclick='return confirm(\"Delete?\")'>[Delete]</a>
            </td>";
            echo "</tr>";
}
?>
</table>
</div>
</body>
</html>