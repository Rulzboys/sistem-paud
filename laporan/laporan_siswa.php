<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$tahun_ajaran = $_GET['tahun'] ?? "2025/2026";
$semester = $_GET['semester'] ?? "Ganjil";

// Get list siswa
$siswa = mysqli_query($conn,"
    SELECT siswa.*, kelas.nama_kelas 
    FROM siswa 
    LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    ORDER BY siswa.nama_siswa ASC
");
?>

<div class="table-container">
    <div class="table-header">
        <h2>Laporan Perkembangan Anak</h2>
    </div>

    <!-- Filter -->
    <form method="GET" style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
        <select name="tahun" style="padding: 8px 12px; border: 2px solid #e2e8f0; border-radius: 8px;">
            <option value="2025/2026" <?= ($tahun_ajaran == '2025/2026') ? 'selected' : '' ?>>2025/2026</option>
            <option value="2024/2025" <?= ($tahun_ajaran == '2024/2025') ? 'selected' : '' ?>>2024/2025</option>
        </select>

        <select name="semester" style="padding: 8px 12px; border: 2px solid #e2e8f0; border-radius: 8px;">
            <option value="Ganjil" <?= ($semester == 'Ganjil') ? 'selected' : '' ?>>Ganjil</option>
            <option value="Genap" <?= ($semester == 'Genap') ? 'selected' : '' ?>>Genap</option>
        </select>

        <button type="submit" style="padding: 8px 16px; background: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer;">
            Filter
        </button>
    </form>

    <table>
        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Wali Kelas</th>
                <th>Kepala Sekolah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($siswa)): ?>
                <?php
                // Get wali kelas
                $kelas_data = mysqli_query($conn, "
                    SELECT guru.nama_guru 
                    FROM kelas 
                    LEFT JOIN guru ON kelas.id_guru = guru.id_guru 
                    WHERE kelas.id_kelas='{$row['id_kelas']}'
                ");
                $wali = mysqli_fetch_assoc($kelas_data);
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['nis']) ?></td>
                    <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                    <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
                    <td><?= htmlspecialchars($wali['nama_guru'] ?? '-') ?></td>
                    <td>Pak Ahmad</td>
                    <td>
                        <a href="cetak_laporan.php?id=<?= $row['id_siswa'] ?>&tahun=<?= $tahun_ajaran ?>&semester=<?= $semester ?>" 
                           class="badge-edit" target="_blank">
                            Cetak Laporan
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include "../template/footer.php"; ?>