# Lembar keputusan privasi dan retensi

Status: menunggu keputusan pemilik proyek. Ini inventaris dan lembar keputusan internal, bukan kebijakan privasi publik atau pernyataan kepatuhan hukum.

## Data yang disimpan aplikasi

| Kelompok data | Contoh field/record | Kegunaan produk |
|---|---|---|
| Akun | Nama, email, hash kata sandi, waktu verifikasi | Login, profil, dan pemisahan akses |
| Sesi aplikasi | Session ID, user ID, payload session, alamat IP/user agent sesuai driver | Menjaga login dan token keamanan |
| Konsultasi | User ID, waktu mulai/kirim, versi knowledge base, status | Riwayat dan pengikatan konsultasi pada versi aturan |
| Jawaban | ID gejala, label/CF pengguna, pertanyaan snapshot | Menjelaskan jawaban historis dan reproduksi hasil |
| Hasil/evidence | Hipotesis snapshot, CF, MB/MD, langkah hitung, sumber snapshot | Menjelaskan dan mereproduksi indikasi historis |
| Saran snapshot | Teks dan status keselamatan saat hasil dibuat | Menjaga tampilan hasil lama tetap konsisten |
| Audit admin | Pelaku, aksi, entitas, alasan, before/after JSON, waktu | Akuntabilitas perubahan sistem |
| Operasional | Log aplikasi, backup database, artefak deployment | Pemecahan masalah dan pemulihan |

## Keputusan pemilik yang diperlukan

| ID | Keputusan | Pilihan yang perlu ditetapkan | Status |
|---|---|---|---|
| PRIV-01 | Riwayat konsultasi | Simpan selama akun aktif; batasi sejumlah bulan setelah selesai; atau kebijakan lain | BELUM DIPUTUSKAN |
| PRIV-02 | Penghapusan akun | Hapus akun dan konsultasi terkait; anonimkan identitas tetapi pertahankan statistik; atau kebijakan lain. Tentukan perlakuan audit dan hasil snapshot | BELUM DIPUTUSKAN |
| PRIV-03 | Log aplikasi dan audit | Retensi terpisah untuk log teknis dan audit admin; tentukan siapa yang boleh melihat | BELUM DIPUTUSKAN |
| PRIV-04 | Backup | Frekuensi, lokasi, enkripsi, masa simpan, akses, serta prosedur penghapusan | BELUM DIPUTUSKAN |
| PRIV-05 | Pemberitahuan pengguna | Isi dan lokasi pemberitahuan tentang data akun, jawaban konsultasi, tujuan, retensi, dan cara meminta penghapusan | BELUM DIPUTUSKAN |
| PRIV-06 | Data teknis request | Tetapkan apakah IP/user agent disimpan di log/proxy, siapa yang mengakses, dan masa simpannya | BELUM DIPUTUSKAN |

## Catatan implementasi

- Saat ini aplikasi menyimpan riwayat konsultasi milik user dan audit perubahan admin. Formulir profil tidak menyediakan penghapusan akun; jangan menambahkan hard delete sebelum PRIV-02 ditetapkan.
- Backup membawa data akun, jawaban, hasil, evidence, dan audit. Retensi backup tidak boleh melebihi kebijakan yang disetujui tanpa alasan operasional yang jelas.
- Password disimpan sebagai hash. Password, token reset, `APP_KEY`, dan isi `.env` tidak boleh masuk log/audit/backup yang tidak terlindungi.
- Jangan menyebut kebijakan sebagai patuh regulasi sebelum ditinjau pihak yang kompeten. Keputusan pemilik ini tidak menggantikan tinjauan hukum bila dibutuhkan.

## Kriteria penutupan PRE-06

PRE-06 dapat ditutup setelah pemilik menetapkan semua keputusan PRIV-01 sampai PRIV-06, teks pemberitahuan pengguna disetujui, dan implementasi retensi/penghapusan yang diperlukan tercermin pada aplikasi, backup, dan log.
