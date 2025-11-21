<?php
require_once 'db_connect.php'; 
session_start();

$BASE_URL = "/vinix7_showcase_project/frontend/";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password_input = $_POST['password'];

    // Query untuk mengambil data user
    $stmt = $conn->prepare("SELECT id, username, group_name, password FROM users WHERE username = ?");
    
    if ($stmt === false) {
        $_SESSION['error_message'] = "Terjadi kesalahan internal saat menyiapkan query.";
        header("Location: " . $BASE_URL . "login.php");
        exit();
    }
    
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $password_db = $user['password']; 
        
        if ($password_input === $password_db) {
            
            // VERIFIKASI BERHASIL: Set Session
            $_SESSION['logged_in'] = TRUE;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['group_name'] = $user['group_name'];
            
            // Redirect ke Halaman Beranda (JALUR ABSOLUT)
            header("Location: " . $BASE_URL . "index.php"); 
            exit();

        } else {
            // Password SALAH
            $_SESSION['error_message'] = "Username atau Password salah.";
            header("Location: " . $BASE_URL . "login.php");
            exit();
        }
    } else {
        // Username TIDAK DITEMUKAN
        $_SESSION['error_message'] = "Username atau Password salah.";
        header("Location: " . $BASE_URL . "login.php");
        exit();
    }
    
    $stmt->close();
}

mysqli_close($conn);
