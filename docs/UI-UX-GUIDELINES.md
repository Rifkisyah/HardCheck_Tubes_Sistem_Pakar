# UI/UX Guidelines

## Arah visual

Gunakan perpaduan **Glassmorphism Containers** dan **Claymorphism Controls (Tactile Clay UI)** yang ditopang oleh **Minimalism** dan **Dashboard Design**. Kontainer utama dan kartu menggunakan permukaan kaca buram (*frosted glass*) berlapis dengan tepi tipis bercahaya agar terasa ringan dan modern, sementara elemen interaktif (tombol, *icon orbs*, *badge*, dan input cekung) memiliki volume taktil seperti tanah liat matte tanpa penggunaan warna ungu.

### Prinsip Visual Utama

- **Glassmorphism pada Kontainer**: kartu, panel, navigasi mengambang, dan wadah tabel menggunakan latar putih transparan (`rgba(255, 255, 255, 0.50–0.68)`), `backdrop-filter: blur(20px) saturate(160%)`, border tipis terang (`rgba(255, 255, 255, 0.72)`), sorotan tepi atas dalam, dan bayangan ambient lembut agar *floating background blobs* membiaskan cahaya di balik kontainer.
- **Claymorphism pada Kontrol**: tombol, *icon orbs*, dan opsi pilihan konsultasi menggunakan sudut membulat lembut, gradien bernuansa biru-teal, bayangan 4-lapis (bayangan luar + *highlight* kiri-atas + *inner rim*), efek angkat saat *hover* (`hover:-translate-y-1`), dan efek tekan *squish* saat diklik (`active:scale-[0.92]` + *inset shadow*). Input menggunakan gaya cekung (*recessed*) dengan *inset shadow*.
- **Minimalism & Dashboard Design**: tampilkan informasi yang relevan dengan tugas pengguna, pertahankan hierarki tegas, whitespace lega, dan pisahkan jelas pengalaman User dari konsol Admin.

---

## Sistem Token Desain

### Warna (*Ocean Sky & Teal Slate* — Tanpa Ungu)

| Peran | Token / Kelas | Nilai Hex | Penggunaan |
|---|---|---|---|
| **Canvas (Latar)** | `--color-clay-canvas` | `#F1F6FA` | Latar utama halaman (*cool ice-mist*; jangan gunakan `#FFFFFF` polos sebagai kanvas) |
| **Teks Primer** | `--color-clay-foreground` | `#1E293B` | Judul, teks utama, angka, dan ikon utama (*Deep Slate*, kontras WCAG AA) |
| **Teks Sekunder / Muted** | `--color-clay-muted` | `#475569` | Teks isi sekunder, label, placeholder, dan metadata (*Cool Slate*; jangan lebih terang dari `#64748B`) |
| **Aksen Primer** | `--color-clay-accent` | `#0284C7` | CTA utama, tautan penting, status aktif, dan sorotan brand (*Ocean Blue*) |
| **Aksen Primer Terang** | `--color-clay-accent-light` | `#38BDF8` | Titik awal gradien tombol clay dan *orb* (*Sky Blue*) |
| **Aksen Sekunder** | `--color-clay-accent-alt` | `#0D9488` | Gradien aksen dan penekanan sekunder (*Teal*) |
| **Tersier / Info** | `--color-clay-info` | `#0EA5E9` | Elemen informasional dan *background blob* |
| **Sukses / Positif** | `--color-clay-success` | `#10B981` | Centang, status *published*, dan bukti/indikasi positif (*Emerald Green*) |
| **Peringatan** | `--color-clay-warning` | `#F59E0B` | Peringatan keselamatan, status *draft*, dan perhatian (*Amber*) |
| **Recessed Surface** | `--color-clay-recessed` | `#E5EEF5` | Permukaan input cekung dan track *progress bar* |

