<!-- includes/header.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tumpangan Corporation | Professional Esports</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<header>
    <div class="header-container">
        <div class="logo">
            <i class="fas fa-gamepad"></i> Tumpangan Corp
        </div>
        <nav>
            <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Home
            </a>
            <a href="about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> About Us
            </a>
            <a href="gallery.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : ''; ?>">
                <i class="fas fa-images"></i> Gallery
            </a>
            <a href="register.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'register.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-plus"></i> Register
            </a>
            <a href="list.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'list.php' ? 'active' : ''; ?>">
                <i class="fas fa-list"></i> List
            </a>
            <a href="stream.php" class="live-link <?php echo basename($_SERVER['PHP_SELF']) == 'stream.php' ? 'active' : ''; ?>">
                <i class="fas fa-broadcast-tower"></i> Live Stream
            </a>
            <a href="admin/login.php" class="admin-link">
                <i class="fas fa-crown"></i> Admin
            </a>
        </nav>
    </div>
</header>
