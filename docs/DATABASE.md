# Database Design dan ERD

## Pedoman

MySQL menjadi target awal berdasarkan konfigurasi repository, dengan kesiapan koneksi sebagai prasyarat. Gunakan foreign key dan indeks; kode domain unik; nilai CF presisi `DECIMAL(5,4)`; seluruh MB/MD berada pada [0,1]. Simpan angka mentah, bukan pembulatan tampilan. Semua tabel domain memakai timestamps; soft delete hanya untuk master draft yang aman, bukan untuk menghilangkan data yang dirujuk hasil historis.

## Tabel dan kebutuhan data

| Tabel | Kolom inti | Aturan dan indeks utama |
|---|---|---|
| `users` | name, email, password, role (`admin`/`user`), status | email unique; role dibatasi server; password hash |
| `hardware_components` | code, name, description, is_active | code unique |
| `damage_hypotheses` | code, hardware_component_id, name, description, scope, is_active | code unique; hardware component FK; hipotesis software tidak aktif pada cakupan produk |
| `symptoms` | code, question, explanation, is_active | code unique; G20 disimpan tanpa aturan aktif sampai ada sumber |
| `solutions` | version_id, damage_hypothesis_id, title, instructions, safety_level, review_status, source_id | FK ke versi dan hipotesis; hanya solusi approved/active pada versi konsultasi dapat ditampilkan |
| `knowledge_sources` | title, authors, publication, year, table/page, URL/identifier, notes | bibliografi dan lokasi klaim; jangan menyalin isi berhak cipta berlebihan |
| `knowledge_base_versions` | version, status (`draft/published/retired`), created_by, published_by, published_at, notes | version unique; maksimal satu active published melalui service/transaksi |
| `knowledge_rules` | version_id, damage_hypothesis_id, symptom_id, mb, md, cf_expert, source_id, source_locator | unique(version, damage, symptom); indeks pencarian aktif bernama `knowledge_rules_version_symptom_active_index` (nama eksplisit agar di bawah batas 64 karakter MySQL); MB/MD [0,1]; CF_expert konsisten = MB−MD |
| `answer_scale_options` | version_id, label, cf_user, sort_order, is_unknown | unique(version, label), unique(version, sort_order); unknown bernilai 0 |
| `diagnosis_sessions` | user_id, version_id, status, started_at, submitted_at, outcome_status, `forward_chaining_trace` JSON | index(user, started_at); status dibatasi; snapshot fakta/aturan FC terpisah dari evidence CF |
| `diagnosis_answers` | session_id, symptom_id, label_snapshot, cf_user, question_snapshot | unique(session, symptom); hanya gejala yang dicentang disimpan, bersama snapshot kalimat tingkat keyakinan dan CF_user positif dari opsi skala versi sesi; nilai tidak dipercaya dari request browser |
| `diagnosis_results` | session_id, damage_hypothesis_id, damage_snapshot, cf_final, rank, result_status | unique(session, damage); indeks(session, rank) |
| `diagnosis_evidence` | result_id, symptom_id, symptom_snapshot, cf_user, mb, md, cf_expert, cf_evidence, order, combined_before/after, `step_status` (`LONGTEXT`), source_snapshot | indeks(result, order); menyimpan trace rumus/kondisi tanpa batas pendek 24 karakter agar setiap langkah dapat direkonstruksi |
| `diagnosis_result_solutions` | result_id, solution_id nullable, title_snapshot, instructions_snapshot, safety_snapshot | menyimpan saran yang ditampilkan saat hasil dibuat |
| `knowledge_audit_logs` | actor_id, action, entity_type/id, before_json, after_json, reason, created_at | indeks(entity, id, created_at); append-only secara aplikasi |

### Kebijakan relasi dan integritas

