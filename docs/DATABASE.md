# Database Design dan ERD

## Prinsip

MySQL menggunakan tabel katalog langsung. Tidak ada tabel sumber pengetahuan, versi basis pengetahuan, opsi skala berversi, atau audit perubahan. Hasil historis tetap dapat dibaca melalui snapshot konsultasi. Bobot CF relasi berada pada rentang `[-1, 1]`; CF user positif dipilih dari skala tetap di kode dan divalidasi server.

## Tabel inti

| Tabel | Kolom utama | Integritas |
|---|---|---|
| `users` | name, email, password, role | Email unik; role `admin`/`user`; password hash |
| `hardware_components` | code, name, description, is_active | Kode unik; menampung kategori seperti RAM, monitor, atau penyimpanan |
| `damage_hypotheses` | code, hardware_component_id, name, description, is_active | Kode unik; FK ke komponen; satu komponen punya banyak kerusakan |
| `symptoms` | code, question, explanation, is_active | Kode unik; gejala adalah kondisi yang dapat diamati |
| `damage_symptom_rules` | damage_hypothesis_id, symptom_id, cf_expert, is_active | Pasangan unik; CF pakar `[-1,1]`; satu kerusakan dapat punya banyak gejala, satu gejala dapat terkait beberapa kerusakan |
| `forward_chaining_rules` | conclusion_symptom_id, condition_operator, cf_expert, signature, is_active | Aturan aktif menyimpulkan gejala yang sudah ada; operator `and`/`or`; signature unik mencegah kondisi/kesimpulan duplikat |
| `forward_chaining_rule_conditions` | forward_chaining_rule_id, symptom_id | Daftar gejala syarat; `and` memerlukan semua dan `or` memerlukan minimal satu melalui validasi aplikasi |
| `solutions` | damage_hypothesis_id, title, instructions, review_notes, safety_level, review_status, is_active | FK ke kerusakan; hanya solusi aktif, approved, dan aman yang dapat dipakai; catatan review dari dataset dipertahankan |
| `diagnosis_sessions` | user_id, status, outcome_status, started_at, submitted_at, forward_chaining_trace | Sesi dimiliki user; trace JSON; tidak mengacu pada versi |
| `diagnosis_answers` | diagnosis_session_id, symptom_id nullable, label_snapshot, cf_user, question_snapshot | Unik per sesi/gejala; menyimpan pilihan dan teks saat submit; FK gejala menjadi null saat katalog gejala dihapus |
| `diagnosis_results` | diagnosis_session_id, damage_hypothesis_id, damage_snapshot, cf_final, rank, result_status | Unik per sesi/kerusakan; snapshot nama agar hasil lama tetap terbaca |
| `diagnosis_evidence` | diagnosis_result_id, symptom_id, symptom_snapshot, cf_user, mb, md, cf_expert, cf_evidence, is_inferred, step_order, combined_before, combined_after, step_status | Snapshot kontribusi user atau gejala turunan dan langkah gabungan; `step_status` LONGTEXT |
| `diagnosis_result_solutions` | diagnosis_result_id, solution_id, title_snapshot, instructions_snapshot, safety_snapshot | Menyimpan saran yang terlihat saat hasil dibuat |

Pilihan tingkat pengalaman disimpan di `app/Support/AnswerScaleLabel.php`, tidak dikelola admin atau disimpan sebagai tabel. Nilai yang digunakan adalah empat nilai positif dari skala yang sudah dipakai proyek: `0.4`, `0.6`, `0.8`, dan `1.0`. Server menolak nilai lain.

## Relasi

