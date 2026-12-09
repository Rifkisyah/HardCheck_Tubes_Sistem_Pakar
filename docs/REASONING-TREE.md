# Pohon Penalaran Dataset

Dokumen ini memisahkan dua dataset sumber agar relasi yang berbeda tidak tercampur. Gambar contoh dari percakapan hanya menjelaskan bentuk penyajian, bukan sumber gejala, aturan, atau bobot.

## 1. Dataset CF Juan Kalyzta dan Mohammad Syafrullah

Dataset CF berisi aturan langsung **gejala → dugaan kerusakan**. Pohon berikut merangkum semua 47 relasi hardware; kode gejala dirinci pada tabel sesudah diagram.

```mermaid
flowchart TD
    subgraph KERUSAKAN["Dugaan kerusakan"]
        K01[K01 · Monitor rusak]
        K02[K02 · Memori rusak]
        K03[K03 · Harddisk rusak]
        K04[K04 · VGA rusak]
        K06[K06 · Power supply rusak]
        K07[K07 · Prosesor rusak]
        K08[K08 · Motherboard rusak]
        K09[K09 · Keyboard rusak]
        K10[K10 · Mouse rusak]
    end

    G01[G01 · Komputer menyala, monitor gelap] --> K01
    G02[G02 · Garis pada layar monitor] --> K01
    G24[G24 · Gambar pecah atau berubah bentuk] --> K01
    G31[G31 · Lampu monitor merah/oranye] --> K01

    G01 --> K02
    G04[G04 · Pesan kesalahan saat startup] --> K02
    G07[G07 · Komputer macet atau aplikasi tertutup] --> K02
    G16[G16 · Pesan memori Windows tidak cukup] --> K02
    G17[G17 · Aplikasi berjalan lambat] --> K02
    G25[G25 · Beep panjang saat startup] --> K02
    G28[G28 · Beep berulang saat startup] --> K02
    G30[G30 · Input lambat merespons] --> K02
    G31 --> K02

    G06[G06 · Suara hard disk tidak biasa] --> K03
    G08[G08 · Pemeriksaan disk berulang saat startup] --> K03
    G13[G13 · Pesan error saat Windows mulai] --> K03
    G17 --> K03
    G19[G19 · Perangkat tidak terdeteksi saat startup] --> K03
    G29[G29 · Restart sebelum Windows muncul] --> K03

    G01 --> K04
    G09[G09 · Error aplikasi grafis] --> K04
    G10[G10 · Perangkat tidak muncul di Windows] --> K04
    G12[G12 · Layar biru Windows] --> K04
    G17 --> K04
    G18[G18 · Tampilan grafis sangat lambat] --> K04
    G31 --> K04

    G11[G11 · Komputer restart sendiri] --> K06
    G14[G14 · Tidak ada tanda komputer menyala] --> K06
    G15[G15 · Komputer mati tiba-tiba] --> K06
    G26[G26 · Lampu komputer tidak menyala] --> K06
    G27[G27 · Komputer mati total] --> K06

    G01 --> K07
    G03[G03 · Tampilan awal komputer tidak muncul] --> K07
    G04 --> K07
    G05[G05 · Bunyi beep dari komputer] --> K07

    G14 --> K08
    G21[G21 · Hanya sebagian perangkat berfungsi] --> K08
    G26 --> K08
    G27 --> K08

    G10 --> K09
    G19 --> K09
    G22[G22 · Tombol keyboard tidak merespons] --> K09
    G30 --> K09

    G10 --> K10
    G23[G23 · Kursor tidak bergerak saat mouse digerakkan] --> K10
    G32[G32 · Satu tekanan mouse menghasilkan klik ganda] --> K10
    G33[G33 · Lampu mouse tidak menyala] --> K10
```

### Relasi dan CF pakar per kerusakan

Angka pada tabel adalah **CF pakar sumber** yang dipakai mesin CF, bukan skor untuk ditampilkan sebagai probabilitas.

| Dugaan kerusakan | Gejala yang memiliki relasi sumber (kode: CF pakar) |
|---|---|
| K01 · Monitor rusak | G01: 0,50; G02: 0,80; G24: 0,80; G31: 0,40 |
| K02 · Memori rusak | G01: 0,60; G04: 0,40; G07: 0,60; G16: 0,80; G17: 0,60; G25: 0,40; G28: 0,50; G30: 0,40; G31: 0,50 |
| K03 · Harddisk rusak | G06: 1,00; G08: 0,80; G13: 0,50; G17: 0,40; G19: 0,60; G29: 0,40 |
| K04 · VGA rusak | G01: 0,60; G09: 0,60; G10: 0,50; G12: 0,40; G17: 0,40; G18: 0,70; G31: 0,40 |
| K06 · Power supply rusak | G11: 0,20; G14: 0,70; G15: 0,30; G26: 0,70; G27: 0,70 |
| K07 · Prosesor rusak | G01: 0,40; G03: 0,80; G04: 0,50; G05: 0,60 |
| K08 · Motherboard rusak | G14: 0,70; G21: 0,80; G26: 0,40; G27: 0,60 |
| K09 · Keyboard rusak | G10: 0,40; G19: 0,30; G22: 0,80; G30: 0,40 |
| K10 · Mouse rusak | G10: 0,60; G23: 0,80; G32: 0,70; G33: 0,70 |

