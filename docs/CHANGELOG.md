# Changelog proyek

Perubahan penting pada data dan dokumentasi dicatat di sini. Status pekerjaan tetap bersumber dari [PROGRESS.md](PROGRESS.md). Tanggal memakai kalender Asia/Jakarta.

## 2026-12-11 — Samakan label dan pencarian aturan gejala admin

- Menggunakan label ramah pengguna yang sama dengan konsultasi pada daftar syarat, kesimpulan, dan ringkasan aturan admin.
- Menambahkan pencarian untuk gejala syarat dan kesimpulan pada form tambah maupun edit; pencarian juga mencocokkan kode tanpa menampilkannya sebagai nama gejala.
- Memperbarui status FC-01. Halaman Blade dikompilasi dan bundel frontend dibangun.

## 2026-12-11 — Aturan beep OR disimpan dan diaktifkan

- Menambahkan operator kondisi AND/OR pada aturan Forward Chaining. OR memakai nilai keyakinan tertinggi dari gejala syarat yang tersedia sehingga variasi beep tidak menambah keyakinan ganda.
- Menyimpan aturan aktif `G25 ATAU G28 → G05` dengan CF aturan `1.0`: bunyi beep panjang atau beep berulang menghasilkan fakta umum alarm/beep BIOS.
- Aturan ini diminta pemilik proyek dan merupakan generalisasi implementasi, bukan aturan eksplisit penelitian. Karena G05 juga mendukung indikasi prosesor, hasil dapat menambahkan indikasi prosesor; catatan tersebut didokumentasikan.
- Migration, seeder idempotent, antarmuka operator, mesin inferensi, dan dokumentasi database/sistem pakar diperbarui. Uji aplikasi tidak dijalankan sesuai arahan.

## 2026-12-11 — Rekomendasi crosswalk istilah beep

- Menetapkan padanan istilah Ma’mun G006 “terdengar bunyi beep” ↔ gejala CF G05 “Alarm BIOS berbunyi” sebagai crosswalk untuk menyelaraskan istilah katalog, bukan aturan inferensi.
- G25 (beep panjang) dan G28 (beep berulang) dipertahankan terpisah karena lebih spesifik. Aturan Ma’mun pada cabang beep membutuhkan pemeriksaan G002–G005 dan menghasilkan tindakan D04, bukan fakta gejala baru.
- Tidak menambahkan aturan FC aktif dari kedua penelitian karena tidak ada relasi gejala-ke-gejala yang didukung sumber. Memperbarui desain sistem pakar, pohon penalaran, dan catatan status FC-01.

## 2026-12-11 — Kandidat fakta beep untuk validasi pakar

- Mendokumentasikan kandidat `G25 ATAU G28 → G05`: gejala beep panjang atau beep berulang dapat diringkas menjadi gejala bunyi beep umum. Ini kandidat semantik, bukan aturan yang tertulis pada penelitian dan belum diaktifkan.
- Menahan aktivasi karena relasi CF sumber G25/G28 mendukung Memori, sedangkan G05 mendukung Prosesor; fakta turunan dapat mengubah hasil diagnosis. Skema FC saat ini juga hanya mendukung AND, belum OR dengan deduplikasi kesimpulan.
- Memperbarui pohon penalaran, desain sistem pakar, dan PROGRESS. FC-01 tetap `IN PROGRESS` sampai teknisi memvalidasi semantik serta dampak diagnosis.

## 2026-12-11 — Import panduan sumber dan pemeriksaan aturan FC

- Menambahkan `review_notes` pada solusi dan seeder idempotent dari sheet `Tinjauan Tindakan` di workbook audit awal. Delapan tindakan K01–K04/K07–K10 ditambahkan persis sebagai draft `pending`, `review_required`, dan nonaktif beserta catatan tinjauan sumber.
- K05 tidak diimpor karena di luar cakupan hardware; K06 tidak diimpor karena workbook menandai tindakan jumper PSU “JANGAN TAMPILKAN”. Seeder tidak menimpa solusi yang sudah ada.
- Memeriksa aturan dari kedua PDF: penelitian CF memberi gejala→kerusakan, sementara Ma’mun memberi pertanyaan pemeriksaan dan cabang Ya/Tidak menuju tindakan/diagnosis, bukan fakta gejala baru yang setara. Tidak ada rule Forward Chaining yang dimasukkan dari sumber supaya tidak membuat pemetaan sendiri dan tetap mengikuti keputusan pemilik “hanya relasi setara”.
- Memperbarui REASONING-TREE, desain expert system/database, roadmap, dan PROGRESS. Migration review_notes dan seeder diterapkan ke database lokal; uji/browser tidak dijalankan sesuai arahan.