- `hardware_components 1—N damage_hypotheses`; `damage_hypotheses 1—N solutions`.
- `knowledge_base_versions 1—N knowledge_rules`, `1—N answer_scale_options`, dan `1—N solutions`.
- `symptoms N—N damage_hypotheses` melalui `knowledge_rules`; satu pasangan hanya sekali per versi.
- `knowledge_sources 1—N knowledge_rules/solutions`; sumber wajib ada untuk aturan yang dipublikasikan.
- `users 1—N diagnosis_sessions`; satu sesi memakai tepat satu versi.
- `diagnosis_sessions 1—N diagnosis_answers`, `1—N diagnosis_results`; hasil `1—N diagnosis_evidence` dan `1—N diagnosis_result_solutions`.
- Trace FC disimpan pada `diagnosis_sessions.forward_chaining_trace` sebagai JSON snapshot: gejala fakta awal, dugaan kerusakan turunan, kode/urutan aturan dan provenance. Tidak ada jawaban konfirmasi terpisah; jangan menumpangkan fakta turunan ke `diagnosis_answers` atau mengubah skor CF.
- Kolom `forward_chaining_trace` ditambahkan untuk database berjalan oleh migrasi `2026_12_09_090000_add_forward_chaining_trace_to_diagnosis_sessions`.
- Jangan hard-delete versi, rule atau master yang direferensikan hasil. Gunakan status nonaktif dan snapshot.
- Pastikan `cf_expert = mb - md` di validasi domain; constraint database juga membatasi rentang MB/MD. Periksa dukungan check constraint engine MySQL target saat implementasi.
- User FK pada session harus tervalidasi lewat policy; record hasil/evidence hanya diakses melalui session pemilik.

## ERD

```mermaid
erDiagram
  USERS ||--o{ DIAGNOSIS_SESSIONS : owns
  USERS ||--o{ KNOWLEDGE_BASE_VERSIONS : creates
  HARDWARE_COMPONENTS ||--o{ DAMAGE_HYPOTHESES : contains
  DAMAGE_HYPOTHESES ||--o{ SOLUTIONS : suggests
  KNOWLEDGE_SOURCES ||--o{ KNOWLEDGE_RULES : supports
  KNOWLEDGE_SOURCES ||--o{ SOLUTIONS : supports
  KNOWLEDGE_BASE_VERSIONS ||--o{ KNOWLEDGE_RULES : contains
  KNOWLEDGE_BASE_VERSIONS ||--o{ ANSWER_SCALE_OPTIONS : defines
  KNOWLEDGE_BASE_VERSIONS ||--o{ SOLUTIONS : versions
  DAMAGE_HYPOTHESES ||--o{ KNOWLEDGE_RULES : hypothesis
  SYMPTOMS ||--o{ KNOWLEDGE_RULES : evidence
  KNOWLEDGE_BASE_VERSIONS ||--o{ DIAGNOSIS_SESSIONS : selected_for
  DIAGNOSIS_SESSIONS ||--o{ DIAGNOSIS_ANSWERS : records
  SYMPTOMS ||--o{ DIAGNOSIS_ANSWERS : answered
  DIAGNOSIS_SESSIONS ||--o{ DIAGNOSIS_RESULTS : produces
  DAMAGE_HYPOTHESES ||--o{ DIAGNOSIS_RESULTS : ranked_as
  DIAGNOSIS_RESULTS ||--o{ DIAGNOSIS_EVIDENCE : explains
  DIAGNOSIS_RESULTS ||--o{ DIAGNOSIS_RESULT_SOLUTIONS : presents
  SOLUTIONS o|--o{ DIAGNOSIS_RESULT_SOLUTIONS : snapshot_of
  USERS ||--o{ KNOWLEDGE_AUDIT_LOGS : acts
```

## Snapshot dan histori

Hasil harus tetap dapat dijelaskan walaupun nama gejala atau instruksi solusi berubah. Karena itu jawaban menyimpan label/pertanyaan snapshot, evidence menyimpan MB/MD, CF_user, CF_pakar dan urutan, hasil menyimpan nama hipotesis/CF akhir, dan saran menyimpan teks serta status keselamatan yang ditampilkan. Retensi dan penghapusan data pribadi ditetapkan sebelum rilis.
