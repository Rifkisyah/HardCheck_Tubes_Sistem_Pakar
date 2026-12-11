# Development Roadmap

Status task yang terkini hanya ditetapkan dalam [PROGRESS.md](PROGRESS.md). Status di tabel ini disinkronkan pada 2026-12-11 dan harus diperbarui bersama `PROGRESS.md` jika berubah. Arti status: `NOT STARTED` belum dikerjakan; `IN PROGRESS` sedang dikerjakan/menunggu keputusan review; `BLOCKED` terhenti oleh dependensi yang disebut; `COMPLETED` kriteria task telah dipenuhi.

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
| AUTH-01 | P0 | Implementasi autentikasi dan role admin/user | IN PROGRESS | Reset sandi dan provisioning admin CLI tersedia; pembuatan admin atomik; daftar akun dapat dicari/filter; panduan setup lokal menjelaskan provisioning dan login; pemeriksaan alur ditunda |
| AUTH-02 | P0 | Policy kepemilikan dan keamanan sesi | IN PROGRESS | Middleware admin, sesi, dan policy kepemilikan tersedia; perubahan role mengunci daftar admin untuk mencegah hilangnya admin terakhir; pemeriksaan ditunda |
| UI-01 | P1 | Layout publik, user dan admin responsif | IN PROGRESS | Navigasi user desktop/seluler menuju dashboard, konsultasi, riwayat, dan profil; navigasi admin serta error page 403/404/419/429/500/503 dalam Bahasa Indonesia tersedia; review visual/aksesibilitas belum ditutup |
| DASH-01 | P1 | Dashboard dan profil | IN PROGRESS | Dashboard user/admin dan navigasi responsif tersedia; profil mengubah identitas dan sandi dengan validasi kata sandi saat ini, konfirmasi, dan throttle; review visual ditunda |

## Fase 3 — Katalog hardware dan relasi gejala

| ID | Prioritas | Task | Status | Kriteria keberhasilan |
|---|---|---|---|---|
| KB-01 | P0 | Migrasi dan model domain langsung | COMPLETED | Migration diterapkan pada database `hardcheck`; tabel relasi langsung dan 47 relasi terverifikasi |
| KB-02 | P0 | CRUD komponen, kerusakan, gejala dan hubungan | IN PROGRESS | Halaman modul terpisah mengelola komponen, kerusakan, dan gejala; admin dapat menghapus data tanpa dependensi, relasi yang tersisa memblokir penghapusan dengan pesan yang jelas, dan snapshot histori terjaga |
| KB-03 | P0 | Penghapusan sumber, versi, skala tabel dan audit | COMPLETED | Migration diterapkan pada database `hardcheck`; metadata lama dan tabel terkait sudah dihapus |
| KB-04 | P0 | Dashboard admin sederhana | IN PROGRESS | Dasbor menampilkan tautan terpisah ke modul komponen, kerusakan, dan gejala; daftar terkait dibatasi dengan scroll dan kontrol per gejala sejajar |
| KB-05 | P0 | Seeder relasi langsung | IN PROGRESS | Seeder mengisi tabel relasi baru tanpa versi atau sumber; perlu dijalankan setelah migration |
| KB-06 | P0 | CRUD dan review solusi yang aman | BLOCKED | Delapan tindakan workbook disimpan sebagai draft pending/nonaktif dengan catatan tinjauan; K05/K06 dikecualikan. Hanya yang ditinjau teknisi kompeten, disetujui, aman, dan aktif tampil. PRE-05 masih menjadi blocker |

## Fase 4 — Inferensi dan konsultasi

| ID | Prioritas | Task | Status | Kriteria keberhasilan |
|---|---|---|---|---|
| CF-01 | P0 | Implementasi kalkulator CF murni | IN PROGRESS | Kalkulator server-side dan trace kombinasi dibuat; kolom penyimpanan status/rumus trace menggunakan `LONGTEXT`; acceptance belum ditutup sebelum verifikasi |
| CON-01 | P0 | Wizard pemilihan gejala dan validasi konsultasi | IN PROGRESS | Checkbox satu kolom membuka pilihan tingkat pengalaman; pilihan naik sesuai urutan centang; nilai divalidasi server-side dan disimpan sebagai snapshot |
| CON-02 | P0 | Persistensi hasil, evidence dan snapshots | IN PROGRESS | Jawaban/evidence/hasil/saran dan trace FC tersimpan dalam transaksi; migrasi JSON trace telah diterapkan lokal; snapshot gejala, aturan dan fakta terpisah; pemeriksaan ditunda |
| CON-03 | P0 | Halaman hasil dan penjelasan | IN PROGRESS | CF, trace, konflik, peringatan keselamatan, dan snapshot gejala yang dipilih ditampilkan; pengurutan hasil memakai CASE dengan identifier `rank` ter-quote agar kompatibel dengan MySQL; review UI ditunda |
| FC-01 | P0 | Aturan Forward Chaining gejala ke gejala | IN PROGRESS | CRUD AND/OR dan inferensi berantai tersedia. `G25 ATAU G28 → G05` aktif sebagai rekomendasi implementasi yang diminta pemilik, bukan aturan eksplisit penelitian. QA masih diperlukan |
| HIST-01 | P1 | Riwayat konsultasi user | IN PROGRESS | Daftar milik user aktif dengan filter status, ringkasan jawaban/indikasi, pagination, serta tautan hasil/lanjut; tidak bergantung pada versi |

## Fase 5 — Verifikasi, keamanan dan rilis

| ID | Prioritas | Task | Status | Kriteria keberhasilan |
|---|---|---|---|---|
| SEC-01 | P0 | Pemeriksaan checklist keamanan | IN PROGRESS | Proteksi role/ownership, header dasar, CSP production, HSTS HTTPS, dan cookie session Secure diterapkan; tidak ada audit perubahan katalog; konfigurasi deploy dan checklist masih perlu direview |
| QA-01 | P0 | Verifikasi kalkulator, alur, akses dan database | BLOCKED | Uji lanjutan dilewati atas arahan pemilik; dibuka kembali setelah izin test/QA end-to-end; pemeriksaan sebelumnya tercatat di PROGRESS |
| OPS-01 | P1 | Konfigurasi deployment, backup dan monitoring | IN PROGRESS | Runbook tersedia; platform/domain/secret store/mail, backup/retensi, RPO/RTO, monitoring, dan rehearsal restore harus ditetapkan/dilaksanakan |
| REL-01 | P0 | Kesiapan rilis dan persetujuan pemilik | BLOCKED | Dibuka setelah QA, review teknisi, keputusan privasi/retensi, kesiapan operasi, dan persetujuan pemilik terpenuhi |

## Urutan dependensi utama

`PLAN-03 approval → PRE-01..PRE-05 → AUTH-01/02 → KB-01..06 → CF-01 → CON-01 → FC-01 → CON-02/03 → HIST-01 → SEC-01/QA-01 → OPS-01/REL-01`.
Migrasi, import data, dan koneksi MySQL kini telah diverifikasi. UI-01 tetap tidak boleh mengubah semantik CF. Task `BLOCKED` harus menyebut dependensi pembuka dalam PROGRESS.