## 2026-12-11 — Modul solusi dan penghapusan katalog

- Menambahkan modul admin Solusi untuk membuat, mengedit, mengaktifkan setelah persetujuan keselamatan, dan menghapus solusi yang dihubungkan ke kerusakan.
- Solusi baru default menunggu tinjauan dan nonaktif. Solusi hanya disalin ke hasil konsultasi baru ketika admin mengonfirmasi tinjauan teknisi, status disetujui, keamanan aman, dan solusi aktif. Halaman hasil menjelaskan jika panduan aman belum tersedia.
- Menambahkan penghapusan komponen, kerusakan, dan gejala dengan konfirmasi. Komponen dengan kerusakan, kerusakan dengan relasi/solusi, dan gejala dengan relasi/aturan harus dibersihkan dulu; aplikasi menolak penghapusan yang akan merusak relasi.
- Migration menjadikan `diagnosis_answers.symptom_id` nullable dengan `ON DELETE SET NULL`, sehingga teks snapshot konsultasi lama tetap terjaga saat gejala dihapus. Snapshot solusi/kerusakan juga dipertahankan.
- Memperbarui Overview, PRD, arsitektur, desain database, panduan UI, checklist keamanan, roadmap, dan PROGRESS. KB-06 tetap `BLOCKED` sampai review teknisi kompeten dilakukan; uji dan browser dilewati sesuai arahan.

## 2026-12-11 — Forward Chaining gejala-ke-gejala dinamis

- Menambahkan modul admin **Aturan gejala** untuk mengelola satu atau beberapa gejala syarat (AND), gejala kesimpulan yang sudah ada di katalog, kekuatan aturan, dan status aktif.
- Menambahkan tabel `forward_chaining_rules` dan `forward_chaining_rule_conditions`, plus penanda `diagnosis_evidence.is_inferred` agar bukti dari gejala pilihan dan gejala simpulan dapat dibedakan.
- Mesin menerapkan aturan berulang kali sampai tidak ada gejala baru. Keyakinan fakta turunan dihitung dari nilai terendah syarat dikali bobot aturan; fakta turunan yang memiliki relasi kerusakan aktif ikut dalam penghitungan CF diagnosis.
- Aturan duplikat, kesimpulan diri sendiri, dan siklus inferensi ditolak. Gejala syarat/kesimpulan selalu memilih entri katalog; relasi baru tidak ditebak atau ditambahkan otomatis.
- Belum ada aturan hardware yang dimasukkan karena relasi perlu divalidasi terhadap data sumber. Uji dan pemeriksaan browser dilewati sesuai arahan; FC-01 tetap `IN PROGRESS`.
- Memperbarui Overview, PRD, arsitektur, ERD/database, desain expert system, UI/UX, checklist keamanan, roadmap, dan PROGRESS.

## 2026-12-10 — Penyederhanaan admin dan skema data

- Admin kini diarahkan ke katalog komponen, kerusakan, gejala, dan hubungan gejalanya. Halaman, route, controller, dan model sumber, versi basis pengetahuan, publish, serta audit perubahan dihapus.
- Relasi langsung `damage_symptom_rules` menyimpan satu bobot CF pakar per pasangan. Satu kerusakan dapat memiliki banyak gejala; satu gejala dapat terkait dengan beberapa kerusakan seperti pada dataset.
- Diagnosis dan dashboard memakai relasi langsung; sesi konsultasi baru tidak lagi memerlukan versi basis pengetahuan. Snapshot sesi lama tetap dipertahankan.
- Seeder menggunakan tabel relasi baru. Migration memindahkan relasi aktif dari versi published terakhir atau versi ID terbesar, mempertahankan sesi/hasil lama, lalu menghapus tabel dan kolom metadata sumber/versi/audit. Migration forward-only diterapkan pada database MySQL `hardcheck` pada 2026-12-10; 47 relasi dan tabel/indeks baru terverifikasi, tabel metadata lama tidak lagi tercantum.
- Memperbarui Overview, PRD, arsitektur, database/ERD, desain CF, panduan UI, checklist keamanan, roadmap, dan PROGRESS. Tes dan browser dilewati sesuai arahan.

