# System Architecture

## Prinsip

Laravel monolith dengan MVC dan service layer yang mengisolasi aturan bisnis. Implementasi awal menggunakan Blade server-rendered, controller tipis, validasi request Laravel, dan Tailwind CSS 4 yang sudah tersedia; belum menambah dependensi UI/auth. Jangan menaruh rumus CF di controller atau mengandalkan nilai CF dari browser. MySQL adalah target sesuai konfigurasi saat discovery, tetapi server belum terbukti tersedia.

## Konteks dan aliran utama

```mermaid
flowchart LR
  U[User] --> WEB[Blade / Livewire UI]
  A[Admin] --> WEB
  WEB --> AUTH[Authentication + Policies]
  AUTH --> APP[Application Controllers / Actions]
  APP --> DOMAIN[Domain Services]
  DOMAIN --> CALC[Pure CF Calculator]
  DOMAIN --> FC[Forward Chaining Fact Engine]
  DOMAIN --> KB[Knowledge Base Validator / Publisher]
  APP --> ORM[Eloquent Models]
  ORM --> DB[(MySQL)]
  APP --> AUDIT[Audit Log]
```

Konsultasi: request tervalidasi → sesi dan versi aktif → gejala yang dipilih → aturan sumber gejala-ke-dugaan kerusakan ditelusuri otomatis → kalkulasi CF server-side → simpan trace snapshot dan tampilkan hasil. Tidak ada input fakta atau pemeriksaan lanjutan terpisah. Publish knowledge base tidak boleh mengubah versi yang sedang dipakai sesi historis.

## Lapisan aplikasi

| Lapisan | Tanggung jawab |
|---|---|
| Routes / Middleware | Route name, auth, role access, throttle, binding |
| Controllers / Livewire | Orkestrasi tipis, validasi input, hasil response; tanpa rumus domain |
| Form Requests / Livewire validation | Bentuk, rentang, kepemilikan dan validasi input |
| Policies | Autorisasi admin, user, dan kepemilikan konsultasi |
| Application services | `DiagnosisService`, `KnowledgeBasePublisher`, `KnowledgeSourceValidator` |
| Domain service | `CertaintyFactorCalculator` murni, deterministik, tanpa akses database |
| Models / Repositories bila perlu | Relasi dan persistensi Eloquent; hindari abstraksi repository tanpa kebutuhan nyata |
| Presenter / Resource | Membentuk penjelasan dan format tampilan tanpa mengubah nilai domain |
| Database | Foreign key, unique/check constraints, transaksi dan indeks |

## Komponen yang direncanakan

- `DiagnosisService`: membuat sesi, menetapkan versi aktif, validasi jawaban, mengorkestrasi perhitungan dan persistensi.
- `CertaintyFactorCalculator`: menerima bukti tervalidasi; mengembalikan langkah kontribusi, kombinasi dan status konflik.
- `ForwardChainingEngine`: menurunkan dugaan kerusakan dari gejala terpilih memakai aturan aktif dan menyimpan fakta awal, hasil turunan, serta provenance. Sumber saat ini hanya mendukung relasi langsung gejala → dugaan kerusakan; fakta perantara atau premis gabungan tidak boleh direka.
- `KnowledgeSourceValidator`: memeriksa provenance, MB/MD, kode, duplikasi, relasi, cakupan, dan keselamatan.
- `KnowledgeBasePublisher`: menerbitkan draft secara atomik, menutup status versi sebelumnya tanpa menghapusnya, mencatat audit.
- `Policies`: mengunci resource admin dan memastikan user hanya mengakses record miliknya.
- Models utama: `User`, `HardwareComponent`, `DamageHypothesis`, `Symptom`, `Solution`, `KnowledgeSource`, `KnowledgeBaseVersion`, `KnowledgeRule`, `AnswerScaleOption`, `DiagnosisSession`, `DiagnosisAnswer`, `DiagnosisResult`, `DiagnosisEvidence`, `DiagnosisResultSolution`, `KnowledgeAuditLog`.

## Batas kepercayaan

Browser tidak dipercaya untuk role, CF_user numerik, CF_pakar, MB/MD, versi aktif, hasil, atau ID pemilik. Browser hanya mengirim ID opsi tingkat keyakinan; server memvalidasi bahwa tiap gejala terpilih memiliki satu opsi positif pada skala versi sesi, lalu mengambil CF_user dari basis data. Fakta awal inferensi berasal dari gejala yang sama; dugaan turunan ditentukan otomatis oleh aturan aktif. Draft admin tidak dipakai kalkulator publik. Hanya versi published yang lolos validasi digunakan untuk konsultasi baru.

## Transaksi dan konsistensi

Simpan hasil konsultasi beserta evidence dalam satu transaksi; jika salah satu gagal, jangan tinggalkan hasil parsial. Publish versi dan audit terkait juga transaksional. Gunakan snapshot nilai yang digunakan pada saat konsultasi agar perubahan master data tidak mengubah interpretasi historis. Kunci urutan pemrosesan berdasarkan kode gejala (atau urutan eksplisit berversi) dan uji hasil deterministik nanti.

## Operasi dan lingkungan

Sebelum implementasi, siapkan koneksi database yang berhasil, baseline Git, dan selesaikan `php artisan boost:install` sesuai instruksi repo. Kelola rahasia lewat `.env`, nonaktifkan debug di produksi, siapkan backup dan migrasi rollback plan. Detail deploy ditetapkan pada fase deployment; jangan anggap environment lokal siap hanya karena `.env` ada.
