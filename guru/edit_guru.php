<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$id = mysqli_real_escape_string($conn, $_GET['id']);

$data = mysqli_query($conn,"SELECT * FROM guru WHERE id_guru='$id'");
$d = mysqli_fetch_assoc($data);

if(!$d){
    echo "<script>alert('Data tidak ditemukan'); window.location='data_guru.php';</script>";
    exit;
}

if(isset($_POST['update'])){
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jk = mysqli_real_escape_string($conn, $_POST['jk']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $query = mysqli_query($conn,"UPDATE guru SET
        nip='$nip',
        nama_guru='$nama',
        jenis_kelamin='$jk',
        no_telp='$no_telp',
        alamat='$alamat'
        WHERE id_guru='$id'
    ");

    if($query){
        echo "<script>
            alert('Data berhasil diupdate');
            window.location='data_guru.php';
        </script>";
    } else {
        echo "<script>alert('Gagal mengupdate data');</script>";
    }
}
?>

<div class="form-container">
    <h2>Edit Guru</h2>

    <form method="POST">
        <div class="form-group">
            <label>NIP</label>
            <input type="text" name="nip" value="<?= htmlspecialchars($d['nip']) ?>" required>
        </div>

        <div class="form-group">
            <label>Nama Guru</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($d['nama_guru']) ?>" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jk" required>
                <option value="L" <?= ($d['jenis_kelamin']=='L')?'selected':'' ?>>Laki-Laki</option>
                <option value="P" <?= ($d['jenis_kelamin']=='P')?'selected':'' ?>>Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_telp" value="<?= htmlspecialchars($d['no_telp']) ?>">
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3"><?= htmlspecialchars($d['alamat']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" name="update" class="btn-primary">Update</button>
            <a href="data_guru.php" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include "../template/footer.php"; ?>