## 2026-12-10 — Katalog kerusakan ringkas

- Daftar kerusakan admin kini berada dalam container dengan tinggi terbatas dan scroll mandiri.
- Gejala dan pengaturan bobot berada di dalam kartu kerusakan yang dapat dibuka/tutup; dialog edit dipindahkan ke luar container agar tidak terpotong.
- Panduan UI/UX dan catatan KB-04 di PROGRESS diperbarui. Browser tidak dijalankan sesuai arahan.

## 2026-12-10 — Modul admin terpisah

- Modul Komponen, Kerusakan, dan Gejala kini memiliki halaman serta tautan dashboard/navigasi masing-masing; `/admin/catalog` mengarahkan ke modul Komponen.
- Daftar gejala dalam kartu kerusakan dibatasi pada container scroll. Bobot, status, tombol simpan, dan lepas disusun dalam grid yang sejajar dan responsif.
- PROGRESS, DEVELOPMENT-ROADMAP, dan UI-UX-GUIDELINES diperbarui. Browser tidak dijalankan sesuai arahan.

## 2026-12-10 — Tingkat pengalaman per gejala

- Checkbox gejala kini membuka kartu pilihan tingkat keyakinan yang memakai opsi positif dari skala versi pengetahuan aktif. Kalimat pilihan menjelaskan seberapa yakin user mengalami gejala tanpa menampilkan nilai CF.
- Gejala yang dicentang berpindah ke bagian atas daftar mengikuti urutan centang; pilihan lama dan pencarian tetap dipertahankan.
- Submit memvalidasi satu opsi skala positif per gejala dan mengambil nilai dari server. Snapshot jawaban/evidence menyimpan label dan CF_user yang dipilih, bukan lagi menetapkan +1 untuk semua gejala.
- CON-01 tetap `IN PROGRESS`; pemeriksaan test/browser dilewati sesuai arahan.

## 2026-12-10 — Pohon penalaran dataset

- Mendokumentasikan 47 relasi gejala-ke-kerusakan CF hardware dan pohon tanya-jawab Forward Chaining Ma’mun secara terpisah di [REASONING-TREE.md](REASONING-TREE.md).
- Menandai konflik cabang G010 “Tidak” pada sumber Ma’mun; diagram tidak memilih kesimpulan yang tidak konsisten.

## 2026-12-09 — Konsultasi berbasis pilihan gejala

- Mengganti wizard menjadi pilihan gejala satu kolom dengan istilah yang lebih mudah dipahami. Inferensi berjalan otomatis dari gejala yang dicentang; form fakta awal dan pemeriksaan lanjutan dihapus.
- Menyimpan fakta awal gejala, dugaan kerusakan turunan, trace aturan aktif, dan provenance dalam snapshot sesi. CF tetap dihitung dengan rumus serta knowledge rule yang sama.
- Menyederhanakan halaman user: menyembunyikan angka CF, kode/isi aturan, sumber, trace teknis, dan rincian perhitungan; halaman hasil memperlihatkan gejala awal, temuan baru, dan ringkasan proses dalam bahasa sehari-hari.
- Menambahkan skor “Kekuatan indikasi” 0–100 yang mudah dibandingkan, dengan keterangan bahwa skor bukan peluang atau jaminan kerusakan.
- Menambahkan pencarian gejala dan wadah bergulir dengan tinggi terbatas untuk daftar gejala dan daftar hasil kerusakan.
- Memperjelas kartu keselamatan dashboard: hasil belum memastikan bagian yang rusak, risiko power supply dijelaskan tanpa singkatan, dan instruksi keselamatan dibuat spesifik.
- Sumber yang tersedia mendukung relasi langsung gejala → dugaan kerusakan. Fakta perantara atau aturan majemuk tidak ditambahkan tanpa sumber tervalidasi; task FC tetap `IN PROGRESS`.
- Migrasi kolom JSON trace berhasil diterapkan pada database lokal. CON-01, CON-02 dan FC-01 tetap `IN PROGRESS`; test/browser tidak dijalankan sesuai arahan.

