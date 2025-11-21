<?php
require_once 'db_connect.php'; 

$project_data = [];
$members = [];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $project_id = $_GET['id'];

    $stmt1 = $conn->prepare("
        SELECT 
            p.*, 
            u.group_name 
        FROM projects p
        JOIN users u ON p.user_id = u.id
        WHERE p.id = ?
    ");
    
    if ($stmt1) {
        $stmt1->bind_param("i", $project_id);
        $stmt1->execute();
        $result1 = $stmt1->get_result();
        $project_data = $result1->fetch_assoc();
        $stmt1->close();
    }

    $stmt2 = $conn->prepare("
        SELECT member_name 
        FROM group_members 
        WHERE project_id = ?
        ORDER BY id ASC
    ");
    
    if ($stmt2) {
        $stmt2->bind_param("i", $project_id);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        while ($row = $result2->fetch_assoc()) {
            $members[] = $row['member_name'];
        }
        $stmt2->close();
    }
}

if (empty($project_data)) {

    $BASE_URL = "/vinix7_showcase_project/frontend/";
    header("Location: " . $BASE_URL . "preview.php?error=notfound"); 
    exit();
}
