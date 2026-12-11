# Project Overview — HardCheck

HardCheck membantu pengguna mengenali kemungkinan kerusakan hardware dari gejala yang mereka amati. Sistem menghitung indikasi dengan Certainty Factor dan menurunkan fakta kerusakan dari gejala pilihan. Hasil adalah panduan awal, bukan kepastian kerusakan fisik atau probabilitas statistik.

## Peran

- **User** memulai konsultasi, memilih gejala dan tingkat pengalaman, membaca hasil, serta membuka riwayat miliknya.
- **Admin** mengelola komponen, kerusakan, gejala, hubungan gejala dengan kerusakan, serta aturan gejala-ke-gejala. Tidak ada modul sumber, versi basis pengetahuan, publish, atau audit perubahan.

## Modul dan fitur

| Modul | Fitur |
|---|---|
| Akun dan akses | Daftar, login, reset sandi, profil, role admin/user, proteksi kepemilikan sesi |
| Komponen hardware | Tambah, edit, aktif/nonaktif, hapus saat tidak memiliki kerusakan terkait |
| Kerusakan | Tambah/edit kerusakan, pilih komponen, aktif/nonaktif, hapus saat hubungan dan solusi terkait sudah dilepas |
| Gejala | Tambah/edit gejala dengan bahasa yang mudah diamati, aktif/nonaktif, hapus setelah relasi dan aturan terkait dibersihkan |
| Hubungan gejala | Hubungkan beberapa gejala ke satu kerusakan, atur bobot CF per pasangan, ubah status, lepaskan/hapus hubungan |
| Aturan gejala | Atur satu atau beberapa gejala syarat, gejala kesimpulan, bobot aturan, dan status; aturan dapat membentuk rantai fakta |
| Solusi | Tulis, edit, hapus, dan tinjau panduan untuk kerusakan; hanya solusi aman, disetujui, dan aktif yang disalin ke hasil user |
| Konsultasi | Cari gejala, urutan gejala terpilih, pilihan tingkat pengalaman, kirim jawaban |
| Inferensi CF dan Forward Chaining | Hitung hasil di server, gabungkan bukti, turunkan fakta kerusakan dari relasi aktif |
| Hasil dan riwayat | Tampilkan indikasi dan skor mudah dipahami; simpan snapshot untuk riwayat user |

## Relasi data

Satu komponen dapat memiliki banyak kerusakan. Satu kerusakan dapat memiliki banyak gejala. Gejala dapat digunakan pada lebih dari satu kerusakan karena dataset menggunakan gejala yang sama untuk membandingkan beberapa kemungkinan. Setiap pasangan kerusakan–gejala memiliki bobot CF pakar sendiri.

## Alur admin

Login → tambah komponen bila belum ada → tambah kerusakan pada komponen → pilih gejala yang sesuai → masukkan bobot hubungan → tambahkan aturan gejala yang telah diverifikasi → isi solusi pada kerusakan terkait. Solusi hanya bisa ditampilkan setelah ditinjau teknisi, dinyatakan aman, disetujui, lalu diaktifkan. Data komponen hanya bisa dihapus setelah data kerusakan turunannya dibersihkan; data kerusakan/gejala juga mengharuskan hubungan dan solusi/aturan terkait dibersihkan lebih dulu. Perubahan katalog berlaku pada konsultasi baru; hasil lama tetap memakai snapshot.

## Alur user dan perhitungan

Login → mulai konsultasi → pilih gejala → tentukan seberapa yakin mengalami tiap gejala → kirim → server menerapkan aturan gejala berulang kali, lalu menghitung indikasi kerusakan → user membaca temuan gejala dan kemungkinan kerusakan. Angka CF, bobot admin, aturan internal, dan bukti perhitungan tidak ditampilkan di halaman user.

Skala positif yang ditampilkan adalah `0.4`, `0.6`, `0.8`, dan `1.0` dari skala proyek yang sudah ada. Nilai tersebut tetap berada di backend; user hanya melihat label bahasa sehari-hari. CF pakar berasal dari pasangan yang dikelola admin, bukan dari request browser.

## Batasan dan status penerapan

Sistem tidak memindai komputer atau mengonfirmasi kerusakan fisik. Saran berisiko tetap dibatasi. Aturan inferensi awal tidak diisi otomatis karena belum ada relasi hardware terverifikasi yang disepakati. Status implementasi dan QA tunggal ada di [PROGRESS.md](PROGRESS.md).
