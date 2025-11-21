<?php
require_once 'db_connect.php'; 
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

$project_id = isset($_POST['project_id']) ? (int)$_POST['project_id'] : 0;
$user_id = $_SESSION['user_id'];
$response = ['success' => false, 'message' => ''];

if ($project_id <= 0 || empty($_FILES['new_thumbnail'])) {
    $response['message'] = "ID proyek tidak valid atau file tidak diterima.";
    echo json_encode($response);
    exit();
}

$stmt_old = $conn->prepare("SELECT user_id, thumbnail_path FROM projects WHERE id = ?");
$stmt_old->bind_param("i", $project_id);
$stmt_old->execute();
$old_project = $stmt_old->get_result()->fetch_assoc();
$stmt_old->close();

if (!$old_project || $old_project['user_id'] != $user_id) {
    $response['message'] = "Akses ditolak atau proyek tidak ditemukan.";
    echo json_encode($response);
    exit();
}

$target_dir = "../uploads/"; 
$file = $_FILES['new_thumbnail'];

$file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
if (!in_array($file_extension, $allowed_exts) || $file['size'] > 5000000) { 
    $response['message'] = "File harus gambar (JPG/PNG/GIF) dan maksimal 5MB.";
    echo json_encode($response);
    exit();
}

$base_name = 'thumbnail_project_' . $project_id;
$new_file_name = $base_name . "_" . time() . "." . $file_extension;
$target_file = $target_dir . basename($new_file_name);
$path_to_db = '/uploads/' . basename($new_file_name); 

if (move_uploaded_file($file['tmp_name'], $target_file)) {
    
    $old_path_db = $old_project['thumbnail_path'];
    if ($old_path_db && $old_path_db != '/uploads/default.png') {
        $path_to_unlink = str_replace('/uploads/', $target_dir, $old_path_db);
        if (file_exists($path_to_unlink)) {
            @unlink($path_to_unlink); 
        }
    }

    $stmt_update = $conn->prepare("UPDATE projects SET thumbnail_path = ? WHERE id = ?");
    $stmt_update->bind_param("si", $path_to_db, $project_id);

    if ($stmt_update->execute()) {
        $response['success'] = true;
        $response['new_path'] = $path_to_db; 
        $response['message'] = "Thumbnail berhasil diperbarui.";
    } else {
        $response['message'] = "Gagal update database.";
        @unlink($target_file); 
    }
    $stmt_update->close();

} else {
    $response['message'] = "Gagal memindahkan file yang diunggah.";
}

echo json_encode($response);
