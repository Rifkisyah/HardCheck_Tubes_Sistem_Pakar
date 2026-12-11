# Progress Tracker — sumber status utama

Terakhir diperbarui: 2026-12-11. Dokumen ini adalah **satu-satunya sumber status task**. Roadmap menjelaskan fase, prioritas dan acceptance criteria; jika status bertentangan, status pada berkas ini yang berlaku. Setiap task yang selesai harus memperbarui status di sini, catatan di [CHANGELOG.md](CHANGELOG.md), dan dokumen teknis yang terdampak.

## Ringkasan

- Status task: 8 `COMPLETED`, 16 `IN PROGRESS`, 5 `BLOCKED`, 0 `NOT STARTED`.
- Tahap saat ini: solusi sumber telah dimuat sebagai draft aman untuk ditinjau; pemetaan Forward Chaining antarpenelitian belum memiliki relasi setara, sehingga tidak ada aturan sumber yang diarang.
- Tingkat pengalaman user memakai empat nilai positif dari skala yang sudah ada; nilai disimpan server-side dan tidak ditampilkan.
- Migration penyederhanaan, aturan Forward Chaining, FK snapshot gejala, dan catatan review solusi sudah diterapkan pada database lokal `hardcheck`; 47 hubungan gejala–kerusakan tersedia dan delapan solusi sumber diimpor dalam status pending/nonaktif. Jawaban historis tetap mempertahankan teks saat gejala dihapus.

## Status task otoritatif

