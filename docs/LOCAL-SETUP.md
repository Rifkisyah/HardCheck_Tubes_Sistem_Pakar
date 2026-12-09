# Panduan setup lokal

Panduan ini menyiapkan HardCheck untuk penggunaan lokal di Windows PowerShell. Untuk deployment, ikuti prosedur environment produksi terpisah; jangan memakai `APP_DEBUG=true` atau server pengembangan sebagai server publik.

## Prasyarat

- PHP 8.3 atau lebih baru, Composer, Node.js/npm.
- MySQL aktif dan database kosong bernama `hardcheck` (atau sesuaikan nama database di `.env`).
- Terminal dibuka di folder root proyek.

## Instalasi pertama

Jalankan sekali pada checkout baru:

```powershell
composer install
npm install
Copy-Item .env.example .env
```

Atur nilai aplikasi dan MySQL pada `.env`. Untuk lokal, contoh dasarnya:

```dotenv
APP_NAME=HardCheck
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hardcheck
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database
```

Lalu jalankan:

```powershell
php artisan key:generate
php artisan migrate --seed
```

Seeder `CfKnowledgeSeeder` menambahkan komponen, kerusakan, gejala, dan hubungan gejala–kerusakan bila record belum ada. Seeder menggunakan `firstOrCreate`; jangan jalankan ulang sebagai cara reset atau menghapus perubahan admin. Jangan gunakan `migrate:fresh` pada database yang datanya ingin dipertahankan.

## Jalankan aplikasi

Buka dua terminal pada root proyek. Terminal pertama:

```powershell
npm run dev
```

Terminal kedua:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Buka [http://localhost:8000](http://localhost:8000). Hentikan masing-masing proses dengan `Ctrl+C` saat selesai.

## Buat akun admin pertama

Tidak ada kredensial admin bawaan. Pada terminal baru di root proyek, jalankan:

```powershell
php artisan hardcheck:make-admin admin@hardcheck.local
```

Command meminta nama dan kata sandi melalui prompt tersembunyi, memerlukan kata sandi minimal 10 karakter, dan menolak email yang sudah terpakai. Pilih email yang belum digunakan; jika akun yang sama sudah ada sebagai user, command ini tidak akan menaikkan rolenya.

Masuk melalui `/login` dengan akun tersebut. Dari dashboard admin, buka **Kelola komponen, kerusakan & gejala**. Tambahkan komponen, kerusakan, gejala, lalu hubungkan gejala yang sesuai ke tiap kerusakan dan masukkan bobot hubungan. Konsultasi tersedia selama ada hubungan aktif antara gejala dan kerusakan aktif pada komponen aktif.

## Masalah umum

- **Konsultasi belum tersedia**: pastikan tersedia komponen dan kerusakan aktif, gejala aktif, serta hubungan aktif antara gejala dan kerusakan.
- **Login admin gagal**: pastikan command provisioning berhasil dan gunakan email yang dimasukkan saat command. Tidak ada password default.
- **Session driver tidak valid**: pastikan `.env` memakai `SESSION_DRIVER=database`, lalu jalankan migrasi bila tabel sesi belum ada.
- **Aset CSS/JS tidak tampil**: pastikan `npm run dev` masih berjalan untuk development, atau jalankan `npm run build` dan serve aset hasil build.
- **Email reset sandi lokal**: gunakan `MAIL_MAILER=log` dan periksa log lokal di `storage/logs`; jangan menyalin token reset ke kanal publik.

## Catatan keamanan

- Jangan membagikan file `.env`, `APP_KEY`, kata sandi, atau tautan reset.
- Jangan seed ulang untuk mengganti data yang sudah diedit.
- Hanya admin yang dapat mengelola katalog. Hasil konsultasi tetap menyimpan snapshot jawaban dan hasil agar riwayat tidak berubah saat katalog diedit.
- Instruksi tindakan berisiko, termasuk jumper PSU, tidak boleh diterbitkan tanpa review teknisi kompeten.
