<?php
require_once "../config/koneksi.php";
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['simpan'])){
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $id_siswa = mysqli_real_escape_string($conn, $_POST['id_siswa']);
    $id_aspek = mysqli_real_escape_string($conn, $_POST['id_aspek']);
    $nilai = mysqli_real_escape_string($conn, $_POST['nilai']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    $tahun_ajaran = mysqli_real_escape_string($conn, $_POST['tahun_ajaran']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);

    $query = mysqli_query($conn,"
        INSERT INTO penilaian (id_siswa, id_aspek, tanggal, nilai_akhir, catatan, tahun_ajaran, semester) 
        VALUES ('$id_siswa','$id_aspek','$tanggal','$nilai','$catatan','$tahun_ajaran','$semester')
    ");

    if($query){
        echo "<script>
            alert('Penilaian berhasil disimpan');
            window.location='input_nilai.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menyimpan penilaian');
            window.location='input_nilai.php';
        </script>";
    }
}
?>