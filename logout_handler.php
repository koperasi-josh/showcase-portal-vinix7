<?php
session_start();

$_SESSION = array();


session_destroy();

$BASE_URL = "/vinix7_showcase_project/frontend/";
header("Location: " . $BASE_URL . "login.php");
exit;
