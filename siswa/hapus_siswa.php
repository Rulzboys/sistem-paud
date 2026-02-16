<?php
require_once "../config/koneksi.php";
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$query = mysqli_query($conn,"DELETE FROM siswa WHERE id_siswa='$id'");

if($query){
    header("Location: data_siswa.php?success=delete");
} else {
    header("Location: data_siswa.php?error=delete");
}
exit;
?>