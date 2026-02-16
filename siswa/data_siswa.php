<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$query = mysqli_query($conn,"
    SELECT siswa.*, kelas.nama_kelas 
    FROM siswa 
    LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    ORDER BY siswa.nama_siswa ASC
");
?>

<div class="table-container">
    <div class="table-header">
        <h2>Data Siswa</h2>
        <a href="tambah_siswa.php" class="btn">Tambah Siswa</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jenis Kelamin</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($query) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nis']) ?></td>
                    <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                    <td><?= htmlspecialchars($row['nama_kelas'] ?? '-') ?></td>
                    <td><?= ($row['jenis_kelamin'] == 'L') ? 'Laki-Laki' : 'Perempuan' ?></td>
                    <td>
                        <a href="edit_siswa.php?id=<?= $row['id_siswa'] ?>" class="badge-edit">Edit</a>
                        <a href="hapus_siswa.php?id=<?= $row['id_siswa'] ?>" class="badge-hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px;">Belum ada data siswa</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "../template/footer.php"; ?>