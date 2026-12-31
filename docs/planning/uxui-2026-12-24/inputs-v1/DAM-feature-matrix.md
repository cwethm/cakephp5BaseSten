# DigitalAssetManager Legacy Feature Matrix

Status: Planning and analysis only.
Date: 2026-06-12

Legend:
- Yes = included in that category
- No = not included in that category
- Replace = capability is retained but implementation is redesigned
- Drop = capability is intentionally removed

## 1. Matrix

| Feature | Current | MVP | Phase 2 | Replace | Drop |
|---|---|---|---|---|---|
| Asset ingest pipeline | Legacy callback/controller mix | Yes | Improve | Yes | No |
| Upload endpoint(s) | upload/multiUpload/uploadDirector | Yes (single pipeline) | Extend | Yes | Yes (legacy variants) |
| Local filesystem storage | Present via file_storage patterns | Yes | Yes | Yes (service wrapper) | No |
| Cloud/Flysystem adapters | Stub/TODO level | No | Yes | Yes | No |
| Metadata extraction (basic) | ffmpeg/exiftool in model flow | Limited | Yes | Yes | No |
| Metadata extraction (advanced) | Partial/manual | No | Yes | Yes | No |
| Duplicate detection (ingest-time) | findDuplicate checksum/filesize | Optional basic | Yes full scan | Yes | No |
| Duplicate batch scanning | Not robust | No | Yes | Yes | No |
| Search: text + type filter | Present via custom finders | Yes | Improve | Yes | No |
| Search: tagged/faceted/saved | Partial/custom | No | Yes | Yes | No |
| Attach asset to arbitrary model | Present via attachments model+foreign_key | Yes | Yes | Yes (canonical naming) | No |
| Attachment guessing from filename | guessAttach heuristics | No | Optional strategy | Yes | No |
| Folder tree (hierarchical) | Present (Tree behavior + custom UI) | Yes | Yes | Yes (presentation rewrite) | No |
| Non-tree collections/bookmarks | collected_assets | Yes | Yes | Keep core, refine semantics | No |
| Share public/private visibility | publicklink/privacylevel | Yes (simple) | Yes (stronger model) | Yes | No |
| Tokenized public links | Weak/implicit | No | Yes | Yes | No |
| Contributor management | Partial table support | No | Yes | Yes | No |
| Attribution workflows | Partial table support | No | Yes | Yes | No |
| Asset versioning | Not mature | No | Yes | Yes | No |
| OCR pipeline | Not implemented | No | Yes | Yes | No |
| Media processing (thumb/transcode/waveform) | Partial/legacy | No | Yes | Yes | No |
| RDF integration | Not canonicalized | No | Yes | Yes | No |
| Tree rendering in table/model layer | printTree style logic | No | No | Yes | Yes (legacy pattern) |
| Inline JS-heavy browser orchestration | Extensive | No | No | Yes | Yes (legacy pattern) |
| Legacy dam/data_dam model lineage | Present in fixtures/tests drift | No | No | Yes | Yes |

## 2. Feature Catalog (Purpose, Dependencies, Security, Strategy)

## 2.1 Asset ingest pipeline
- Purpose: persist new assets with type metadata and initial storage binding.
- Current implementation: split between AssetsTable::beforeMarshal and multiple controller actions.
- Dependencies: model callbacks, upload handlers, shell binaries.
- Security concerns: hidden side effects and command execution in request path.
- Replacement strategy: AssetIngestService + explicit validation + queue dispatch.

## 2.2 Upload workflows
- Purpose: single and multi-file ingestion.
- Current implementation: upload, multiUpload, uploadDirector action variants.
- Dependencies: controller logic and subtype storage table calls.
- Security concerns: inconsistent validation and authorization between paths.
- Replacement strategy: one canonical upload endpoint + shared ingest service.

## 2.3 Metadata extraction
- Purpose: enrich asset metadata from media/doc/image files.
- Current implementation: ffmpeg/exiftool calls inside model callback path.
- Dependencies: system binaries and filesystem access.
- Security concerns: shell command composition and long-running request operations.
- Replacement strategy: MetadataExtractionService with adapter interfaces and queued jobs.

## 2.4 Duplicate detection
- Purpose: avoid duplicate asset storage and enable dedupe workflows.
- Current implementation: findDuplicate by checksum/filesize.
- Dependencies: checksum persistence and file metadata.
- Security concerns: weak policy consistency and potential false positives/negatives.
- Replacement strategy: deterministic hash policy in ingest + Phase 2 scan/reconcile jobs.

## 2.5 Search
- Purpose: user retrieval by text, tags, collection, and type.
- Current implementation: table finders (findTagged/findSearched/findCollected).
- Dependencies: tags and broad joins.
- Security concerns: query complexity and inconsistent authorization filtering.
- Replacement strategy: AssetSearchService + composable finder/query constraints.

## 2.6 Attachment system
- Purpose: connect assets to arbitrary domain records.
- Current implementation: attachments(model, foreign_key, type, active).
- Dependencies: polymorphic naming conventions.
- Security concerns: authorization enforcement spread across UI/controller.
- Replacement strategy: canonical attachment contract target_model/target_id/attachment_role with AttachmentService.

## 2.7 Attachment guessing
- Purpose: infer attachment target from naming heuristics.
- Current implementation: guessAttach in model table logic.
- Dependencies: filename conventions and external table assumptions.
- Security concerns: unintended linkage side effects.
- Replacement strategy: optional explicit strategy module, disabled by default.

## 2.8 Tree and collection behavior
- Purpose: folder hierarchy and non-tree grouping/bookmarking.
- Current implementation: Tree behavior + collected_assets + table-layer HTML tree rendering.
- Dependencies: mixed domain/presentation layers.
- Security concerns: low direct risk, high maintainability risk.
- Replacement strategy: keep Tree/collection domain; move rendering to presenter/UI layer.

## 2.9 Sharing
- Purpose: expose assets by visibility and optional public access.
- Current implementation: publicklink and privacylevel toggles.
- Dependencies: controller/UI toggles and ad-hoc checks.
- Security concerns: weak public-link guarantees and policy ambiguity.
- Replacement strategy: MVP simple visibility; Phase 2 tokenized share links with expiry/revocation.

## 2.10 Contributor/attribution
- Purpose: credit and role metadata for media assets.
- Current implementation: contributors and attributions tables, partial usage.
- Dependencies: association integrity and UI workflows.
- Security concerns: low direct risk.
- Replacement strategy: keep capability, defer complete workflows to Phase 2.

## 2.11 Media processing and OCR
- Purpose: user-facing previews and derived artifacts.
- Current implementation: partial/manual legacy patterns.
- Dependencies: ffmpeg/imaging/ocr tools.
- Security concerns: command execution and runtime load.
- Replacement strategy: queue-driven processing pipeline with adapter services.

## 2.12 Legacy model lineage cleanup
- Purpose: remove schema drift and duplicate concepts.
- Current implementation: dams/data_dams/dam_asset_types remain in fixtures/tests/history.
- Dependencies: migration scripts and compatibility mapping.
- Security concerns: low direct risk; high migration complexity risk.
- Replacement strategy: explicit migration mapping to assets/data_blobs/asset_types and retirement plan.
