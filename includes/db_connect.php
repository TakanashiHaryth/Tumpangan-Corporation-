<?php
// includes/db_connect.php

$server_host = "localhost"; // nova.ix-dns.com // localhost
$db_username = "root"; // tumpanga1 // root
$db_password = ""; // 0HP2xX1zyAc // ""
$db_name = "db_tumpangan"; // db_tumpangan

// Create connection
$conn = mysqli_connect($server_host, $db_username, $db_password, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>