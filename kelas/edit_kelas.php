<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$id = mysqli_real_escape_string($conn, $_GET['id']);

$data = mysqli_query($conn,"SELECT * FROM kelas WHERE id_kelas='$id'");
$d = mysqli_fetch_assoc($data);

if(!$d){
    echo "<script>alert('Data tidak ditemukan'); window.location='data_kelas.php';</script>";
    exit;
}

$guru = mysqli_query($conn,"SELECT * FROM guru ORDER BY nama_guru ASC");

if(isset($_POST['update'])){
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    $id_guru = mysqli_real_escape_string($conn, $_POST['id_guru']);

    $query = mysqli_query($conn,"UPDATE kelas SET
        nama_kelas='$nama_kelas',
        id_guru='$id_guru'
        WHERE id_kelas='$id'
    ");

    if($query){
        echo "<script>
            alert('Data berhasil diupdate');
            window.location='data_kelas.php';
        </script>";
    } else {
        echo "<script>alert('Gagal mengupdate data');</script>";
    }
}
?>

<div class="form-container">
    <h2>Edit Kelas</h2>

    <form method="POST">
        <div class="form-group">
            <label>Nama Kelas</label>
            <input type="text" name="nama_kelas" value="<?= htmlspecialchars($d['nama_kelas']) ?>" required>
        </div>

        <div class="form-group">
            <label>Wali Kelas</label>
            <select name="id_guru" required>
                <?php while($g = mysqli_fetch_assoc($guru)): ?>
                    <option value="<?= $g['id_guru'] ?>"
                        <?= ($g['id_guru']==$d['id_guru'])?'selected':'' ?>>
                        <?= htmlspecialchars($g['nama_guru']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" name="update" class="btn-primary">Update</button>
            <a href="data_kelas.php" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include "../template/footer.php"; ?>