# Product Requirement Document (PRD)

## 1. Ringkasan produk

HardCheck membantu pengguna menyaring indikasi kerusakan hardware komputer dari gejala yang mereka kenali. Aplikasi mengajukan pertanyaan, menerima tingkat keyakinan, menghitung CF per hipotesis, lalu menampilkan indikasi yang didukung aturan aktif beserta jejak hitung dan saran yang telah ditinjau.

## 2. Masalah dan sasaran

Pengguna sering sulit menghubungkan gejala dengan komponen yang mungkin bermasalah. Basis pengetahuan yang tidak terlacak juga berisiko memberi hasil yang tidak konsisten atau saran tidak aman. Sasaran produk: (1) menyusun pengetahuan sumber menjadi aturan yang dapat ditinjau, (2) memberi hasil CF yang konsisten dan dapat dijelaskan, (3) membatasi hasil pada cakupan data yang tersedia, dan (4) memisahkan hasil konsultasi antar akun.

## 3. Pengguna dan kebutuhan

- **User umum** ingin menjawab pertanyaan dengan bahasa sederhana, dapat menyatakan tidak yakin, melihat alasan hasil, dan mengakses konsultasi sebelumnya.
- **Admin** ingin mengelola master data dan aturan, mengetahui sumber setiap nilai, memvalidasi konsistensi dan keselamatan, lalu menerbitkan versi yang tidak mengubah hasil lama.

## 4. Ruang lingkup produk

### Dalam versi pertama

- Registrasi/login user, login admin yang role-nya ditetapkan secara aman, pengelolaan sesi dan profil.
- Master komponen, hipotesis kerusakan, gejala, solusi, sumber, aturan MB/MD, versi basis pengetahuan, skala jawaban.
- Konsultasi bertahap; input sembilan jawaban; tidak tahu = 0; jawaban yang tidak dipilih tidak dikirim sebagai bukti.
- Kalkulasi signed CF dan kombinasi per hipotesis; hasil berperingkat tanpa ambang diagnosis buatan.
- Rincian bukti, riwayat dan snapshot untuk reproduksibilitas.
- Audit perubahan pengetahuan, validasi dan status publish.

### Di luar versi pertama

Deteksi otomatis/IoT, diagnosis probabilistik/statistik, layanan teknisi, transaksi, chat, upload file pengguna, Forward Chaining, dan rekomendasi tindakan berisiko tanpa peninjauan ahli.

## 5. Persyaratan fungsional

| ID | Persyaratan | Kriteria penerimaan |
|---|---|---|
| FR-01 | Sistem membedakan user dan admin di server | User tidak dapat mengakses route/aksi admin dengan URL langsung atau manipulasi request |
| FR-02 | User dapat membuat akun, login, logout, dan mengelola profil | Validasi, hashing sandi, sesi dan feedback tersedia; ganti sandi memverifikasi sandi saat ini, mewajibkan konfirmasi, dan dibatasi percobaannya; pendaftaran publik tidak memberi role admin |
| FR-03 | Admin mengelola master data | CRUD tervalidasi, kode unik, relasi terjaga, data yang sudah dipakai tidak hilang tanpa kebijakan |
| FR-04 | Admin menyusun knowledge base draft | Draft dapat dimulai kosong dengan skala default atau menyalin rule/skala dari draft/published; rule memiliki gejala, hipotesis, MB, MD dan provenance; nilai di luar [0,1] ditolak; perubahan draft tidak mengubah versi sumber |
| FR-05 | Admin mengelola, memvalidasi dan menerbitkan versi | Daftar versi dapat dicari menurut kode/catatan/pembuat dan difilter status; admin melihat ringkasan dan blocker sebelum publish; publish hanya tersedia setelah validasi lulus, divalidasi ulang secara atomik, dan dicatat dalam audit |
| FR-06 | User mengisi konsultasi | Jika belum ada versi published, dashboard menjelaskan konsultasi belum tersedia dan tidak menawarkan CTA aktif. Jika tersedia, wizard menampilkan satu gejala per langkah; pilihan disusun satu kolom dan memakai kalimat yang merujuk ke gejala, tanpa mengubah nilai CF_user; pertanyaan dapat dilewati tanpa kontribusi; Tidak Tahu = 0; semua pilihan dapat ditinjau sebelum kirim dan submit ganda dicegah saat penghitungan |
| FR-07 | Sistem menghitung CF | Kalkulasi dilakukan server-side dari versi aktif dan input tervalidasi; urutan stabil; angka presisi tidak dibulatkan sebelum tampilan |
| FR-08 | Sistem menjelaskan hasil | Per hipotesis ada nilai, urutan, bukti dan kontribusi; snapshot jawaban termasuk pilihan netral ditampilkan terpisah; tidak menyebut nilai sebagai probabilitas |
| FR-09 | User melihat riwayat sendiri | Daftar/detail dibatasi ke pemilik; filter status, ringkasan jumlah jawaban/indikasi, dan tautan hasil/lanjut tersedia; snapshot basis pengetahuan membuat hasil lama tetap dapat dijelaskan |
| FR-10 | Admin meninjau audit/laporan | Perubahan menyertakan pelaku, waktu, entitas dan nilai sebelum/sesudah; admin dapat mencari/filter menurut aksi/jenis data dan pagination mempertahankan filter; log tidak membocorkan rahasia |
| FR-11 | Saran keselamatan dikendalikan | Hanya tindakan yang lolos review dapat muncul; peringatan dan batas tindakan terlihat dekat dengan saran |
| FR-12 | Admin menemukan akun untuk mengelola role | Daftar akun mendukung pencarian nama/email, filter role, pagination yang mempertahankan filter, serta empty state; perubahan role tetap memerlukan alasan dan audit |

