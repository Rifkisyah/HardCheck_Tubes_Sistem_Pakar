# Expert System Design — Certainty Factor

## Metode

HardCheck merangking indikasi kerusakan hardware. Nilai akhir adalah tingkat dukungan menurut bobot yang disimpan pada pasangan gejala–kerusakan; bukan probabilitas statistik, jaminan, atau konfirmasi pemeriksaan fisik.

Data awal CF mengacu pada penelitian Juan Kalyzta dan Mohammad Syafrullah, SKANIKA 6(1), Tabel 3 hlm. 15–16. Audit menemukan 53 pasangan pada dataset asal; 47 pasangan hardware digunakan. K05 dan enam relasi software-nya dikecualikan. Dataset dan bibliografi untuk kebutuhan penelitian tetap berada di dokumentasi proyek, bukan modul aplikasi admin.

## Relasi dan bobot pakar

Tabel `damage_symptom_rules` menyimpan satu pasangan unik antara kerusakan dan gejala, nilai `cf_expert` bertanda `[-1,1]`, dan status aktif. Admin menambahkan/mengubah bobot langsung pada hubungan yang dikelola. Tidak ada tabel sumber, versi, draft, atau proses publish.

Aturan Forward Chaining disimpan terpisah di `forward_chaining_rules` dan `forward_chaining_rule_conditions`. Satu aturan menyimpulkan satu gejala yang sudah ada dari satu atau beberapa gejala syarat. Operator `and` mensyaratkan semua gejala; operator `or` mensyaratkan minimal satu gejala. Premis AND memakai CF minimum, sedangkan premis OR memakai CF maksimum agar pemenuhan beberapa alternatif tidak menggandakan keyakinan. Aturan memiliki bobot CF pakar positif `0.01–1`.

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
4. Mulai Forward Chaining dari fakta gejala pilihan. Jalankan aturan aktif berulang kali selama syarat AND lengkap atau minimal satu syarat OR tersedia; setiap aturan menghasilkan gejala kesimpulan yang sudah terdaftar.
5. Hitung keyakinan premis AND dari nilai minimum syarat atau premis OR dari nilai maksimum syarat yang terpenuhi, lalu kalikan dengan bobot aturan. Jika aturan berbeda menyimpulkan gejala sama, gabungkan kontribusinya memakai rumus CF yang terdokumentasi.
6. Jangan mengganti nilai gejala yang dipilih langsung user dengan hasil inferensi. Fakta turunan yang sudah dipilih user tidak ditambahkan ulang.
7. Baca `cf_expert` dari `damage_symptom_rules` untuk seluruh gejala awal dan fakta turunan; hitung evidence dan gabungkan per kerusakan satu kali per pasangan gejala–kerusakan.
8. Fakta turunan tanpa hubungan aktif ke kerusakan tetap ditampilkan sebagai temuan, tetapi tidak menambah skor indikasi kerusakan.
9. Simpan jawaban user, evidence termasuk penanda inferred, hasil, trace fakta/rule snapshot, dan saran dalam transaksi.
10. Perubahan katalog atau aturan hanya memengaruhi sesi berikutnya; hasil dan riwayat lama tidak dihitung ulang.

Aturan langsung gejala → kerusakan tetap menjadi sumber kontribusi diagnosis CF. Aturan gejala → gejala membentuk closure fakta secara otomatis dan dapat berantai; aturan tidak boleh menyimpulkan dirinya sendiri, duplikat dan siklus antaraturan dicegah. Crosswalk istilah yang direkomendasikan dari sumber adalah Ma’mun G006 “terdengar bunyi beep” ↔ CF G05 “Alarm BIOS berbunyi”. Crosswalk ini hanya membantu menyelaraskan istilah; ia bukan aturan FC, tidak menambah fakta, dan tidak memengaruhi skor. Studi Kalyzta hanya menyediakan relasi gejala-ke-kerusakan. Aturan Ma’mun pada cabang beep mensyaratkan pemeriksaan G002–G005 sebelum tindakan D04, bukan menyimpulkan gejala baru. Tidak ada aturan gejala-ke-gejala yang dinyatakan langsung oleh dua sumber.

Aturan aktif yang diminta pemilik proyek adalah `G25 ATAU G28 → G05`: beep panjang atau beep berulang diringkas sebagai bunyi beep umum. Bobot aturan ditetapkan `1.0` sebagai generalisasi label; CF user diteruskan apa adanya. Satu aturan OR memastikan G05 hanya disimpulkan sekali dan mengambil nilai keyakinan tertinggi dari premis yang dipilih. Aturan ini adalah rekomendasi implementasi, bukan aturan yang dinyatakan langsung dalam penelitian. G25/G28 mendukung K02, sedangkan G05 mendukung K07; karena fakta G05 hasil inferensi ikut menyumbang CF ke K07, hasil diagnosis dapat menampilkan indikasi prosesor selain memori. Pemilik secara eksplisit meminta aturan ini disimpan dan dijalankan. User hanya melihat gejala awal, fakta baru, dan ringkasan bahasa sehari-hari. Nilai CF, bobot admin, kode aturan, serta langkah hitung tidak ditampilkan kepada user.

## Keselamatan

Jangan tampilkan instruksi membuka PSU, jumper, atau menyentuh rangkaian bertegangan. Tampilkan hanya saran yang aktif, approved, dan safe. Delapan tindakan dari sheet workbook tersedia sebagai draft pending dengan catatan tinjauan; tindakan K05/K06 tidak diimpor. Hasil selalu disebut indikasi awal dan bukan pengganti pemeriksaan teknisi.
