<?php 
include '../backend/src/check_session.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitur Utama - VINIX7 Showcase Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo-container">
            <img src="images/vinix7_logo.png" alt="VINIX7 Logo" class="logo"> 
            <div class="portal-title">Showcase Portal<span class="subtitle">Kumpulan Proyek Akhir Peserta</span></div>
        </div>
        <nav class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="preview.php">Preview</a>
            <a href="fitur.php" class="active">Fitur</a>
            <a href="tentang.php">Tentang</a>
            <a href="../backend/src/logout_handler.php" class="logout-button">Logout</a>
        </nav>
    </header>

    <main class="fitur-content">
        <h2>Fitur Utama</h2>
        
        <div class="fitur-card-container">
            
            <div class="fitur-card">
                <div class="fitur-icon-placeholder upload-icon">
                    <img src="images/upload.jpg" alt="Upload Proyek" class="fitur-image">
                </div>
                <h3>Upload Proyek Akhir</h3>
                <p>Upload proyek akhir dengan aman dan terstruktur.</p>
            </div>

            <div class="fitur-card">
                 <div class="fitur-icon-placeholder display-icon">
                    <img src="images/proyek.jpg" alt="Tampilkan Proyek" class="fitur-image">
                </div>
                <h3>Menampilkan Proyek Akhir</h3>
                <p>Lihat seluruh proyek akhir Anda dalam tampilan galeri yang rapi.</p>
            </div>

            <div class="fitur-card">
                 <div class="fitur-icon-placeholder feedback-icon">
                    <img src="images/feedback.jpg" alt="Feedback Mentor" class="fitur-image">
                </div>
                <h3>Feedback Mentor</h3>
                <p>Dapatkan komentar langsung dari mentor Anda untuk setiap proyek.</p>
            </div>
        </div>
    </main>

    <footer class="footer">
        © 2025 Showcase Portal — PT Vinix Seven Aurum
    </footer>
</body>
</html>