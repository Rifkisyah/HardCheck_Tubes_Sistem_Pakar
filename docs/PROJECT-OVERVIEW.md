# Project Overview — HardCheck

## Tujuan

HardCheck direncanakan sebagai aplikasi web sistem pakar untuk membantu pengguna mengenali indikasi kerusakan perangkat keras komputer berdasarkan gejala yang mereka amati. Mesin inferensi memakai Certainty Factor (CF) dengan nilai MB/MD dari sumber penelitian yang sudah diaudit. Hasilnya adalah indikasi terurut dan penjelasan bukti, bukan probabilitas statistik atau kepastian kerusakan fisik.

Dokumen ini bersama [PRD](PRD.md), [arsitektur](ARCHITECTURE.md), [desain database](DATABASE.md), dan [desain CF](EXPERT-SYSTEM.md) menjadi acuan implementasi proyek. Status task tunggal yang otoritatif berada di [PROGRESS.md](PROGRESS.md); roadmap hanya menjelaskan urutan serta rincian task.

## Kondisi proyek saat discovery

- Laravel 13.44.1, PHP 8.3.30, Composer 2.9.5; Tailwind CSS 4 dan Vite tersedia.
- Aplikasi masih berupa kerangka Laravel: halaman welcome dan migrasi standar. Belum ada autentikasi, modul admin, basis pengetahuan, konsultasi, atau implementasi CF.
- Konfigurasi MySQL tersedia, tetapi koneksi ke `127.0.0.1:3306` gagal saat discovery. Kesiapan database menjadi prasyarat implementasi.
- Paket Laravel Boost sudah ada; `php artisan boost:install` belum dijalankan.
- Repository belum memiliki direktori `.git`; keputusan dan baseline version control perlu ditangani sebelum perubahan kode berkelanjutan.
- Tidak ada Livewire atau Alpine yang terpasang. Pilihan UI interaktif akan dikunci sebelum implementasi.
- Artefak audit data tersedia di `docs/datasets/dataset_kerusakan_dan_gejala.xlsx`; workbook review CF dibuat pada `outputs/cf-data-review-2026-12-01/dataset-cf-review.xlsx`.

## Landasan data dan keputusan

Sumber CF primer adalah Juan Kalyzta dan Mohammad Syafrullah (2023), “Sistem Pakar Diagnosa Kerusakan Komputer Dengan Algoritma Certainty Factor Pada Lab ICT Budi Luhur”, SKANIKA 6(1), hlm. jurnal 12–21. Audit mencocokkan 53 relasi MB/MD dengan Tabel 3, hlm. 15–16: seluruhnya cocok. Dataset terdiri dari 10 hipotesis, 33 gejala CF, dan 53 aturan; 47 aturan masuk cakupan hardware. K05 “OS Bermasalah” dan 6 relasinya adalah perangkat lunak dan tidak aktif di produk hardware. G20 belum memiliki relasi; jangan dibuatkan aturan tanpa sumber.

Skala pengguna pada rancangan awal mengikuti sembilan tingkat dari Tabel 4; alur konsultasi yang direvisi kini meminta user memilih gejala yang dialami, yang dipetakan ke CF_user `+1`, sementara gejala lain diabaikan. Aturan aktif yang sama menurunkan dugaan kerusakan secara otomatis dan menghasilkan trace. Rujukan Ma’mun tidak digabung karena hubungan faktanya dengan gejala pilihan belum terbukti setara.

## Pengguna dan peran

- **User**: berkonsultasi, melihat penjelasan dan riwayat konsultasinya sendiri, mengelola profil.
- **Admin**: mengelola data dan sumber pengetahuan, menyunting draft, menjalankan validasi, menerbitkan versi basis pengetahuan, melihat audit dan laporan.
- Tidak ada peran pakar/teknisi terpisah di versi awal. Admin tidak boleh mengarang bobot; perubahan aturan harus memiliki sumber dan jejak audit.

## Modul aplikasi

| Modul | Fitur utama |
|---|---|
| Autentikasi & akses | Daftar/login/reset sandi; role server-side; proteksi halaman dan aksi |
| Dashboard | Ringkasan konsultasi pengguna; ringkasan kelola basis pengetahuan untuk admin |
| Profil & akun | Profil sendiri; admin mengelola akun dan role terbatas |
| Komponen hardware | CRUD komponen/kategori dan status aktif |
| Hipotesis kerusakan | CRUD kode, nama, deskripsi, komponen, cakupan dan status |
| Gejala | CRUD kode, pertanyaan yang mudah diamati, status dan provenance |
| Solusi & keselamatan | Tindakan per hipotesis, tingkat kehati-hatian, review dan status publikasi |
| Sumber pengetahuan | Bibliografi, tabel/halaman, kutipan internal, tautan dan batas penggunaan |
| Basis pengetahuan | Versi draft/published/retired; matriks aturan MB/MD; validasi; preview dan publish |
| Input konsultasi | Checkbox gejala membuka pilihan tingkat keyakinan positif dari skala versi aktif; CF_user diambil di server |
| Konsultasi | Pilih gejala yang dialami, review, kirim, tampilkan hasil dan status proses |
| Inferensi CF | Hitung kontribusi dan gabung per hipotesis secara deterministik |
| Forward Chaining | Menurunkan dugaan kerusakan otomatis dari gejala yang dipilih dan menyimpan trace aturan; sumber saat ini hanya mencakup relasi langsung gejala → dugaan kerusakan |
| Hasil & penjelasan | Urutan indikasi positif, rincian bukti, keterbatasan dan saran aman |
| Riwayat | Daftar/detail konsultasi milik pengguna dengan snapshot versi dan hasil |
| Audit & laporan | Jejak perubahan admin; ringkasan data, konsultasi dan validasi |

## Batasan awal

Tidak ada pemindaian otomatis, pembacaan sensor, perbaikan jarak jauh, atau konfirmasi fisik komponen rusak. Forward Chaining dimulai otomatis dari gejala terpilih; CF tetap dihitung sesuai rumusnya. Fakta perantara dan aturan gabungan hanya boleh ditambahkan jika ada sumber yang tervalidasi. Tindakan berisiko—terutama instruksi jumper PSU atau penggantian komponen—tidak boleh ditampilkan sebelum ditinjau teknisi kompeten. Hindari instruksi membuka PSU atau menyentuh rangkaian bertegangan.

## Definisi berhasil

Versi pertama siap dipakai ketika akun admin/user dan pembatasan akses berfungsi; data aturan hanya berasal dari sumber tervalidasi; versi knowledge base dapat diterbitkan dengan audit; kalkulasi CF konsisten dan dapat dijelaskan; pengguna menerima hasil yang aman dan memahami keterbatasannya; seluruh hasil dapat direproduksi dari snapshot versi yang digunakan.
