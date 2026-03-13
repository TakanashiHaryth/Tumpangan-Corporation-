<?php

    include 'includes/db_connect.php';

    if(isset($_POST['register_btn'])) {

        $name = $_POST['name'];
        $age = $_POST['age'];
        $email = $_POST['email'];
        $gender = $_POST['gender'];
        $game = $_POST['game'];
        $numic = $_POST['numic'];

        $sql = "INSERT INTO players (name, age, email, numic, gender, game) 
                VALUES ('$name', $age, '$email', '$numic', '$gender', '$game')";

                if(mysqli_query($conn, $sql)) {
                    $success_message = "Registration successful!";
                } else {
                    $error_message = "Error: " . mysqli_error($conn);
                }
    }

?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="form-container">
        <h2 class="form-title">
            <i class="fas fa-user-plus"></i> Player Registration
        </h2>
        <?php 
            if(isset($success_message)){
            ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
    </div>
<?php 
}
?>  

            <?php 
            if(isset($error_message)){
            ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
    </div>
<?php 
}
?>
        
        <form action="" method="POST">
            <label for="name"><i class="fas fa-user"></i> Full Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your full name" required>

            <label for="age"><i class="fas fa-birthday-cake"></i> Age</label>
            <input type="number" id="age" name="age" placeholder="Enter your age" min="12" max="99" required>

            <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="numic"><i class="fas fa-id-card"></i> IC Number</label>
            <input type="number" id="numic" name="numic" placeholder="Enter your IC number" required>

            <label for="gender"><i class="fas fa-venus-mars"></i> Gender</label>
            <select id="gender" name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label for="game"><i class="fas fa-gamepad"></i> Game Selection</label>
            <select id="game" name="game" required>
                <option value="">Select Game</option>
                <option value="Valorant">Valorant</option>
                <option value="Counter Strike 2">Counter Strike 2</option>
                <option value="Mobile Legends">Mobile Legends</option>
                <option value="The Finals">The Finals</option>
            </select>

            <button type="submit" name="register_btn">
                <i class="fas fa-paper-plane"></i> Register Now
            </button>
        </form>
        
        <p style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
            Already registered? <a href="list.php" style="color: #00d4ff;">View Player List</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
