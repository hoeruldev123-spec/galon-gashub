<?php
$host = 'localhost:3306';
$username = 'u1567048_hoerul';
$password = 'kuncinyasabar';
$dbname = 'u1567048_galongashub';

// Create connection
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
