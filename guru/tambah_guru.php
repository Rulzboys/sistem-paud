<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

if(isset($_POST['simpan'])){
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jk = mysqli_real_escape_string($conn, $_POST['jk']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $query = mysqli_query($conn,"INSERT INTO guru (nip, nama_guru, jenis_kelamin, no_telp, alamat) 
                                 VALUES ('$nip','$nama','$jk','$no_telp','$alamat')");

    if($query){
        echo "<script>
            alert('Data berhasil ditambahkan');
            window.location='data_guru.php';
        </script>";
    } else {
        echo "<script>alert('Gagal menambahkan data');</script>";
    }
}
?>

<div class="form-container">
    <h2>Tambah Guru</h2>

    <form method="POST">
        <div class="form-group">
            <label>NIP</label>
            <input type="text" name="nip" placeholder="Masukkan NIP" required>
        </div>

        <div class="form-group">
            <label>Nama Guru</label>
            <input type="text" name="nama" placeholder="Masukkan Nama Guru" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jk" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="L">Laki-Laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_telp" placeholder="Masukkan No. Telepon">
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3" placeholder="Masukkan Alamat"></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" name="simpan" class="btn-primary">Simpan</button>
            <a href="data_guru.php" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include "../template/footer.php"; ?>