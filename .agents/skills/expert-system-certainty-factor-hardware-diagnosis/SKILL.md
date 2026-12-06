---
name: expert-system-certainty-factor-hardware-diagnosis
description: Designs, implements, reviews, and tests a Laravel expert system for diagnosing computer hardware faults using the Certainty Factor (CF) method. Use when working on hardware symptoms, damage hypotheses, expert knowledge weights, user confidence answers, CF inference calculations, diagnosis explanations, or the admin/user authorization model.
---

# Expert System: Computer Hardware Diagnosis with Certainty Factor

## 1. Purpose and project boundaries

Use this skill for a web application that helps users identify possible **computer hardware** problems from symptoms they report. The application uses the **Certainty Factor (CF)** method and is built with Laravel.

The application has exactly two roles:

- `admin`: manages application data and the knowledge base.
- `user`: performs consultations and accesses only their own diagnosis records.

Do not introduce `expert`, `technician`, `pakar`, `operator`, or any other role unless the project owner explicitly changes this requirement.

There is no separate expert account. The admin enters and maintains expert knowledge, but the admin must not invent expert weights. The source of each knowledge item must be documented and validated by a real computer hardware technician, qualified domain expert, or a cited technical reference approved by the project owner.

The system is symptom-based. Do not claim that it reads sensors, automatically scans hardware, or physically confirms a defective component unless such a capability is separately specified and implemented.

## 2. Non-negotiable rules

1. Read the project's `AGENTS.md`, `docs/EXPERT-SYSTEM.md`, database documentation, and existing code before changing the diagnosis engine.
2. Treat `docs/EXPERT-SYSTEM.md` as the project-specific source of truth for the selected CF variant, response scale, thresholds, and knowledge-base conventions.
3. Never invent symptom-to-damage relationships, expert CF weights, response-scale values, diagnostic thresholds, or repair instructions.
4. If the method specification or validated knowledge is missing, propose a documented decision and ask for approval before implementing assumptions that affect diagnosis results.
5. Keep the CF calculation deterministic, testable, and independent of controllers, Blade templates, Livewire components, and database queries.
6. Do not calculate CF in JavaScript or trust CF values submitted by the browser. Recalculate on the server using validated user answers and active database knowledge.
7. Do not change the Certainty Factor formulas to a percentage average, simple sum, weighted average, or machine-learning score.
8. Do not treat the final CF as a statistical probability or a guarantee that a component is damaged. Label it as the system's degree of confidence / indication based on its knowledge base.
9. Keep the two-role model intact in migrations, seeders, UI, policies, middleware, tests, and documentation.
10. Do not perform destructive database operations or overwrite existing knowledge without explicit approval.

## 3. Domain model and vocabulary

Use these terms consistently:

- **Symptom / gejala**: an observable condition reported by the user, such as a computer failing to power on or unexpected shutdowns.
- **Damage hypothesis / kerusakan**: a possible hardware fault or affected component, such as a power-supply issue or memory-related fault.
- **Expert CF (`CF_expert`)**: the signed confidence value assigned to a symptom-to-hypothesis relationship by validated domain knowledge.
- **User CF (`CF_user`)**: the signed strength of the user's answer for a symptom, mapped from a documented answer scale.
- **Evidence CF (`CF_evidence`)**: the result of applying the user's evidence to the expert relationship.
- **Combined CF**: the result after evidence contributions for the same damage hypothesis are combined.
- **Knowledge base**: the active symptoms, damage hypotheses, relationships/rules, expert weights, sources, and applicable version.

Keep symptom descriptions observable and understandable. Avoid making a symptom itself a diagnosis. For example, “PC shuts down shortly after power-on” is a symptom; “PSU is broken” is a damage hypothesis.

## 4. Certainty Factor model

### 4.1 CF range and meaning

Use the signed CF range `[-1, +1]` for the general model:

- `+1`: strongest support for the hypothesis.
- `0`: no support / no contribution.
- `-1`: strongest evidence against the hypothesis.

The classic definition is `CF(H,E) = MB(H,E) - MD(H,E)`, where MB is increased belief and MD is increased disbelief. In common applied systems, a rule's expert CF and a user's evidence CF are combined by multiplication.