## 2026-12-02 — Perbaikan pengurutan hasil konsultasi di MySQL

- Mengganti ekspresi `ORDER BY rank IS NULL` pada pemuatan hasil dengan ``CASE WHEN `rank` IS NULL THEN 1 ELSE 0 END``; identifier `rank` sekarang di-quote dan urutan hasil tetap menempatkan nilai null di belakang.
- CON-03 tetap `IN PROGRESS`; test dan uji browser dilewati sesuai arahan.

## 2026-12-02 — Perluasan kapasitas trace perhitungan CF

- Mengubah kolom `diagnosis_evidence.step_status` menjadi `LONGTEXT` pada skema baru dan menambahkan migrasi upgrade untuk database yang sudah berjalan, sehingga formula panjang tidak lagi gagal karena batas 24 karakter.
- Migrasi perlu dijalankan pada database lokal sebelum konsultasi berikutnya. Status CF-01 dan CON-02 tetap `IN PROGRESS`; test tidak dijalankan sesuai arahan sebelumnya.

## 2026-12-02 — Pilihan konsultasi satu kolom dan kontekstual

- Mengubah seluruh pilihan jawaban menjadi satu kolom dan mengganti fragmen seperti “Pasti Tidak” dengan kalimat yang secara eksplisit menyatakan apakah gejala terjadi.
- Nilai CF_user dan opsi skala versi tetap; hasil menyimpan snapshot label yang ditampilkan, termasuk pilihan netral 0. Memperbarui PRD, panduan UI/UX, desain CF, roadmap, dan tracker.
- Menyelaraskan petunjuk wizard dan ringkasan review agar memakai frasa “Saya belum tahu / tidak yakin” untuk opsi netral.
- Test dan review browser dilewati sesuai arahan.

## 2026-12-02 — Pesan jelas untuk URL review versi non-draft

- Menelusuri URL review yang menghasilkan 404: versi ID 1 berstatus `published`, sementara versi ID 2 berstatus `draft`.
- Route tetap melindungi versi published/retired dari workflow draft; jika admin membuka URL review versi non-draft, aplikasi kembali ke daftar versi dengan pesan status dan petunjuk memilih draft.
- Tidak ada data basis pengetahuan yang diubah dan test tidak dijalankan.

## 2026-12-02 — Runbook produksi dan status gerbang akhir

- Menambahkan panduan operasi untuk environment, build/deploy Laravel, backup/restore MySQL, monitoring, rollback, dan keputusan operasional yang belum ditetapkan; menautkannya dari README.
- Memulai OPS-01 dengan runbook sebagai hasil awal. QA-01 dan REL-01 ditandai `BLOCKED`: QA menunggu arahan untuk membuka tahap uji, sedangkan rilis bergantung pada QA, review teknisi, keputusan privasi, operasi produksi, dan persetujuan pemilik.
- Tidak melakukan deployment, backup, restore, atau test.

## 2026-12-02 — Lembar keputusan privasi dan retensi

- Mendokumentasikan kelompok data, kegunaan, pilihan retensi/penghapusan, serta kriteria penutupan PRE-06 tanpa menetapkan kebijakan sepihak atau klaim kepatuhan hukum.
- PRE-06 menjadi `IN PROGRESS` sambil menunggu keputusan pemilik PRIV-01..06; ringkasan status task disinkronkan.

## 2026-12-02 — Pencarian dan filter versi basis pengetahuan

