# DigitalAssetManager Architecture Review

Status: Planning and analysis only. No implementation code included.
Date: 2026-06-12

## 1. Executive Summary

This repository currently contains three distinct DAM realities:

1. New plugin scaffold at plugins/DigitalAssetManager:
- Minimal CakePHP 5 plugin shell.
- Route fallback only.
- No DAM domain models, services, commands, or UI flow.

2. Legacy DAM implementation at plugins/cakephp-digital-asset-manager-master:
- Large controller-centric implementation.
- Broad table surface and mixed concerns.
- Significant direct JS/jQuery/UI coupling.
- Direct shell-command invocation for metadata extraction.

3. Transitional/review copy in the repository-root review-copy staging folder (`plugins/DigitalAssetManager` subtree):
- Partial modernization attempts.
- Additional helper/component/service experiments.
- Not yet a canonical source of truth.

Conclusion:
- The target should be a clean CakePHP 5-native, service-oriented rebuild using the new scaffold as the canonical plugin root.
- Legacy code should be treated as capability inventory, not migration target line-for-line.

## 2. Current State Assessment

## 2.1 New Plugin Scaffold (plugins/DigitalAssetManager)

Observed baseline:
- Plugin class with empty bootstrap/services/middleware hooks.
- Generic fallback routing.
- No DAM domain code present.

Assessment:
- Good starting point for clean architecture.
- No functional parity yet.

## 2.2 Legacy Plugin (plugins/cakephp-digital-asset-manager-master)

Observed characteristics:
- Massive AssetsController with mixed responsibilities:
  - ingest, upload, browser rendering, sharing, bookmarking, metadata, search, and UI orchestration in one controller class.
- Domain logic in model callbacks and controller actions.
- Legacy table drift still visible in fixtures/tests.
- File subtype tables (ImageAssets/FileAssets/MediaAssets/etc.) are mostly migration stubs pointing to file_storage.
- Heavy jQuery-based UI and inline script patterns.

Assessment:
- Functionally rich but architecturally expensive to maintain.
- Significant security and complexity risks.

## 3. Design Goals Alignment

The approved target goals are compatible with a modern asset-first architecture:

- CakePHP 5 native.
- ORM-centric core.
- Flysystem-compatible storage abstraction.
- Metadata extraction through service/adapter layer.
- Attachments to arbitrary application models.
- Future queue and API-first readiness.
- Reduced schema and controller complexity.
- Strong security posture.

## 4. Recommended Target Architecture

## 4.1 Asset-First Domain Model

Canonical center:
- Asset is the root entity.
- Type, storage, metadata, attachment, and collection are related concerns.

Rule:
- No subtype tables as first-class persistent entities for each media type.
- Represent media specialization via asset_types + metadata + storage profile.

## 4.2 Service-Oriented Application Layer

Introduce services as the primary execution boundary:

- AssetIngestService:
  - validate incoming file and request intent
  - create asset + storage entry
  - create queued jobs for expensive processing

- StorageService:
  - abstract local/cloud adapter operations
  - issue upload/read/delete operations
  - enforce safe path and key handling

- MetadataExtractionService:
  - adapter-based extraction (image, media, document)
  - no direct shell command composition in controllers
  - queue-first execution for expensive tasks

- AttachmentService:
  - attach/detach/list attached assets by target model/id/role
  - enforce uniqueness and authorization boundary

- AssetSearchService:
  - query builder/finder composition for filter/search

- CollectionService:
  - folder and collection operations

- SharingService:
  - visibility/public-link policy and token handling

Controller role becomes:
- authorize
- validate request intent
- invoke service
- return response

## 4.3 Queue-Friendly Processing

Queue all expensive operations:
- metadata extraction
- thumbnails/transcoding
- OCR/waveform
- duplicate scanning

Synchronous path in MVP:
- lightweight validation + initial persist only.

## 4.4 UI/Presentation Boundary

UI concerns must be isolated from asset domain operations:
- browser widgets/helpers should consume service-backed DTO/query results.
- no domain side effects inside view helpers or inline scripts.

## 5. Legacy Feature Inventory and Disposition

## 5.1 Asset Ingest

Purpose:
- detect media type, store asset, enrich metadata.

Current implementation:
- mixed in AssetsTable::beforeMarshal + controller upload/uploadDirector flows.

Dependencies:
- file uploads, table callbacks, ffmpeg/exiftool shell invocations.

Security concerns:
- command execution path risk.
- callback side effects and hidden coupling.

Recommendation:
- Replace with AssetIngestService + queued metadata extraction.

Disposition:
- MVP: implement new ingest pipeline.
- Replace legacy callback/controller ingest logic.

## 5.2 Metadata Extraction

Purpose:
- media/document/image metadata capture.

Current implementation:
- ffmpeg/exiftool command execution in model callback path.

