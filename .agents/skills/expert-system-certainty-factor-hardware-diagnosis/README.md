# Expert System CF — Hardware Diagnosis Skill

Custom Agent Skill for Antigravity and compatible Agent Skills implementations.

## Install in an Antigravity project

Copy the complete `expert-system-certainty-factor-hardware-diagnosis` folder into:

```text
<laravel-project>/
└── .agents/
    └── skills/
        └── expert-system-certainty-factor-hardware-diagnosis/
            ├── SKILL.md
            ├── README.md
            ├── references/
            │   └── CERTAINTY-FACTOR-REFERENCE.md
            └── examples/
                └── synthetic-calculation.md
```

Antigravity's documented workspace skill directory is `.agents/skills/`. Restart/refresh the agent or reload skills if the new skill is not discovered.

## Invoke it

Mention `expert-system-certainty-factor-hardware-diagnosis` in the prompt, or use the skill's slash command if your Antigravity interface exposes it.

Example:

> Use the `expert-system-certainty-factor-hardware-diagnosis` skill. Review `docs/EXPERT-SYSTEM.md` and implement the CF calculator only. Do not create hardware weights or change the roles. Add unit tests for every combination formula.

## Important setup before implementation

Create and approve `docs/EXPERT-SYSTEM.md` with:

- the exact user response scale and `CF_user` values;
- whether the first release supports positive evidence only or signed negative evidence;
- the chosen knowledge representation (pairwise symptom weights or compound AND/OR rules);
- how confidence thresholds and qualitative labels are determined;
- the source and validation process for expert CF values;
- the selected hardware scope and safe user-level recommendations.

The skill intentionally does not include real hardware diagnosis weights. Those must be validated by a domain expert.