## 6. Persyaratan nonfungsional

- **Keamanan**: least privilege, CSRF, validasi server, escaping output, pembatasan akses per record, rate limit autentikasi dan submit konsultasi.
- **Keterlacakan**: simpan versi knowledge base, input, parameter dan kontribusi hitung sebagai snapshot.
- **Konsistensi**: kombinasi memakai urutan tetap dan transaksi database untuk publish serta simpan hasil.
- **Aksesibilitas**: seluruh alur dapat digunakan keyboard; label form jelas; fokus dan kontras terlihat; kesalahan tidak hanya memakai warna.
- **Responsif**: mendukung layar ponsel dan desktop tanpa tabel admin memotong kontrol penting.
- **Bahasa**: antarmuka dan pesan pengguna menggunakan Bahasa Indonesia yang lugas.
- **Privasi**: kumpulkan data profil minimum; user hanya mengakses konsultasi sendiri; kebijakan retensi perlu disepakati sebelum rilis.

## 7. Daftar halaman aplikasi

| Area | Halaman |
|---|---|
| Publik | Welcome/informasi, registrasi, login, lupa/reset sandi |
| User | Dashboard, mulai konsultasi, wizard pertanyaan, review jawaban, hasil, daftar riwayat, detail riwayat, profil |
| Admin | Dashboard; daftar/form komponen; daftar/form hipotesis; daftar/form gejala; daftar/form solusi; daftar/form sumber; versi knowledge base; matriks/form aturan; pratinjau validasi dan publish; skala jawaban; akun/role; audit log; laporan |

Semua halaman admin memerlukan autentikasi dan otorisasi admin. Halaman hasil/riwayat memerlukan autentikasi user serta pemeriksaan kepemilikan.

## 8. Alur kerja

### Admin

Draft baru dapat dimulai kosong atau menyalin aturan dan skala dari versi draft/published yang dipilih. Sumber audit disimpan dan hasil salinan terpisah dari versi sumber.

Login → buka draft versi baru → periksa sumber → kelola komponen, hipotesis, gejala, solusi dan aturan MB/MD → jalankan validasi sumber/rentang/duplikasi/cakupan/keselamatan → tinjau preview perbedaan → publish satu transaksi → versi aktif berubah dan audit tercatat. Versi lama tetap tersedia untuk hasil historis.

### User

Daftar/login → dashboard → mulai konsultasi (versi aktif ditetapkan) → jawab gejala yang tersedia dengan tingkat keyakinan atau Tidak Tahu → tinjau jawaban → kirim → sistem hitung dan simpan → baca indikasi, alasan, keterbatasan serta tindakan aman → buka riwayat kapan saja.

### Konsultasi dan CF

1. Server mengikat sesi ke versi knowledge base published saat konsultasi dimulai.
2. Jawaban berlabel dikonversi ke CF_user: `[-1.0, -0.8, -0.6, -0.4, 0, +0.4, +0.6, +0.8, +1.0]`. “Tidak Tahu” adalah 0; gejala tidak dijawab tidak menghasilkan kontribusi.
3. Server mengambil CF_pakar terpercaya dari aturan versi itu (`MB - MD`), bukan dari request browser.
4. Setiap bukti: `CF_evidence = CF_user × CF_pakar`.
5. Bukti digabung per hipotesis dengan rumus signed CF dan urutan deterministik. Konflik sempurna +1/-1 ditandai sebagai konflik; tidak dipaksa menjadi angka.
6. Hasil positif diurutkan menurun. Tidak ada threshold yang dikarang; jika tidak ada bukti positif yang bermakna, hasil menyatakan informasi belum cukup.
7. Simpan jawaban, versi, kontribusi, langkah kombinasi, hasil, dan snapshot saran. Tampilkan bahwa hasil adalah indikasi berbasis pengetahuan.

## 9. Metrik dan kriteria rilis

Metrik operasional: jumlah konsultasi selesai/gagal, distribusi hasil dan status validasi. Jangan mengukur “akurasi diagnosis” tanpa gold standard dan evaluasi klinis/teknis yang memadai. Rilis memerlukan seluruh kriteria keberhasilan pada task P0/P1 terkait di [Development Roadmap](DEVELOPMENT-ROADMAP.md), persetujuan rancangan, kesiapan database, serta peninjauan saran berisiko.
