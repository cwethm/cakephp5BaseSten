# Responses API integration (suggested shape)

This MVP repo is intentionally tool-agnostic. The recommended approach:

## Pattern
1) Send a proposal + current YAML configs to OpenAI Responses API
2) Get back strict JSON (Structured Outputs) describing:
   - strategy options
   - YAML patches to apply
   - which exporters/tests to run
3) Execute actions locally (scripts in `workbench/scripts/`)
4) Feed results back to Responses API for failure diagnosis / refinement

## Why this is “repo-ready”
- Everything needed to start is in git:
  - config files
  - exporters
  - CI pipeline
- No database, no UI, no vendor lock-in

## Tool calls (optional)
If you implement function-calling in your own orchestrator, expose functions like:
- validate_config(files[])
- export(targets[])
- run_tests(targets[])
- summarize_failures(reportPath)

Then the model can call your tools, and you keep execution local.
