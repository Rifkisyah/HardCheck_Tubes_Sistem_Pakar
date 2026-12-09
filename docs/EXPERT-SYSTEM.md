# Expert System Design — Certainty Factor

## Status dan batas metode

Rancangan implementasi: CF untuk merangking indikasi kerusakan hardware berdasarkan jawaban pengguna dan aturan pakar. Nilai CF adalah keyakinan relatif menurut basis pengetahuan ini, bukan probabilitas statistik, bukan jaminan, dan bukan konfirmasi pemeriksaan fisik. Sistem tidak memakai ambang diagnosis karena sumber tidak menetapkan threshold.

Sumber aturan: Juan Kalyzta dan Mohammad Syafrullah (2023), SKANIKA 6(1), Tabel 3 hlm. jurnal 15–16. Audit 53 relasi menemukan kecocokan penuh dengan spreadsheet. Dari 10 hipotesis dan 33 gejala, 47 aturan hardware dipertahankan sebagai kandidat; K05 “OS Bermasalah” dan enam relasinya berada di luar cakupan hardware. G20 belum memiliki relasi dan tidak boleh dipasangkan ke hipotesis tanpa sumber. Rujukan Ma’mun dkk. tidak digabung karena fakta dan jalur aturannya tidak terbukti setara dengan gejala pilihan user.

## Skala keyakinan pengguna

| Label | CF_user |
|---|---:|
| Pasti Tidak | -1.0 |
| Hampir Pasti Tidak | -0.8 |
| Kemungkinan Besar Tidak | -0.6 |
| Mungkin Tidak | -0.4 |
| Tidak Tahu / Tidak Yakin | **0.0** |
| Mungkin | +0.4 |
| Kemungkinan Besar | +0.6 |
| Hampir Pasti | +0.8 |
| Pasti | +1.0 |

Opsi “Tidak Tahu / Tidak Yakin” bernilai 0. Dalam wizard konsultasi, user mencentang gejala yang dialami lalu memilih tingkat keyakinan positif untuk gejala tersebut. Opsi negatif tidak ditampilkan pada kartu gejala terpilih karena bertentangan dengan pernyataan bahwa gejala itu dialami; opsi netral 0 juga tidak ditampilkan karena user dapat membiarkan gejala tidak dicentang jika tidak yakin gejala itu terjadi. Opsi skala penuh tetap tersimpan pada versi knowledge base dan dapat digunakan untuk data historis atau pengelolaan admin.

Server hanya menerima ID opsi skala milik versi sesi yang bernilai positif. CF_user dan label yang ditampilkan diambil dari basis data, tidak dari angka yang dikirim browser. Snapshot jawaban menyimpan kalimat pilihan yang dilihat user dan nilai CF_user saat sesi dibuat agar hasil dapat direproduksi. Gejala yang tidak dicentang tidak disimpan dan tidak dianggap sebagai bukti negatif.

## Data aturan

Setiap aturan menghubungkan satu gejala dengan satu hipotesis pada versi tertentu. `MB` dan `MD` berasal dari sumber, masing-masing pada [0,1].

```text
CF_pakar = MB - MD
CF_evidence = CF_user × CF_pakar
```

Simpan MB/MD sumber dan CF_pakar tervalidasi. Jangan menerima nilai itu dari browser. Jangan membulatkan nilai antara; gunakan desimal presisi tetap, dan lakukan pembulatan hanya untuk tampilan.

## Penggabungan bukti

Gabungkan evidence untuk setiap hipotesis secara terpisah dan dalam urutan stabil yang ditetapkan (default: kode gejala menaik). `old` adalah gabungan sementara, `new` adalah CF_evidence berikutnya.

| Kondisi | Rumus gabungan |
|---|---|
| salah satu nilai 0 | nilai lainnya (0 adalah identitas) |
| old ≥ 0 dan new ≥ 0 | `old + new × (1 - old)` |
| old < 0 dan new < 0 | `old + new × (1 + old)` |
| tanda berbeda | `(old + new) / (1 - min(abs(old), abs(new)))` |
| tanda berbeda, penyebut 0 (+1 dan -1) | status `conflict`; jangan menghasilkan angka arbitrer |

Setiap langkah harus mengembalikan old, new, kondisi, rumus, nilai sesudah dan urutan. Snapshot trace pada `diagnosis_evidence.step_status` memakai kolom `LONGTEXT` agar label kondisi/rumus yang lebih panjang tidak terpotong saat disimpan. Jaga nilai pada [-1,1] dengan validasi; jangan diam-diam clamp hasil yang rusak. Evidence bertanda negatif dapat menurunkan keyakinan akhir.

## Alur konsultasi dan hasil

