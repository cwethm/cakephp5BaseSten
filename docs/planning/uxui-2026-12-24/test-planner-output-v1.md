<!-- FILE: test-plan-v1.md -->
# Representation recovery test plan v1

## Handoff envelope

| Field | Value |
|---|---|
| task_id / project_id | UXUI-TESTS-01 / cakephp5BaseSten |
| stage / author_role | Initial planning draft / Test and Slice Architect |
| input_version | `design-v2.md`; `design-tech-review-v2.md`; `design-ux-review-v2.md`; `integration-handoff-v1.md`; supplied protocol, Slice 9 gate plan, 2026-08-22 report, helper contract and fragment manifest |
| base_commit / branch | UNKNOWN / `ai_team_digging1dec2426`: NOT_CREATED |
| objective | Specify observable, test-first representation recovery and gated expansion |
| included_scope | AC00–AC09 tests, fixtures, gates, evidence |
| excluded_scope | Execution, implementation, CLI/Git, provider calls, publishing, migrations |
| received_approval_reference | Planning assignment only; implementation NOT_RECEIVED |
| dependencies | Exact supplied design/review versions; companion `slices-v1.md`; current baseline, runners and approvals |
| artifact / outcome | Complete `test-plan-v1.md`; READY_FOR_REVIEW draft; execution BLOCKED |
| verification / next_owner | Documentary checks only; all tests NOT_RUN / Coordinator |

**Evidence and assumptions:** Independent v2 reviews resolve document concerns, not runtime readiness. Historical manifest passes and August failures are different evidence; neither establishes current behavior. Paths below are source-reported or explicitly proposed, never currently verified. Contributor needs remain inferred.

## 1. Baseline, fixtures and test-first discipline

**T00 / AC00 — evidence inspection:** Record exact HEAD, branch, dirty/active-source manifests, producer/consumer contracts, actual scripts/configuration, runtime/dependency versions, suite inclusion, database setup and current failures. Inspect persistence transaction/version enforcement and available request-correlated terminal evidence. Separate read-only inspection from separately authorized dependency installation, schema provisioning, fixtures and runtime execution.

Use isolated authorized test databases, deterministic users, authorized/unauthorized parents, two sibling representations and two same-model component instances. Capture before/after representation, parent, sibling, version and audit state. Use exact Unicode strings, combining characters, whitespace, empty values, escaped markup and supported checkbox/select states. No production data, tracked migration-lock edits or credential/draft/token logging.

Before production changes, reproduce a current criterion-linked failing test or add the missing test and record its expected behavioral failure. Setup failure is not useful red evidence. Tests already passing remain regression protection; a roadmap item does not waive test-first coverage. Preserve criteria, assertions and verifiers: no suppression, weakened expectations or fabricated green. If automated verification is unavailable, STOP.

Concurrency requires independently issued legitimate forms, separate database connections and a deterministic synchronization seam around the contested persistence operation—not sleeps. Inspect transaction guarantees and assert committed state after both requests finish. If a safe seam cannot be established, execution remains BLOCKED.

## 2. Test locations

Aliases below resolve to exact paths.

| Alias | Path and provenance |
|---|---|
| C | `plugins/LanguageDictionary/tests/TestCase/Controller/Slice2EditorControllerTest.php` — source-reported existing |
| H | `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php` — source-reported existing |
| P | `plugins/LanguageDictionary/tests/TestCase/Model/Table/RepresentationConcurrencyTest.php` — PROPOSED |
| U | `plugins/LemonTools/tests/js/unit/RepresentationRecovery.test.js` — PROPOSED |
| J | `plugins/LemonTools/tests/js/integration/RepresentationRecovery.integration.test.js` — PROPOSED |
| B | `tests/browser/representation-recovery.spec.js` — PROPOSED; harness absent historically |
| HC | `plugins/LanguageDictionary/tests/TestCase/View/RepresentationHelperCanaryTest.php` — PROPOSED |
| CC | `plugins/LanguageDictionary/tests/TestCase/Controller/RepresentationCollectionTest.php` — PROPOSED |
| CJ | `plugins/LemonTools/tests/js/integration/RepresentationCollection.integration.test.js` — PROPOSED |

