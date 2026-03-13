<?php
include '../includes/db_connect.php';
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$sql_update = "SELECT * FROM catalogue WHERE id=$id";
$item = mysqli_fetch_assoc(mysqli_query($conn, $sql_update));

if(isset($_POST['edit_btn'])){
    $title = $_POST['title'];

    if(!empty($_FILES['image']['name'])){
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/".$image);
        $sql = "UPDATE catalogue SET title='$title', image='$image' WHERE id=$id";
    } else {
        $sql = "UPDATE catalogue SET title='$title' WHERE id=$id";
    }

    mysqli_query($conn, $sql);
    
    header("Location: manage_catalogue.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catalogue</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Catalogue Item</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Game Title:</label>
            <input type="text" name="title" value="<?php echo $item['title']; ?>" required>

            <label>Current Image:</label><br>
            <img src="../assets/uploads/<?php echo $item['image']; ?>" width="150"><br>

            <label>Change Image:</label>
            <input type="file" name="image">

            <input type="submit" name="edit_btn" value="Update Item">
        </form>
    </div>
</body>
</html>