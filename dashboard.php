<?php
require_once "config/config.php";
require_once "config/koneksi.php";
include "template/header.php";
include "template/sidebar.php";

$total_siswa = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM siswa"));
$total_guru  = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM guru"));
$total_kelas = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM kelas"));

// Data untuk grafik
$query_grafik = mysqli_query($conn, "
    SELECT 
        SUM(CASE WHEN nilai_akhir = 'BB' THEN 1 ELSE 0 END) as bb,
        SUM(CASE WHEN nilai_akhir = 'MB' THEN 1 ELSE 0 END) as mb,
        SUM(CASE WHEN nilai_akhir = 'BSH' THEN 1 ELSE 0 END) as bsh,
        SUM(CASE WHEN nilai_akhir = 'BSB' THEN 1 ELSE 0 END) as bsb
    FROM penilaian
");
$data_grafik = mysqli_fetch_assoc($query_grafik);
?>

<div class="content-header">
    <h2>Selamat Datang, <span class="admin-name">Admin!</span></h2>
    <div class="admin-profile">
        <span>Administrator</span>
    </div>
</div>

<div class="card-container">
    <div class="card green">
        <h3>Total Siswa</h3>
        <p><?= $total_siswa ?></p>
        <div class="card-icon">👥</div>
    </div>

    <div class="card blue">
        <h3>Total Guru</h3>
        <p><?= $total_guru ?></p>
        <div class="card-icon">👨‍🏫</div>
    </div>

    <div class="card purple">
        <h3>Total Kelas</h3>
        <p><?= $total_kelas ?></p>
        <div class="card-icon">🏫</div>
    </div>

    <div class="card orange">
        <h3>Tahun Ajaran</h3>
        <p>2025/2026</p>
        <div class="card-icon">📅</div>
    </div>
</div>

<div class="chart-container">
    <h3>Grafik Penilaian Siswa</h3>
    <canvas id="myChart" style="max-height: 300px;"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('myChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['BB', 'MB', 'BSH', 'BSB'],
        datasets: [{
            label: 'Jumlah Siswa',
            data: [
                <?= $data_grafik['bb'] ?? 0 ?>, 
                <?= $data_grafik['mb'] ?? 0 ?>, 
                <?= $data_grafik['bsh'] ?? 0 ?>, 
                <?= $data_grafik['bsb'] ?? 0 ?>
            ],
            backgroundColor: [
                '#3b82f6',
                '#10b981',
                '#f59e0b',
                '#8b5cf6'
            ],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 10
                }
            }
        }
    }
});
</script>

<?php include "template/footer.php"; ?>