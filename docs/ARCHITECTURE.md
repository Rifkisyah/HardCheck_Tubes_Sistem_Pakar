# System Architecture

## Prinsip

HardCheck adalah Laravel monolith dengan Blade, controller, Eloquent, dan service layer. CF dihitung di server; browser hanya mengirim pilihan gejala dan tingkat pengalaman. Admin mengelola katalog langsung tanpa workflow versi, sumber, publish, atau audit perubahan.

## Alur aplikasi

```mermaid
flowchart LR
  U[User] --> UI[Blade]
  A[Admin] --> UI
  UI --> AUTH[Auth dan role]
  AUTH --> C[Controllers]
  C --> D[DiagnosisService]
  D --> R[Relasi kerusakan dan gejala]
  D --> CF[CF Calculator]
  D --> FC[Forward Chaining]
  D --> DB[(MySQL)]
  C --> CAT[Admin Catalog Controller]
  CAT --> DB
```

Alur konsultasi: sesi milik user dibuat → user memilih gejala dan tingkat keyakinan → server mengambil bobot tiap pasangan gejala/kerusakan → CF dan fakta turunan dihitung → jawaban, bukti, hasil, dan trace disimpan dalam satu transaksi.

## Modul dan batas tanggung jawab

| Komponen | Tanggung jawab |
|---|---|
| `KnowledgeCatalogController` | CRUD komponen, kerusakan, gejala, serta menghubungkan gejala dan bobotnya ke kerusakan |
| `ForwardChainingRuleController` | CRUD aturan gejala, validasi kondisi/kesimpulan aktif, cegah aturan duplikat dan siklus inferensi |
| `SolutionController` | CRUD panduan solusi dan validasi prasyarat sebelum solusi dapat disetujui/ditampilkan |
| `DamageSymptomRule` | Relasi langsung satu kerusakan dan satu gejala, bobot pakar, dan status aktif |
| `ForwardChainingRule` | Aturan yang menyimpulkan gejala katalog dari kondisi AND/OR |
| `DiagnosisService` | Membuat sesi, memvalidasi pilihan, menghitung CF, menurunkan fakta, dan menyimpan snapshot hasil |
| `AnswerScaleLabel` | Menyediakan label dan nilai tingkat pengalaman yang tetap; nilai tetap divalidasi server-side |
| `CertaintyFactorCalculator` | Kalkulasi evidence, penggabungan CF dan status konflik tanpa query database |
| `ForwardChainingEngine` | Menerapkan aturan gejala secara berulang, menghitung premis AND/OR, membentuk fakta baru, dan membuat ringkasan yang aman ditampilkan |
| `Policies` | Membatasi operasi admin dan memastikan user hanya mengakses konsultasi miliknya |

Tidak ada controller, model, route, atau halaman admin untuk sumber, basis pengetahuan berversi, publish, maupun audit perubahan.

## Relasi data konsultasi

Satu komponen memiliki banyak kerusakan. Kerusakan dan gejala terhubung lewat `damage_symptom_rules`; satu kerusakan dapat memiliki banyak gejala dan satu gejala dapat menunjang beberapa kerusakan. Setiap pasangan memiliki bobot CF pakar tersendiri. Relasi many-to-many menjaga struktur dataset yang memang memakai satu gejala untuk beberapa kemungkinan kerusakan. `forward_chaining_rules` menyimpan satu gejala kesimpulan, operator AND/OR, dan bobot aturan; `forward_chaining_rule_conditions` menyimpan satu atau beberapa gejala syarat. Aturan dapat membentuk rantai, tetapi siklus ditolak saat disimpan. Gejala kesimpulan harus sudah ada pada katalog dan dapat dihubungkan ke kerusakan secara terpisah.

Perubahan katalog langsung digunakan oleh sesi konsultasi baru. Sesi lama tetap menampilkan hasil dari snapshot jawaban, nama kerusakan, bukti, dan saran yang tersimpan ketika sesi dihitung.

## Keamanan dan konsistensi

- Role, ID kepemilikan, CF_user, CF_pakar, dan hasil akhir tidak dipercaya dari browser.
- CF_user dipetakan dari nilai pilihan yang diizinkan oleh `AnswerScaleLabel`; CF_pakar dibaca dari `damage_symptom_rules`.
- Hanya admin yang dapat membuat/mengubah aturan gejala; input dibatasi pada gejala aktif, aturan duplikat dan siklus ditolak, dan sesi menghitung salinan aturan aktif server-side.
- Solusi yang baru dibuat berstatus menunggu tinjauan dan nonaktif. Hanya solusi yang sudah dikonfirmasi ditinjau teknisi, disetujui, aman, dan aktif yang disalin ke hasil konsultasi baru.
- Katalog tidak dihapus jika masih memiliki dependensi aktif di tabel operasional; urutan pembersihan disampaikan melalui validasi. FK historis yang mempunyai snapshot dibuat null saat data sumber dihapus.
- Semua gejala harus aktif dan memiliki setidaknya satu relasi aktif ke kerusakan dan komponen aktif.
- Penyimpanan jawaban, bukti, hasil, dan trace berada dalam satu transaksi.
- Penghapusan relasi gejala tidak menghapus snapshot hasil konsultasi lama.
- Tidak ada log audit perubahan katalog/role. Pembatasan akses tetap ditegakkan melalui middleware dan policy.

## Migrasi penyederhanaan

Migrasi `2026_12_10_110000_simplify_knowledge_catalog` menyalin relasi aktif dari versi published terakhir atau, bila belum ada, versi dengan ID tertinggi. Setelah pemindahan, migration menghapus tabel versi, sumber, skala tersimpan, aturan versi, serta audit; kolom versi/sumber dari tabel terkait juga dihapus. Migration juga menghapus jejak sumber dari bukti lama. Migrasi ini forward-only karena data versi, metadata sumber, dan log audit memang dihapus sesuai rancangan baru. Migrasi belum dijalankan pada database lokal.
