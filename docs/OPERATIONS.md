# Panduan operasi produksi

Status: runbook disiapkan; deployment belum dijalankan. Dokumen ini bukan instruksi untuk langsung mengubah server. Nilai provider, domain, rahasia, jadwal backup, masa retensi, dan prosedur restore harus ditetapkan untuk environment tujuan.

## Runtime dan konfigurasi

- Laravel 13 memerlukan PHP 8.3 atau lebih baru beserta ekstensi framework yang diperlukan. Node/npm dibutuhkan pada tahap build aset, tidak harus tersedia pada server jika hasil build disertakan dalam artefak.
- MySQL harus menggunakan database dan kredensial khusus environment dengan hak minimum. Jangan gunakan akun `root` di produksi.
- Simpan `.env` di secret store atau konfigurasi server; jangan sertakan `.env`, `APP_KEY`, password, atau token dalam artefak/repository/log.
- Tetapkan sekurangnya `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<domain>`, `APP_KEY`, konfigurasi MySQL, `SESSION_DRIVER=database`, `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, dan `SESSION_SAME_SITE=lax`.
- Atur `MAIL_MAILER` ke transport produksi yang disetujui. `MAIL_MAILER=log` hanya untuk lokal; jangan menganggap email reset kata sandi sudah terkirim di produksi tanpa transport tersebut.
- Pastikan direktori `storage` dan `bootstrap/cache` dapat ditulis oleh user proses aplikasi. Web server harus mengarahkan request ke `public/index.php` dan tidak mengekspos root proyek.
- CSP saat ini membatasi script, stylesheet, font, dan koneksi ke origin aplikasi. Bila memakai CDN atau domain aset terpisah, ubah kebijakan dan tinjau kembali sebelum mengaktifkan CDN.

## Urutan deployment

1. Bangun artefak dari lockfile: `composer install --no-dev --prefer-dist --optimize-autoloader`, `npm ci`, dan `npm run build`.
2. Pastikan `public/build` ikut terpasang. Kecualikan `.env`, `node_modules`, cache/log lokal, dump database, dan data pengguna dari artefak.
3. Tinjau perubahan schema dan kompatibilitas kode/schema. Ambil backup database sebelum migrasi; jangan menjalankan `migrate:fresh` pada produksi.
4. Pasang rahasia dan konfigurasi environment di secret store/server. Verifikasi HTTPS, trusted proxy yang dibatasi ke proxy tepercaya, cookie Secure, dan debug nonaktif.
5. Jalankan migrasi yang sudah ditinjau: `php artisan migrate --force`.
6. Bangun cache konfigurasi/view/route untuk rilis: `php artisan optimize`.
7. Arahkan web server ke release baru dan reload PHP-FPM/web server sesuai platform. Jangan melayani request dari root repository.
8. Periksa endpoint health `/up`, log aplikasi, konektivitas database, proses login, serta keberadaan hubungan aktif gejala–kerusakan melalui prosedur QA. Langkah ini belum dijalankan pada proyek lokal karena tahap uji sedang dilewati.

Laravel menyediakan `php artisan optimize` untuk menyiapkan cache produksi dan endpoint `/up` sebagai health route. Periksa [panduan deployment Laravel 13](https://laravel.com/framework/docs/13.x/deployment) sebelum memilih konfigurasi web server atau proses deploy.

## Backup dan pemulihan

- Ambil backup konsisten sebelum migrasi dan jadwalkan backup teratur. Database memuat akun dan riwayat konsultasi; enkripsi backup saat tersimpan maupun dipindahkan, batasi akses, dan simpan salinan di lokasi terpisah dari server aplikasi.
- Contoh backup manual MySQL (password diminta secara interaktif):

```powershell
mysqldump --single-transaction --routines --triggers --user=YOUR_DB_USER --host=YOUR_DB_HOST --databases hardcheck --result-file="D:\Backups\hardcheck-YYYYMMDD-HHmm.sql" --password
```

- Contoh restore ke database yang telah disiapkan (jangan jalankan ke database produksi aktif tanpa change plan):

```powershell
mysql --user=YOUR_DB_USER --host=YOUR_DB_HOST --password --database=hardcheck < "D:\Backups\hardcheck-YYYYMMDD-HHmm.sql"
```

- Jadwal, masa retensi, prosedur penghapusan backup, kunci enkripsi, dan target RPO/RTO belum ditentukan. Jangan menetapkan retensi otomatis sebelum keputusan PRE-06 disepakati.
- Lakukan rehearsal restore pada environment terisolasi dan catat hasilnya sebelum rilis. Rehearsal belum dijalankan.

## Monitoring dan respons insiden

- Pantau `/up`, tingkat HTTP 5xx/429, waktu respons, koneksi database, ruang disk, kegagalan mail, usia backup terakhir, dan proses PHP-FPM/web server.
- Simpan log terpusat dengan akses terbatas dan redaksi rahasia. Jangan mencatat password, token reset, `APP_KEY`, atau isi `.env`.
- Saat insiden, amankan log dan waktu kejadian, batasi akses yang terdampak, pertahankan backup, dan pulihkan dari backup hanya sesuai change plan yang disetujui operator.
- Aplikasi belum memakai queue/background job khusus; bila fitur tersebut ditambahkan, siapkan worker yang dipantau dan restart setelah deploy.

## Rollback

- Siapkan release sebelumnya dan backup yang dibuat sebelum migrasi.
- Rollback kode tidak otomatis berarti rollback schema. Hindari `migrate:rollback` tanpa menilai apakah migrasi/destruksi aman dan kompatibel dengan data setelah rilis.
- Jika schema tidak aman untuk di-rollback, pulihkan backup pada environment terisolasi dan gunakan prosedur pemulihan yang disetujui operator.

## Keputusan yang masih terbuka

- Platform, domain, sertifikat TLS, web server, trusted proxy, secret store, dan siapa operator deployment.
- Kredensial MySQL produksi dan hak akses minimum.
- Mail provider, monitoring/alert channel, backup target, enkripsi, RPO/RTO, dan masa retensi.
- Rehearsal restore dan QA end-to-end sebelum rilis.
- Review teknisi untuk tindakan troubleshooting, keputusan privasi/retensi PRE-06, serta persetujuan pemilik REL-01.