**Aturan warna & gradien**:
- **Tombol Primer**: `bg-gradient-to-br from-[#38BDF8] to-[#0284C7]` dengan teks putih.
- **Icon Orbs**: gradien berwarna selaras tanpa ungu (`from-sky-400 to-blue-600`, `from-teal-400 to-teal-600`, `from-emerald-400 to-emerald-600`, `from-amber-400 to-amber-600`, `from-cyan-400 to-sky-600`).
- **Text Gradient (`.clay-text-gradient`)**: hanya digunakan pada judul hero berukuran besar (`text-5xl` ke atas) dari `#1E293B` ke `#0284C7` dan `#0D9488`.
- **Background Blobs**: warna biru langit, teal, dan cyan lembut (`bg-[#38BDF8]/20`, `bg-[#2DD4BF]/18`, `bg-[#0284C7]/12`) dengan `blur-3xl` agar efek kaca kontainer tampak nyata.
- Jangan memakai warna ungu/lavender di latar, aksen, gradien, maupun bayangan. Jangan gunakan teks abu-abu lebih terang dari `#64748B`.

### Tipografi

- **Headings, Angka Statistik & Label Kontrol**: **Plus Jakarta Sans** (Google Fonts, bobot `600`/`700`/`800`). Modern, geometris, ramah, namun tetap profesional untuk sistem pakar perangkat keras. Terapkan melalui kelas `.font-display` atau elemen heading (`h1`–`h4`) tanpa *inline style* berulang.
- **Body & UI Umum**: **Inter** (Google Fonts, bobot `400`/`500`/`600`), diterapkan secara global pada `body`.

**Skala & Hierarki**:
- **Hero Headline**: `text-4xl sm:text-5xl lg:text-6xl`, `font-extrabold` (800), `tracking-tight`, `leading-[1.1]`, Plus Jakarta Sans.
- **Section Titles**: `text-2xl sm:text-3xl lg:text-4xl`, `font-extrabold`, Plus Jakarta Sans.
- **Card Titles**: `text-xl` hingga `text-2xl`, `font-bold` hingga `font-extrabold`, Plus Jakarta Sans.
- **Body Text**: `text-base` hingga `text-lg`, `font-normal` hingga `font-medium`, `leading-relaxed` (`1.625`), Inter. Batasi lebar baca nyaman `max-w-2xl` hingga `max-w-3xl`.
- **Small Text / Metadata**: `text-sm` hingga `text-xs`, `font-medium` atau `font-semibold`.

### Bentuk & Radius

- **Kontainer Besar / Hero Section / Navigasi**: `rounded-[28px]` hingga `rounded-[40px]`.
- **Kartu Kaca Standar**: `rounded-[28px]` (panel bersarang di dalamnya `rounded-[20px]`–`rounded-[24px]`).
- **Tombol & Input**: `rounded-[18px]` hingga `rounded-[20px]`.
- **Wadah Ikon**: `rounded-2xl` (`16px`) atau `rounded-full` untuk *icon orb*.
- **Badge Status**: `rounded-full`.
- Hindari sudut tajam (`rounded-md`, `rounded-sm`).

### Bayangan & Permukaan (*Glass Containers + Clay Controls*)

1. **Glass Container (`.glass-card` / `.glass-card-dense`)**:
   - Latar: `rgba(255, 255, 255, 0.52)` (atau `0.72` untuk tabel/form padat agar keterbacaan tetap tinggi).
   - Blur: `backdrop-filter: blur(22px) saturate(165%)`.
   - Border: `1px solid rgba(255, 255, 255, 0.75)`.
   - Shadow: `0 18px 42px -14px rgba(15, 45, 75, 0.12), inset 0 1px 1px rgba(255, 255, 255, 0.9)`.
2. **Clay Button (High Convexity)**:
   - Outer drop shadow biru-slate lembut + *top-left highlight* + *inner rim* + *bottom-right shade*.
3. **Clay Pressed (Recessed Input & Active Squish)**:
   - `inset 8px 8px 16px #d2dfec, inset -8px -8px 16px #ffffff`.

---

## Ikonografi

- Gunakan **ikon SVG vektor yang konsisten** (gaya *stroke* bersih 1.75–2px dengan `stroke-linecap="round"` dan `stroke-linejoin="round"`), **bukan** huruf tunggal atau simbol ASCII seadanya di dalam *icon orb*.
- Tempatkan ikon di dalam `.clay-orb` atau di samping teks tombol/tautan bila memperjelas arti.
- Semua ikon dekoratif wajib memiliki `aria-hidden="true"`.

