<?php

require_once 'db_connect.php';
session_start();

header('Content-Type: application/json'); 

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

$user_id = $_SESSION['user_id'];
$project_id = isset($_POST['project_id']) ? (int)$_POST['project_id'] : 0;

if ($project_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid project ID']);
    exit();
}

$stmt_check = $conn->prepare("SELECT id FROM likes WHERE project_id = ? AND user_id = ?");
$stmt_check->bind_param("ii", $project_id, $user_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
$stmt_check->close();

$is_liked = $result_check->num_rows > 0;

if ($is_liked) {
    // HAPUS LIKE
    $stmt_action = $conn->prepare("DELETE FROM likes WHERE project_id = ? AND user_id = ?");
    $stmt_action->bind_param("ii", $project_id, $user_id);
    $action_success = $stmt_action->execute();
    $action_type = 'unliked';
} else {
    // TAMBAH LIKE
    $stmt_action = $conn->prepare("INSERT INTO likes (project_id, user_id) VALUES (?, ?)");
    $stmt_action->bind_param("ii", $project_id, $user_id);
    $action_success = $stmt_action->execute();
    $action_type = 'liked';
}

// Ambil total like terbaru
$stmt_count = $conn->prepare("SELECT COUNT(id) AS total_likes FROM likes WHERE project_id = ?");
$stmt_count->bind_param("i", $project_id);
$stmt_count->execute();
$total_likes = $stmt_count->get_result()->fetch_assoc()['total_likes'];
$stmt_count->close();

if ($action_success) {
    echo json_encode([
        'success' => true, 
        'action' => $action_type,
        'total_likes' => $total_likes
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Database error',
        'error_info' => $conn->error
    ]);
}

mysqli_close($conn);
