<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$id = mysqli_real_escape_string($conn, $_GET['id']);

$data = mysqli_query($conn,"SELECT * FROM siswa WHERE id_siswa='$id'");
$d = mysqli_fetch_assoc($data);

if(!$d){
    echo "<script>alert('Data tidak ditemukan'); window.location='data_siswa.php';</script>";
    exit;
}

$kelas = mysqli_query($conn,"SELECT * FROM kelas ORDER BY nama_kelas ASC");

if(isset($_POST['update'])){
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas_id = mysqli_real_escape_string($conn, $_POST['kelas']);
    $jk = mysqli_real_escape_string($conn, $_POST['jk']);

    $query = mysqli_query($conn,"UPDATE siswa SET
        nis='$nis',
        nama_siswa='$nama',
        id_kelas='$kelas_id',
        jenis_kelamin='$jk'
        WHERE id_siswa='$id'
    ");

    if($query){
        echo "<script>
            alert('Data berhasil diupdate');
            window.location='data_siswa.php';
        </script>";
    } else {
        echo "<script>alert('Gagal mengupdate data');</script>";
    }
}
?>

<div class="form-container">
    <h2>Edit Siswa</h2>

    <form method="POST">
        <div class="form-group">
            <label>NIS</label>
            <input type="text" name="nis" value="<?= htmlspecialchars($d['nis']) ?>" required>
        </div>

        <div class="form-group">
            <label>Nama Siswa</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($d['nama_siswa']) ?>" required>
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <select name="kelas" required>
                <?php while($k = mysqli_fetch_assoc($kelas)): ?>
                    <option value="<?= $k['id_kelas'] ?>"
                        <?= ($k['id_kelas']==$d['id_kelas'])?'selected':'' ?>>
                        <?= htmlspecialchars($k['nama_kelas']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jk" required>
                <option value="L" <?= ($d['jenis_kelamin']=='L')?'selected':'' ?>>Laki-Laki</option>
                <option value="P" <?= ($d['jenis_kelamin']=='P')?'selected':'' ?>>Perempuan</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" name="update" class="btn-primary">Update</button>
            <a href="data_siswa.php" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include "../template/footer.php"; ?>