---

## Arsitektur Komponen & Animasi

Tailwind CSS 4 sudah terpasang; definisikan token di `resources/css/app.css` dan sediakan komponen Blade terpusat (`<x-clay.card>`, `<x-clay.badge>`, `<x-clay.alert>`, `<x-clay.icon>`, `<x-clay.modal>`).

- **Kartu Glassmorphism**: `glass-card` untuk ringkasan, dashboard, kartu pertanyaan, dan hasil; `glass-card-dense` (`bg-white/75`) untuk tabel admin dan formulir panjang. Kartu interaktif mengangkat halus saat *hover* (`hover:-translate-y-1.5`).
- **Label Claymorphism (`.clay-label`)**: seluruh label field formulir memakai gaya kapsul/chip clay taktil (latar lembut, radius `14px`, bayangan clay ringan, dan tipografi tegas) sehingga hierarki antara label, input cekung, dan pesan validasi terlihat jelas. Label opsi checkbox menggunakan chip clay (`.clay-check-pill`).
- **Tombol Clay & Penempatan**: seluruh tombol aksi—termasuk tombol **Kembali (Back)**, **Konfirmasi (Confirm)**, **Edit**, **Batal**, dan **Nonaktifkan**—wajib memiliki wadah tombol claymorphism yang tegas (`min-h-11` / `h-11`–`h-13`, padding lega, bayangan clay jelas) dan tidak boleh berupa tautan teks polos. Tempatkan tombol Back secara konsisten di bilah header halaman, dan tombol aksi utama/konfirmasi di footer formulir atau popup.
- **Form Edit & Konfirmasi Popup (`<x-clay.modal>`)**: formulir edit pada tabel/daftar admin serta konfirmasi tindakan kritis (seperti publish versi atau nonaktifkan aturan) disajikan dalam popup modal `<dialog>` bergaya Glass-Clay yang proporsional (`max-w-xl`–`max-w-2xl`) dengan jarak input lega dan tombol Batal/Konfirmasi yang jelas.
- **Sejajar Tengah Ikon & Teks**: setiap ikon yang berjajaran dengan teks (pada tombol, tautan kembali, label, badge, `<summary>`, dan menu) wajib menggunakan `inline-flex items-center` dengan ikon `shrink-0` dan `leading-none`/`leading-tight` pada teks agar sejajar tepat di tengah secara vertikal.
- **Input Cekung**: `bg-[#E5EEF5]` dengan `shadow-clayPressed`, terangkat menjadi `bg-white/95` + ring fokus biru saat aktif.
- **Animasi**: `clay-float`, `clay-float-delayed`, `clay-float-slow`, dan `clay-breathe` untuk *blobs* latar belakang dan *orbs*, dengan `@media (prefers-reduced-motion: reduce)` wajib menonaktifkan seluruh gerak.

---

## Komposisi Dashboard, Konsultasi, Hasil, Admin & Aksesibilitas

- **Arah desain**: Bahasa Indonesia tenang dan mudah dipahami. Hasil adalah indikasi berdasarkan pengetahuan yang tersedia; hindari kata “pasti rusak” dan istilah “probabilitas”. Pisahkan pengalaman User dari konsol Admin.
- **Navigasi & Layout**:
  - **User**: Dashboard, Konsultasi, Riwayat, Profil; menu ringkas aksesibel keyboard di mobile.
  - **Admin**: Dashboard, Komponen, Kerusakan, Gejala, Aturan gejala, Solusi, Akun.
  - Responsif dari layar kecil; form konsultasi satu kolom, tabel admin dalam wadah `glass-card-dense` yang dapat digulir horizontal tanpa menyembunyikan status atau aksi.
