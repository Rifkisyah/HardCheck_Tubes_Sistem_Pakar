# Expert System Design — Certainty Factor

## Metode

HardCheck merangking indikasi kerusakan hardware. Nilai akhir adalah tingkat dukungan menurut bobot yang disimpan pada pasangan gejala–kerusakan; bukan probabilitas statistik, jaminan, atau konfirmasi pemeriksaan fisik.

Data awal CF mengacu pada penelitian Juan Kalyzta dan Mohammad Syafrullah, SKANIKA 6(1), Tabel 3 hlm. 15–16. Audit menemukan 53 pasangan pada dataset asal; 47 pasangan hardware digunakan. K05 dan enam relasi software-nya dikecualikan. Dataset dan bibliografi untuk kebutuhan penelitian tetap berada di dokumentasi proyek, bukan modul aplikasi admin.

## Relasi dan bobot pakar

Tabel `damage_symptom_rules` menyimpan satu pasangan unik antara kerusakan dan gejala, nilai `cf_expert` bertanda `[-1,1]`, dan status aktif. Admin menambahkan/mengubah bobot langsung pada hubungan yang dikelola. Tidak ada tabel sumber, versi, draft, atau proses publish.

Bobot data awal yang sebelumnya dihitung sebagai `MB - MD` dipindahkan ke `cf_expert`. Saat evidence historis baru disimpan, MB/MD representasional diturunkan menjadi `max(cf_expert,0)` dan `max(-cf_expert,0)` agar trace yang ada tetap dapat direkonstruksi; kalkulasi menggunakan `cf_expert` langsung.

## Jawaban user

User mencentang gejala yang dialami lalu memilih seberapa yakin gejala itu terjadi. Pilihan antarmuka mengambil nilai dari skala positif proyek yang sudah digunakan:

| Nilai internal | Label user |
|---:|---|
| 0.4 | Mungkin gejala ini terjadi |
| 0.6 | Kemungkinan besar gejala ini terjadi |
| 0.8 | Saya hampir yakin gejala ini terjadi |
| 1.0 | Saya yakin gejala ini terjadi |

Opsi negatif atau netral tidak ditampilkan karena checkbox menandakan gejala dialami. User yang ragu apakah gejala terjadi dapat membiarkannya tidak dicentang. Nilai tidak ditampilkan dan tidak dipercaya dari browser; server memetakan pilihan ke nilai yang diizinkan. Jawaban menyimpan label dan nilai snapshot.

## Rumus

```text
CF_evidence = CF_user × CF_expert
```

Untuk evidence pada kerusakan yang sama, `old` adalah gabungan sementara dan `new` adalah evidence selanjutnya:

| Kondisi | Rumus |
|---|---|
| Salah satu nilai nol | Nilai lainnya |
| Keduanya positif/nol | `old + new × (1 - old)` |
| Keduanya negatif | `old + new × (1 + old)` |
| Tanda berbeda | `(old + new) / (1 - min(abs(old), abs(new)))` |
| Tanda berbeda dan penyebut nol | status konflik; jangan memaksakan angka |

Perhitungan berjalan di `CertaintyFactorCalculator`, memakai presisi penuh dan urutan gejala yang stabil. Hasil positif dirangking; tidak ada ambang diagnosis buatan. Tampilan user mengubah nilai hasil positif ke skor pembanding 0–100 dan menjelaskan bahwa itu bukan peluang.

## Alur konsultasi dan fakta turunan

1. Buat sesi milik user tanpa mengikatnya ke versi katalog.
2. Tampilkan gejala aktif yang memiliki hubungan aktif ke kerusakan serta komponen aktif.
3. Validasi satu pilihan tingkat pengalaman untuk tiap gejala terpilih.
4. Baca `cf_expert` dari relasi aktif di database; jangan menerima bobot dari browser.
5. Hitung evidence dan gabungkan per kerusakan.
6. Forward Chaining otomatis memperlakukan gejala user sebagai fakta awal dan hubungan aktif sebagai pemicu fakta kerusakan. Tidak ada input pemeriksaan tambahan.
7. Simpan jawaban, CF, hasil, evidence, fakta turunan, dan saran sebagai snapshots dalam transaksi.
8. Perubahan katalog hanya memengaruhi sesi berikutnya; hasil dan riwayat lama tidak dihitung ulang.

Saat ini aturan adalah relasi langsung gejala → kerusakan. Jangan membuat fakta perantara atau aturan majemuk tanpa dataset yang mendukungnya. Nilai CF, bobot admin, aturan internal, dan langkah hitung tidak ditampilkan kepada user.

## Keselamatan

Jangan tampilkan instruksi membuka PSU, jumper, atau menyentuh rangkaian bertegangan. Tampilkan hanya saran yang aktif, approved, dan safe. Hasil selalu disebut indikasi awal dan bukan pengganti pemeriksaan teknisi.