Dependencies:
- system binaries.

Security concerns:
- shell composition risk.
- unbounded runtime in request cycle.

Recommendation:
- Replace with adapter interfaces and queue jobs.
- strict command argument isolation and process wrapper.

Disposition:
- MVP: minimal safe extraction (basic mime/size/dimensions where available).
- Phase 2: full extractor adapters.

## 5.3 Duplicate Detection

Purpose:
- detect previously ingested files.

Current implementation:
- findDuplicate based on checksum/filesize.

Dependencies:
- checksum persistence.

Security/quality concerns:
- weak collision handling if checksum strategy inconsistent.

Recommendation:
- preserve capability with stronger deterministic hash policy.

Disposition:
- MVP: optional checksum on ingest.
- Phase 2: full duplicate scanning and reconciliation workflows.

## 5.4 Search

Purpose:
- tagged and text-based search.

Current implementation:
- custom findTagged/findSearched/findCollected in table.

Dependencies:
- tags and asset joins.

Concerns:
- tightly coupled query shape.

Recommendation:
- preserve with service + composable finder/query objects.

Disposition:
- MVP: basic text + type filter.
- Phase 2: saved searches, advanced facets.

## 5.5 Attachment Guessing (guessAttach)

Purpose:
- infer attachment targets from filename patterns.

Current implementation:
- heuristic logic in AssetsTable.

Concerns:
- brittle naming heuristics.
- hidden side effects to external domain tables.

Recommendation:
- redesign as optional strategy plugin behind explicit flag.

Disposition:
- Replace/Re-architect (not MVP).

## 5.6 Tree Rendering (printTree)

Purpose:
- nested folder UI rendering.

Current implementation:
- HTML generation inside table layer.

Concerns:
- severe layer violation.

Recommendation:
- remove from domain model.
- use view/presenter + query result tree.

Disposition:
- Replace.

## 5.7 Upload Workflows (upload/multiUpload/uploadDirector)

Purpose:
- multiple upload entry points.

Current implementation:
- fragmented action patterns.

Concerns:
- duplicated paths and inconsistent behavior.

Recommendation:
- unify into one ingest endpoint + service pipeline.

Disposition:
- MVP: unified upload pipeline.
- Drop legacy action variants.

## 5.8 Sharing (public links, bookmarks, share rules)

Purpose:
- controlled external/internal sharing.

Current implementation:
- publicklink + privacylevel fields and UI toggles.

Concerns:
- simplistic boolean/level model; unclear token policy.

Recommendation:
- MVP simple visibility with explicit server-side checks.
- later move to robust tokenized share link model.

Disposition:
- MVP: simple public/private visibility.
- Phase 2: stronger sharing model, bookmarks UX, policy granularity.

## 6. Security Review and Remediation

Key risks identified:

1. Raw shell execution and command injection surface.
- Legacy metadata extraction uses shell commands in request/model paths.
- Remediation: process wrapper service, strict argument escaping, allowlist commands, queue execution.

2. Mass assignment risk.
- Broad entity accessibility patterns in some variants.
- Remediation: strict entity field accessibility and DTO/input validation per use case.

3. Authorization gaps.
- UI-level action visibility and mixed role checks.
- Remediation: central policy checks in services/controllers and enforce again at execution endpoint.

4. Upload validation weaknesses.
- Multiple upload paths with uneven validation.
- Remediation: single ingest validator for mime/size/extension/content signature.

5. Public-link weaknesses.
- Boolean/flag-based sharing can be overexposed.
- Remediation: tokenized links with expiry/revocation (Phase 2), strict visibility checks in MVP.

6. Path traversal/file key misuse potential.
- Legacy path handling complexity.
- Remediation: storage key normalization, no direct user-supplied paths, adapter-enforced roots.

## 7. Legacy-to-Target Disposition Summary

MVP (implement immediately):
- assets core CRUD + storage binding
- basic metadata fields (name, description, asset_type)
- basic folder/collection behavior
- attach/detach/list attachments
- basic search + type filtering
- simple public/private visibility

Phase 2 (later):
- OCR and advanced extraction
- contributor/attribution workflows
- duplicate scanning and reconciliation
- versioning
- bookmarks/saved searches
- richer processing pipelines
- RDF integration

Replace/Re-architect:
- callback-heavy ingest logic
- printTree/table-layer HTML rendering
- upload/multiUpload/uploadDirector fragmentation
- guessAttach heuristic side effects
- shell execution in model/controller paths

Drop:
- legacy dam* table lineage as active domain model
- duplicated UI element stacks and inline script patterns
- controller-composed domain logic from legacy flows

## 8. Architecture Decision

Use plugins/DigitalAssetManager as canonical implementation target and rebuild capabilities incrementally using service-oriented, queue-ready, ORM-centric design.

Do not port legacy code paths wholesale.
