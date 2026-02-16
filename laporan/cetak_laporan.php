<?php
require_once "../config/koneksi.php";

$id_siswa = $_GET['id'];
$tahun_ajaran = $_GET['tahun'];
$semester = $_GET['semester'];

// Get data siswa
$siswa = mysqli_query($conn, "
    SELECT siswa.*, kelas.nama_kelas, guru.nama_guru as wali_kelas
    FROM siswa
    LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    LEFT JOIN guru ON kelas.id_guru = guru.id_guru
    WHERE siswa.id_siswa='$id_siswa'
");
$data_siswa = mysqli_fetch_assoc($siswa);

// Get penilaian
$penilaian = mysqli_query($conn, "
    SELECT 
        aspek_penilaian.nama_aspek,
        penilaian.nilai_akhir,
        penilaian.catatan
    FROM penilaian
    LEFT JOIN aspek_penilaian ON penilaian.id_aspek = aspek_penilaian.id_aspek
    WHERE penilaian.id_siswa='$id_siswa' 
    AND penilaian.tahun_ajaran='$tahun_ajaran' 
    AND penilaian.semester='$semester'
    ORDER BY aspek_penilaian.nama_aspek ASC
");

// Group by aspek and calculate mode
$aspek_nilai = [];
while($p = mysqli_fetch_assoc($penilaian)){
    $aspek = $p['nama_aspek'];
    if(!isset($aspek_nilai[$aspek])){
        $aspek_nilai[$aspek] = [];
    }
    $aspek_nilai[$aspek][] = $p['nilai_akhir'];
}

// Calculate most frequent nilai for each aspek
$hasil_penilaian = [];
foreach($aspek_nilai as $aspek => $nilai_array){
    $nilai_count = array_count_values($nilai_array);
    arsort($nilai_count);
    $hasil_penilaian[$aspek] = key($nilai_count);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perkembangan - <?= $data_siswa['nama_siswa'] ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h2 {
            margin: 5px 0;
            color: #3b82f6;
        }
        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .info-table td {
            padding: 8px;
        }
        .nilai-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .nilai-table th, .nilai-table td {
            border: 1px solid #000;
            padding: 12px;
            text-align: left;
        }
        .nilai-table th {
            background: #f1f5f9;
        }
        .badge {
            padding: 4px 12px;
            border-radius: 4px;
            font-weight: bold;
            color: white;
        }
        .bb { background: #3b82f6; }
        .mb { background: #10b981; }
        .bsh { background: #f59e0b; }
        .bsb { background: #8b5cf6; }
        .footer {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
        }
        .signature {
            text-align: center;
        }
        @media print {
            body { padding: 20px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="no-print" style="padding: 10px 20px; background: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer; margin-bottom: 20px;">
        Cetak Laporan
    </button>

    <div class="header">
        <h2>🏫 PAUD AL-BAROKAH KLARI</h2>
        <p>Jl. Contoh Alamat No. 123, Klari, Karawang</p>
        <h3>LAPORAN PERKEMBANGAN ANAK</h3>
    </div>

    <table class="info-table">
        <tr>
            <td width="150">Nama</td>
            <td width="10">:</td>
            <td><strong><?= htmlspecialchars($data_siswa['nama_siswa']) ?></strong></td>
        </tr>
        <tr>
            <td>NIS</td>
            <td>:</td>
            <td><?= htmlspecialchars($data_siswa['nis']) ?></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td><?= htmlspecialchars($data_siswa['nama_kelas']) ?></td>
        </tr>
        <tr>
            <td>Tahun Ajaran</td>
            <td>:</td>
            <td><?= $tahun_ajaran ?></td>
        </tr>
        <tr>
            <td>Semester</td>
            <td>:</td>
            <td><?= $semester ?></td>
        </tr>
    </table>

    <h3>Rekap Penilaian</h3>
    <table class="nilai-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Aspek Penilaian</th>
                <th>Nilai Akhir</th>
                <th>Deskripsi Perkembangan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach($hasil_penilaian as $aspek => $nilai): 
                $deskripsi = "";
                if($nilai == "BB") $deskripsi = "Anak sudah bisa melompat dengan teman teman";
                elseif($nilai == "MB") $deskripsi = "Mampu melompat dengan lancar";
                elseif($nilai == "BSH") $deskripsi = "Lancar berbicara dengan teman teman";
                else $deskripsi = "Berkembang Sangat Baik";
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($aspek) ?></td>
                <td>
                    <span class="badge <?= strtolower($nilai) ?>">
                        <?= $nilai ?>
                    </span>
                </td>
                <td><?= $deskripsi ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin: 30px 0; padding: 15px; background: #f1f5f9; border-radius: 8px;">
        <strong>Keterangan:</strong><br>
        BB = Belum Berkembang<br>
        MB = Mulai Berkembang<br>
        BSH = Berkembang Sesuai Harapan<br>
        BSB = Berkembang Sangat Baik
    </div>

    <div class="footer">
        <div class="signature">
            <p>Wali Kelas</p>
            <br><br><br>
            <p><strong><u><?= htmlspecialchars($data_siswa['wali_kelas'] ?? 'Ibu Rina') ?></u></strong></p>
        </div>
        <div class="signature">
            <p>Kepala Sekolah</p>
            <br><br><br>
            <p><strong><u>Pak Ahmad</u></strong></p>
        </div>
    </div>
</body>
</html>