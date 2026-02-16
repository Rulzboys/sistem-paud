<?php
require_once "../config/koneksi.php";
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$query = mysqli_query($conn,"DELETE FROM aspek_penilaian WHERE id_aspek='$id'");

if($query){
    header("Location: data_aspek.php?success=delete");
} else {
    header("Location: data_aspek.php?error=delete");
}
exit;
?>