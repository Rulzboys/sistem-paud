<?php
session_start();
if(!isset($_SESSION['login'])){
    // Cek apakah di subfolder atau root
    $in_subfolder = (strpos($_SERVER['PHP_SELF'], '/siswa/') !== false || 
                     strpos($_SERVER['PHP_SELF'], '/guru/') !== false || 
                     strpos($_SERVER['PHP_SELF'], '/kelas/') !== false ||
                     strpos($_SERVER['PHP_SELF'], '/aspek/') !== false ||
                     strpos($_SERVER['PHP_SELF'], '/nilai/') !== false ||
                     strpos($_SERVER['PHP_SELF'], '/laporan/') !== false);
    
    $redirect = $in_subfolder ? "../index.php" : "index.php";
    header("Location: $redirect");
    exit;
}

// Include config untuk BASE_URL
if(file_exists(__DIR__ . '/../config/config.php')){
    require_once __DIR__ . '/../config/config.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAUD Al-Barokah Klari</title>
    <link rel="stylesheet" href="<?= CSS_URL ?>style.css">
</head>
<body>
<div class="main-container">