# Synthetic CF Calculation Example (Testing Only)

> All values below are artificial test fixtures. They are not expert-approved weights and must never be seeded as production hardware knowledge.

Suppose one hypothetical damage hypothesis has two reported symptoms:

| Evidence | CF_user | CF_expert | CF_evidence |
|---|---:|---:|---:|
| Synthetic symptom A | 0.80 | 0.75 | 0.60 |
| Synthetic symptom B | 1.00 | 0.90 | 0.90 |

Individual contributions:

- `0.80 × 0.75 = 0.60`
- `1.00 × 0.90 = 0.90`

Combine two positive contributions:

`CF_combined = 0.60 + 0.90 × (1 - 0.60)`

`CF_combined = 0.60 + 0.36 = 0.96`

The displayed system confidence would be `96%` for this synthetic test case. It is not a statistical probability and does not prove a physical component failure.

Expected unit-test assertion (using a suitable floating-point tolerance): `0.96`.
