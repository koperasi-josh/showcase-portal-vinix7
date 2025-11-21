<?php 
include '../backend/src/check_session.php'; 
include __DIR__ . '/../backend/src/get_detail.php'; 
if (empty($project_data)):
?>
    <p style="text-align: center; margin-top: 50px;">Proyek tidak ditemukan atau ID tidak valid.</p>
    <?php exit(); ?>
<?php endif; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Proyek: <?= htmlspecialchars($project_data['title'] ?? 'Proyek Tidak Ditemukan') ?></title>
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
            <a href="preview.php" class="active">Preview</a>
            <a href="fitur.php">Fitur</a>
            <a href="tentang.php">Tentang</a>
            <a href="../backend/src/logout_handler.php" class="logout-button">Logout</a>
        </nav>
    </header>

    <main class="detail-content-wrapper">
        <div class="detail-card-main">
            <h2>Detail Proyek</h2>
            
            <div class="detail-grid">
                
                <div class="detail-left">
                    <div class="detail-box image-box">
    <form id="thumbnailUploadForm" action="../backend/src/update_thumbnail.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="project_id" value="<?= htmlspecialchars($project_data['id'] ?? 0) ?>">

        <input type="file" id="thumbnail_input" name="new_thumbnail" accept="image/*" style="display: none;">

        <label for="thumbnail_input" class="project-image-placeholder upload-label" style="background-image: url('<?= htmlspecialchars($display_thumbnail) ?>');">
            Klik untuk Menambah dan Menggantikan Foto
        </label>
    </form>
    <div id="uploadStatus" style="text-align: center; margin-top: 10px;"></div>
</div>
                    <div class="detail-box">
                        <h3>Nomor Kelompok</h3>
                        <p class="data-text">Kelompok <?= htmlspecialchars($project_data['group_name'] ?? '-') ?></p>
                    </div>

                    <div class="detail-box">
                        <h3>Anggota Kelompok</h3>
                        <ul class="member-list">
                            <?php if (!empty($members)): ?>
                                <?php foreach ($members as $index => $member): ?>
                                    <li><?= $index + 1 ?>. <?= htmlspecialchars($member) ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>- Data anggota tidak tersedia -</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <div class="detail-right">
                    <div class="detail-box">
                        <h3>Judul Proyek</h3>
                        <p class="data-text-large"><?= htmlspecialchars($project_data['title'] ?? '-') ?></p>
                    </div>

                    <div class="detail-box">
                        <h3>Deskripsi Proyek</h3>
                        <p class="data-text-desc"><?= nl2br(htmlspecialchars($project_data['full_description'] ?? 'Deskripsi belum tersedia.')) ?></p>
                    </div>
                    
                    <div class="file-demo-container">
                        <div class="detail-box file-box">
                            <h3>File Proyek</h3>
                            <?php if (!empty($project_data['file_path'])): ?>
                                <a href="../backend/src/download_file.php?id=<?= $project_data['id'] ?>" class="download-button">Download file</a>
                            <?php else: ?>
                                <p class="data-text">- Tidak ada file -</p>
                            <?php endif; ?>
                        </div>

                        <div class="detail-box file-box">
                            <h3>URL Demo Proyek</h3>
                            <?php if (!empty($project_data['demo_url'])): ?>
                                <a href="<?= htmlspecialchars($project_data['demo_url']) ?>" target="_blank" class="data-text-link"><?= htmlspecialchars($project_data['demo_url']) ?></a>
                            <?php else: ?>
                                <p class="data-text">- Tidak ada URL demo -</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    </div>
            </div>
            
            <div class="form-actions-detail">
                <a href="preview.php" class="back-button-detail">Kembali</a>
            </div>

        </div>
    </main>

    <footer class="footer">
        © 2025 Showcase Portal — PT Vinix Seven Aurum
    </footer>
    <script src="js/detail_project.js"></script>
</body>
</html>