- Menambahkan pencarian versi knowledge base dari kode versi, catatan, atau nama/email pembuat, serta filter `draft`, `published`, dan `retired`.
- Pagination mempertahankan filter; empty state membedakan belum ada versi dari filter tanpa hasil. Memperbarui FR-05, tracker, dan roadmap; test dilewati sesuai arahan.

## 2026-12-02 — Pencarian dan filter audit admin

- Menambahkan pencarian catatan audit berdasarkan aksi, jenis data, alasan, nama/email pelaku, atau ID record, serta filter aksi dan jenis data.
- Filter dipertahankan pada pagination dan empty state membedakan daftar kosong dari hasil filter kosong. Memperbarui FR-10, tracker, dan roadmap; test dilewati sesuai arahan.

## 2026-12-02 — Panduan menjalankan aplikasi dan menyiapkan admin

- Mengganti README bawaan Laravel dengan ringkasan HardCheck dan tautan dokumentasi proyek.
- Menambahkan runbook setup lokal, konfigurasi MySQL, migrasi/seeder awal, menjalankan server/Vite, provisioning admin pertama, review draft, dan pemecahan masalah konsultasi yang belum tersedia.
- Tidak menjalankan command provisioning atau publish. AUTH-01 tetap `IN PROGRESS`; test dilewati sesuai arahan.

## 2026-12-02 — Halaman error berbahasa Indonesia

- Menambahkan halaman 403, 404, 419, 429, 500, dan 503 dengan pesan aman, tanpa detail exception, dan tautan kembali ke halaman utama.
- Menggunakan layout ringkas yang tidak membaca data akun atau sesi untuk menampilkan pesan error. Memperbarui panduan UI, roadmap, dan tracker; UI-01 tetap `IN PROGRESS`, test dilewati sesuai arahan.

## 2026-12-02 — Tautan konsultasi dan CSP untuk atribut gaya

- Menambahkan tautan konsultasi pada navigasi desktop dan seluler yang menuju bagian konsultasi di dashboard; state basis pengetahuan kosong tetap terlihat di lokasi yang sama.
- CSP production mengizinkan atribut style untuk tipografi statis, tetapi tetap membatasi stylesheet dan script ke same-origin. Mengoreksi catatan checklist agar sesuai dengan penggunaan `style` pada template.
- UI-01 tetap `IN PROGRESS`; test dan review visual dilewati sesuai arahan.

## 2026-12-01 — Ganti kata sandi dari profil

- Menambahkan form ganti sandi dengan verifikasi sandi saat ini, konfirmasi sandi baru minimal 10 karakter, dan pembatasan request.
- Setelah berhasil, remember token diperbarui dan session ID diregenerasi. Memperbarui FR-02, checklist keamanan, roadmap, dan tracker; DASH-01 tetap `IN PROGRESS` dan test dilewati sesuai arahan.

## 2026-12-01 — Default cookie session untuk produksi

- Cookie session kini otomatis memakai atribut `Secure` saat `APP_ENV=production`, kecuali deployment secara eksplisit mengatur `SESSION_SECURE_COOKIE`.
- Memperbarui tracker, roadmap, dan checklist keamanan; SEC-01 tetap `IN PROGRESS` dan test dilewati sesuai arahan.

## 2026-12-01 — Content Security Policy production

- Menambahkan CSP ketat hanya pada environment production dengan sumber aset same-origin dan tanpa inline script/style; Vite development tidak dikenai CSP.
- Pemeriksaan statis tidak menemukan tag `<script>`/`<style>` inline atau referensi aset eksternal. Template menggunakan atribut `style` untuk tipografi; policy atribut dicatat terpisah. SEC-01 tetap `IN PROGRESS` menunggu pemeriksaan konfigurasi deploy; test dilewati sesuai arahan.

## 2026-12-01 — Header keamanan HTTP

