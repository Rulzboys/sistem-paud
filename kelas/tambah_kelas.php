<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$guru = mysqli_query($conn,"SELECT * FROM guru ORDER BY nama_guru ASC");

if(isset($_POST['simpan'])){
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    $id_guru = mysqli_real_escape_string($conn, $_POST['id_guru']);

    $query = mysqli_query($conn,"INSERT INTO kelas (nama_kelas, id_guru) 
                                 VALUES ('$nama_kelas','$id_guru')");

    if($query){
        echo "<script>
            alert('Data berhasil ditambahkan');
            window.location='data_kelas.php';
        </script>";
    } else {
        echo "<script>alert('Gagal menambahkan data');</script>";
    }
}
?>

<div class="form-container">
    <h2>Tambah Kelas</h2>

    <form method="POST">
        <div class="form-group">
            <label>Nama Kelas</label>
            <input type="text" name="nama_kelas" placeholder="Contoh: Kelompok A" required>
        </div>

        <div class="form-group">
            <label>Wali Kelas</label>
            <select name="id_guru" required>
                <option value="">-- Pilih Wali Kelas --</option>
                <?php while($g = mysqli_fetch_assoc($guru)): ?>
                    <option value="<?= $g['id_guru'] ?>">
                        <?= htmlspecialchars($g['nama_guru']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" name="simpan" class="btn-primary">Simpan</button>
            <a href="data_kelas.php" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include "../template/footer.php"; ?>