# Prompt 28 — DynamicFormHelper Live-Template Canary (Paused)

## Status

Do not run this prompt.

The live-template audit found no safe existing canary:

- DynamicFormHelper is not loaded by an active application template.
- Active POST forms use CakePHP FormHelper or BootstrapUI FormHelper with
  FormProtection.
- Replacing one field in those forms could change signed-field metadata and
  invalidate legitimate submissions.
- The only apparent application-owned candidates were unreachable
  `templates/Admin/` files.
- Prompt 28B confirmed those Admin templates were orphaned, and Prompt 29
  removed them in commit `1d326aba`.

## Decision

Live adoption remains paused. Do not:

- add DynamicFormHelper globally merely to create a canary;
- replace controls inside an existing FormProtection-bound form;
- restore or wire the deleted Admin templates;
- treat a test-only View context as proof of production adoption.

The replacement must be a new DynamicFormHelper-owned fragment with an explicit
route/controller contract, isolated rendering tests, and no existing signed-form
contract to preserve. That work is specified separately after Slice 9 release
hardening in Prompt 30,
`30-dynamicformhelper-owned-representation-lookup-fragment.md`.