### 4.2 Evidence contribution for a symptom-to-damage relationship

For the baseline project model, treat each active symptom-to-damage relationship as an evidence contribution:

`CF_evidence_i = CF_user_i × CF_expert_i`

Both inputs must be validated and within `[-1, +1]`. If the first project release only collects symptom presence and confidence, the answer scale may be restricted to `[0, 1]`; do not add negative user evidence until the UI and knowledge model explicitly support it.

Each symptom may contribute to more than one damage hypothesis, with a separately validated expert weight for each relationship.

### 4.3 Combining evidence for the same damage hypothesis

Combine contributions sequentially for each damage hypothesis using the MYCIN combination equations. Let `old` be the accumulated CF and `new` be the next contribution.

- If both values are positive (or zero after handling zero as an identity):

  `combined = old + new × (1 - old)`

- If both values are negative:

  `combined = old + new × (1 + old)`

- If signs differ:

  `combined = (old + new) / (1 - min(abs(old), abs(new)))`

Implementation requirements:

- If either value is exactly zero, return the other value; zero contributes no evidence.
- Clamp only tiny floating-point drift caused by arithmetic to `[-1, +1]`; do not use clamping to hide invalid inputs.
- If opposite-sign inputs make the denominator zero or numerically indistinguishable from zero (for example, `+1` and `-1`), return an explicit conflict state or a documented domain error. Do not silently return `0`, `100%`, or an arbitrary value.
- Validate the inputs before calculation.
- Use full internal precision and round only for display. Use an appropriate decimal representation in persistence; do not round every intermediate value to two decimal places.
- Use a stable ordering for audit output, even though the standard combination operation is associative.

### 4.4 Multiple rules and AND/OR premises

The simplest supported baseline is one symptom-to-damage relationship per evidence contribution, followed by combining all contributions for that same damage hypothesis.

If the approved knowledge base later requires compound rules, represent each rule explicitly and document its premise structure. For a rule whose antecedent uses the standard CF treatment:

- `AND`: use the minimum CF among premise evidence values.
- `OR`: use the maximum CF among premise evidence values.
- `NOT`: negate the relevant evidence CF only when negation is explicitly represented in the knowledge base.
- Apply the rule's expert CF to the aggregated premise evidence: `CF_rule_output = CF_premise × CF_rule_expert`.
- Combine outputs from distinct rules that support the same damage hypothesis with the MYCIN combination equations above.

Do not mix the compound-rule model and the pairwise symptom-weight model in one calculation path unless the project documentation explicitly defines how they interact. Avoid double-counting the same symptom through duplicate rules.

### 4.5 User response scale

The response scale is a project decision, not something the AI may invent during implementation.

Before coding the consultation UI, document:

- answer labels shown to users;
- numeric `CF_user` mapped to each answer;
- whether users can report only symptom presence or also absence;
- the meaning of “unknown / not sure”;
- whether an unanswered symptom is omitted or represented as zero;
- whether negative evidence is supported.

For a presence-only questionnaire, an unanswered or unselected symptom must not be interpreted as proof that the symptom is absent. Treat it as no submitted evidence and omit it from the calculation. A zero-valued answer contributes nothing.

If the project owner has not approved a response scale, create a proposal in `docs/EXPERT-SYSTEM.md` and stop before hardcoding it.

## 5. Diagnosis workflow

Implement the following server-side flow:

1. Authenticate the user.
2. Create a diagnosis session owned by the authenticated user.
3. Load only active symptoms that are eligible for consultation.
4. Validate that every submitted symptom ID exists, is active, and is part of the session's permitted questionnaire.
5. Validate each answer against the approved response scale. Ignore no submitted data silently; return useful validation errors.
6. Load active, validated symptom-to-damage knowledge relationships from the database. Never accept `CF_expert` from the browser.
7. Calculate one evidence contribution per valid answer and relationship.
8. Group contributions by damage hypothesis.
9. Combine each group's contributions independently.
10. Rank positive candidate hypotheses by final CF descending. Do not assume only one component can fail at a time unless the project owner explicitly defines mutually exclusive hypotheses.
11. Apply a diagnosis threshold only if one has been approved and documented. If none exists, report the ranked indications without inventing a cutoff.
12. If no usable evidence exists, return a clear “insufficient information / no diagnosis available” state rather than a fabricated result.
13. Persist the user's answers, calculation details, final results, knowledge-base version, and enough snapshots to explain historical results later.
14. Return a result page with plain-language explanation, possible hardware fault, supporting symptoms, confidence wording, and safe next steps.

