# Development Roadmap

Status task yang terkini hanya ditetapkan dalam [PROGRESS.md](PROGRESS.md). Status di tabel ini disinkronkan pada 2026-12-10 dan harus diperbarui bersama `PROGRESS.md` jika berubah. Arti status: `NOT STARTED` belum dikerjakan; `IN PROGRESS` sedang dikerjakan/menunggu keputusan review; `BLOCKED` terhenti oleh dependensi yang disebut; `COMPLETED` kriteria task telah dipenuhi.

## Fase 0 — Discovery dan Project Planning

| ID | Prioritas | Task | Status | Kriteria keberhasilan |
|---|---|---|---|---|
| PLAN-01 | P0 | Project Discovery dan baseline aplikasi | COMPLETED | Framework, dependensi, halaman, database config dan kekosongan implementasi tercatat di Overview |
| PLAN-02 | P0 | Audit data sumber dan keputusan CF | COMPLETED | 53 pasangan MB/MD cocok; 6 rule K05 dikecualikan; Tidak Tahu=0 tercatat; risiko solusi dikarantina |
| PLAN-03 | P0 | Project Planning docs untuk review pemilik | COMPLETED | Sepuluh dokumen disetujui pemilik pada 2026-12-01 |

## Fase 1 — Prasyarat implementasi

| ID | Prioritas | Task | Status | Kriteria keberhasilan |
|---|---|---|---|---|
| PRE-01 | P0 | Pulihkan koneksi database MySQL lokal | COMPLETED | `db:show` terhubung ke `hardcheck`; koneksi dan akses migrasi lokal terverifikasi |
| PRE-02 | P0 | Tetapkan baseline Git | BLOCKED | Repository dan strategi remote/branch disepakati; saat discovery `.git` belum ada |
| PRE-03 | P0 | Jalankan panduan Laravel Boost dan baca AGENTS baru | COMPLETED | Boost guidelines berhasil dipasang dan AGENTS baru dibaca; sinkronisasi skill ditolak filesystem read-only |
| PRE-04 | P0 | Putuskan stack interaktif dan setup auth | COMPLETED | Dipilih Blade + controller/session auth + Tailwind v4, tanpa dependensi UI baru |
| PRE-05 | P0 | Review teknis tindakan troubleshooting | BLOCKED | Teknisi kompeten menandatangani tindakan aman; saran jumper PSU tetap disembunyikan sampai lolos |
| PRE-06 | P1 | Sepakati kebijakan privasi dan retensi | IN PROGRESS | Inventaris data dan lembar keputusan PRIV-01..06 tersedia; keputusan pemilik diperlukan sebelum kebijakan dan implementasi retensi/penghapusan dapat ditutup |

## Fase 2 — Fondasi dan autentikasi

| ID | Prioritas | Task | Status | Kriteria keberhasilan |
|---|---|---|---|---|
| AUTH-01 | P0 | Implementasi autentikasi dan role admin/user | IN PROGRESS | Reset sandi dan provisioning admin CLI tersedia; pembuatan admin atomik dan diaudit; daftar akun dapat dicari/filter; panduan setup lokal menjelaskan provisioning dan login; pemeriksaan alur ditunda |
| AUTH-02 | P0 | Policy kepemilikan dan keamanan sesi | IN PROGRESS | Middleware admin, sesi, dan policy kepemilikan tersedia; perubahan role mengunci daftar admin untuk mencegah hilangnya admin terakhir; pemeriksaan ditunda |
| UI-01 | P1 | Layout publik, user dan admin responsif | IN PROGRESS | Navigasi user desktop/seluler menuju dashboard, konsultasi, riwayat, dan profil; navigasi admin serta error page 403/404/419/429/500/503 dalam Bahasa Indonesia tersedia; review visual/aksesibilitas belum ditutup |
| DASH-01 | P1 | Dashboard dan profil | IN PROGRESS | Dashboard user/admin dan navigasi responsif tersedia; profil mengubah identitas dan sandi dengan validasi kata sandi saat ini, konfirmasi, dan throttle; review visual ditunda |

## Fase 3 — Basis pengetahuan

