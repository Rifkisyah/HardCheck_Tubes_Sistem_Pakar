# Product Requirement Document (PRD)

## 1. Tujuan produk

HardCheck membantu pengguna mencari indikasi awal kerusakan hardware dari gejala yang mereka alami. Sistem menggunakan CF untuk mengurutkan kemungkinan dan Forward Chaining untuk membentuk fakta kerusakan dari relasi gejala yang aktif.

## 2. Peran dan kebutuhan

- **User** ingin memilih gejala dengan bahasa sehari-hari, menyatakan tingkat keyakinan, serta melihat dan membuka hasil konsultasi sebelumnya.
- **Admin** ingin menambah komponen, kerusakan, gejala, dan menghubungkan banyak gejala ke kerusakan dengan bobot yang sesuai.

## 3. Cakupan

### Termasuk

- Autentikasi admin/user, profil, pembatasan akses, dan riwayat konsultasi milik user.
- CRUD komponen, kerusakan, dan gejala.
- Relasi banyak-ke-banyak gejala dan kerusakan dengan bobot CF pakar tersendiri per pasangan.
- Pemilihan gejala, pencarian, pilihan tingkat pengalaman, perhitungan CF dan Forward Chaining otomatis.
- Snapshot jawaban, evidence, hasil, dan saran agar riwayat lama tidak berubah ketika katalog diedit.

### Tidak termasuk

Pemindaian otomatis, sensor, probabilitas statistik, akun teknisi terpisah, sumber pengetahuan di admin, versi basis pengetahuan, proses publish, dan audit perubahan.

## 4. Persyaratan fungsional

| ID | Persyaratan | Kriteria penerimaan |
|---|---|---|
| FR-01 | Role admin/user | Role ditetapkan server-side; user tidak dapat memanggil route admin |
| FR-02 | Akun dan profil | Daftar/login/reset/profil berfungsi; sandi di-hash; registrasi publik selalu membuat user |
| FR-03 | Komponen | Admin dapat menambah dan mengubah komponen; kode unik; status aktif jelas |
| FR-04 | Kerusakan | Admin dapat menambah kerusakan di bawah komponen dan mengubah data/statusnya |
| FR-05 | Gejala | Admin dapat menambah dan mengubah deskripsi gejala yang dapat diamati |
| FR-06 | Hubungan kerusakan–gejala | Admin dapat menghubungkan banyak gejala ke satu kerusakan, memberi bobot `[-1,1]`, mengubah status/bobot, dan melepas relasi; pasangan tidak boleh duplikat |
| FR-07 | Pemilihan user | Checkbox membuka kartu tingkat pengalaman; pilihan naik ke atas sesuai urutan centang; pencarian tidak menghapus pilihan |
| FR-08 | Hitung CF | CF_user dipetakan dari pilihan yang diizinkan server-side; CF pakar dibaca dari relasi katalog; formula dan urutan stabil |
| FR-09 | Forward Chaining | Gejala pilihan memicu fakta kerusakan turunan otomatis; tidak ada pilihan pemeriksaan tambahan |
| FR-10 | Hasil dan riwayat | Hasil dan jawaban hanya dapat dibuka pemilik; snapshot tetap terbaca setelah katalog berubah |
| FR-11 | Saran aman | Hanya saran aktif, approved, dan safe yang bisa ditampilkan; arahan membuka PSU/jumper tidak boleh muncul |

## 5. Data dan relasi

- Komponen `1—N` kerusakan.
- Kerusakan `N—N` gejala lewat `damage_symptom_rules`; tabel ini menyimpan `cf_expert` dan status aktif per pasangan.
- User `1—N` sesi konsultasi; sesi `1—N` jawaban dan hasil; hasil `1—N` evidence dan snapshot saran.
- Tingkat pengalaman positif disediakan oleh `AnswerScaleLabel` di server, bukan tabel yang dikelola admin.
- Versi sesi, tabel sumber, tabel audit, serta tabel opsi skala berversi dihapus oleh migration penyederhanaan.

## 6. Halaman aplikasi

| Area | Halaman |
|---|---|
| Publik | Welcome, daftar, login, lupa/reset sandi |
| User | Dashboard, konsultasi, hasil, riwayat, profil |
| Admin | Dashboard ringkas, kelola komponen/kerusakan/gejala/relasinya, daftar akun dan role |

## 7. Alur kerja

### Admin

Login → tambah komponen → tambah kerusakan → hubungkan satu atau beberapa gejala → masukkan bobot hubungan → aktifkan relasi. Admin dapat menambah gejala dari katalog, lalu menggunakannya pada lebih dari satu kerusakan.

### User

Login → mulai konsultasi → centang gejala → pilih tingkat pengalaman untuk tiap gejala → periksa ringkasan → kirim → lihat indikasi kerusakan.

### CF dan Forward Chaining

1. Server hanya menampilkan gejala aktif yang terhubung pada relasi aktif ke kerusakan dan komponen aktif.
2. Setiap gejala yang dicentang memerlukan satu pilihan tingkat pengalaman positif. Server memetakan nilai dan label dari daftar pilihan yang ditetapkan aplikasi.
3. Server mengambil bobot CF pakar dari `damage_symptom_rules`; browser tidak mengirim bobot pakar.
4. Hitung `CF_evidence = CF_user × CF_expert`, lalu gabungkan per kerusakan menggunakan rumus CF bertanda yang sudah ditetapkan.
5. Forward Chaining berjalan otomatis dari gejala terpilih ke kerusakan terkait. Hasil CF tetap menjadi dasar skor indikasi.
6. Simpan jawaban, evidence, hasil, trace, dan saran snapshot dalam satu transaksi.

## 8. Persyaratan mutu

Validasi server, CSRF, Blade escaping, autentikasi/otorisasi, pemisahan data per user, fokus keyboard, layout responsif, Bahasa Indonesia lugas, dan transaksi untuk penyimpanan hasil. Hasil merupakan indikasi awal dan bukan jaminan.

## 9. Kriteria implementasi

Pekerjaan dianggap selesai setelah CRUD katalog dan relasi berjalan, migration data lama berhasil diterapkan, konsultasi memakai relasi langsung, riwayat lama tetap terbaca, serta pemeriksaan alur dan otorisasi diselesaikan sesuai status di [PROGRESS.md](PROGRESS.md).