- Menambahkan `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, dan `Permissions-Policy` pada respons aplikasi.
- HSTS hanya dikirim untuk request HTTPS pada environment production. CSP belum ditetapkan karena origin Vite development belum dibakukan; SEC-01 tetap `IN PROGRESS` dan test dilewati sesuai arahan.

## 2026-12-01 — Pencarian dan filter akun admin

- Menambahkan pencarian berdasarkan nama/email dan filter role admin/user pada daftar akun. Filter dipertahankan saat berpindah halaman, dan daftar menampilkan empty state bila tidak ada hasil.
- Memperbarui persyaratan produk, roadmap, dan tracker. AUTH-01 tetap `IN PROGRESS`; test dilewati sesuai arahan.

## 2026-12-01 — Dashboard dan navigasi admin

- Dashboard admin menampilkan draft terbaru beserta jumlah aturan dan opsi skala, serta tautan untuk mengelola aturan dan membuka review sebelum publish.
- Saat belum ada versi published, dashboard admin menjelaskan bahwa konsultasi user baru belum tersedia; bila draft belum ada, dashboard memberi jalur untuk menyiapkan basis pengetahuan.
- Menambahkan menu admin pada navigasi utama untuk membuka basis pengetahuan, katalog hardware, sumber, akun/role, dan audit. DASH-01 tetap `IN PROGRESS`; pemeriksaan tampilan dilewati sesuai arahan.

## 2026-12-01 — Penguatan role admin dan audit provisioning

- Memindahkan pemeriksaan admin terakhir ke transaksi dengan penguncian daftar admin dalam urutan stabil agar demosi bersamaan tidak menghapus seluruh akses admin.
- Membuat provisioning akun admin atomik: pembuatan akun dan audit `user.admin_created` berhasil bersama atau dibatalkan bersama.
- Audit provisioning hanya menyimpan role dan metode CLI; password tidak masuk log. SEC-01 menjadi `IN PROGRESS`; test dilewati sesuai arahan.

## 2026-12-01 — Filter dan ringkasan riwayat konsultasi

- Menambahkan filter riwayat untuk status belum dikirim dan selesai dengan pagination yang mempertahankan filter.
- Menampilkan status hasil dalam Bahasa Indonesia, versi basis pengetahuan, jumlah jawaban tersimpan, dan jumlah indikasi positif; aksi tetap menuju hasil atau sesi milik user aktif.
- Menambahkan empty state yang sesuai filter dan memperbarui PRD, roadmap, serta tracker. HIST-01 tetap `IN PROGRESS`; test dilewati sesuai arahan.

## 2026-12-01 — Status konsultasi dan admin awal

- Menelusuri laporan user: database berisi satu versi knowledge base `cf-kalyzta-2023-v1` dengan status `draft`, tidak ada versi `published`, dan validator draft saat ini mengembalikan nol blocker.
- Menelusuri role akun: belum ada akun admin; satu akun yang ada ber-role user. Tidak ada kredensial admin default.
- Memperbaiki dashboard user agar CTA konsultasi hanya tampil jika ada versi published. Sebelum itu, dashboard memberi state unavailable dan menjelaskan bahwa admin perlu menerbitkan knowledge base.
- Pembuatan akun admin tetap melalui command CLI dengan password yang dimasukkan lewat prompt tersembunyi. Akun belum dibuat dan versi belum diterbitkan.

## 2026-12-01 — Transparansi snapshot jawaban hasil diagnosis

- Memuat snapshot jawaban pada halaman hasil dan menampilkannya dalam bagian terpisah dari bukti yang masuk ke perhitungan CF.
- Pilihan “Tidak Tahu” (CF 0) tetap terlihat sebagai input netral yang tercatat; halaman menjelaskan pertanyaan yang dilewati tidak disimpan dan tidak menjadi evidence.
- Memperbarui acceptance criteria PRD, roadmap, dan tracker. CON-02/CON-03 tetap `IN PROGRESS`; pemeriksaan dilewati sesuai arahan.

## 2026-12-01 — Wizard konsultasi bertahap

- Mengubah tampilan konsultasi menjadi satu pertanyaan per langkah dengan indikator progress dan navigasi kembali/lanjut.
- Menambahkan halaman ringkasan seluruh jawaban, hitungan gejala yang dijawab/dilewati, persetujuan review, dan status submit untuk mencegah kirim ganda.
- Jawaban tetap berada pada form yang sama saat navigasi; gejala yang dilewati tidak menambah evidence dan Tidak Tahu tetap netral 0. Tanpa JavaScript, semua pertanyaan tetap tampil dan form masih dapat digunakan.
- Menyelaraskan PRD, roadmap dan tracker. CON-01 tetap `IN PROGRESS`; test dilewati sesuai arahan.

## 2026-12-01 — Review sebelum publish knowledge base

- Menambahkan halaman review draft dengan ringkasan aturan aktif/nonaktif, cakupan sumber, skala jawaban, saran aktif, pembuat, dan catatan versi.
- Menampilkan daftar blocker dari validator. Tombol publish hanya tersedia saat validasi lolos; endpoint publish tetap menjalankan validasi ulang dalam transaksi sebelum mengganti versi aktif dan menulis audit.
- Mengarahkan admin dari daftar versi ke halaman review, serta memperbarui acceptance criteria PRD, roadmap, dan tracker. KB-04 tetap `IN PROGRESS`; test dilewati sesuai arahan.

## 2026-12-01 — Draft knowledge base dari versi sumber

- Menambahkan pilihan sumber draft/published saat admin membuat versi knowledge base baru.
- Versi baru menyalin skala jawaban dan seluruh rule (termasuk status aktif/nonaktif, provenance, MB, MD, dan CF pakar) dalam satu transaksi; bila tidak memilih sumber, skala default tetap dibuat.
- Menambahkan audit versi sumber serta jumlah rule/skala yang disalin. Draft baru terpisah sehingga pengeditan berikutnya tidak mengubah versi sumber.
- Memperbarui formulir admin, persyaratan PRD, roadmap dan tracker. Task KB-03 tetap `IN PROGRESS`; pemeriksaan ditunda sesuai arahan.

## 2026-12-01 — Policy kepemilikan sesi diagnosis

- Menambahkan `DiagnosisSessionPolicy` untuk otorisasi view dan update berdasarkan pemilik sesi.
- Mendaftarkan policy pada `AppServiceProvider` dan mengganti pemeriksaan kepemilikan tersebar di halaman konsultasi, hasil, dan submit dengan `Gate::authorize`.
- Penolakan akses ke sesi milik user lain mengembalikan 404 untuk menghindari pengungkapan keberadaan record. Pemeriksaan otorisasi ditunda sesuai arahan; AUTH-02 tetap `IN PROGRESS`.

## 2026-12-01 — Pemulihan akses browser lokal

- Menemukan `SESSION_DRIVER=hardcheck` di `.env`, yang menyebabkan Laravel melempar `Driver [hardcheck] not supported` pada setiap permintaan web.
- Mengubah driver sesi menjadi `database` (didukung dan tabel `sessions` tersedia), lalu menjalankan `php artisan config:clear` dan `php artisan view:clear`.
- Memverifikasi halaman utama, `/login`, dan `/register` berhasil dimuat di `http://localhost:8000`; QA-01 tetap `IN PROGRESS` untuk alur konsultasi, otorisasi, dan runner PHPUnit.

