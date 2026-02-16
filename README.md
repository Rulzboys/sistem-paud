# 🏫 PAUD Al-Barokah Klari - Sistem Informasi Penilaian

Sistem Informasi Manajemen Penilaian Perkembangan Anak untuk PAUD Al-Barokah Klari. Aplikasi berbasis web yang dirancang untuk memudahkan pengelolaan data siswa, guru, kelas, dan penilaian perkembangan anak usia dini.

![PHP](https://img.shields.io/badge/PHP-8.2-blue)
![MySQL](https://img.shields.io/badge/MySQL-8.0-orange)
![License](https://img.shields.io/badge/License-MIT-green)

---

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Screenshot](#-screenshot)
- [Teknologi](#-teknologi)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Penggunaan](#-penggunaan)
- [Struktur Database](#-struktur-database)
- [Struktur Folder](#-struktur-folder)
- [Akun Default](#-akun-default)
- [Troubleshooting](#-troubleshooting)
- [Kontribusi](#-kontribusi)
- [Lisensi](#-lisensi)
- [Kontak](#-kontak)

---

## ✨ Fitur Utama

### 📊 Dashboard

- Overview statistik total siswa, guru, dan kelas
- Grafik penilaian siswa (BB, MB, BSH, BSB)
- Informasi tahun ajaran aktif
- Interface modern dan responsif

### 👥 Manajemen Siswa

- ✅ Tambah, edit, dan hapus data siswa
- ✅ Data lengkap: NIS, Nama, Kelas, Jenis Kelamin
- ✅ Pencarian dan filter data
- ✅ Integrasi dengan kelas

### 👨‍🏫 Manajemen Guru

- ✅ Tambah, edit, dan hapus data guru
- ✅ Data lengkap: NIP, Nama, Jenis Kelamin, No. Telepon, Alamat
- ✅ Pengelolaan wali kelas

### 🏫 Manajemen Kelas

- ✅ Tambah, edit, dan hapus data kelas
- ✅ Penugasan wali kelas
- ✅ Monitoring jumlah siswa per kelas
- ✅ Validasi hapus kelas (cek siswa aktif)

### 📋 Aspek Penilaian

- ✅ Manajemen aspek penilaian (Motorik, Kognitif, Bahasa, Sosial Emosional)
- ✅ Deskripsi detail untuk setiap aspek
- ✅ Customizable sesuai kebutuhan PAUD

### 📝 Input & Rekap Nilai

- ✅ Input penilaian harian per siswa
- ✅ Kategori nilai: BB, MB, BSH, BSB
- ✅ Catatan perkembangan
- ✅ Filter berdasarkan tahun ajaran dan semester
- ✅ Filter per siswa
- ✅ Rekap nilai komprehensif

### 📄 Laporan

- ✅ Laporan perkembangan anak
- ✅ Export laporan siap cetak
- ✅ Format profesional dengan kop surat
- ✅ Tanda tangan wali kelas dan kepala sekolah
- ✅ Rekap nilai per aspek penilaian

### 🔐 Keamanan

- ✅ Sistem login & autentikasi
- ✅ Session management
- ✅ SQL injection protection
- ✅ Password hashing support

---

## 📸 Screenshot

### Dashboard

![Dashboard](https://via.placeholder.com/800x400?text=Dashboard+Screenshot)

### Data Siswa

![Data Siswa](https://via.placeholder.com/800x400?text=Data+Siswa+Screenshot)

### Laporan

![Laporan](https://via.placeholder.com/800x400?text=Laporan+Screenshot)

---

## 🛠 Teknologi

- **Backend:** PHP 8.2
- **Database:** MySQL 8.0
- **Frontend:** HTML5, CSS3, JavaScript
- **Library:** Chart.js (untuk grafik)
- **Server:** Apache/Nginx
- **Development:** XAMPP/MAMP/Laragon

---

## 💻 Persyaratan Sistem

### Minimum Requirements:

- PHP >= 7.4
- MySQL >= 5.7
- Apache/Nginx Web Server
- Browser modern (Chrome, Firefox, Safari, Edge)

### Recommended:

- PHP >= 8.0
- MySQL >= 8.0
- 2GB RAM
- 500MB Storage

---

## 🚀 Instalasi

### 1. Clone atau Download Project

```bash
git clone https://github.com/username/paud-albarokah.git
cd paud-albarokah
```

Atau download ZIP dan extract ke folder `htdocs` (XAMPP) atau `www` (Laragon).

### 2. Setup Database

1. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Buat database baru dengan nama: `paud_albarokah`
3. Import file database:
   - Klik database `paud_albarokah`
   - Pilih tab **Import**
   - Pilih file `database/paud_albarokah.sql`
   - Klik **Go**

### 3. Konfigurasi Koneksi Database

Edit file `config/koneksi.php`:

```php
<?php
$host = "localhost";
$user = "root";          // Sesuaikan dengan username MySQL Anda
$pass = "";              // Sesuaikan dengan password MySQL Anda
$db   = "paud_albarokah";

$conn = mysqli_connect($host, $user, $pass, $db);
?>
```

### 4. Konfigurasi Base URL

Edit file `config/config.php`:

```php
<?php
// Sesuaikan dengan nama folder project Anda
define('BASE_URL', 'http://localhost/paud-albarokah/');
?>
```

### 5. Akses Aplikasi

Buka browser dan akses:

```
http://localhost/paud-albarokah/
```

---

## ⚙️ Konfigurasi

### Update Base URL

Jika nama folder project berbeda, update di `config/config.php`:

```php
// Contoh jika folder bernama "paud-app"
define('BASE_URL', 'http://localhost/paud-app/');
```

### Update Informasi Sekolah

Edit file `laporan/cetak_laporan.php` untuk mengubah:

- Nama sekolah
- Alamat sekolah
- Nama kepala sekolah

```php
<h2>🏫 PAUD AL-BAROKAH KLARI</h2>
<p>Jl. Contoh Alamat No. 123, Klari, Karawang</p>
```

---

## 📖 Penggunaan

### Login

1. Akses halaman login
2. Masukkan kredensial:
   - **Username:** `admin`
   - **Password:** `admin` atau `password`
3. Klik tombol **Login**

### Mengelola Data Siswa

1. Dari sidebar, klik **Data Siswa**
2. Klik tombol **+ Tambah Siswa**
3. Isi form:
   - NIS
   - Nama Siswa
   - Pilih Kelas
   - Jenis Kelamin
4. Klik **Simpan**

### Input Penilaian

1. Klik menu **Rekap Nilai**
2. Klik tombol **Input Nilai**
3. Pilih:
   - Tanggal penilaian
   - Nama siswa
   - Aspek penilaian
   - Nilai (BB/MB/BSH/BSB)
   - Tambahkan catatan (opsional)
4. Klik **Simpan**

### Mencetak Laporan

1. Klik menu **Laporan**
2. Filter berdasarkan Tahun Ajaran dan Semester
3. Klik **Cetak Laporan** pada siswa yang diinginkan
4. Laporan akan terbuka di tab baru
5. Klik tombol **Cetak** atau Ctrl+P

---

## 🗄 Struktur Database

### Tabel Users

```sql
- id (PK)
- username (UNIQUE)
- password
- nama
- created_at
```

### Tabel Guru

```sql
- id_guru (PK)
- nip (UNIQUE)
- nama_guru
- jenis_kelamin (ENUM: L, P)
- no_telp
- alamat
- created_at
```

### Tabel Kelas

```sql
- id_kelas (PK)
- nama_kelas
- id_guru (FK)
- created_at
```

### Tabel Siswa

```sql
- id_siswa (PK)
- nis (UNIQUE)
- nama_siswa
- jenis_kelamin (ENUM: L, P)
- id_kelas (FK)
- created_at
```

### Tabel Aspek Penilaian

```sql
- id_aspek (PK)
- nama_aspek
- deskripsi
- created_at
```

### Tabel Penilaian

```sql
- id_penilaian (PK)
- id_siswa (FK)
- id_aspek (FK)
- tanggal
- nilai_akhir (ENUM: BB, MB, BSH, BSB)
- catatan
- tahun_ajaran
- semester (ENUM: Ganjil, Genap)
- created_at
```

---

## 📁 Struktur Folder

```
paud-albarokah/
│
├── index.php              # Halaman Login
├── dashboard.php          # Dashboard Utama
├── logout.php            # Proses Logout
├── README.md             # Dokumentasi
│
├── config/
│   ├── config.php        # Konfigurasi Base URL
│   └── koneksi.php       # Koneksi Database
│
├── assets/
│   ├── css/
│   │   └── style.css     # Styling Utama
│   ├── js/
│   │   └── script.js     # JavaScript
│   └── images/           # Gambar/Logo
│
├── template/
│   ├── header.php        # Template Header
│   ├── sidebar.php       # Template Sidebar
│   └── footer.php        # Template Footer
│
├── auth/
│   └── proses_login.php  # Proses Autentikasi
│
├── siswa/
│   ├── data_siswa.php    # List Data Siswa
│   ├── tambah_siswa.php  # Form Tambah Siswa
│   ├── edit_siswa.php    # Form Edit Siswa
│   └── hapus_siswa.php   # Proses Hapus Siswa
│
├── guru/
│   ├── data_guru.php     # List Data Guru
│   ├── tambah_guru.php   # Form Tambah Guru
│   ├── edit_guru.php     # Form Edit Guru
│   └── hapus_guru.php    # Proses Hapus Guru
│
├── kelas/
│   ├── data_kelas.php    # List Data Kelas
│   ├── tambah_kelas.php  # Form Tambah Kelas
│   ├── edit_kelas.php    # Form Edit Kelas
│   └── hapus_kelas.php   # Proses Hapus Kelas
│
├── aspek/
│   ├── data_aspek.php    # List Aspek Penilaian
│   ├── tambah_aspek.php  # Form Tambah Aspek
│   ├── edit_aspek.php    # Form Edit Aspek
│   └── hapus_aspek.php   # Proses Hapus Aspek
│
├── nilai/
│   ├── input_nilai.php   # Form Input Nilai
│   ├── proses_nilai.php  # Proses Simpan Nilai
│   └── rekap_nilai.php   # Rekap Nilai Siswa
│
└── laporan/
    ├── laporan_siswa.php # List Laporan
    └── cetak_laporan.php # Cetak/Print Laporan
```

---

## 🔑 Akun Default

### Administrator

- **Username:** `admin`
- **Password:** `admin` atau `password` (tergantung konfigurasi)

### Sample Data

Database sudah dilengkapi dengan:

- 2 Guru (Ibu Rina, Ibu Siti)
- 2 Kelas (Kelompok A, Kelompok B)
- 1 Siswa (Aisyah)
- 4 Aspek Penilaian (Motorik, Kognitif, Bahasa, Sosial Emosional)
- Sample penilaian

---

## 🐛 Troubleshooting

### Error: "Access denied for user"

**Solusi:** Cek konfigurasi database di `config/koneksi.php`, pastikan username dan password MySQL benar.

### Error: "Call to undefined function mysqli_connect()"

**Solusi:** Aktifkan extension `mysqli` di `php.ini`:

```ini
extension=mysqli
```

### Error: "Cannot modify header information"

**Solusi:** Pastikan tidak ada output (echo, space, atau BOM) sebelum fungsi `header()`.

### CSS/Style tidak muncul

**Solusi:**

1. Cek `config/config.php` pastikan `BASE_URL` sudah benar
2. Bersihkan cache browser (Ctrl + Shift + Delete)
3. Cek file `assets/css/style.css` sudah ada

### Login gagal terus

**Solusi:**

1. Reset password di database:

```sql
UPDATE users SET password = 'admin' WHERE username = 'admin';
```

2. Atau gunakan password: `password`

### Grafik tidak muncul

**Solusi:** Pastikan koneksi internet aktif (Chart.js di-load dari CDN).

---

## 🤝 Kontribusi

Kontribusi sangat diterima! Untuk berkontribusi:

1. Fork repository ini
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

### Wishlist Fitur

- [ ] Export data ke Excel
- [ ] Notifikasi WhatsApp untuk orang tua
- [ ] Mobile app (React Native/Flutter)
- [ ] Multi-user role (Admin, Guru, Orang Tua)
- [ ] Dashboard untuk orang tua
- [ ] Absensi siswa
- [ ] Pembayaran SPP

---

## 📝 Changelog

### Version 1.0.0 (2026-02-17)

- ✅ Initial release
- ✅ CRUD Siswa, Guru, Kelas, Aspek
- ✅ Input dan Rekap Nilai
- ✅ Laporan Perkembangan
- ✅ Dashboard dengan grafik
- ✅ Modern UI Design

---

## 📄 Lisensi

Project ini dilisensikan under [MIT License](LICENSE).

```
MIT License

Copyright (c) 2026 PAUD Al-Barokah Klari

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 📞 Kontak

**PAUD Al-Barokah Klari**

- 📧 Email: paud.albarokah@example.com
- 📱 Telepon: +62 812-3456-7890
- 🏫 Alamat: Jl. Contoh Alamat No. 123, Klari, Karawang
- 🌐 Website: https://paudalbarokah.example.com

**Developer**

- 💻 GitHub: [@username](https://github.com/username)
- 📧 Email: developer@example.com

---

## 🙏 Ucapan Terima Kasih

Terima kasih kepada:

- Tim PAUD Al-Barokah Klari
- Para guru dan staff yang telah memberikan masukan
- Community open source

---

## 📚 Referensi

- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Chart.js Documentation](https://www.chartjs.org/docs/)
- [MDN Web Docs](https://developer.mozilla.org/)

---

<div align="center">

**Dibuat dengan ❤️ untuk PAUD Al-Barokah Klari**

⭐ Jangan lupa beri bintang jika project ini membantu! ⭐

[🏠 Home](https://github.com/username/paud-albarokah) •
[🐛 Report Bug](https://github.com/username/paud-albarokah/issues) •
[✨ Request Feature](https://github.com/username/paud-albarokah/issues)

</div>
#   s i s t e m - p a u d  
 