| ID | Prioritas | Task | Status | Kriteria keberhasilan |
|---|---|---|---|---|
| KB-01 | P0 | Migrasi dan model domain | COMPLETED | Seluruh migrasi berhasil; tabel parsial lama dipertahankan, indeks rule pendek tervalidasi di MySQL |
| KB-02 | P0 | CRUD master komponen, kerusakan, gejala, solusi, sumber | IN PROGRESS | CRUD komponen/hipotesis/gejala/sumber tersedia; modul solusi tetap menunggu review keselamatan |
| KB-03 | P0 | Draft, matriks rule MB/MD dan skala versi | IN PROGRESS | Editor rule tersedia; admin dapat menyalin rule/skala dari draft atau published, lalu mengedit draft tanpa mengubah sumber; pemeriksaan implementasi ditunda |
| KB-04 | P0 | Validator dan workflow publish | IN PROGRESS | Daftar versi dapat dicari/filter; review dibatasi untuk draft dan versi published/retired kembali ke daftar dengan penjelasan; halaman review menampilkan ringkasan/blocker; publish memvalidasi ulang dalam transaksi dan mencatat audit; pemeriksaan ditunda |
| KB-05 | P0 | Import/seed data terverifikasi | COMPLETED | Seeder berhasil memuat 9 komponen, 9 hipotesis, 33 gejala, 47 rule, 9 opsi jawaban dan 1 versi draft |
| KB-06 | P0 | Review dan approval tindakan solusi | BLOCKED | Hanya tindakan yang disetujui teknisi tampil; jumper PSU tidak dipublikasikan |

## Fase 4 — Inferensi dan konsultasi

| ID | Prioritas | Task | Status | Kriteria keberhasilan |
|---|---|---|---|---|
| CF-01 | P0 | Implementasi kalkulator CF murni | IN PROGRESS | Kalkulator server-side dan trace kombinasi dibuat; kolom penyimpanan status/rumus trace menggunakan `LONGTEXT`; acceptance belum ditutup sebelum verifikasi |
| CON-01 | P0 | Wizard pemilihan gejala dan validasi konsultasi | IN PROGRESS | Checkbox satu kolom membuka pilihan tingkat keyakinan positif dari skala versi sesi; pilihan naik sesuai urutan centang; jawaban divalidasi server-side dan disimpan sebagai snapshot; pemeriksaan alur ditunda |
| CON-02 | P0 | Persistensi hasil, evidence dan snapshots | IN PROGRESS | Jawaban/evidence/hasil/saran dan trace FC tersimpan dalam transaksi; migrasi JSON trace telah diterapkan lokal; snapshot gejala, aturan dan fakta terpisah; pemeriksaan ditunda |
| CON-03 | P0 | Halaman hasil dan penjelasan | IN PROGRESS | CF, trace, konflik, peringatan keselamatan, dan snapshot gejala yang dipilih ditampilkan; pengurutan hasil memakai CASE dengan identifier `rank` ter-quote agar kompatibel dengan MySQL; review UI ditunda |
| FC-01 | P0 | Inferensi Forward Chaining pada konsultasi | IN PROGRESS | Gejala terpilih memicu aturan sumber dan dugaan kerusakan otomatis dengan trace; saat ini hanya relasi langsung tersedia. Rantai fakta perantara butuh rule set tervalidasi; pengujian ditunda |
| HIST-01 | P1 | Riwayat konsultasi user | IN PROGRESS | Daftar milik user aktif dengan filter status, ringkasan jawaban/indikasi, pagination, serta tautan hasil/lanjut; pemeriksaan ditunda |

## Fase 5 — Verifikasi, keamanan dan rilis

| ID | Prioritas | Task | Status | Kriteria keberhasilan |
|---|---|---|---|---|
| SEC-01 | P0 | Pemeriksaan checklist keamanan | IN PROGRESS | Penguatan role/audit provisioning, pencarian/filter audit, header dasar, CSP production, dan cookie session Secure diterapkan; HSTS aktif hanya pada HTTPS produksi; konfigurasi deploy dan bukti checklist masih perlu direview |
| QA-01 | P0 | Verifikasi kalkulator, alur, akses dan database | BLOCKED | Uji lanjutan dilewati atas arahan pemilik; dibuka kembali setelah izin test/QA end-to-end; pemeriksaan sebelumnya tercatat di PROGRESS |
| OPS-01 | P1 | Konfigurasi deployment, backup dan monitoring | IN PROGRESS | Runbook tersedia; platform/domain/secret store/mail, backup/retensi, RPO/RTO, monitoring, dan rehearsal restore harus ditetapkan/dilaksanakan |
| REL-01 | P0 | Kesiapan rilis dan persetujuan pemilik | BLOCKED | Dibuka setelah QA, review teknisi, keputusan privasi/retensi, kesiapan operasi, dan persetujuan pemilik terpenuhi |

## Urutan dependensi utama

`PLAN-03 approval → PRE-01..PRE-05 → AUTH-01/02 → KB-01..06 → CF-01 → CON-01 → FC-01 → CON-02/03 → HIST-01 → SEC-01/QA-01 → OPS-01/REL-01`.
Migrasi, import data, dan koneksi MySQL kini telah diverifikasi. UI-01 tetap tidak boleh mengubah semantik CF. Task `BLOCKED` harus menyebut dependensi pembuka dalam PROGRESS.
