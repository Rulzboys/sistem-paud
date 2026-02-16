<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$kelas = mysqli_query($conn,"SELECT * FROM kelas ORDER BY nama_kelas ASC");

if(isset($_POST['simpan'])){
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas_id = mysqli_real_escape_string($conn, $_POST['kelas']);
    $jk = mysqli_real_escape_string($conn, $_POST['jk']);

    $query = mysqli_query($conn,"INSERT INTO siswa (nis, nama_siswa, id_kelas, jenis_kelamin) 
                                 VALUES ('$nis','$nama','$kelas_id','$jk')");

    if($query){
        echo "<script>
            alert('Data berhasil ditambahkan');
            window.location='data_siswa.php';
        </script>";
    } else {
        echo "<script>alert('Gagal menambahkan data');</script>";
    }
}
?>

<div class="form-container">
    <h2>Tambah Siswa</h2>

    <form method="POST">
        <div class="form-group">
            <label>NIS</label>
            <input type="text" name="nis" placeholder="Masukkan NIS" required>
        </div>

        <div class="form-group">
            <label>Nama Siswa</label>
            <input type="text" name="nama" placeholder="Masukkan Nama Siswa" required>
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <select name="kelas" required>
                <option value="">-- Pilih Kelas --</option>
                <?php while($k = mysqli_fetch_assoc($kelas)): ?>
                    <option value="<?= $k['id_kelas'] ?>">
                        <?= htmlspecialchars($k['nama_kelas']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jk" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="L">Laki-Laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" name="simpan" class="btn-primary">Simpan</button>
            <a href="data_siswa.php" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include "../template/footer.php"; ?>