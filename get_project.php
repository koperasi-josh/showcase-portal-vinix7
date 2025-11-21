<?php
require_once 'db_connect.php'; 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$current_user_id = $_SESSION['user_id'] ?? 0; 

$query = "
    SELECT 
        p.id, 
        p.title, 
        p.short_description, 
        p.demo_url,  
        u.group_name,
        
        (SELECT COUNT(l.id) FROM likes l WHERE l.project_id = p.id) AS total_likes,
        
        (SELECT COUNT(l.id) FROM likes l WHERE l.project_id = p.id AND l.user_id = $current_user_id) AS is_liked_by_user
        
    FROM projects p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
";

$result = mysqli_query($conn, $query);

$projects = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $projects[] = $row;
    }
    mysqli_free_result($result);
} else {

    error_log("Error fetching projects: " . mysqli_error($conn));
}

