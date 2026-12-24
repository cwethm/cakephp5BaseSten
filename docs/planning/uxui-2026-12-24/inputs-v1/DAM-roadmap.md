# DigitalAssetManager Implementation Roadmap

Status: Planning and sequencing only.
Date: 2026-06-12

## 1. Delivery Strategy

Guiding rule:
- preserve capabilities, not legacy implementation details.

Execution model:
- thin vertical slices
- strict scope per phase
- migration compatibility where needed
- service-first architecture from Phase 1 onward

## 2. Ordered Phases

## Phase 0: Foundations and Contracts (Planning baseline)

Deliverables:
- architecture review finalized
- canonical schema contract finalized
- feature matrix with MVP/Phase 2/Replace/Drop finalized
- security baseline checklist

Exit criteria:
- schema and service boundaries approved
- no unresolved naming conflicts for canonical tables/columns

## Phase 1: Core Domain and Schema (MVP core)

Scope:
- implement canonical core models/tables for MVP
- introduce migration compatibility strategy
- establish service interfaces

Deliverables:
- assets, asset_types, attachments, collected_assets, meta_infos, file_storage (+ data_blobs if required)
- explicit association definitions
- migration scripts for canonical schema introduction
- compatibility mapping for legacy naming (publicklink, attachmodel, etc.)

Out of scope:
- no mass UI migration
- no advanced processing pipelines

Exit criteria:
- core tables operational
- basic CRUD/integrity tests passing

## Phase 2: Ingest and Storage Pipeline (MVP)

Scope:
- unify upload flows into one ingest path
- move logic out of controllers

Deliverables:
- AssetIngestService
- StorageService with local adapter baseline
- controller endpoints call services only
- validation policy for uploads (mime/size/extension/signature)

Out of scope:
- no advanced metadata extraction
- no OCR/transcoding pipelines

Exit criteria:
- upload/store/retrieve/delete works via service layer
- legacy upload action variants retired or routed to compatibility facade

## Phase 3: Attachments and Collections (MVP)

Scope:
- canonical attach/detach/list flows
- folder and collection behavior

Deliverables:
- AttachmentService
- CollectionService
- normalized attachment contract (target_model/target_id/attachment_role)
- compatibility mapping for model/foreign_key/type legacy inputs

Out of scope:
- attachment guessing heuristics by default

Exit criteria:
- assets can be attached to arbitrary models safely
- collection and folder operations stable

## Phase 4: Basic Search and Visibility (MVP)

Scope:
- minimal retrieval and sharing readiness

Deliverables:
- AssetSearchService (text + type filter)
- simple visibility model (public/private)
- server-side authorization checks for all retrieval paths

Out of scope:
- saved searches/facets
- tokenized external links with expiry

Exit criteria:
- MVP search and visibility requirements met

## Phase 5: Security Hardening and Queue Bootstrapping

Scope:
- remediate high-risk legacy patterns
- prepare async processing architecture

Deliverables:
- no direct shell command composition in controllers/models
- process execution wrapper policy
- queue integration skeleton for expensive jobs
- authorization and mass-assignment audit complete

Exit criteria:
- high-risk findings remediated
- queue contracts ready for feature expansion

## Phase 6: Legacy Data Migration and Cutover

Scope:
- controlled migration from legacy structures

Deliverables:
- mapping scripts:
  - dams -> assets
  - data_dams -> data_blobs
  - dam_asset_types -> asset_types
  - attachmodel/damattachment naming drift -> canonical attachments
- migration validation reports and rollback strategy

Exit criteria:
- canonical schema populated and validated
- legacy tables set read-only then retired

## Phase 7: Phase 2 Feature Expansion

Scope:
- deferred capabilities

Deliverables:
- advanced metadata extraction adapters
- OCR/transcoding/waveform pipelines
- duplicate scanning and reconciliation jobs
- contributor/attribution workflows
- versioning model
- tokenized sharing and policy enhancement
- saved searches/bookmarks UX improvements
- optional RDF integration strategy

Exit criteria:
- phase 2 capabilities implemented behind feature flags where needed

## 3. MVP Definition (Final)

MVP includes only:
- Asset storage:
  - upload
  - storage
  - retrieval
  - deletion
- Asset metadata:
  - name
  - description
  - asset type
- Asset tree:
  - folders
  - collections
- Attachments:
  - attach asset to model
  - detach asset from model
- Search:
  - basic search
  - asset type filtering
- Sharing:
  - simple public/private visibility

## 4. Explicit Non-Goals During MVP

Do not include in MVP:
- OCR pipelines
- advanced metadata workflows
- contributor management UI
- attribution workflow engine
- asset versioning
- duplicate full scans
- bookmarks/saved searches redesign
- media processing pipeline depth
- RDF integration
- broad UI/browser rewrite

## 5. Risk Register by Phase

High risk:
- schema migration correctness
- hidden coupling to legacy UI scripts
- storage path and authorization mistakes

Mitigations:
- compatibility layer with logging
- phased cutover with rollback checkpoints
- service-level integration tests before UI migration

## 6. Recommended Work Packaging

Use small implementation batches:
1. schema + associations
2. ingest + storage service
3. attachment + collection service
4. search + visibility
5. migration tools

Each batch should include:
- tests
- migration note
- security checklist delta

## 7. Acceptance Criteria for First Implementation Cycle

The first implementation cycle is successful when:
- canonical schema is active
- one stable ingest path exists
- attachments and collections work via services
- basic search and visibility work
- no direct shell command composition remains in request/model critical paths
