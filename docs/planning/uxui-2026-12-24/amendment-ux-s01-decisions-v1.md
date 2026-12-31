# Amendment UX-S01 decisions v1 — Wait threshold, AT matrix, negotiation and integrity contracts, G10/G11

Status: DECIDED BY DELEGATION (2026-12-25). The owner instructed Copilot to "decide the wait threshold, the AT
matrix and the two contracts" and to "choose between running R03 first and waiving G10/G11 per commit", and was
unavailable for confirmation. Sections 1–4 are adopted as written; section 5 adopts **Option A**. The owner may
reverse any of these before a commit.
Base: `2463278a`. These contracts fill dependencies listed in `slices-v2.md` §4 and `design-v2.md` D03.

## 1. Wait threshold (design-v2 §4 "Submitting exceeds reviewed wait threshold")

- **15 seconds** from the moment a save is sent.
- After 15 s without a response, the form enters **outcome unknown**:
  - Save stays disabled, and the draft stays in the form.
  - A polite status message says: "We haven't heard back from the server. Your changes may or may not have
    been saved. Check the current record before trying again."
  - A **Check current record** action does a read-only GET into a separate view. It never resubmits.
- The request is not aborted. If a response arrives later and the same modal still owns the form, it
  resolves the state normally. Otherwise it is ignored (D04).
- Network errors, aborts, 5xx responses and malformed success responses enter the same state at once (T11).
- Only correlated terminal evidence clears the state to "saved" (T10, M6). Until M6 lands, the only way out
  is to discard the draft deliberately after a confirmation.

## 2. Browser and assistive-technology matrix (T13)

| Layer | Coverage | Gate? |
|---|---|---|
| Automated, G12 | Playwright Chromium at a 1280×800 desktop viewport and a 320 CSS px wide viewport | Yes |
| Automated, G12 | `@axe-core/playwright` WCAG 2.1 A/AA rules on modal open, validation, conflict and outcome-unknown states. The pass bar is zero violations in the modal subtree | Yes |
| Automated, G12 | Keyboard-only flows: focus moves into the dialog, Tab and Shift+Tab stay trapped, Esc closes, focus returns along the fallback chain. DOM assertions on live regions (polite status, a single error alert) | Yes |
| Automated, G12 | 200% zoom, emulated as a 640 CSS px viewport: no clipped controls and no horizontal page scroll | Yes |
| Manual, recorded | NVDA with Chrome on Windows, and VoiceOver with Safari on macOS. The owner or a delegate runs it once per UX-S01 release candidate, using a checklist in the evidence | No, a recorded sign-off |
| Deferred | Firefox and WebKit engines, mobile screen readers | Not in UX-S01 |

## 3. Response negotiation contract (D03, T06)

Selectors are the query parameter `response_mode` and the header `X-Sten-Response-Mode`, compared case-insensitively.

| Query | Header | Result |
|---|---|---|
| absent | absent | plain |
| `fragment` or `plain` | absent | that mode |
| absent | `fragment` or `plain` | that mode |
| same value | same value | that mode |
| different recognized values | | **400** |
| any unsupported value | | **400** |

- **Legacy alias:** `fragment-json` is recognized as `fragment`; today the JS already maps it client-side.
  Template `data-mode` attributes are not selectors and are not reinterpreted.
- **400 body:**
  - JSON: `{"success":false,"kind":"bad_request","message":"Unsupported or conflicting response mode.","errors":{},"fragments":[]}`.
  - Content-Type `application/json`; no other envelope fields are added.
- **Ordering:** existing middleware first (CSRF, authentication), then FormProtection, then mode resolution,
  then record lookup (404), then validation and version checks, then the write. A 400 from mode resolution
  happens before any database read or write.
- **Scope:** the LanguageDictionary plugin's `AppController::prefersFragmentResponse` and
  `ResponseModeComponent` only. Both must use one shared resolver.

## 4. Protected-form integrity contract (T04b, T11)

Applies within the LanguageDictionary plugin only, overriding the app-wide callback after
`parent::initialize()`. The rest of the app keeps today's behaviour.

- A FormProtection failure (tampered or unlocked field, missing token) returns **400 in both debug modes**.
  It never redirects and never writes.
- **Fragment mode:**
  - JSON body: `{"success":false,"kind":"integrity","message":"This form has expired or was changed. Reload
    it and try again.","errors":{},"fragments":[]}`.
  - The client keeps the draft, does not resend, and offers **Reload form**.
- **Plain mode:**
  - The response is a 400 HTML page with the same message, a **Reload form** link and a note that the
    browser's Back button returns to the unsaved draft.
  - The submitted values are not re-rendered, because they failed integrity.
- **Distinct from conflict:** an integrity failure is never reported as 409 or `conflict`, as T04b requires.
- **Ordering:** CSRF failures keep CakePHP's existing 403 handling (T11, "session/CSRF retains draft").

## 5. G10/G11 handling (choose one)

- **Option A (recommended): waive per commit, with a no-new-findings rule.**
  - Every UX-S01 commit must add zero PHPCS errors or warnings and zero PHPStan errors in the files it
    changes, compared with HEAD.
  - Pre-existing findings in those files may stay.
  - R03 is scheduled separately.
  - The waiver is recorded in each commit message.
- **Option B: run R03 first.** Fix the 105 PHPCS errors, the 171 warnings and the 56 PHPStan errors before
  UX-S01. This is mechanical but large; much of it is in LemonTools, which UX-S01 will touch anyway.
