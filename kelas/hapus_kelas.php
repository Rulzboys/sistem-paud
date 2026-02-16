<?php
require_once "../config/koneksi.php";
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Cek apakah ada siswa di kelas ini
$cek = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM siswa WHERE id_kelas='$id'");
$data = mysqli_fetch_assoc($cek);

if($data['jumlah'] > 0){
    echo "<script>
        alert('Tidak dapat menghapus kelas karena masih ada siswa di kelas ini!');
        window.location='data_kelas.php';
    </script>";
    exit;
}

$query = mysqli_query($conn,"DELETE FROM kelas WHERE id_kelas='$id'");

if($query){
    header("Location: data_kelas.php?success=delete");
} else {
    header("Location: data_kelas.php?error=delete");
}
exit;
?>