All proposed paths require baseline inventory and approval; none claims an existing file or executable command. T00 is documentary inspection, with no invented test path.

## 3. Criterion-to-test map

**Every case below is NOT_RUN.** Execute plain/fragment variants wherever applicable.

| IDs / criteria | Layer, location | Scenarios and observable assertions |
|---|---|---|
| T01 / AC01 | Controller contract C; browser B | Modal GET contains exactly one complete contextual form; no nested forms or page header/navigation/footer. Full-page GET retains legitimate chrome. Replacement preserves independent form boundaries. |
| T02 / AC02 | Controller/persistence C; integration J; browser B | Valid fragment save returns reviewed **200** envelope, expected representation/resource identity and allowed collection fragment. Verify persisted Unicode exactly, correct version/audit effects, unchanged parent/siblings and owner-only refresh. A 200 alone never proves success. |
| T03 / AC03 | C, U, J, B | **422** returns complete affected form, every submitted value, linked errors and `closeModal=false`; original dirty baseline survives. Focus first visible focusable invalid control, otherwise summary. No duplicate announcement. |
| T04a / AC04 | C | Obtain two legitimate same-version forms. Save one; submit the other with untouched issued security/version fields. Expect legitimate **409**, complete draft-preserving form and nonmutation. |
| T04b / AC04 | C | Separately alter a protected field: reviewed **400** integrity rejection, not conflict; no persistence/audit mutation. Historical property tamper smoke is not representation 409 evidence. |
| T04c / AC04 | P; C integration | Deterministically overlap two legitimate same-version writes. Both must not commit; expected loser conflict, with no partial representation/audit effects. Inspect atomic persistence guarantee. Domain failure stops UX-S01 for separate scope. |
| T05 / AC05 | C, J | Preserve names, action, method override, CSRF, FormProtection and `lock_version`; parent IDs remain noneditable. Unauthorized **403**, missing/hidden and wrong-parent concealment **404** disclose no unauthorized form/resource/existence and mutate nothing. Inventory authentication redirects and CSRF terminal semantics; reject login HTML as fragment. |
| T06 / AC01/02/05 | C, U, J | Absent negotiation selectors preserve plain mode; recognized/matching selectors choose reviewed mode. Conflicting/unsupported selectors reject before mutation under a frozen status/body/security-order contract. Allowlisted targets only; scripts removed, draft markup escaped. Preserve reviewed legacy aliases; do not reinterpret `data-mode`. |
| T07 / AC06/07 | U, J, B | Loading Cancel/X/Escape/backdrop invalidates read generation; obsolete A load cannot replace B. Repeated binding/replacement produces one handler/write. Dirty comparison includes exact whitespace, Unicode, empties and supported control states, excluding hidden security/version fields. |
| T08 / AC06/07 | U, J, B | Clean dismissal restores owner focus. Dirty Cancel/X/Escape/backdrop/open-B prompts; **Keep editing** is default. Confirmation dismissal cancels pending transfer and restores prior control. Explicit discard clears only local draft. Submitting freezes controls and blocks duplicate Save, dismissal and transfer; reviewed threshold enters unknown. |
| T09 / AC04/06/07 | C, J, B | Conflict blocks Save; labelled draft/current comparison retains draft and version context. Back preserves baseline. Reapply uses fresh authorized server form, copying editable fields only; current values become baseline, copied differences dirty. Separate reviewed Save; second 409 preserves latest draft without automatic retry. Discard-to-current needs confirmation and successful fresh read; cancellation retains draft. |
| T10 / AC06 | U, J, B; server contract C | Hold write A pending; return earlier-state verification read, then complete A. No retry, discard-close or B transfer. Unchanged/matching/changed values and newer versions prove neither outcome. Unavailable/inconclusive checks retain draft and permit read-only recheck/help. Only correlated authoritative terminal evidence permits committed reconciliation or fresh-form deliberate reapplication. Operator permission alone is insufficient. Test superseded commit, contradictory evidence and late callbacks after resolved transfer: never mutate/focus/announce in B. |
| T11 / AC02/05/06/07 | C, J, B | Read network/5xx/malformed retains marked stale content/draft; safe GET retry. Read 400 gets help, not blind retry; 403/404 preserve concealment. Write network/abort/timeout/5xx/malformed success enters unknown unless reliable terminal evidence establishes outcome. Write 400/403/404/session/CSRF retains draft; no blind resend. Fresh authorization/security fields required after terminal reconciliation. |
| T12 / AC07 | C, B | Native Save redirects to prepared parent/representation anchor; Cancel is nonmutating trusted link, not history/untrusted URL. Plain 422/conflict/comparison/reapply retain escaped draft and valid fresh protection. Warn about unsaved Cancel and unreliable browser POST recovery. Enhancement failure before submission preserves native operation; after possible send never replays via plain fallback. |
| T13 / AC03/07 | J, B; manual assistive technology | Named dialog/context; loading heading then editable-control focus; trapped focus/background exclusion. Conflict/errors use owner heading/summary; retry follows destination rule. Confirmation safe default and contained focus. Close fallback: surviving trigger → record action/heading → component heading. Unique label/help/error IDs across instances/replacements; polite busy/status and one error alert; success survives modal removal. Controls reachable at 320 CSS px and 200% zoom without clipping/horizontal page scroll. |
| T14 / AC08 | H, HC, C, B — deferred | Only representation `value`, explicit helper loading. Compare submitted payload, FormProtection field registration and token-validation outcomes—not token bytes. Preserve Unicode, required/name/ID/label behavior. Help and errors both referenced, invalid state correct. Unsupported bare-control composition means retain FormHelper; frozen help-only `textField()` unchanged. |
| T15 / AC09 | CC, CJ; browser case path PROPOSED `tests/browser/representation-collection.spec.js` — deferred | GET search, real pagination and one existing simple-value filter restore state from URL. Results/count/paginator/filter update together; empty differs from no matches. Reject obsolete reads, retain marked previous results on failure; token removal resets only its associated value. |

