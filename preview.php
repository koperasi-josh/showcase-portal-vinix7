<?php 
include '../backend/src/check_session.php'; 

include __DIR__ . '/../backend/src/get_project.php'; 

if (!isset($projects) || !is_array($projects)) {
    $projects = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Proyek Akhir</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="preview-body"> 
    <header class="navbar-preview">
        <div class="logo-container">
            <img src="images/vinix7_logo.png" alt="VINIX7 Logo" class="logo"> 
            <div class="portal-title">Showcase Portal<span class="subtitle">Kumpulan Proyek Akhir Peserta</span></div>
        </div>
        <a href="index.php" class="back-to-home-button">Kembali ke Beranda</a>
    </header>

    <main class="preview-content-new">
        <div class="search-bar-new-container">
            <input type="text" placeholder="Cari Proyek, kategori, atau Program..." class="search-input-new">
            <button class="search-button-new">Cari</button>
            <a href="upload_proyek.php" class="upload-button-new">Upload Project</a>
        </div>
        
        <h2 class="preview-title">Preview Proyek Akhir</h2>

        <div class="project-card-carousel">
            <button class="nav-arrow left-arrow" disabled>❮</button>
            
            <div class="project-card-container">
            <?php if (empty($projects)): ?>
                <p class="no-project-message">Belum ada proyek yang diunggah.</p>
            <?php else: ?>
                <?php 
                $PROJECT_ROOT_URL = '/vinix7_showcase_project/';
                $DEFAULT_THUMB = 'images/placeholder_thumb.png';

                foreach ($projects as $project): 
                    $raw_thumbnail = $project['thumbnail_path'] ?? $DEFAULT_THUMB;
                    if (strpos($raw_thumbnail, '/uploads/') === 0) {
                        $display_thumbnail = $PROJECT_ROOT_URL . 'backend' . $raw_thumbnail;
                    } else {
                        $display_thumbnail = $DEFAULT_THUMB;
                    }
                ?>
                    <div class="project-card-new" data-project-id="<?= $project['id'] ?>">
                        
                        <div class="card-thumbnail-new" 
                             style="background-image: url('<?= htmlspecialchars($display_thumbnail) ?>');">
                            <?php if ($raw_thumbnail == $DEFAULT_THUMB): ?>
                                <span class="thumbnail-icon">Thumbnail</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body-new">
                            
                            <p class="card-group-new">Kelompok: <?= htmlspecialchars($project['group_name']) ?></p>
                            <h3 class="card-title-new"><?= htmlspecialchars($project['title']) ?></h3>
                            
                            <div class="card-actions-new">
    
                            <span 
                                class="like-icon <?= $project['is_liked_by_user'] > 0 ? 'liked' : '' ?>" 
                                data-liked="<?= $project['is_liked_by_user'] > 0 ? 'true' : 'false' ?>"
                                data-project-id="<?= $project['id'] ?>">
                                ❤
                            </span> 
                            
                            <span class="like-count" data-project-id="<?= $project['id'] ?>">
                                <?= $project['total_likes'] ?> Suka
                            </span>
    
                            <a href="detail_proyek.php?id=<?= $project['id'] ?>" class="detail-button-new">Detail</a>
                            <a href="<?php echo htmlspecialchars($project['demo_url']); ?>" 
                                target="_blank" 
                                class="demo-button-new">Demo</a>
                        </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            </div>
            
            <button class="nav-arrow right-arrow">❯</button>
        </div>
        
        <div class="carousel-indicators">
            <span class="dot active"></span>
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>

    </main>

    <footer class="footer-preview">
        © 2025 Showcase Portal — PT Vinix Seven Aurum
    </footer>
</body>
<script src="js/like_script.js"></script>
</html>