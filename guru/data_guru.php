<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$query = mysqli_query($conn,"
    SELECT * FROM guru 
    ORDER BY nama_guru ASC
");
?>

<div class="table-container">
    <div class="table-header">
        <h2>Data Guru</h2>
        <a href="tambah_guru.php" class="btn">Tambah Guru</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>NIP</th>
                <th>Nama Guru</th>
                <th>Jenis Kelamin</th>
                <th>No. Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($query) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nip']) ?></td>
                    <td><?= htmlspecialchars($row['nama_guru']) ?></td>
                    <td><?= ($row['jenis_kelamin'] == 'L') ? 'Laki-Laki' : 'Perempuan' ?></td>
                    <td><?= htmlspecialchars($row['no_telp'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['alamat'] ?? '-') ?></td>
                    <td>
                        <a href="edit_guru.php?id=<?= $row['id_guru'] ?>" class="badge-edit">Edit</a>
                        <a href="hapus_guru.php?id=<?= $row['id_guru'] ?>" class="badge-hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px;">Belum ada data guru</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "../template/footer.php"; ?>