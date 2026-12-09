# Progress Tracker — sumber status utama

Terakhir diperbarui: 2026-12-10. Dokumen ini adalah **satu-satunya sumber status task**. Roadmap menjelaskan fase, prioritas dan acceptance criteria; jika status bertentangan, status pada berkas ini yang berlaku. Setiap task yang selesai harus memperbarui status di sini, catatan di [CHANGELOG.md](CHANGELOG.md), dan dokumen teknis yang terdampak.

## Ringkasan

- Status task: 8 `COMPLETED`, 16 `IN PROGRESS`, 5 `BLOCKED`, 0 `NOT STARTED`.
- Tahap saat ini: penutupan implementasi dan persiapan operasi; runbook produksi tersedia, sementara QA dan rilis tertahan oleh arahan uji serta keputusan/review sebelum produksi.
- Konfigurasi skala lama: “Tidak Tahu / Tidak Yakin” bernilai CF_user 0; wizard saat ini memakai pilihan gejala dengan nilai +1.
- MySQL lokal `hardcheck` dapat diakses; migrasi inti dan seeder CF sudah berhasil dijalankan.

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
| AUTH-01 | P0 | Autentikasi dan role admin/user | IN PROGRESS | Reset sandi dan provisioning admin tersedia; pembuatan admin atomik dan diaudit tanpa mencatat password; daftar akun admin dapat dicari/filter; panduan lokal menjelaskan pembuatan admin dan login. Review alur auth ditunda sesuai arahan |
| AUTH-02 | P0 | Policy kepemilikan dan keamanan sesi | IN PROGRESS | Policy `DiagnosisSession` view/update terdaftar; role admin terakhir kini dilindungi lock transaksional. Uji otorisasi ditunda sesuai arahan |
| UI-01 | P1 | Layout publik, user dan admin responsif | IN PROGRESS | Navigasi responsif memberi user tautan langsung ke konsultasi; halaman awal, wizard, hasil dan halaman error 403/404/419/429/500/503 berbahasa Indonesia tersedia; review visual belum selesai |
| DASH-01 | P1 | Dashboard dan profil | IN PROGRESS | Dashboard user/admin dan navigasi responsif tersedia; kartu keselamatan user menjelaskan batas hasil serta larangan listrik dengan bahasa awam. Profil dapat memperbarui identitas dan kata sandi melalui verifikasi kata sandi saat ini, konfirmasi, serta throttle. Review visual dan uji ditunda sesuai arahan |
| KB-01 | P0 | Migrasi dan model domain | COMPLETED | Semua migrasi berhasil; migrasi inti dapat melanjutkan tabel kosong yang tertinggal dari kegagalan MySQL sebelumnya; indeks rule tervalidasi |
| KB-02 | P0 | CRUD master knowledge base | IN PROGRESS | CRUD komponen/hipotesis/gejala/sumber dan editor rule tersedia; solusi belum dikelola sambil menunggu review keselamatan |
| KB-03 | P0 | Draft, rule MB/MD dan skala berversi | IN PROGRESS | Draft dapat menyalin rule dan skala dari versi draft/published pilihan, termasuk status aktif, dengan audit sumber; perubahan terisolasi pada draft. Pemeriksaan implementasi ditunda sesuai arahan |
| KB-04 | P0 | Validator dan workflow publish | IN PROGRESS | Daftar versi dapat dicari/filter; review hanya menerima draft dan mengarahkan status published/retired kembali ke daftar dengan pesan jelas; validator/publish tetap atomik dan diaudit. Pemeriksaan ditunda sesuai arahan |
| KB-05 | P0 | Import/seed data terverifikasi | COMPLETED | Seeder berhasil; MySQL berisi 9 komponen, 9 hipotesis, 33 gejala, 47 rule, 9 opsi jawaban dan 1 versi draft |
| KB-06 | P0 | Review/approval tindakan solusi | BLOCKED | Ikuti PRE-05; tindakan belum ditinjau tidak ditampilkan |
| CF-01 | P0 | Kalkulator CF murni | IN PROGRESS | Implementasi signed CF dan jejak langkah dibuat; kapasitas `step_status` diperluas ke `LONGTEXT` agar rumus tidak terpotong. Menunggu verifikasi yang dilewati sesuai arahan |
| CON-01 | P0 | Wizard konsultasi dan validasi gejala | IN PROGRESS | User mencari gejala satu kolom; checkbox membuka kartu pilihan tingkat keyakinan positif dari skala versi aktif; opsi dan CF_user divalidasi server-side; gejala terpilih mengambang di atas sesuai urutan centang. Implementasi belum diuji sesuai arahan |
| CON-02 | P0 | Persistensi hasil, evidence dan snapshot | IN PROGRESS | Service menyimpan jawaban/evidence/hasil/trace inferensi otomatis dalam transaksi; `step_status` `LONGTEXT`; migrasi `forward_chaining_trace` sudah diterapkan pada database lokal; pengujian ditunda |
| CON-03 | P0 | Hasil dan penjelasan | IN PROGRESS | User melihat gejala awal, temuan baru, ringkasan proses, dan skor kekuatan indikasi 0–100 di daftar scrollable. Nilai CF asli, kode/isi aturan, sumber, trace teknis dan langkah hitung disembunyikan; pemeriksaan UI ditunda |
| FC-01 | P0 | Inferensi dan fakta turunan Forward Chaining | IN PROGRESS | Pohon sumber kedua penelitian didokumentasikan di REASONING-TREE.md. Gejala terpilih memicu relasi langsung CF; rantai fakta perantara menunggu aturan tervalidasi. Uji dilewati sesuai arahan |
| HIST-01 | P1 | Riwayat konsultasi | IN PROGRESS | Riwayat dibatasi ke sesi milik user, dapat difilter berdasarkan status, menampilkan versi/jumlah jawaban/indikasi positif, dan menyediakan tautan hasil atau lanjut konsultasi. Uji ditunda sesuai arahan |
| SEC-01 | P0 | Pemeriksaan checklist keamanan | IN PROGRESS | Penguatan role self-demotion/last-admin, audit provisioning, filter pencarian audit, header dasar, CSP production, HSTS HTTPS, dan cookie Secure production diterapkan. Checklist serta review konfigurasi deploy belum diselesaikan |
| QA-01 | P0 | Verifikasi kalkulator, alur, akses dan DB | BLOCKED | Uji lanjutan dilewati atas arahan pemilik; pembuka: izin melanjutkan test/QA end-to-end. Pemeriksaan terdahulu: migrasi/index, seed, smoke check CF dan halaman utama/Login/Daftar; alur submit dan otorisasi belum lengkap |
| OPS-01 | P1 | Deployment, backup dan monitoring | IN PROGRESS | Runbook produksi disiapkan; platform, domain, secret store, mail, backup/retensi, RPO/RTO, monitoring, dan rehearsal restore belum ditetapkan/dijalankan |
| REL-01 | P0 | Kesiapan rilis dan persetujuan pemilik | BLOCKED | Bergantung pada QA-01, PRE-05 review teknisi, PRE-06 keputusan privasi/retensi, kesiapan OPS-01, dan persetujuan rilis pemilik |

## Aturan pemeliharaan status

1. Ubah status hanya ketika ada bukti kemajuan/acceptance criterion, bukan berdasarkan rencana atau perkiraan.
2. Saat task selesai, isi bukti/catatan, tandai `COMPLETED`, perbarui roadmap bila rincian berubah, tambahkan entri CHANGELOG, serta perbarui dokumen domain terkait.
3. `BLOCKED` wajib memiliki penyebab dan tindakan pembuka; ketika blocker lepas, pindahkan ke `NOT STARTED` atau `IN PROGRESS` sesuai kondisi.
4. Pertahankan ID task stabil. Tambahkan task baru di kedua dokumen status dan roadmap.
5. Jangan menyebut fitur selesai jika hanya direncanakan atau terdokumentasi.