## 2026-12-01 — Perbaikan migrasi dan verifikasi MySQL

- Memperpendek nama indeks `knowledge_rules` menjadi `knowledge_rules_version_symptom_active_index`, di bawah batas identifier 64 karakter MySQL.
- Membuat migrasi inti dapat dilanjutkan setelah kegagalan DDL MySQL: tabel yang sudah ada dipertahankan dan pembuatan indeks yang tertinggal diperiksa sebelum ditambahkan.
- Menjalankan `php artisan migrate` dan seeder basis pengetahuan pada database `hardcheck`; hasil terverifikasi: 9 komponen, 9 hipotesis, 33 gejala, 47 rule, 9 opsi jawaban, 1 versi draft.
- Menjalankan seeder kedua kali untuk memastikan data tidak berlipat; jumlah tetap sama. Smoke check kalkulator CF menghasilkan 0.8 untuk kontribusi positif 0.6/0.5, 0.6667 untuk 0.8/−0.4, dan status `conflict` untuk +1/−1.
- PHPUnit belum berjalan karena runner gagal membuka `vendor/autoload.php` meskipun file ada dan dapat dimuat oleh PHP CLI/Tinker. Browser uji juga belum berhasil memuat `localhost:8000` meski port listener terlihat; QA-01 tetap `IN PROGRESS` sampai kedua pemeriksaan ini dapat diselesaikan.

