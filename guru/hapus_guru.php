<?php
require_once "../config/koneksi.php";
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$query = mysqli_query($conn,"DELETE FROM guru WHERE id_guru='$id'");

if($query){
    header("Location: data_guru.php?success=delete");
} else {
    header("Location: data_guru.php?error=delete");
}
exit;
?>