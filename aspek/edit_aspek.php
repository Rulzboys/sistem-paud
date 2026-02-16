<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$id = mysqli_real_escape_string($conn, $_GET['id']);

$data = mysqli_query($conn,"SELECT * FROM aspek_penilaian WHERE id_aspek='$id'");
$d = mysqli_fetch_assoc($data);

if(!$d){
    echo "<script>alert('Data tidak ditemukan'); window.location='data_aspek.php';</script>";
    exit;
}

if(isset($_POST['update'])){
    $nama_aspek = mysqli_real_escape_string($conn, $_POST['nama_aspek']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $query = mysqli_query($conn,"UPDATE aspek_penilaian SET
        nama_aspek='$nama_aspek',
        deskripsi='$deskripsi'
        WHERE id_aspek='$id'
    ");

    if($query){
        echo "<script>
            alert('Data berhasil diupdate');
            window.location='data_aspek.php';
        </script>";
    } else {
        echo "<script>alert('Gagal mengupdate data');</script>";
    }
}
?>

<div class="form-container">
    <h2>Edit Aspek Penilaian</h2>

    <form method="POST">
        <div class="form-group">
            <label>Nama Aspek</label>
            <input type="text" name="nama_aspek" value="<?= htmlspecialchars($d['nama_aspek']) ?>" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4"><?= htmlspecialchars($d['deskripsi']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" name="update" class="btn-primary">Update</button>
            <a href="data_aspek.php" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include "../template/footer.php"; ?>