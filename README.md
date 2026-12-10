# Sistem Pendukung Keputusan (SPK) Pemilihan Lokasi Usaha Kuliner Sekitar Kawasan Kampus

Aplikasi berbasis web untuk mengevaluasi dan merekomendasikan kelayakan titik lokasi usaha kuliner di kawasan sekitar kampus Kota Malang menggunakan kombinasi metode **Weighted Product (WP)** dan klasifikasi **Machine Learning (Multi-Layer Perceptron / Backpropagation)**.

## Struktur Direktori

    spk-kuliner/
    ├── config/          # Koneksi database MySQL, sesi & helper autentikasi
    ├── database/        # Skema dan dataset lengkap MySQL (db_spk_kuliner.sql)
    ├── dataset/         # Dataset observasi lapangan (60 lokasi, 5 kriteria)
    ├── docs/            # Data mentah Excel, perhitungan manual WP & hasil wawancara
    ├── includes/        # Template tata letak antarmuka (header & footer)
    ├── ml/              # Skrip pelatihan, prediksi AI & artefak model (.joblib)
    └── *.php            # 16 halaman aplikasi publik, riwayat pengguna & panel admin

## Pembagian Tugas Tim
- **Muhammad Taufiq Muzakky** — Wawancara narasumber (`docs/`), arsitektur sistem, database MySQL (`database/`, `config/`), mesin perhitungan Weighted Product (`wp_engine.php`), integrasi model AI (`ml/`), serta antarmuka utama (`includes/`, `index.php`).
- **Erlangga** — Pengumpulan dataset 60 lokasi (`dataset/`), tabulasi Excel perhitungan manual WP (`docs/`), dan cetak lembar hasil evaluasi (`cetak_hasil.php`).
- **Geraldy** — Sistem autentikasi (`login.php`, `register.php`, `logout.php`), riwayat analisis (`riwayat.php`), serta ekspor data CSV (`export_csv.php`).
- **Sofwan** — Dashboard referensi survei (`dashboard.php`), manajemen lokasi (`lokasi.php`), pengaturan bobot kriteria (`kriteria.php`), manajemen akun (`kelola_akun.php`), serta cetak laporan PDF (`cetak_laporan.php`).

## Cara Menjalankan di Lokal (XAMPP)
1. Salin folder proyek ke direktori `htdocs/spk-kuliner`.
2. Jalankan **Apache** dan **MySQL** di XAMPP, buat database bernama `db_spk_kuliner`, lalu impor file `database/db_spk_kuliner.sql`.
3. Pastikan Python 3 terpasang beserta pustaka `scikit-learn`, `joblib`, `pandas`, dan `numpy`.
4. Buka `http://localhost/spk-kuliner/` melalui browser.