**Proposals for human review, not repository policy:** Unknown-write feedback threshold **15 seconds**, tested with controlled clocks immediately before/at/after expiry; this is not a cancellation or retry deadline. Browser matrix: current stable Chromium and Firefox on Linux, Safari on macOS; keyboard-only all three; NVDA/Firefox on Windows and VoiceOver/Safari on macOS. Record exact versions and devices; test 320 CSS px and desktop 200% zoom separately. Missing platforms/evidence are BLOCKED, not passed.

## 4. Historical G1–G12, all NOT_RUN

Verify actual scripts/configuration before execution. These exact commands come from the supplied gate plan; they are not execution authorization.

| Gate | Historical command / acceptance |
|---|---|
| G1 | `vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase` — exit 0, zero failures/errors |
| G2 | `vendor/bin/phpunit plugins/LemonInterop/tests/TestCase` — same |
| G3 | `vendor/bin/phpunit tests/TestCase/LemonTools` — same; diagnostic subset |
| G4 | `vendor/bin/phpunit` — same; record risky/deprecation notices |
| G5 | `npx vitest run plugins/LemonTools/tests/js/unit` — all files pass |
| G6 | `npx vitest run plugins/LemonTools/tests/js/integration` — all pass; `WholePageRoundRobin.integration.test.js` passed with **>0 tests**, never silent empty success |
| G7 | `scripts/check-review-copy-test-boundary.sh` — exact stdout `[boundary-check] PASS: no test files reference sten5-project-review-copy.` |
| G8 | `scripts/ui-smoke/run-all.sh` — exit 0; ends `[ui-smoke] all smoke cases passed.` |
| G9 | `scripts/ui-smoke/run-full-workflow.sh` — exit 0; all three persistence workflows and final database assertions |
| G10 | `vendor/bin/phpcs plugins/LemonTools plugins/LanguageDictionary` — exit 0, **zero errors and warnings** |
| G11 | `vendor/bin/phpstan analyse plugins/LemonTools/src plugins/LanguageDictionary/src` — exit 0 / `[OK] No errors`; verify level 8 |
| G12 | **No historical command/configuration.** Historically UNTESTED; currently NOT_RUN/BLOCKED pending inventory and separately approved browser setup. |