| ID | Prioritas | Task | Status | Catatan / bukti / pembuka blocker |
|---|---|---|---|---|
| PLAN-01 | P0 | Project Discovery dan baseline aplikasi | COMPLETED | Baseline Laravel dan kondisi repo didokumentasikan di PROJECT-OVERVIEW.md |
| PLAN-02 | P0 | Audit data sumber dan keputusan CF | COMPLETED | 53 relasi cocok; K05 dikecualikan; unknown=0; detail EXPERT-SYSTEM.md |
| PLAN-03 | P0 | Project Planning docs untuk review pemilik | COMPLETED | Disetujui pemilik untuk melanjutkan implementasi pada 2026-12-01 |
| PRE-01 | P0 | Pulihkan koneksi database MySQL lokal | COMPLETED | Koneksi `hardcheck` pada 127.0.0.1:3306 terverifikasi melalui `db:show`; migrasi dilanjutkan pada 2026-12-01 |
| PRE-02 | P0 | Tetapkan baseline Git | BLOCKED | `.git` belum ditemukan di root; pembuka: inisialisasi repository/keputusan remote |
| PRE-03 | P0 | Jalankan Laravel Boost dan baca panduan hasil | COMPLETED | Guidelines dipasang; AGENTS hasil instalasi dibaca. Sinkronisasi skills terhalang akses tulis `.agents/skills` |
| PRE-04 | P0 | Putuskan stack interaktif dan setup auth | COMPLETED | Pilihan: Blade + controller/session auth + Tailwind v4, tanpa dependensi UI/auth tambahan |
| PRE-05 | P0 | Review teknis tindakan troubleshooting | BLOCKED | Pembuka: review teknisi kompeten; jumper PSU dikarantina |
| PRE-06 | P1 | Sepakati privasi dan retensi | IN PROGRESS | Lembar keputusan dan inventaris data tersedia di PRIVACY-RETENTION-DECISIONS.md; menunggu keputusan pemilik PRIV-01..06 sebelum kebijakan/retensi diimplementasikan |
| AUTH-01 | P0 | Autentikasi dan role admin/user | IN PROGRESS | Reset sandi dan provisioning admin tersedia; daftar akun dapat dicari/filter; panduan lokal menjelaskan pembuatan admin dan login. Review alur auth ditunda |
| AUTH-02 | P0 | Policy kepemilikan dan keamanan sesi | IN PROGRESS | Policy `DiagnosisSession` view/update terdaftar; role admin terakhir kini dilindungi lock transaksional. Uji otorisasi ditunda sesuai arahan |
| UI-01 | P1 | Layout publik, user dan admin responsif | IN PROGRESS | Navigasi responsif memberi user tautan langsung ke konsultasi; halaman awal, wizard, hasil dan halaman error 403/404/419/429/500/503 berbahasa Indonesia tersedia; review visual belum selesai |
| DASH-01 | P1 | Dashboard dan profil | IN PROGRESS | Dashboard user/admin dan navigasi responsif tersedia; kartu keselamatan user menjelaskan batas hasil serta larangan listrik dengan bahasa awam. Profil dapat memperbarui identitas dan kata sandi melalui verifikasi kata sandi saat ini, konfirmasi, serta throttle. Review visual dan uji ditunda sesuai arahan |
| KB-01 | P0 | Migrasi dan model domain langsung | COMPLETED | Migration diterapkan pada database `hardcheck`; 47 relasi dipindahkan; tabel, indeks unik pasangan, bobot CF, dan foreign key terverifikasi |
| KB-02 | P0 | CRUD komponen, kerusakan, gejala dan relasi | IN PROGRESS | Modul terpisah dan penghapusan berurutan tersedia; dependensi mencegah penghapusan yang merusak relasi, snapshot jawaban tetap disimpan; pemeriksaan alur ditunda |
| KB-03 | P0 | Hapus sumber, versi, skala tabel, dan audit | COMPLETED | Tabel/kolom metadata lama dihapus oleh migration yang sudah diterapkan pada database `hardcheck` |
| KB-04 | P0 | Dashboard dan alur katalog admin sederhana | IN PROGRESS | Dashboard mengarah ke modul terpisah; daftar kerusakan dan gejala memiliki container scroll; kontrol bobot/status/simpan/lepas disusun sejajar; pemeriksaan browser ditunda |
| KB-05 | P0 | Seeder katalog dan relasi langsung | IN PROGRESS | Seeder sudah diarahkan ke relasi langsung; belum dijalankan setelah migration baru |
| KB-06 | P0 | Review/approval tindakan solusi | BLOCKED | Delapan tindakan workbook (K01–K04, K07–K10) tersedia sebagai draft dengan catatan review; K05 di luar cakupan dan K06 jumper tidak diimpor. Admin dapat mengelola solusi, tetapi aktivasi aman tetap menunggu tinjauan teknisi sesuai PRE-05 |
| CF-01 | P0 | Kalkulator CF murni | IN PROGRESS | Implementasi signed CF dan jejak langkah dibuat; kapasitas `step_status` diperluas ke `LONGTEXT` agar rumus tidak terpotong. Menunggu verifikasi yang dilewati sesuai arahan |
| CON-01 | P0 | Wizard konsultasi dan validasi gejala | IN PROGRESS | User mencari gejala satu kolom; checkbox membuka kartu tingkat pengalaman; pilihan divalidasi server-side; gejala terpilih naik sesuai urutan centang. Implementasi belum diuji |
| CON-02 | P0 | Persistensi hasil, evidence dan snapshot | IN PROGRESS | Service menyimpan jawaban/evidence/hasil/trace inferensi otomatis dalam transaksi; `step_status` `LONGTEXT`; migrasi `forward_chaining_trace` sudah diterapkan pada database lokal; pengujian ditunda |
| CON-03 | P0 | Hasil dan penjelasan | IN PROGRESS | User melihat gejala awal, temuan baru, ringkasan proses, dan skor kekuatan indikasi 0–100 di daftar scrollable. Nilai CF asli, bobot admin, trace teknis dan langkah hitung disembunyikan; pemeriksaan UI ditunda |
| FC-01 | P0 | Inferensi dan fakta turunan Forward Chaining | IN PROGRESS | Operator AND/OR tersedia; aturan aktif `G25 ATAU G28 → G05` tersimpan dengan CF aturan 1.0 dan mengambil keyakinan premis tertinggi agar kesimpulan tidak ganda. Label admin memakai presenter gejala user; pencarian tersedia pada syarat dan kesimpulan. Rule ini rekomendasi implementasi yang diminta pemilik, bukan rule eksplisit penelitian. Uji/browser dilewati sesuai arahan |
| HIST-01 | P1 | Riwayat konsultasi | IN PROGRESS | Riwayat dibatasi ke sesi milik user, dapat difilter berdasarkan status, menampilkan jumlah jawaban/indikasi positif, dan menyediakan tautan hasil atau lanjut; tidak menampilkan versi. Uji ditunda |
| SEC-01 | P0 | Pemeriksaan checklist keamanan | IN PROGRESS | Proteksi role/ownership, header dasar, CSP production, HSTS HTTPS, dan cookie Secure production diterapkan. Checklist serta review konfigurasi deploy belum diselesaikan; sistem tidak menyimpan audit perubahan |
| QA-01 | P0 | Verifikasi kalkulator, alur, akses dan DB | BLOCKED | Uji lanjutan dilewati atas arahan pemilik; pembuka: izin melanjutkan test/QA end-to-end. Pemeriksaan terdahulu: migrasi/index, seed, smoke check CF dan halaman utama/Login/Daftar; alur submit dan otorisasi belum lengkap |
| OPS-01 | P1 | Deployment, backup dan monitoring | IN PROGRESS | Runbook produksi disiapkan; platform, domain, secret store, mail, backup/retensi, RPO/RTO, monitoring, dan rehearsal restore belum ditetapkan/dijalankan |
| REL-01 | P0 | Kesiapan rilis dan persetujuan pemilik | BLOCKED | Bergantung pada QA-01, PRE-05 review teknisi, PRE-06 keputusan privasi/retensi, kesiapan OPS-01, dan persetujuan rilis pemilik |

## Aturan pemeliharaan status

1. Ubah status hanya ketika ada bukti kemajuan/acceptance criterion, bukan berdasarkan rencana atau perkiraan.
2. Saat task selesai, isi bukti/catatan, tandai `COMPLETED`, perbarui roadmap bila rincian berubah, tambahkan entri CHANGELOG, serta perbarui dokumen domain terkait.
3. `BLOCKED` wajib memiliki penyebab dan tindakan pembuka; ketika blocker lepas, pindahkan ke `NOT STARTED` atau `IN PROGRESS` sesuai kondisi.
4. Pertahankan ID task stabil. Tambahkan task baru di kedua dokumen status dan roadmap.
5. Jangan menyebut fitur selesai jika hanya direncanakan atau terdokumentasi.
