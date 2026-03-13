<?php 
include 'includes/header.php';
include 'includes/db_connect.php';
?>

<div class="container">
    <h2><i class="fas fa-images"></i> Gallery</h2>
    <div class="gallery-grid">
<?php
$sql = "SELECT * FROM catalogue";
$res = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($res)){
    echo "<div class='gallery-card'>";
    echo "<div class='img-box'>";
    echo "<img src='assets/uploads/".$row['image']."' alt='".$row['title']."'>";
    echo "</div>";
    echo "<p>".$row['title']."</p>";
    echo "</div>";
}
?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
