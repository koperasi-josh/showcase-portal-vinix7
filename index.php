<?php 
include '../backend/src/check_session.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - VINIX7 Showcase Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo-container">
            <img src="images/vinix7_logo.png" alt="VINIX7 Logo" class="logo"> 
            <div class="portal-title">
                Showcase Portal
                <span class="subtitle">Kumpulan Proyek Akhir Peserta</span>
            </div>
        </div>
        <nav class="nav-links">
            <a href="index.php" class="active">Beranda</a>
            <a href="preview.php">Preview</a>
            <a href="fitur.php">Fitur</a>
            <a href="tentang.php">Tentang</a>
            <a href="../backend/src/logout_handler.php" class="logout-button">Logout</a>
        </nav>
    </header>

    <main class="home-content-new"> <div class="hero-content-wrapper"> 
            
            <div class="text-and-button-new">
                <h1>Selamat Datang di VINIX7 Showcase Portal</h1>
                <p>Tempat di mana seluruh proyek akhir peserta Program Studi Independen Batch X ditampilkan dalam satu platform profesional. Melalui portal ini, pengunjung dapat melihat penjelasan proyek, demo, dokumentasi, serta inovasi yang dikembangkan oleh setiap kelompok.</p>
                <a href="upload_proyek.php" class="main-cta-button">Mulai Tunjukkan Karyamu</a>
            </div>
            
            <div class="hero-image-container">
                <img src="images/home.png" alt="Ilustrasi Statistik" class="hero-illustration">
            </div>
        </div>
    </main>

    <footer class="footer">
        © 2025 Showcase Portal — PT Vinix Seven Aurum
    </footer>
</body>
</html>