## 2026-12-01 — Fondasi implementasi

- Pemilik menyetujui rancangan dan meminta implementasi dilanjutkan.
- Laravel Boost guidelines dipasang; AGENTS hasil Boost dibaca. Sinkronisasi agent skills tidak dapat menulis ke `.agents/skills` yang terlindungi.
- Memilih Blade + controller/session auth dan Tailwind CSS 4 tanpa menambah dependensi UI/auth.
- Menambahkan draft migrasi role dan skema inti knowledge base, konsultasi, hasil snapshot, evidence, solusi, dan audit; migrasi belum dijalankan karena MySQL tidak dapat menerima koneksi.
- Membuat model domain dan kalkulator CF signed dengan trace kombinasi dan status konflik eksplisit.
- Mengonversi dataset audited ke fixture JSON non-runtime-source dan seeder idempotent berisi 9 komponen hardware, 9 hipotesis hardware, 33 gejala dan 47 aturan; K05 tidak disertakan dan solusi dari penelitian tidak diimpor.
- Menambahkan registrasi/login/logout/reset sandi, command provisioning admin lokal, middleware admin, dashboard/profil, riwayat, halaman konsultasi/hasil, katalog komponen/hipotesis/gejala, serta editor versi/rule/sumber awal.
- Menambahkan validator knowledge base dan publish transaksional dengan audit, CF pakar server-calculated, serta pembatasan solusi belum ditinjau/jumper.
- Menambahkan pengelolaan katalog hardware/gejala, metadata sumber, role admin/user, dan halaman audit; master/sumber yang sudah dipakai versi published/retired dikunci.
- Mengikat solusi pada versi knowledge base agar perubahan saran tidak mengubah perilaku konsultasi versi lama.
- Koneksi MySQL terkonfirmasi ditolak oleh host bahkan di luar sandbox dan tidak ditemukan service MySQL/MariaDB lokal; migrasi dan seeder belum dijalankan.

## 2026-12-01 — Project Planning

- Menetapkan “Tidak Tahu / Tidak Yakin” sebagai CF_user `0.0` berdasarkan keputusan pemilik proyek.
- Membuat PROJECT-OVERVIEW, PRD, ARCHITECTURE, DATABASE, UI-UX-GUIDELINES, SECURITY-CHECKLIST dan DEVELOPMENT-ROADMAP; menyelaraskan EXPERT-SYSTEM, PROGRESS dan CHANGELOG.
- Mengunci rancangan CF signed, penggabungan deterministik per hipotesis, hasil tanpa threshold buatan, dan status konflik untuk kombinasi sempurna +1/-1.
- Mendokumentasikan cakupan hardware: 47 rule kandidat; K05 beserta 6 relasi software dikecualikan; G20 belum memiliki aturan dan tidak boleh dipasangkan tanpa sumber.
- Menetapkan MySQL sebagai target awal yang masih memerlukan pemulihan koneksi; Git baseline dan review keselamatan tindakan menjadi blocker/prasyarat.
- Tahap planning menunggu persetujuan pemilik; belum ada kode aplikasi, migrasi, atau implementasi UI yang dimulai.

## 2026-12-01 — Audit dataset CF

- Memverifikasi 53 relasi MB/MD pada spreadsheet terhadap Tabel 3 artikel Kalyzta & Syafrullah (2023), SKANIKA 6(1), hlm. jurnal 15–16; seluruh nilai cocok.
- Memeriksa 10 hipotesis, 33 gejala CF, rentang MB/MD, duplikasi pasangan, kode tak dikenal, dan rumus MB−MD. Menandai K05 di luar scope hardware dan G20 belum tertaut.
- Membuat workbook review `outputs/cf-data-review-2026-12-01/dataset-cf-review.xlsx` dan mempertahankan dataset sumber.
- Mengidentifikasi instruksi “Coba jumper PSU” sebagai saran yang harus dikarantina sampai peninjauan keselamatan teknisi.
