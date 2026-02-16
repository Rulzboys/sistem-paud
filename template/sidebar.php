<?php
// Tentukan halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
$current_folder = basename(dirname($_SERVER['PHP_SELF']));

// Tentukan path base untuk link
$base_path = ($current_folder != 'paud-albarokah') ? '../' : '';
?>
<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">🏫</div>
        <h3>PAUD Al-Barokah Klari</h3>
    </div>
    <ul>
        <li><a href="<?= $base_path ?>dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="<?= $base_path ?>siswa/data_siswa.php" class="<?= ($current_folder == 'siswa') ? 'active' : '' ?>">Data Siswa</a></li>
        <li><a href="<?= $base_path ?>guru/data_guru.php" class="<?= ($current_folder == 'guru') ? 'active' : '' ?>">Data Guru</a></li>
        <li><a href="<?= $base_path ?>kelas/data_kelas.php" class="<?= ($current_folder == 'kelas') ? 'active' : '' ?>">Data Kelas</a></li>
        <li><a href="<?= $base_path ?>aspek/data_aspek.php" class="<?= ($current_folder == 'aspek') ? 'active' : '' ?>">Aspek Penilaian</a></li>
        <li><a href="<?= $base_path ?>nilai/rekap_nilai.php" class="<?= ($current_folder == 'nilai') ? 'active' : '' ?>">Rekap Nilai</a></li>
        <li><a href="<?= $base_path ?>laporan/laporan_siswa.php" class="<?= ($current_folder == 'laporan') ? 'active' : '' ?>">Laporan</a></li>
        <li><a href="<?= $base_path ?>logout.php">Logout</a></li>
    </ul>
</div>

<div class="content">