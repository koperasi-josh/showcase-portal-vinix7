<?php 
include '../backend/src/check_session.php'; 

$upload_success = isset($_SESSION['upload_success']) ? $_SESSION['upload_success'] : null;
$upload_error = isset($_SESSION['upload_error']) ? $_SESSION['upload_error'] : null;
unset($_SESSION['upload_success']);
unset($_SESSION['upload_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Proyek Tugas Akhir</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="upload-body"> 
    <main class="content-wrapper-upload">
        <div class="form-container-upload-new">
            <h2>Upload Proyek Tugas Akhir</h2>
            
            <?php if ($upload_success): ?>
                <p class="success-message-form"><?= htmlspecialchars($upload_success) ?></p>
            <?php elseif ($upload_error): ?>
                <p class="error-message-form"><?= htmlspecialchars($upload_error) ?></p>
            <?php endif; ?>

            <form action="../backend/src/upload_handler.php" method="POST" enctype="multipart/form-data">
                
                <label for="judul_proyek">Judul Proyek</label>
                <input type="text" id="judul_proyek" name="judul_proyek" placeholder="Masukkan judul proyek" required>

                <label for="nama_kelompok">Nama Kelompok</label>
                <input type="text" id="nama_kelompok" name="nama_kelompok" 
                       value="<?= htmlspecialchars($_SESSION['group_name'] ?? 'Contoh Kelompok II') ?>" readonly>
                
                <label for="anggota_kelompok">Anggota Kelompok</label>
                <input type="text" id="anggota_kelompok" name="anggota_kelompok" 
                       placeholder="Pisahkan dengan koma" required>
                
                <label for="kategori_proyek">Kategori Proyek</label>
                <select id="kategori_proyek" name="kategori_proyek" required>
                    <option value="Web">Web</option>
                    <option value="Mobile">Mobile</option>
                    <option value="Data">Data Science</option>
                    <option value="Lainnya">Lainnya</option>
                </select>

                <label for="link_demo">Link URL Demo</label>
                <input type="url" id="link_demo" name="link_demo" placeholder="Tempelkan URL">
                
                <label for="file_laporan">Upload Laporan (PDF)</label>
                <input type="file" id="file_laporan" name="file_laporan" accept=".pdf" required>

                <label for="deskripsi_proyek_lengkap">Deskripsi Singkat</label>
                <textarea id="deskripsi_proyek_lengkap" name="deskripsi_proyek_lengkap" rows="4" required></textarea>
                
                <div class="form-actions-upload">
                    <a href="index.php" class="button-back-upload">Kembali</a>
                    <button type="submit" class="button-submit-upload">Submit</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>