# Certainty Factor — Reference for This Skill

This file records the mathematical reference used by the skill. The project must still state its selected implementation variant in `docs/EXPERT-SYSTEM.md`.

## Core definition

`CF(H,E) = MB(H,E) - MD(H,E)`

- `H`: hypothesis, here a possible computer hardware fault.
- `E`: evidence, here one or more user-reported symptoms.
- `MB`: increase in belief in H given E.
- `MD`: increase in disbelief in H given E.

The conventional signed CF range is `[-1, +1]`.

## Rule/evidence contribution

For a rule `IF E THEN H`:

`CF(H,e) = CF(E,e) * CF(H,E)`

In this project notation:

`CF_evidence = CF_user * CF_expert`

## Combining two contributions

For accumulated value `old` and new evidence contribution `new`:

Both positive:

`combined = old + new * (1 - old)`

Both negative:

`combined = old + new * (1 + old)`

Opposite signs:

`combined = (old + new) / (1 - min(abs(old), abs(new)))`

A zero input is an identity contribution. If the opposite-sign denominator is zero, treat the result as a conflict/error state and do not silently invent a numeric result.

## Compound premises, if explicitly adopted

- `AND`: minimum of premise CF values.
- `OR`: maximum of premise CF values.
- `NOT`: negate premise CF, only where negation is explicitly modeled.
- Multiply the aggregate premise CF by the rule's expert CF, then combine distinct rule outputs for the same hypothesis.

Do not combine pairwise symptom weights and compound rule weights twice. Choose and document one consistent knowledge representation.

## Practical cautions

- CF is an expert-system confidence measure, not automatically a calibrated statistical probability.
- A missing answer is not automatically negative evidence.
- Response labels and numeric mappings must be approved and documented; the examples in external papers are not automatically suitable for computer hardware diagnosis.
- Expert weights need domain validation and provenance.
- Preserve calculation steps and the knowledge-base version used for each diagnosis.

## References

1. Sihombing et al. (2026), “Certainty Factor Model for Early Detection of Mental Disorder Indicators in the Elderly: Design and Preliminary Testing on the SiLansia Module,” *Khazanah Informatika*. The article explains user/expert CF, premise combination, sequential MYCIN combination, and the signed CF range. This is a methodological reference, not a source of hardware diagnosis knowledge: https://journals2.ums.ac.id/khif/article/download/20237/6591
2. Sihotang et al. (2021), “Sistem Pakar untuk Identifikasi Kandungan Formalin dan Boraks pada Makanan dengan Menggunakan Metode Certainty Factor,” *Matrik: Jurnal Manajemen, Teknik Informatika, dan Rekayasa Komputer*, 21(1), 63–74. This paper describes the basic rule formula, AND/OR premise handling, and one applied user response scale. Its response weights and domain data must not be copied as computer-hardware knowledge: https://doi.org/10.30812/matrik.v21i1.1364
3. Antigravity Agent Skills documentation: https://antigravity.google/docs/skills