1. Buat sesi dan tetapkan ID versi basis pengetahuan published saat itu.
2. Tampilkan pertanyaan dari gejala yang memiliki aturan aktif dalam versi tersebut.
3. Terima daftar ID gejala terpilih dan satu ID opsi keyakinan positif untuk setiap gejala; server memvalidasi gejala dan opsi terhadap versi sesi. Gejala yang tidak dipilih diabaikan.
4. Pada submit, server memvalidasi ulang kepemilikan sesi, versi, gejala, kecocokan satu opsi per gejala, dan bahwa opsi berasal dari skala versi sesi serta bernilai positif; tolak data yang tidak cocok.
5. Untuk setiap gejala terpilih, simpan label pengalaman dan nilai CF_user dari opsi versi yang dipilih, lalu ambil aturan terpercaya yang cocok. Gejala yang tidak dipilih tidak disimpan dan tidak memberi bukti negatif.
6. Hitung CF_evidence dan gabungkan kontribusi per hipotesis sesuai aturan di atas.
7. Urutkan hipotesis dengan skor akhir > 0 dari tertinggi. Jangan gunakan threshold buatan. Nilai nol/negatif tidak ditampilkan sebagai indikasi positif; boleh disertakan dalam detail penalaran bila membantu.
8. Bila tidak ada bukti terpakai atau tidak ada hasil positif, nyatakan informasi belum cukup. Bila konflik sempurna, nyatakan hasil konflik untuk hipotesis terkait dan jangan menyamarkannya sebagai angka.
9. Persistensikan jawaban, versi, hasil, evidence dan saran snapshot secara atomik.
10. Kepada user, tampilkan kemungkinan kerusakan dengan skor presentasi 0–100 untuk perbandingan, gejala terpilih, penjelasan sederhana dan saran aman. Tegaskan skor bukan persentase peluang atau jaminan. Jangan tampilkan nilai CF mentah, aturan, evidence, sumber, atau langkah hitung pada halaman user; detail teknis tetap di backend/admin.

## Sumber data dan keselamatan

### Forward Chaining dan fakta turunan

Peta relasi aktual untuk kedua penelitian tersedia pada [REASONING-TREE.md](REASONING-TREE.md). Diagram CF dan pohon tanya-jawab Ma’mun sengaja dipisah karena basis fakta dan mekanismenya berbeda.

- Gejala yang dipilih user menjadi fakta awal; aturan aktif dijalankan otomatis tanpa pemeriksaan tambahan. Sistem merekam dugaan kerusakan turunan, aturan pemicu, CF pakar, dan provenance dalam trace.
- Relasi yang tersedia saat ini menghubungkan satu gejala langsung ke satu dugaan kerusakan. Sumber belum menyediakan fakta perantara atau aturan IF majemuk untuk membentuk rantai seperti contoh ilustratif; jangan membuatnya tanpa sumber tervalidasi.
- Nilai CF tetap dihitung dengan rumus CF; untuk tampilan user, hasil positif dinormalisasi sebagai skor kekuatan indikasi 0–100. Skor hanya untuk membandingkan indikasi dan bukan peluang statistik. Trace inferensi menjelaskan aturan yang aktif di backend dan tidak mengubah rumus atau menggandakan evidence.
- Jangan tampilkan saran teknis berisiko sebelum ditinjau keselamatannya oleh teknisi kompeten. Hindari instruksi membuka PSU, melakukan jumper, atau menyentuh rangkaian hidup.

- Semua 53 pasangan data sumber telah diperiksa; gunakan workbook audit sebagai sumber kerja, tetapi pertahankan PDF/metadata dan provenance pada aplikasi.
- Jangan aktifkan K05 atau campur aturan Forward Chaining Ma’mun ke dataset CF hardware.
- Tindakan K06 “Coba jumper PSU” dikarantina sampai ditinjau teknisi kompeten dan tidak boleh muncul. Jangan menyarankan membuka PSU, melakukan jumper, atau menyentuh rangkaian hidup.
- Semua saran harus ditinjau; utamakan langkah berisiko rendah, seperti mematikan dan mencabut daya sebelum pemeriksaan eksternal serta menganjurkan teknisi untuk tindakan internal.
- Akurasi 100% dari 10 sampel pada artikel bukan klaim performa umum dan bukan kriteria akurasi aplikasi.

## Kriteria validasi knowledge base

Publish ditolak jika ada: provenance atau lokasi sumber aturan hilang; MB/MD di luar rentang; CF_pakar tidak sama dengan MB−MD; pasangan gejala/hipotesis duplikat; gejala/hipotesis/komponen tidak dikenal atau tidak aktif; konflik cakupan hardware/software; skala tidak lengkap atau nilai Tidak Tahu tidak 0; solusi versi tersebut belum safety-reviewed atau tidak dinyatakan aman; versi kosong; atau jumlah/relasi berubah tanpa catatan. Seluruh validasi publish harus memberikan pesan yang menunjuk record yang harus diperbaiki.

## Contoh hitung

Aturan punya MB=0.80 dan MD=0.10 sehingga CF_pakar=0.70. User menjawab “Kemungkinan Besar” sehingga CF_user=0.60 dan CF_evidence=0.42. Dengan evidence positif kedua sebesar 0.30, hasil gabungan `0.42 + 0.30 × (1 - 0.42) = 0.594`. Contoh menjelaskan metode, bukan menambah aturan pada basis pengetahuan.
