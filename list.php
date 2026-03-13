<?php include 'includes/header.php'; 
include 'includes/db_connect.php'; 
?>

<div class="container">
    <h2><i class="fas fa-users"></i> Registered Players</h2>

    <table>
        <thead>
            <tr>
                <th><i class="fas fa-hashtag"></i> ID</th>
                <th><i class="fas fa-user"></i> Name</th>
                <th><i class="fas fa-envelope"></i> Email</th>
                <th><i class="fas fa-gamepad"></i> Game</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM players";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['game'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    
    <div style="text-align: center; margin-top: 30px;">
        <a href="register.php" class="btn" style="display: inline-block; width: auto; padding: 15px 40px;">
            <i class="fas fa-user-plus"></i> Register New Player
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