G3 overlaps G4; root historically includes LemonInterop, and smoke workflows overlap. Never sum these counts as independent coverage. LanguageDictionary remains separately required.

G8/G9 require authorized isolated seeding, IPv4 readiness at `127.0.0.1:8765`, port guard, owned server PID and stop-server checks. Historical listener check: `lsof -tiTCP:8765 -sTCP:LISTEN`; require no remaining listener and removal of `scripts/ui-smoke/.server.pid`, including failure cleanup. Never kill unrelated processes. Keep logs/artifacts in runner-owned workspace scratch; preserve runner temporary-directory settings.

## 5. Evidence and blockers

Each rerun supplies base/patch identity; added/deleted/binary manifest; AC→test→file map; commands, environment, exits, counts/skips/logs; independent rerun provenance; build-linked screenshots/recordings; visible/data effects, deviations, risks and rollback. Redact secrets and draft content.

| Finding | Resume condition |
|---|---|
| B01 Blocker: baseline/capabilities unknown | Current scoped manifest, terminal/concurrency contracts and reproducible environment |
| B02 Blocker: runners/browser setup absent | Authorized runners; reviewed setup, threshold and browser matrix |
| B03 Blocker: reviews/approval absent | Copilot/Devin/Kilo plan reviews, independent plan review and exact-version human approval |
| B04 Major: historical gate failures | Current reproduction; separately approved repair amendments where necessary; full green |

All findings remain OPEN/BLOCKED against these v1 plans. No criterion is intentionally uncovered; feasibility remains unverified. Documentary checks completed: AC mapping, source/path attribution, gate transcription and authority consistency. Maximum two revision rounds, then human escalation.

<!-- FILE: slices-v1.md -->
# Dependency-ordered slices v1

## Handoff envelope

| Field | Value |
|---|---|
| task_id / project_id | UXUI-TESTS-01 / cakephp5BaseSten |
| stage / author_role | Initial planning draft / Test and Slice Architect |
| input_version | `design-v2.md`, `design-tech-review-v2.md`, `design-ux-review-v2.md`, `integration-handoff-v1.md`, supplied protocol/contracts/gate plan/2026-08-22 report |
| exact companion dependency | `test-plan-v1.md`, including T00–T15 and G1–G12 |
| base_commit / branch | UNKNOWN / `ai_team_digging1dec2426`: NOT_CREATED |
| objective / scope | Bounded implementation contracts and prerequisite decisions |
| exclusions | Current implementation/execution/publishing; DAM migration, AI/media activation, rename |
| approval / dependencies | NOT_RECEIVED / baseline, approved path manifests, runners, required reviews |
| artifact / outcome | Complete `slices-v1.md`; READY_FOR_REVIEW draft; execution BLOCKED |
| verification / next_owner | Documentary only; every test NOT_RUN / Coordinator |

Claims derive only from supplied snapshots. Current source, failures and capabilities are unknown. Unknown DAM storage is deferred and does not block unrelated representation planning. Questions/findings B01–B04 in the exact companion apply here.

## 1. Binding contract for every executable slice

The following fields apply individually to S00-B, R01–R04 and UX-S01–S03:

- **Approved base:** UNSET. **Actual approval:** NOT_RECEIVED.
- **Dependencies:** T00 evidence, exact versions of both v1 plans and design-v2, current path inventory, authorized runners, independent architecture/domain/security/accessibility/verification reviewers, required Copilot/Devin/Kilo plan reviews currently BLOCKED, and human scope approval.
- **Allowed paths:** All listed paths are provisional, **not executable allowlists**. Freeze exact files and amendment versions before approval.
- **Tests/commands:** Listed focused IDs plus full G1–G12 from `test-plan-v1.md`; validate commands first. Browser commands remain unset until separately reviewed setup. All tests NOT_RUN.
- **Non-goals:** Unrelated refactoring, criterion/verifier changes to pass, new persistence/reconciliation services, production schema/data changes, global helper rollout, DAM migration, AI/media activation or rename.
- **Review/exit:** Test-first red evidence, smallest patch, independent rerun and required Kilo/Devin patch review **before any implementation commit/push**. No worker publishing or self-acceptance.
- **Stop:** Changed base/scope, missing evidence/reviewer, untestable behavior, unauthorized paths, domain concurrency defect, or any failed gate. Out-of-scope failures require separate reviewed amendment; no baseline-noise waiver.
- **Continuation:** Full regression green and explicit human continuation before another executable slice. A partial repair never earns partial-gate acceptance.

## 2. Baseline prerequisite

### S00-A — Read-only evidence inventory

**Goal/story/criteria:** Establish reproducibility, G0/AC00; T00.

Request scoped current evidence described in `integration-handoff-v1.md`: HEAD/worktree, active representation paths, runtime binders, scripts/configuration, CI, schema declarations, response negotiation, security/version behavior and recovery support.

Read-only review does not authorize schema setup, installs, tests or branch creation. No visible/data effects; rollback not applicable. Coordinator resolves missing evidence and approves a separate execution scope. Documentary inspection itself remains subject to workspace boundaries.

### S00-B — Separately authorized verification setup

**Goal/story/criteria:** Reproducible isolated verification, G0/AC00 and AC07.

**Dependencies:** S00-A; approved test/smoke database lifecycle and browser-tool decision.

**Provisional paths:** Existing `.devcontainer/setup.sh`, test bootstrap/configuration and selected test harness files only after inventory. Browser setup is separately proposed, not an invented command/configuration.

**Tests:** T00, T13, G1–G12; verify Node discrepancy, MySQL versus CI SQLite paths, IPv4 readiness and owned-PID cleanup.

**Visible behavior/data:** No application UX change; isolated schemas/fixtures and test processes only.

**Rollback:** Remove only owned disposable data/processes; revert approved setup patch. No tracked migration-lock mutation.

If baseline setup is defective, use R01 rather than silently expanding this slice.

## 3. Contingent gate-repair amendments

These are **optional only if current evidence disproves the historical problem; required if a blocking failure is confirmed**. Each needs its own reviewed version and human amendment. They are not a preapproved queue. If remaining failures prevent full green, stop and escalate the combined gate conflict; do not advance automatically.

| Slice | Goal/story/criteria; dependencies | Provisional paths; tests | Visible behavior/data; rollback |
|---|---|---|---|
| R01 Deterministic setup | Reproducible G0/AC00; confirmed provisioning failure | `.devcontainer/setup.sh`, inventoried test setup/fixtures; T00, G1/G8/G9 plus full gate | No product behavior; isolated LanguageDictionary schema provisioning only. Revert setup patch; remove owned disposable DBs. No domain migration redesign. |
| R02 CI repair | Reliable G0/AC00; confirmed CI failure and reviewed compatibility matrix | `.github/workflows/ci.yml`, `tests/bootstrap.php`, exact CI setup files; T00 and affected matrix jobs plus full gate | Correct separately inventoried SQLite/Usermgmt provisioning, migration bootstrap and dependency/runtime compatibility; duplicate matrix row only with approved intent. No production effects. Revert approved CI patch. |
| R03 Static-analysis repair | Maintainable G0/AC00; current G10/G11 findings | Exact offending files under `plugins/LemonTools` / `plugins/LanguageDictionary`, approved individually; G10/G11 plus relevant T01–T15 and full gate | No intended UX/data change. No lowering level, ignores or warning waiver. Revert bounded patch. |
| R04 Dependency audit | Dependency-risk decision, G0/AC00; current advisory evidence | Inventoried manifests/lockfiles and audit document only if separately approved; T00, approved audit procedure, full gate | Classify actual exposure; historical seven advisories do not justify automatic upgrade. Audit alone changes no runtime/data. Dependency remediation needs explicit scope; revert approved manifest/lock changes. |

