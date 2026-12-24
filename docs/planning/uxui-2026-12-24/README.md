# UX/UI planning packet — Copilot handoff

Start with [review-packet-v1.md](review-packet-v1.md), then the active
[design](design-v2.md), [test plan](test-plan-v2.md),
[slices](slices-v2.md), and [integration handoff](integration-handoff-v1.md).

This directory publishes 47 original planning/snapshot files unchanged, plus
this current-status README. It is a documentation-only handoff, not an
implementation or release. Historical records have deliberately not been
rewritten.

## Repository context

- Repository: `cwethm/cakephp5BaseSten`.
- Publication branch: `ai_team_digging1dec2426`.
- Inspected application base: `3353a4abfda380e911d86358d793d4b267e525d0`.
- Before preparing this documentation patch, local HEAD, local main, remote
  main and the remote publication branch all matched that base.
- The document-only team's historical `NOT_CREATED` branch statements describe
  its work at authoring time. A separate authorized Git task subsequently
  created the local branch; the remote branch was also independently observed.

## Exact-version human plan approval

On 2026-12-24, the owner explicitly approved the following versions **as plans
only**, after their full SHA-256 hashes were displayed. Approval was recorded
in the implementation assistant's workspace `APPROVALS.md`.

| Document | Approved SHA-256 |
|---|---|
| `design-v2.md` | `332f7287a570221561ec5d3130a9d181f4061f680e2d13ccfad50df9122676e8` |
| `test-plan-v2.md` | `115cbbdef7bbf853c6dae7f39f4dde1f534f0dd79d08abfd059bf0e3055a16bd` |
| `slices-v2.md` | `fea33d5f9fc7f7bdcca4a769dd4b4f41762ab9366ace689c54046aa99cd0cb13` |

This later plan approval supplements the historical packet's approval status;
it does not turn the packet into execution authorization. Changes invalidate
the corresponding exact-version approval.

## Current read-only baseline findings

These findings came from source/configuration inspection at the base above,
not from executing the application or reproducing historical failures.

- Existing representation controller, service, templates and controller tests
  are under `plugins/LanguageDictionary/`. Reuse them rather than restart.
- `templates/layout/default.php` loads the active bindings from `webroot/js/`,
  including `DOMMutationBinder.js`, `bindings/AjaxFormBinding.js`,
  `bindings/ModalBinding.js` and `bindings/ValidationFocusBinding.js`.
- Root `vendor/autoload.php`, PHPUnit/PHPCS/PHPStan executables and local Vitest
  were absent in the inspected checkout. Installed runtime compatibility was
  not established.
- Root `phpunit.xml.dist` includes app, DigitalAssetManager and LemonInterop
  suites, but not LanguageDictionary. The latter remains separately required.
- `package.json` uses `--passWithNoTests` for its integration script. The plan
  requires actual nonzero WholePageRoundRobin execution, not empty success.
- The proposed representation recovery/concurrency tests and `tests/browser/`
  were absent. Existing conflict coverage submits `lock_version=0`; it is not
  evidence for two legitimately issued stale forms or overlapping writes.
- Shared stale-lock handling replaces the submitted lock version with the
  current version. The inspected UI lacks the proposed explicit comparison,
  draft-reapplication and unknown-write reconciliation flow. Request failure
  clears pending state and restores the submit button. Review these behaviors
  against the approved plan before selecting an implementation scope.
- Atomic concurrent-write protection remains unverified. A controller-level
  stale check alone does not establish the required persistence guarantee.
- Setup scripts install dependencies and write database schemas; smoke
  orchestration resets fixtures and manages a server. Do not treat those
  operations as read-only inspection.
- CI declares duplicate PHP 8.5/highest entries and uses SQLite for root
  PHPUnit; compatibility and provisioning still require current verification.

All runtime gates remain **NOT_RUN by this assistant**. Dependency lockfile
contents, source assertions and historical test reports are not passing
runtime evidence.

## Continue with review, not automatic implementation

1. Perform the required Copilot plan review against these exact document
   hashes and application base; record findings and unresolved questions.
2. Required external Copilot/Devin/Kilo reviews remain outstanding. Internal
   document reviews and human plan approval do not substitute for them.
3. Finalize and obtain authorization for a bounded setup/test scope, including
   exact commands, isolated database lifecycle, permitted file changes and
   process cleanup. No dependency installation, setup or tests were authorized
   by the plan-only approval.
4. Obtain applicable exact-version execution approval for one bounded slice.
   Preserve test-first development, existing assertions, independent
   verification, full-green gates and explicit continuation between slices.
5. Require exact-patch review before implementation commits/pushes. Preserve
   separate destructive-operation, merge/deployment, human beta and final
   release gates.

Publication of these documents grants no additional implementation authority.
Do not overwrite historical records or weaken tests to obtain green results.
