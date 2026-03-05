<?php
// Konfigurasi database
$servername = "srv170.niagahoster.com";  // Host database (biasanya 'localhost')
$username = "u1567048_wp389";         // Username MySQL Anda
$password = "Kuncinyasabar_123";             // Password MySQL Anda
$dbname = "u1567048_wp389"; // Nama database yang akan diuji

// Membuat koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {
    echo "Koneksi ke database berhasil!";
}

// Menutup koneksi
$conn->close();
?>