All common reviewers and stop conditions apply; R04 additionally requires dependency/security review. No advisory disposition is invented.

## 4. UX-S01 — Bounded representation recovery

**Goal/story/criteria:** G1, U01–U03, AC01–AC07.

**Dependencies:** AC00; reviewed negotiation/security ordering; legitimate concurrency fixtures; recovery-capability and terminal-evidence inventory; approved threshold/browser matrix.

**Provisional paths:**  
`plugins/LanguageDictionary/src/Controller/FormRepresentationsController.php`;  
`plugins/LanguageDictionary/templates/FormRepresentations/edit_for_form.php`;  
directly implicated inventoried response adapters/elements and modal/form/focus bindings; C/P/U/J/B tests from the companion; focused fixture/contract documentation. Binder locations are unresolved—no guessed runtime path.

**Non-goals:** Table/service redesign, schemas, helper canary, collections, compatibility retirement.

**Scope boundary:** Implement only inventoried, explicitly approved representation recovery. Unsupported server comparison/plain continuation, reconciliation or expanded interaction logic requires a reviewed sub-scope amendment. No assumption of template-only repair; absent authoritative reconciliation preserves unknown state and blocks retry.

**Tests/commands:** T01–T13; focused historical command `vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase/Controller/Slice2EditorControllerTest.php`; full G1–G12.

**Visible behavior:** Context-only modal, exact-value validation/conflict preservation, protected deliberate recovery, owner-local focus/announcements, plain fallback and nonmisleading unknown-write feedback.

**Data effects:** Authorized representation edits only; legitimate audit/version changes; parent/sibling nonmutation.

**Rollback:** Revert approved patch, retaining verified plain editing. Never undo legitimate saved records or silently discard drafts.

## 5. UX-S02 — Helper canary

**Goal/story/criteria:** G2, U04, AC08.

**Dependencies:** UX-S01 full green and separate human continuation; documented bare-control composition decision.

**Provisional paths:** Representation template above; `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php` only if explicitly approved; H/HC and affected C tests.

**Non-goals:** Global loading, widget expansion, frozen `textField()` reinterpretation.

**Tests/commands:** T14 plus T01–T13 regression; `vendor/bin/phpunit tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`; full G1–G12.

**Visible behavior/data:** Only `value` control presentation changes; payload/security/Unicode behavior unchanged. Both help/error associations required; otherwise retain FormHelper.

**Rollback:** Restore original FormHelper rendering without changing persisted data.

## 6. UX-S03 — Collection minimal path

**Goal/story/criteria:** G3, U05–U06, AC09.

**Dependencies:** UX-S02 disposition, previous executable slice full green and explicit continuation; selected existing filter and URL contract approved.

**Provisional paths:** Inventoried representation collection endpoint/template and implicated table/read binding; CC/CJ and proposed collection browser test.

**Non-goals:** Bulk actions, cards, accordions, new filter taxonomy, broad DataTable rewrite.

**Tests/commands:** T15 plus ownership/security regressions T05–T13; full G1–G12. Focused commands await actual configuration.

**Visible behavior/data:** GET search, pagination and one simple filter with coherent URL-restorable results; no writes.

**Rollback:** Restore approved real-link collection rendering; no database reversal.

## 7. Deferred backlog and handoff

Defer broader editors, bulk filters/actions, cards, accordions, media modernization, compatibility retirement and storage-dependent DAM work. No automatic sequencing.

Coordinator collects scoped evidence and independent plan reviews, then required Copilot/Devin/Kilo feedback and exact-version human approval. Scope/base/criteria/patch changes invalidate affected approvals. Maximum two revision rounds before escalation.

Checks completed: dependency ordering, complete inherited contracts, test traceability and exclusions. Execution evidence, patch review, human acceptance, merge and deployment remain absent and separately gated.