<?php
require_once 'db_connect.php';
session_start();

$BASE_URL = "/vinix7_showcase_project/frontend/";

if (!isset($_SESSION['user_id'])) {
    header("Location: " . $BASE_URL . "login.php");
    exit();
}

function handleFileUpload($file, $allowed_exts, $max_size, $base_name, $target_dir, &$errors, $field_name) {
    if (!isset($file) || $file['error'] != 0) {
        $errors[] = "Gagal mengunggah file " . $field_name . ". Error code: " . $file['error'];
        return NULL;
    }

    $file_name = $file['name'];
    $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    // Cek ekstensi dan ukuran
    if (!in_array($file_extension, $allowed_exts)) {
        $errors[] = $field_name . " harus berekstensi: " . implode(', ', $allowed_exts);
        return NULL;
    }
    if ($file['size'] > $max_size) { 
        $errors[] = $field_name . " melebihi batas " . ($max_size / 1000000) . "MB.";
        return NULL;
    }

    $new_file_name = $base_name . "_" . time() . "_" . uniqid() . "." . $file_extension;
    $target_file = $target_dir . basename($new_file_name);

    if (!is_writable($target_dir)) {
        $errors[] = "Gagal: Folder uploads tidak memiliki izin tulis (writable).";
        return NULL;
    }

    $path_to_db = '/uploads/' . basename($new_file_name);
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $path_to_db; 
    } else {

        $errors[] = "Gagal memindahkan file " . $field_name . " ke server. (Cek izin folder)";
        return NULL;
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $user_id = $_SESSION['user_id'];
    $title = mysqli_real_escape_string($conn, $_POST['judul_proyek']);
    $group_name = mysqli_real_escape_string($conn, $_POST['nama_kelompok']); 
    $members_input = $_POST['anggota_kelompok']; 
    $category = mysqli_real_escape_string($conn, $_POST['kategori_proyek']);
    $demo_url = mysqli_real_escape_string($conn, $_POST['link_demo']);
    $full_description = mysqli_real_escape_string($conn, $_POST['deskripsi_proyek_lengkap']);
    
    $short_description = substr($full_description, 0, 150) . (strlen($full_description) > 150 ? '...' : '');

    $target_dir = "../uploads/"; 
    $pdf_path_db = NULL;
    $thumbnail_path_db = NULL;
    $errors = [];
    
    // Upload Laporan PDF
    $pdf_path_db = handleFileUpload(
        $_FILES['file_laporan'], 
        ['pdf'], 
        10000000, 
        'laporan_' . $group_name, 
        $target_dir, 
        $errors, 
        "Laporan PDF"
    );

    // Jika ada error pada upload, batalkan dan redirect
    if (!empty($errors)) {
        $_SESSION['upload_error'] = implode("<br>", $errors);
        if ($pdf_path_db && file_exists($target_dir . basename($pdf_path_db))) unlink($target_dir . basename($pdf_path_db)); 
        if ($thumbnail_path_db && file_exists($target_dir . basename($thumbnail_path_db))) unlink($target_dir . basename($thumbnail_path_db)); 
        header("Location: " . $BASE_URL . "upload_proyek.php");
        exit();
    }

    mysqli_begin_transaction($conn);
    $success = true;

    // INSERT ke Tabel projects
    $stmt1 = $conn->prepare("INSERT INTO projects (user_id, title, category, demo_url, file_path, thumbnail_path, short_description, full_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt1->bind_param("isssssss", $user_id, $title, $category, $demo_url, $pdf_path_db, $thumbnail_path_db, $short_description, $full_description);

    if (!$stmt1->execute()) {
        $success = false;
        error_log("Insert Project Error: " . $stmt1->error);
    } else {
        $project_id = $conn->insert_id;
    }
    $stmt1->close();

    // INSERT ke Tabel group_members
    if ($success) {
        $members_array = array_map('trim', explode(',', $members_input));
        
        foreach ($members_array as $member_name) {
            if (!empty($member_name)) {
                $stmt2 = $conn->prepare("INSERT INTO group_members (project_id, member_name) VALUES (?, ?)");
                $stmt2->bind_param("is", $project_id, $member_name);
                
                if (!$stmt2->execute()) {
                    $success = false;
                    error_log("Insert Member Error: " . $stmt2->error);
                    break; 
                }
                $stmt2->close();
            }
        }
    }
    
    if ($success) {
        mysqli_commit($conn);
        $_SESSION['upload_success'] = "Proyek berhasil diunggah!";
        header("Location: " . $BASE_URL . "preview.php"); 
    } else {
        mysqli_rollback($conn); 
        $_SESSION['upload_error'] = "Gagal menyimpan data proyek ke database. Silakan coba lagi.";
        if ($pdf_path_db && file_exists($target_dir . basename($pdf_path_db))) unlink($target_dir . basename($pdf_path_db)); 
        if ($thumbnail_path_db && file_exists($target_dir . basename($thumbnail_path_db))) unlink($target_dir . basename($thumbnail_path_db)); 
        header("Location: " . $BASE_URL . "upload_proyek.php");
    }

    mysqli_close($conn);
} 

