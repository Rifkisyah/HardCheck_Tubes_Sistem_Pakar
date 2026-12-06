# HardCheck

HardCheck adalah aplikasi sistem pakar untuk menyusun indikasi kerusakan hardware komputer berdasarkan jawaban gejala. Mesin inferensi memakai Certainty Factor (CF); hasil adalah tingkat keyakinan sistem, bukan probabilitas atau kepastian kerusakan fisik.

## Menjalankan secara lokal

Ikuti [Panduan setup lokal](docs/LOCAL-SETUP.md) untuk menyiapkan database, menjalankan aplikasi, membuat akun admin pertama, dan meninjau draft basis pengetahuan.

## Dokumentasi proyek

- [Progress Tracker](docs/PROGRESS.md) — sumber utama status task.
- [Development Roadmap](docs/DEVELOPMENT-ROADMAP.md) — fase, prioritas, dan kriteria keberhasilan.
- [Project Overview](docs/PROJECT-OVERVIEW.md) dan [PRD](docs/PRD.md) — tujuan dan kebutuhan produk.
- [System Architecture](docs/ARCHITECTURE.md), [Database Design](docs/DATABASE.md), dan [Expert System Design](docs/EXPERT-SYSTEM.md).
- [UI/UX Guidelines](docs/UI-UX-GUIDELINES.md) dan [Security Checklist](docs/SECURITY-CHECKLIST.md).
- [Panduan operasi produksi](docs/OPERATIONS.md) — deployment, backup, pemulihan, dan monitoring.
- [Lembar keputusan privasi](docs/PRIVACY-RETENTION-DECISIONS.md) — inventaris data dan keputusan retensi yang menunggu pemilik.
- [Changelog](docs/CHANGELOG.md) — catatan perubahan proyek.

## Teknologi

- Laravel 13, PHP 8.3+
- Blade dan Tailwind CSS 4
- MySQL
- Certainty Factor signed dengan bobot MB/MD dan jawaban pengguna berversi

## Batas penggunaan

HardCheck membantu menyaring indikasi dari gejala yang dilaporkan pengguna. Sistem tidak memindai perangkat dan tidak mengonfirmasi kerusakan fisik. Jangan membuka PSU atau menyentuh rangkaian yang masih bertegangan; konsultasikan tindakan internal kepada teknisi.
