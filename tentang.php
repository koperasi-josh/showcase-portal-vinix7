<?php 
include '../backend/src/check_session.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - VINIX7 Showcase Portal</title>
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
            <a href="fitur.php">Fitur</a>
            <a href="tentang.php" class="active">Tentang</a>
            <a href="../backend/src/logout_handler.php" class="logout-button">Logout</a>
        </nav>
    </header>

    <main class="about-content">
        <h2>Tentang</h2>
        
        <div class="about-card-layout">
            
            <div class="about-illustration-box">
                <img src="images/tentang.png" alt="Tentang Kami" class="about-image">
            </div>

            <div class="about-info-box">
                
                <div class="info-section">
                    <h3>Tujuan Website ?</h3>
                    <p>Showcase Portal ini menyediakan platform yang memudahkan pengguna mengunggah, menampilkan, dan mempublikasikan proyek akhir mereka secara profesional, sehingga dapat dijadikan portofolio digital yang dapat diakses oleh mentor, perusahaan, maupun publik.</p>
                </div>

                <div class="info-section">
                    <h3>Manfaat dari Showcase Portal Website</h3>
                    <p>Website Showcase Portal Vinix7 bermanfaat sebagai wadah untuk menampilkan dan mendokumentasikan proyek akhir secara profesional. Platform ini membantu pengguna membangun portofolio online, sekaligus memudahkan mentor atau perusahaan dalam menilai kemampuan dan perkembangan skill pengguna.</p>
                </div>

            </div>

        </div>
    </main>

    <footer class="footer">
        © 2025 Showcase Portal — PT Vinix Seven Aurum
    </footer>
</body>
</html>