- `hardware_components 1—N damage_hypotheses`
- `damage_hypotheses N—N symptoms` melalui `damage_symptom_rules`; setiap pasangan menyimpan `cf_expert` dan status aktif
- `forward_chaining_rules 1—N forward_chaining_rule_conditions`; setiap kondisi menunjuk gejala syarat, operator pada aturan menentukan AND/OR, dan aturan menunjuk satu gejala kesimpulan
- `symptoms 1—N forward_chaining_rule_conditions` sebagai gejala syarat dan `1—N forward_chaining_rules` sebagai gejala kesimpulan
- Fakta turunan yang memiliki hubungan aktif ke kerusakan menjadi evidence CF; flag `diagnosis_evidence.is_inferred` membedakannya dari gejala yang dipilih langsung user
- `damage_hypotheses 1—N solutions`
- `users 1—N diagnosis_sessions`
- `diagnosis_sessions 1—N diagnosis_answers` dan `1—N diagnosis_results`
- `diagnosis_results 1—N diagnosis_evidence` dan `1—N diagnosis_result_solutions`
- Penghapusan gejala mengosongkan FK `diagnosis_answers.symptom_id` dan `diagnosis_evidence.symptom_id`; label/pertanyaan snapshot tetap ada. Hasil lama tetap menyimpan nama kerusakan dan instruksi solusi snapshot walau entri sumbernya dihapus.
- Penghapusan komponen ditolak selama masih memiliki kerusakan. Penghapusan kerusakan ditolak selama masih memiliki relasi gejala atau solusi. Penghapusan gejala ditolak selama masih dipakai relasi gejala–kerusakan atau aturan Forward Chaining. Admin membersihkan relasi dahulu secara eksplisit.

## ERD

```mermaid
erDiagram
  USERS ||--o{ DIAGNOSIS_SESSIONS : owns
  HARDWARE_COMPONENTS ||--o{ DAMAGE_HYPOTHESES : contains
  DAMAGE_HYPOTHESES ||--o{ DAMAGE_SYMPTOM_RULES : has
  SYMPTOMS ||--o{ DAMAGE_SYMPTOM_RULES : supports
  SYMPTOMS ||--o{ FORWARD_CHAINING_RULES : conclusion
  FORWARD_CHAINING_RULES ||--|{ FORWARD_CHAINING_RULE_CONDITIONS : requires
  SYMPTOMS ||--o{ FORWARD_CHAINING_RULE_CONDITIONS : premise
  DAMAGE_HYPOTHESES ||--o{ SOLUTIONS : suggests
  DIAGNOSIS_SESSIONS ||--o{ DIAGNOSIS_ANSWERS : records
  SYMPTOMS ||--o{ DIAGNOSIS_ANSWERS : selected
  DIAGNOSIS_SESSIONS ||--o{ DIAGNOSIS_RESULTS : produces
  DAMAGE_HYPOTHESES ||--o{ DIAGNOSIS_RESULTS : ranked_as
  DIAGNOSIS_RESULTS ||--o{ DIAGNOSIS_EVIDENCE : explains
  DIAGNOSIS_RESULTS ||--o{ DIAGNOSIS_RESULT_SOLUTIONS : snapshots
```

## Migrasi dari skema lama

Migration baru menyalin relasi aktif dari versi published terbaru. Jika database belum memiliki versi published, migration memakai versi dengan ID tertinggi, termasuk draft yang sebelumnya dipakai sebagai data awal. Setelah disalin, migration menghapus tabel `knowledge_rules`, `knowledge_base_versions`, `knowledge_sources`, `answer_scale_options`, dan `knowledge_audit_logs`; kolom versi sesi, sumber solusi/bukti, dan `scope` kerusakan ikut dihapus. Tabel sesi, jawaban, hasil, evidence, dan snapshot saran tetap dipertahankan.

Migration penyederhanaan (`2026_12_10_110000_simplify_knowledge_catalog`), migration Forward Chaining (`2026_12_11_090000_create_forward_chaining_rules`), migration snapshot gejala (`2026_12_11_110000_allow_symptom_deletion_with_snapshots`), catatan review solusi (`2026_12_11_120000_add_review_notes_to_solutions`), dan operator AND/OR (`2026_12_11_130000_add_condition_operator_to_forward_chaining_rules`) diterapkan pada database lokal `hardcheck`. Seeder aturan beep menyimpan `G25 ATAU G28 → G05` dengan bobot `1.0` dan status aktif. Migration snapshot menjaga jawaban lama ketika gejala dihapus. Delapan panduan dari workbook diimpor sebagai draft pending/nonaktif. Jangan menjalankan `migrate:fresh` karena akan menghapus seluruh data aplikasi.
