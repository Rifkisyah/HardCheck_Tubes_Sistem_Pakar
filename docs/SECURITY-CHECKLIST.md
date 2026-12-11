# Security Checklist

Checklist ini menjadi kriteria implementasi dan review sebelum rilis. Tandai selesai hanya ketika kontrol diimplementasikan dan bukti review tersimpan; status task tetap dicatat di `PROGRESS.md`.

Header dasar saat ini dipasang melalui middleware `SecurityHeaders`: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, dan `Permissions-Policy`. CSP same-origin hanya dikirim di production agar Vite development tetap berfungsi; script dan style sheet hanya dari origin sendiri, sementara atribut style diizinkan untuk deklarasi tipografi statis yang sudah ada. Tidak ada tag script/style inline atau referensi aset eksternal pada template yang diperiksa. Konfigurasi deploy tetap harus direview sebelum butir header ditandai selesai. HSTS hanya dikirim pada HTTPS di environment production.

Cookie session menggunakan `Secure` secara default saat `APP_ENV=production`; `HttpOnly` dan `SameSite=Lax` tetap aktif sebagai default framework. Environment deployment harus mempertahankan `SESSION_SECURE_COOKIE=true` dan menggunakan HTTPS.

Form ganti sandi pada profil mewajibkan sandi saat ini, konfirmasi sandi baru minimal 10 karakter, membatasi request dengan throttle, memperbarui remember token, dan meregenerasi session ID. Butir keamanan tetap menunggu pemeriksaan alur sebelum dicentang.

## Identitas dan akses

- [ ] Role hanya `admin`/`user`, ditetapkan server-side; registrasi publik selalu menghasilkan user biasa.
- [ ] Route dan aksi admin dilindungi auth, middleware/policy; UI menyembunyikan kontrol bukan pengganti otorisasi.
- [ ] Semua halaman konsultasi/hasil/riwayat memeriksa pemilik record; cegah IDOR dengan ID milik user lain.
- [ ] Perubahan role dan pembuatan admin dibatasi; tidak ada kredensial default.
- [ ] Password di-hash framework; autentikasi, reset sandi dan submit konsultasi diberi rate limit yang sesuai.

## Input, output, dan sesi

- [ ] Validasi server-side untuk setiap field; gunakan Form Request atau aturan validasi Livewire.
- [ ] Eloquent binding/parameterized query; jangan membuat SQL dari input mentah.
- [ ] Blade escaping digunakan untuk teks; konten HTML tidak dipercaya.
- [ ] CSRF aktif; sesi diregenerasi setelah login; cookie secure/HttpOnly/SameSite sesuai lingkungan produksi.
- [ ] Tidak menerima `role`, `user_id`, CF_pakar, CF_user numerik atau hasil final sebagai nilai otoritatif dari client.
- [ ] Jawaban user hanya menerima gejala aktif dan nilai tingkat pengalaman yang diizinkan aplikasi.

## Katalog dan kalkulasi

- [ ] Hubungan gejala–kerusakan unik; kerusakan, gejala, komponen, dan bobot divalidasi server-side.
- [ ] Bobot CF pakar dibatasi `[-1,1]`; user tidak dapat mengubah relasi katalog.
- [ ] Aturan gejala hanya dapat diubah admin; gejala harus aktif, bobot aturan `0.01–1`, kombinasi duplikat dan siklus inferensi ditolak.
- [ ] Hanya saran aktif yang telah dinyatakan aman yang dapat muncul.
- [ ] Solusi baru default tidak aktif dan menunggu tinjauan; penyetujuan perlu konfirmasi bahwa teknisi kompeten sudah meninjau; edit/delete dibatasi pada admin.
- [ ] Perhitungan deterministik berjalan di server; presisi antara dipertahankan; kondisi +1/-1 dinyatakan konflik.
- [ ] Hasil menyimpan input, nama, evidence, dan saran snapshots sehingga perubahan katalog tidak mengubah histori.
- [ ] Instruksi “jumper PSU” dan saran yang belum direview tidak dapat diterbitkan ke User.

## Data, konfigurasi, dan operasional

- [ ] Rahasia hanya di environment/secret store, tidak dikomit atau dicatat pada log.
- [ ] `APP_DEBUG=false` pada produksi; error publik tidak membocorkan stack trace atau konfigurasi.
- [ ] Database memakai least privilege, constraint, backup, dan akun koneksi berbeda per environment.
- [ ] Operasi simpan hasil dan publish memakai transaksi; strategi backup/restore ditinjau.
- [ ] Tidak ada tabel atau halaman audit perubahan katalog; akses admin tetap dilindungi role.
- [ ] Retensi dan penghapusan akun/riwayat ditetapkan; hanya data minimum dikumpulkan.
- [ ] Dependensi dan konfigurasi deploy ditinjau; HTTPS dan header/cookie keamanan aktif di produksi.

## Bukti review yang wajib sebelum rilis

- [ ] Pemeriksaan policy/IDOR mencakup user A membaca/mengubah sesi user B dan akses user ke semua route admin.
- [ ] Pemeriksaan validasi mencakup nilai CF di luar rentang, kode asing, rule duplikat, dan perubahan versi saat sesi berjalan.
- [ ] Pemeriksaan kalkulator mencakup nilai positif/negatif, nol, campuran tanda, batas, urutan, dan konflik sempurna.
- [ ] Pemeriksaan publish gagal dengan benar untuk provenance/safety yang hilang dan rollback tanpa versi parsial.
- [ ] Pemeriksaan konfigurasi produksi memastikan debug nonaktif serta tidak ada secret pada repository/log.
