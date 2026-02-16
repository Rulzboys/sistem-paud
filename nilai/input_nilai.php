<?php
require_once "../config/config.php";
require_once "../config/koneksi.php";
include "../template/header.php";
include "../template/sidebar.php";

$tahun_ajaran = "2025/2026";
$semester = "Ganjil";

// Get data siswa
$siswa = mysqli_query($conn,"
    SELECT siswa.*, kelas.nama_kelas 
    FROM siswa 
    LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    ORDER BY siswa.nama_siswa ASC
");

// Get aspek penilaian
$aspek = mysqli_query($conn,"SELECT * FROM aspek_penilaian ORDER BY nama_aspek ASC");
?>

<div class="form-container" style="max-width: 800px;">
    <h2>Input Penilaian Harian</h2>

    <form method="POST" action="proses_nilai.php">
        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group">
            <label>Nama Siswa</label>
            <select name="id_siswa" required>
                <option value="">-- Pilih Siswa --</option>
                <?php while($s = mysqli_fetch_assoc($siswa)): ?>
                    <option value="<?= $s['id_siswa'] ?>">
                        <?= htmlspecialchars($s['nama_siswa']) ?> - <?= htmlspecialchars($s['nama_kelas']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Aspek Penilaian</label>
            <select name="id_aspek" required>
                <option value="">-- Pilih Aspek --</option>
                <?php 
                mysqli_data_seek($aspek, 0); // Reset pointer
                while($a = mysqli_fetch_assoc($aspek)): 
                ?>
                    <option value="<?= $a['id_aspek'] ?>">
                        <?= htmlspecialchars($a['nama_aspek']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Nilai</label>
            <select name="nilai" required>
                <option value="">-- Pilih Nilai --</option>
                <option value="BB">BB (Belum Berkembang)</option>
                <option value="MB">MB (Mulai Berkembang)</option>
                <option value="BSH">BSH (Berkembang Sesuai Harapan)</option>
                <option value="BSB">BSB (Berkembang Sangat Baik)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Catatan</label>
            <textarea name="catatan" rows="3" placeholder="Catatan penilaian (opsional)"></textarea>
        </div>

        <input type="hidden" name="tahun_ajaran" value="<?= $tahun_ajaran ?>">
        <input type="hidden" name="semester" value="<?= $semester ?>">

        <div class="form-actions">
            <button type="submit" name="simpan" class="btn-primary">Simpan</button>
            <a href="rekap_nilai.php" class="btn-secondary">Lihat Rekap</a>
        </div>
    </form>
</div>

<?php include "../template/footer.php"; ?>