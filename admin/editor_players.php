<?php
include '../includes/db_connect.php';
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM players WHERE id=$id";
$result = mysqli_query($conn, $sql);
$player = mysqli_fetch_assoc($result);

if(isset($_POST['edit_btn'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $numic = $_POST['numic'];
    $gender = $_POST['gender'];
    $game = $_POST['game'];

    $sql_update = "UPDATE players 
            SET name='$name', age=$age, email='$email', numic=$numic, gender='$gender', game='$game' 
            WHERE id=$id";

    mysqli_query($conn, $sql_update);
    header("Location: manage_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Player</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Player</h2>

        <form method="POST">
            <label>Name:</label>
            <input type="text" name="name" value="<?php echo $player['name']; ?>">

            <label>Age:</label>
            <input type="number" name="age" value="<?php echo $player['age']; ?>">

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $player['email']; ?>">

            <label>No IC:</label>
            <input type="number" name="numic" value="<?php echo $player['numic']; ?>">

            <label>Gender:</label>
                <select name="gender">
                    <option value="Male" <?php if($player['gender']=="Male") echo "selected"; ?>>Male</option>
                    <option value="Female" <?php if($player['gender']=="Female") echo "selected"; ?>>Female</option>
            </select>

            <label>Game:</label>
                <select name="game">
                    <option value="Valorant" <?php if($player['game']=="Valorant") echo "selected"; ?>>Valorant</option>
                    <option value="Counter Strike" <?php if($player['game']=="Counter Strike") echo "selected"; ?>>Counter Strike</option>
                    <option value="Mobile Legends" <?php if($player['game']=="Mobile Legends") echo "selected"; ?>>Mobile Legends</option>
                    <option value="The Finals" <?php if($player['game']=="The Finals") echo "selected"; ?>>The Finals</option>
                </select>

            <input type="submit" name="edit_btn" value="Update">
        </form>
    </div>
</body>
</html>