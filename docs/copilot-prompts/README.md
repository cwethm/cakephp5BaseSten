# Copilot Prompt Status and Queue

This file is the authoritative prompt ledger for the LemonTools and
DynamicFormHelper follow-up work. Git history is the source of truth for
completed implementation; a prompt file by itself does not mean that work is
pending.

Read and follow `docs/COPILOT_ENGINEERING_PROTOCOL.md` before running a prompt.
Run one prompt at a time and stop after its commit and final report.

## Completed foundation prompts

| Prompt | Result | Evidence |
| --- | --- | --- |
| 01 — formatter unknown/strict contract | fallback and strict rejection covered | `d1e3972f`, `7b19521c` |
| 02 — callable formatter contract | callable formatters covered | `f2e1d316` |
| 03 — one DOMMutationBinder extraction | context alias resolver extracted into `ModalBinding` | `a5a62147` |
| 04 — editor `form_role_id` persistence | deterministic fixture and persistence smoke coverage | `bbaeba1b`, `fa8ac2db` |
| 05 — editor canonical persistence | canonical persistence smoke coverage | `acd4f908` |
| 06 — active DynamicFormHelper discovery | active helper contract established | `04c26a40` |
| 07 — review-copy deletion readiness | historical staging identified and isolated | `0e6b03d1`, `e0019607` |
| 08 — full workflow orchestrator | wrapper added | `f24dc373` |
| 09 — prompt folder curation | active queue established | `f93caa20` |

The short same-numbered wrapper files are historical launch prompts. Prefer the
descriptive prompt file when both remain in the directory.

## Completed DynamicFormHelper prompts

| Prompt | Result | Evidence |
| --- | --- | --- |
| 10 — field path segments | implemented and tested | `bcfdf457` |
| 11 — field DOM ID | implemented and tested | `0349e49e` |
| 12 — render boundary discovery | completed as a read-only audit | no code commit |
| 13 — hidden control | implemented and tested | `40ad26c1` |
| 14 — full workflow editor checks | added to the orchestrator | `6dcda62d` |
| 15 — active responsibility audit | completed with contract coverage | `65fd0996` |
| 16 — orphan modal template cleanup | removed | `7055334c` |
| 17 — text control | implemented and tested | `e90e1dca` |
| 18 — value stringifier extraction | implemented and tested | `72d490a5` |
| 19 — full workflow command documentation | documented | `179f2f09` |
| 21A — label renderer | implemented and tested | `30f2e5ff` |
| 21 — text field group | implemented and tested | `424b6612` |
| 22 — select control | implemented and tested | `cbb7c7a1` |
| 23 — checkbox control | implemented and tested | `caaeddee` |
| 24 — accessibility hardening | implemented and tested | `de500a51` |
| 25 — view-context canary | implemented and tested | `0f7d82c9` |
| 26 — markup contract | documented | `302a398c` |
| 27 — UX contract | documented | `9862284e` |
| 28 — live-template canary | paused; no safe active target was found | see Prompt 28 status |
| 28B — Admin reachability audit | completed as a read-only audit | recorded in `2da7ddb7` |
| 29 — orphan Admin templates | removed | `1d326aba` |

## Current queue

1. Resolve the blockers in the 2026-08-22 Slice 9 release report.
2. Rerun the complete gate and publish a `READY FOR RELEASE` decision.
3. After explicit approval, run Prompt 30:
   `30-dynamicformhelper-owned-representation-lookup-fragment.md`.

Prompt 30 is designed but paused. It specifies a new isolated GET-only
representation lookup and does not modify an existing signed write form.

## Active boundaries

- `sten5-project-review-copy` and the orphan `templates/Admin/` tree are deleted.
- DynamicFormHelper exists only in active `plugins/LemonTools` paths.
- Do not reference deleted review-copy paths.
- Do not migrate fields inside FormProtection-bound live POST forms.
- The next adoption slice must own a new isolated fragment and its tests rather
  than replacing a CakePHP FormHelper control in an existing signed form.
- Keep slices small, test-first, and fully validated.
