<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

if(isset($_POST['simpan'])){
    $nama_aspek = mysqli_real_escape_string($conn, $_POST['nama_aspek']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $query = mysqli_query($conn,"INSERT INTO aspek_penilaian (nama_aspek, deskripsi) 
                                 VALUES ('$nama_aspek','$deskripsi')");

    if($query){
        echo "<script>
            alert('Data berhasil ditambahkan');
            window.location='data_aspek.php';
        </script>";
    } else {
        echo "<script>alert('Gagal menambahkan data');</script>";
    }
}
?>

<div class="form-container">
    <h2>Tambah Aspek Penilaian</h2>

    <form method="POST">
        <div class="form-group">
            <label>Nama Aspek</label>
            <input type="text" name="nama_aspek" placeholder="Contoh: Motorik" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi aspek penilaian"></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" name="simpan" class="btn-primary">Simpan</button>
            <a href="data_aspek.php" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include "../template/footer.php"; ?>