## 6. Hardware diagnosis content rules

The project may organize hardware knowledge into categories such as:

- power supply and power delivery;
- motherboard and firmware/BIOS-related hardware symptoms;
- RAM and memory modules;
- storage devices (HDD / SSD);
- processor and cooling system;
- graphics card / GPU;
- monitor and display connection;
- fans and thermal management;
- cables, connectors, and peripherals, if included in the approved scope.

These are category suggestions, not a validated diagnostic knowledge base. Do not create expert CF weights or claim that a particular symptom proves a particular component is defective without an approved source.

Keep these concepts distinct:

- symptom;
- possible cause / damage hypothesis;
- safe user-level check;
- repair recommendation;
- professional service warning.

Hardware safety requirements:

- Prefer non-invasive checks first (power cable seating, external cable checks, display input selection, visible error messages, and manufacturer diagnostics where appropriate).
- Tell users to shut down and disconnect power before reseating internal components, and to follow the manufacturer's service guidance and ESD precautions.
- Never instruct users to open or repair the inside of a power supply unit. PSU capacitors can retain hazardous charge even after disconnection; recommend a qualified technician or replacement by an appropriate service provider.
- Do not encourage users to touch live circuitry, bypass electrical protections, short pins, or perform unsafe voltage measurements.
- Make clear that the application provides preliminary guidance and is not a substitute for physical inspection by a qualified technician.

## 7. Roles and authorization: exactly admin and user

### Admin

May:

- access the administration dashboard;
- create, read, update, activate, deactivate, and archive symptoms;
- manage hardware damage hypotheses and categories;
- manage symptom-to-damage relationships and expert CF values;
- record source, rationale, reviewer, and validation date for expert knowledge;
- manage approved answer-scale options and diagnosis settings;
- view and manage user accounts according to the project's account-management policy;
- view system-wide consultation statistics and audit records.

Admin-only changes to expert knowledge must be auditable. Editing a weight should retain who changed it, when, the previous value, the new value, and the stated source/reason where feasible.

### User

May:

- register or sign in according to the configured authentication policy;
- start a diagnosis consultation;
- answer active symptom questions;
- view the result of their own consultation;
- view their own diagnosis history;
- view and update permitted profile fields.

A user must never:

- create or edit symptoms, damage hypotheses, rules, or expert CF values;
- change their own role;
- view another user's consultation, answers, or results;
- access admin routes or admin-only actions.

### Role implementation rules

- Store only `admin` and `user` as valid roles, using the project's chosen enum/string strategy and database constraint where practical.
- New public registrations must receive `user` on the server. Never trust a role field from request payloads.
- Create the initial admin through a controlled seeder, CLI command, or secure provisioning process. Do not expose public admin registration.
- Enforce access on the server with middleware and Laravel policies/gates. Hiding a button or menu item is not authorization.
- Scope user-owned database queries by the authenticated user ID and test direct-object-reference attempts (IDOR).
- Do not add a `pakar` or `teknisi` role to represent the source of expert knowledge. Store knowledge provenance as metadata, not as an application role.

## 8. Recommended Laravel architecture

Follow the existing project's conventions. A suitable separation is:

- `DiagnosisController` or Livewire page: coordinates the HTTP/UI flow only.
- Form Request / Livewire validation: validates request shape and user input.
- `DiagnosisService`: orchestrates loading the knowledge base, calculating, and persisting the session result.
- `CertaintyFactorCalculator`: pure calculation functions with no database or framework dependency where practical.
- `DiagnosisResultPresenter` / resource: formats stored result details for the UI.
- Eloquent models: represent users, symptoms, damage hypotheses, knowledge relationships/rules, consultations, answers, results, and audit records.
- Policies and middleware: enforce the two-role access model and record ownership.

Do not place the CF formula in a controller, Blade view, JavaScript, migration, or model accessor. Keep database retrieval separate from the mathematical calculator.

