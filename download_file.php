<?php

require_once 'db_connect.php'; 
session_start();

$PROJECT_ROOT_FOLDER = 'vinix7_showcase_project'; 
$PROJECT_BASE_URL_PATH = '/' . $PROJECT_ROOT_FOLDER . '/frontend/';

if (!isset($_SESSION['user_id'])) {
    header("Location: " . $PROJECT_BASE_URL_PATH . "login.php");
    exit();
}

$project_id = $_GET['id'] ?? 0;

if ($project_id > 0) {

    $stmt = $conn->prepare("SELECT file_path, title FROM projects WHERE id = ?");
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $project = $result->fetch_assoc();
    $stmt->close();
    
    if ($project && !empty($project['file_path'])) {
        
        $server_root = $_SERVER['DOCUMENT_ROOT'];
        
        $file_path_db_clean = ltrim($project['file_path'], '/');

        $backend_uploads_relative = $PROJECT_ROOT_FOLDER . '/backend/' . $file_path_db_clean;
        $full_path = $server_root . '/' . $backend_uploads_relative;

        $full_path = $server_root . '/' . $backend_path;
        
        $full_path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $full_path);
        $full_path = preg_replace('/\\' . DIRECTORY_SEPARATOR . '{2,}/', DIRECTORY_SEPARATOR, $full_path);

        if (file_exists($full_path) && is_readable($full_path)) {
            
            $safe_filename = preg_replace('/[^a-zA-Z0-9\-\s\.]/', '', $project['title']) . "_" . $project_id . ".pdf";

            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream'); 
            header('Content-Disposition: attachment; filename="' . $safe_filename . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            
            ob_clean();
            flush();
            readfile($full_path);
            exit;
        }
    }
}

$_SESSION['download_error'] = "File proyek tidak ditemukan atau tidak dapat diakses.";
header("Location: " . $PROJECT_BASE_URL_PATH . "preview.php");
exit;
