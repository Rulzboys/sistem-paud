<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$tahun_ajaran = $_GET['tahun'] ?? "2025/2026";
$semester = $_GET['semester'] ?? "Ganjil";
$id_siswa = $_GET['siswa'] ?? "";

// Get list siswa untuk filter
$siswa_list = mysqli_query($conn,"SELECT * FROM siswa ORDER BY nama_siswa ASC");

// Build query
$where = "WHERE penilaian.tahun_ajaran='$tahun_ajaran' AND penilaian.semester='$semester'";
if(!empty($id_siswa)){
    $where .= " AND penilaian.id_siswa='$id_siswa'";
}

$query = mysqli_query($conn,"
    SELECT 
        penilaian.*,
        siswa.nama_siswa,
        siswa.nis,
        kelas.nama_kelas,
        aspek_penilaian.nama_aspek
    FROM penilaian
    LEFT JOIN siswa ON penilaian.id_siswa = siswa.id_siswa
    LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    LEFT JOIN aspek_penilaian ON penilaian.id_aspek = aspek_penilaian.id_aspek
    $where
    ORDER BY penilaian.tanggal DESC, siswa.nama_siswa ASC
");
?>

<div class="table-container">
    <div class="table-header">
        <h2>Rekap Nilai Siswa Semester</h2>
        <a href="input_nilai.php" class="btn">Input Nilai</a>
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

        <select name="siswa" style="padding: 8px 12px; border: 2px solid #e2e8f0; border-radius: 8px;">
            <option value="">-- Semua Siswa --</option>
            <?php while($s = mysqli_fetch_assoc($siswa_list)): ?>
                <option value="<?= $s['id_siswa'] ?>" <?= ($id_siswa == $s['id_siswa']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['nama_siswa']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" style="padding: 8px 16px; background: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer;">
            Filter
        </button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Aspek</th>
                <th>Nilai Akhir</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($query) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td><?= htmlspecialchars($row['nis']) ?></td>
                    <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                    <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
                    <td><?= htmlspecialchars($row['nama_aspek']) ?></td>
                    <td>
                        <span style="padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
                            <?php 
                            if($row['nilai_akhir'] == 'BB') echo 'background: #3b82f6; color: white;';
                            elseif($row['nilai_akhir'] == 'MB') echo 'background: #10b981; color: white;';
                            elseif($row['nilai_akhir'] == 'BSH') echo 'background: #f59e0b; color: white;';
                            else echo 'background: #8b5cf6; color: white;';
                            ?>">
                            <?= $row['nilai_akhir'] ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($row['catatan'] ?? '-') ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px;">Belum ada data penilaian</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "../template/footer.php"; ?>