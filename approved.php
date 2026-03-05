<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");  // Redirect jika belum login
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <script type="text/javascript">
        // Fungsi untuk redirect setelah 3 detik
        setTimeout(function() {
            window.location.href = "dashboard.php";  // Arahkan ke dashboard
        }, 3000);  // 3000ms = 3 detik
    </script>
    <link rel="stylesheet" href="style-login.css" />

</head>
<body>
    <div class="container">
        <h2>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
        <p>Anda akan diarahkan ke dashboard dalam 3 detik...</p>
        
        <!-- Loading spinner -->
        <div class="spinner"></div>


        
    </div>

    <script type="text/javascript">
        // Fungsi untuk redirect setelah 3 detik
        setTimeout(function() {
            window.location.href = "dashboard.php";  // Arahkan ke dashboard
        }, 3000);  // 3000ms = 3 detik
    </script>
</body>


</html>