Diagram menunjukkan katalog relasi sumber; saat konsultasi hanya gejala yang benar-benar dipilih menjadi fakta awal dan memicu relasi terkait. Jika beberapa gejala mengarah ke dugaan yang sama, kontribusinya digabung memakai rumus CF yang ditetapkan proyek. Dataset sumber ini **tidak** memuat fakta perantara majemuk seperti F01/F02 atau aturan `G01 AND G02 → F01`; contoh seperti itu tidak boleh dianggap sebagai data nyata.

G20 tidak mempunyai relasi sumber, K05 “OS Bermasalah” dikeluarkan dari cakupan hardware, dan relasi tindakan/solusi tidak disimpulkan dari diagram ini.

## 2. Dataset Forward Chaining Ma’mun

Dataset Ma’mun adalah pohon tanya-jawab pemeriksaan komputer. Gejala/fakta G001–G016 tidak boleh otomatis dianggap sama dengan kode gejala G01–G33 pada dataset CF hanya karena kodenya mirip. Alur sumbernya memerlukan jawaban pemeriksaan lanjutan, sehingga pohon ini adalah dokumentasi struktur penelitian dan bukan alur konsultasi otomatis berbasis checkbox.

```mermaid
flowchart TD
    G001[G001 · Muncul bootscreen] --> Q010{G010 · Berhenti saat bootscreen?}
    Q010 -- Ya --> Q011{G011 · Menyala dengan komponen utama tersambung?}
    Q010 -- Tidak · Rule 10 --> D14[D14 · Cek hardware]
    Q010 -- Tidak · Rule 1 --> Q002{G002 · PSU sudah didiagnosis?}
    Q011 -- Ya --> Q012{G012 · Menyala setelah RAM ditukar/diganti?}
    Q011 -- Tidak --> D14
    Q012 -- Ya --> Q013{G013 · Pengaturan CMOS/BIOS default?}
    Q012 -- Tidak --> D04[D04 · Ganti RAM kompatibel]
    Q013 -- Ya --> Q014{G014 · Heatsink prosesor aktif?}
    Q013 -- Tidak --> D09[D09 · Kembalikan BIOS ke default]
    Q014 -- Ya --> Q015{G015 · Menyala saat dirangkai di luar casing?}
    Q014 -- Tidak --> D10[D10 · Pasang heatsink baru]
    Q015 -- Ya --> D11[D11 · Dugaan korsleting saat motherboard terpasang]
    Q015 -- Tidak --> Q016{G016 · Menyala dengan prosesor lain?}
    Q016 -- Ya --> D12[D12 · Prosesor perlu diperiksa]
    Q016 -- Tidak --> D06[D06 · Motherboard rusak]

    Q002 -- Ya --> Q003{G003 · RAM terpasang baik?}
    Q002 -- Tidak --> D13[D13 · Diagnosis power supply]
    Q003 -- Ya --> Q004{G004 · Prosesor terpasang baik?}
    Q003 -- Tidak --> D01[D01 · Lepaskan dan pasang kembali RAM]
    Q004 -- Ya --> Q005{G005 · Kipas pendingin prosesor aktif?}
    Q004 -- Tidak --> D02[D02 · Lepaskan dan pasang kembali prosesor]
    Q005 -- Ya --> Q006{G006 · Terdengar bunyi beep?}
    Q005 -- Tidak --> D03[D03 · Periksa konektor kipas pendingin prosesor]
    Q006 -- Ya --> D04
    Q006 -- Tidak --> Q007{G007 · Pengaturan motherboard masih default?}
    Q007 -- Ya --> Q008{G008 · Menyala saat komponen dilepas?}
    Q007 -- Tidak --> D05[D05 · Kembalikan pengaturan motherboard]
    Q008 -- Ya --> D08[D08 · Dugaan korsleting saat pemasangan]
    Q008 -- Tidak --> Q009{G009 · Bisa memakai prosesor lain?}
    Q009 -- Ya --> D07[D07 · Prosesor perlu diperiksa]
    Q009 -- Tidak --> D06
```

**Konflik sumber:** cabang G010 = Tidak mempunyai dua tindak lanjut yang berbeda pada Tabel 3: Rule 1 mengarahkan ke G002, sedangkan Rule 10 mengarahkan ke D14. Diagram sengaja menampilkan kedua cabang dan tidak memilih salah satunya.

Terminal D01–D14 pada artikel berisi tindakan teknis. Isinya tidak otomatis menjadi saran produk; tindakan tersebut memerlukan tinjauan keselamatan teknisi sebelum ditampilkan kepada user.

## Sumber

- Juan Kalyzta dan Mohammad Syafrullah (2023), *Sistem Pakar Diagnosa Kerusakan Komputer Dengan Algoritma Certainty Factor Pada Lab ICT Budi Luhur*, SKANIKA 6(1), Tabel 3, hlm. 15–16.
- Ma’mun Johari, Lidia Kandau, dan Fisa Wisnu Wijaya (2023), *Sistem Pakar Pendekatan Metode Forward Chaining untuk Mendiagnosa Troubleshooting/Kerusakan pada Komputer CV Neutron Komputer*, Tabel 1–3, hlm. 58–60.
