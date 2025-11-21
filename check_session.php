<?php
session_start();

$BASE_URL = "/vinix7_showcase_project/frontend/";

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== TRUE) {
    
    header("Location: " . $BASE_URL . "login.php"); 
    exit();
}