Suggested conceptual entities (adapt to the existing schema; do not create duplicate tables blindly):

- `users` with role `admin` or `user`;
- `hardware_categories`;
- `symptoms`;
- `damages` or `damage_hypotheses`;
- `damage_symptom_rules` / `knowledge_items` containing `damage_id`, `symptom_id`, `cf_expert`, active status, source, reviewer, and validation metadata;
- `answer_scale_options` containing labels and approved numeric CF values;
- `diagnosis_sessions` owned by a user;
- `diagnosis_answers` containing symptom, answer option, and immutable user CF snapshot;
- `diagnosis_results` containing final CF, rank, status, and knowledge-base version;
- `diagnosis_result_details` containing the individual evidence inputs, CF calculations, combine steps, and explanatory snapshots;
- audit/version tables where the project needs change history.

Use foreign keys, indexes, unique constraints (for example, one answer per symptom per session), transactions, and explicit delete/archive rules. Historical results must remain explainable if the active knowledge base changes later. Prefer snapshots or version references over recalculating old sessions with today's weights.

## 9. Calculation audit and result explanation

For every result, retain enough information to reproduce and explain the calculation:

- damage hypothesis ID and name snapshot;
- symptom ID and label snapshot;
- user's selected answer and `CF_user` snapshot;
- validated `CF_expert` snapshot and knowledge source/version;
- each `CF_evidence` value;
- each sequential combination step (`old`, `new`, `combined`);
- final CF and displayed interpretation;
- calculator/method version.

The UI should explain why a candidate appears. Do not show only a percentage with no traceable evidence. Do not call the value “probability” unless a separate calibrated probabilistic model has actually been developed and validated.

## 10. Testing requirements

Create unit tests for the calculator and feature tests for the full consultation flow. At minimum test:

### Mathematical unit tests

- one symptom: `CF_user × CF_expert`;
- two positive contributions;
- multiple positive contributions combined sequentially;
- two negative contributions;
- opposite-sign contributions;
- zero as an identity contribution;
- exact opposite extremes causing a zero denominator / conflict state;
- lower and upper boundaries `-1` and `+1`;
- invalid values below `-1` or above `+1`;
- floating-point tolerance and display rounding;
- duplicate symptom evidence is not counted twice;
- different damage hypotheses are combined independently.

### Domain and feature tests

- no selected symptoms returns an insufficient-information state;
- inactive symptoms and inactive knowledge items are excluded;
- the server ignores or rejects any client-supplied expert CF;
- user can submit only their own consultation;
- user cannot access admin CRUD routes or mutate knowledge;
- user cannot view another user's history/results;
- admin can manage knowledge and audit metadata;
- public registration always creates a `user` role;
- only the approved response scale is accepted;
- historical results remain unchanged after knowledge-base edits;
- a failed persistence operation rolls back the session/result transaction.

Tests must use known expected values calculated independently by hand. Do not write tests that merely repeat the calculator implementation.

## 11. Development workflow for the agent

When asked to build or change a feature:

1. Identify whether the task affects knowledge data, CF mathematics, diagnosis workflow, authorization, UI, or persistence.
2. Read this skill and the relevant project docs.
3. Inspect existing implementation before proposing changes.
4. State assumptions and identify missing approved knowledge or method decisions.
5. Propose the smallest implementation plan and affected files.
6. Implement incrementally; do not rewrite unrelated modules.
7. Add or update tests before claiming completion.
8. Run relevant tests and report exact pass/fail status.
9. Update `docs/EXPERT-SYSTEM.md` when formulas, response scales, thresholds, result semantics, or knowledge-base structure change.
10. Summarize files changed, calculation behavior, test evidence, and unresolved domain questions.

## 12. Definition of done

A diagnosis feature is not complete until:

- it uses the approved documented CF variant;
- all weights come from validated knowledge sources;
- calculations happen server-side in a dedicated service/calculator;
- all input and role/ownership checks are enforced server-side;
- results can be explained and historically reproduced;
- relevant unit and feature tests pass;
- the UI describes CF as an indication rather than certainty of physical failure;
- safe next steps and limitations are visible to users.
