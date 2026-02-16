<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$query = mysqli_query($conn,"
    SELECT kelas.*, guru.nama_guru, 
           (SELECT COUNT(*) FROM siswa WHERE siswa.id_kelas = kelas.id_kelas) as jumlah_siswa
    FROM kelas 
    LEFT JOIN guru ON kelas.id_guru = guru.id_guru
    ORDER BY kelas.nama_kelas ASC
");
?>

<div class="table-container">
    <div class="table-header">
        <h2>Data Kelas</h2>
        <a href="tambah_kelas.php" class="btn">Tambah Kelas</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Kelas</th>
                <th>Wali Kelas</th>
                <th>Jumlah Siswa</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($query) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
                    <td><?= htmlspecialchars($row['nama_guru'] ?? '-') ?></td>
                    <td><?= $row['jumlah_siswa'] ?> Siswa</td>
                    <td>
                        <a href="edit_kelas.php?id=<?= $row['id_kelas'] ?>" class="badge-edit">Edit</a>
                        <a href="hapus_kelas.php?id=<?= $row['id_kelas'] ?>" class="badge-hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 30px;">Belum ada data kelas</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "../template/footer.php"; ?>