- **Konsultasi**: tampilkan daftar gejala dalam satu kolom dengan kalimat awam, kolom pencarian, dan checkbox. Setelah dicentang, tampilkan kartu pilihan tingkat keyakinan dengan tombol radio bergaya pilihan; gunakan kalimat yang menyatakan seberapa yakin gejala dialami, tanpa angka CF. Tampilkan pilihan tercentang di bagian atas sesuai urutan centang, termasuk saat pencarian aktif. Batasi tinggi daftar dan jadikan isinya dapat digulir; pencarian tidak membatalkan pilihan. User meninjau gejala beserta tingkat pengalaman lalu mengirim. Sembunyikan nilai CF, istilah sistem pakar, kode aturan, sumber teknis, bukti perhitungan, dan detail versi basis pengetahuan dari semua halaman user.
- **Halaman hasil**: tampilkan gejala awal, temuan baru, dan urutan penjelasan dengan bahasa sehari-hari seperti “Gejala X mengarah pada kemungkinan Y”. Tampilkan skor “Kekuatan indikasi” 0–100 dan langkah aman. Batasi tinggi daftar kemungkinan kerusakan dan jadikan isinya dapat digulir. Sembunyikan angka CF asli, kode/isi aturan, sumber teknis, trace internal, evidence, dan langkah hitung. Sertakan penjelasan sederhana bila belum ada temuan.
- **Dashboard user**: tampilkan kartu konsultasi utama selebar area konten. Jangan tampilkan kartu keselamatan terpisah di sampingnya; saran keselamatan disampaikan pada halaman hasil bila relevan.
- **Admin**: dashboard menyediakan modul terpisah untuk Komponen, Kerusakan, Gejala, Aturan gejala, dan Solusi. Data katalog dapat dihapus dengan konfirmasi; jika masih dipakai relasi atau aturan, aplikasi menolak penghapusan serta menjelaskan dependensi yang harus dibereskan. Modul Solusi memiliki form tambah/edit/hapus, pilihan kerusakan, isi panduan, tingkat keamanan, status tinjauan, dan kontrol tampil. Solusi baru tidak aktif dan menunggu tinjauan; hanya panduan yang disetujui, aman, dan aktif dapat dipakai konsultasi. Checkbox konfirmasi menjelaskan bahwa persetujuan hanya dilakukan setelah ditinjau teknisi kompeten. Dialog edit berada di luar container scroll agar tidak terpotong. Tidak ada menu sumber, versi/publish basis pengetahuan, atau audit perubahan. Bobot dan status teknis hanya ditampilkan pada halaman admin.
- **Aksesibilitas**: semantic HTML, label jelas, fokus `:focus-visible` kontras tinggi, area sentuh minimal `44px`, status tidak bergantung pada warna saja, format desimal Indonesia, dan seluruh state utama (loading, kosong, berhasil, gagal, tidak berizin, tidak ditemukan).

---

## Checklist Implementasi

- [ ] **Palet**: *Ocean Sky & Teal Slate* (`#F1F6FA`, `#1E293B`, `#475569`, `#0284C7`, `#0D9488`) tanpa ungu.
- [ ] **Tipografi**: `Plus Jakarta Sans` (heading/angka) + `Inter` (body) tanpa *inline style* berulang.
- [ ] **Kontainer Glassmorphism**: `backdrop-blur` + transparansi lembut + border kaca terang + *animated sky/teal blobs*.
- [ ] **Kontrol Clay**: tombol gradien biru-teal dengan *click squish* dan input cekung (`shadow-clayPressed`).
- [ ] **Ikon SVG**: seluruh *icon orb*, alert, navigasi, dan kartu memakai ikon SVG yang relevan.
- [ ] **Domain & Aksesibilitas**: alur konsultasi, hasil CF, admin rule, dan `prefers-reduced-motion` terjaga.

## Halaman error

- Pesan untuk akses ditolak, halaman tidak ditemukan, sesi kedaluwarsa, pembatasan permintaan, gangguan server, dan pemeliharaan menggunakan Bahasa Indonesia.
- Jangan tampilkan exception, stack trace, query, path server, atau konfigurasi. Sediakan tautan kembali ke halaman utama.
- Gunakan layout ringan yang tidak membutuhkan data akun atau sesi untuk menjelaskan kegagalan.
