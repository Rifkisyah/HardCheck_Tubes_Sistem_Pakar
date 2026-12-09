# Project Overview — HardCheck

HardCheck membantu pengguna mengenali kemungkinan kerusakan hardware dari gejala yang mereka amati. Sistem menghitung indikasi dengan Certainty Factor dan menurunkan fakta kerusakan dari gejala pilihan. Hasil adalah panduan awal, bukan kepastian kerusakan fisik atau probabilitas statistik.

## Peran

- **User** memulai konsultasi, memilih gejala dan tingkat pengalaman, membaca hasil, serta membuka riwayat miliknya.
- **Admin** mengelola komponen, kerusakan, gejala, dan hubungan gejala dengan kerusakan. Tidak ada modul sumber, versi basis pengetahuan, publish, atau audit perubahan.

## Modul dan fitur

| Modul | Fitur |
|---|---|
| Akun dan akses | Daftar, login, reset sandi, profil, role admin/user, proteksi kepemilikan sesi |
| Komponen hardware | Tambah, edit, aktif/nonaktif |
| Kerusakan | Tambah/edit kerusakan, pilih komponen, aktif/nonaktif |
| Gejala | Tambah/edit gejala dengan bahasa yang mudah diamati, aktif/nonaktif |
| Hubungan gejala | Hubungkan beberapa gejala ke satu kerusakan, atur bobot CF per pasangan, ubah status, lepaskan hubungan |
| Konsultasi | Cari gejala, urutan gejala terpilih, pilihan tingkat pengalaman, kirim jawaban |
| Inferensi CF dan Forward Chaining | Hitung hasil di server, gabungkan bukti, turunkan fakta kerusakan dari relasi aktif |
| Hasil dan riwayat | Tampilkan indikasi dan skor mudah dipahami; simpan snapshot untuk riwayat user |

## Relasi data

Satu komponen dapat memiliki banyak kerusakan. Satu kerusakan dapat memiliki banyak gejala. Gejala dapat digunakan pada lebih dari satu kerusakan karena dataset menggunakan gejala yang sama untuk membandingkan beberapa kemungkinan. Setiap pasangan kerusakan–gejala memiliki bobot CF pakar sendiri.

## Alur admin

Login → tambah komponen bila belum ada → tambah kerusakan pada komponen → pilih gejala yang sesuai → masukkan bobot hubungan → aktifkan hubungan dan kerusakan. Perubahan katalog langsung berlaku pada konsultasi baru. Hasil konsultasi lama tidak dihitung ulang karena nilai dan teksnya tersimpan sebagai snapshot.

## Alur user dan perhitungan

Login → mulai konsultasi → pilih gejala → tentukan seberapa yakin mengalami tiap gejala → kirim → server menghitung CF dan fakta turunan → user membaca kemungkinan kerusakan. Angka CF, bobot admin, aturan internal, dan bukti perhitungan tidak ditampilkan di halaman user.

Skala positif yang ditampilkan adalah `0.4`, `0.6`, `0.8`, dan `1.0` dari skala proyek yang sudah ada. Nilai tersebut tetap berada di backend; user hanya melihat label bahasa sehari-hari. CF pakar berasal dari pasangan yang dikelola admin, bukan dari request browser.

## Batasan dan status penerapan

Sistem tidak memindai komputer atau mengonfirmasi kerusakan fisik. Saran berisiko tetap dibatasi. Migration penyederhanaan telah disiapkan untuk memindahkan relasi aktif dan menghapus tabel metadata sumber/versi/audit lama, tetapi belum dijalankan pada MySQL lokal. Status implementasi dan QA tunggal ada di [PROGRESS.md](PROGRESS.md).
