<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$query = mysqli_query($conn,"
    SELECT * FROM aspek_penilaian 
    ORDER BY nama_aspek ASC
");
?>

<div class="table-container">
    <div class="table-header">
        <h2>Data Aspek Penilaian</h2>
        <a href="tambah_aspek.php" class="btn">Tambah Aspek</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Aspek</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($query) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_aspek']) ?></td>
                    <td><?= htmlspecialchars($row['deskripsi'] ?? '-') ?></td>
                    <td>
                        <a href="edit_aspek.php?id=<?= $row['id_aspek'] ?>" class="badge-edit">Edit</a>
                        <a href="hapus_aspek.php?id=<?= $row['id_aspek'] ?>" class="badge-hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align: center; padding: 30px;">Belum ada data aspek penilaian</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "../template/footer.php"; ?>