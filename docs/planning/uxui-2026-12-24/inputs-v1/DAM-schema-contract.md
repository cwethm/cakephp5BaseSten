# DigitalAssetManager Canonical Schema Contract

Status: Planning and analysis only.
Date: 2026-06-12

## 1. Contract Goals

This schema contract is designed to:
- support Asset-first architecture
- reduce schema drift and duplicate concepts
- keep MVP small and secure
- preserve core capabilities while avoiding legacy debt

## 1.1 Canonical Schema Drift Inventory

## Current active/near-active table concepts observed

- assets
- asset_types
- attachments
- collected_assets
- contributors
- attributions
- meta_infos
- data_blobs
- file_storage

## Legacy/obsolete table concepts still visible in history/tests

- dams
- data_dams
- dam_asset_types
- assets_collected_assets (legacy join shape)
- assets_meta_infos (legacy join shape)

## Duplicate concepts identified

- dam_asset_types vs asset_types:
  - same business concept (asset classification) under two names.
- data_dams.textdata vs data_blobs.blob_contents:
  - same large-text payload concept under two structures.
- attachments naming drift:
  - damattachment/attachmodel/foreign_key in historical fixtures vs asset_id/model/foreign_key (or canonical target_model/target_id).

## Conflicting columns and naming drift

- publicklink (legacy spelling) vs public_link (canonical spelling).
- privacylevel vs privacy_level.
- model + foreign_key (legacy polymorphic naming) vs target_model + target_id (canonical naming).
- type (overloaded in attachments) vs attachment_role (explicit semantics).

## Deprecated structures

- dam* lineage as active persistence model.
- table-specific media subtype persistence tables as primary domain model (ImageAssets/FileAssets/MediaAssets/etc. legacy pattern).
- join-table-first legacy structures where explicit domain tables now exist.

## 2. Canonical Core Tables

## 2.1 assets (canonical root)

Purpose:
- first-class asset identity
- ownership, taxonomy, hierarchy, and baseline lifecycle

Proposed columns:
- id (PK)
- parent_id (nullable FK -> assets.id)
- lft
- rght
- slug
- user_id
- name
- description
- asset_type_id (FK -> asset_types.id)
- checksum (nullable)
- privacy_level (nullable; MVP can keep simple enum/string)
- public_link (nullable/bool or nullable token pointer field)
- status (nullable)
- visibility (nullable)
- version (nullable integer)
- created
- modified

MVP inclusion recommendation:
- Keep in MVP now:
  - id, parent_id, lft, rght, slug, user_id, name, description, asset_type_id, created, modified
- Include with constrained use in MVP:
  - checksum (for ingest-time dedupe readiness)
  - visibility/public-private primitive (simple visibility)
- Defer richer lifecycle fields to Phase 2:
  - status, version
- Replace legacy publicklink naming with public_link (or a dedicated share_links table in Phase 2)

## 2.2 asset_types

Purpose:
- classify asset semantics and rendering behavior

Proposed columns:
- id (PK)
- category
- name
- description
- created
- modified

Category strategy:
- MVP: constrained string/enum-like validation for stability
- Phase 2: optional ontology-backed classification mapping

Recommendation:
- Keep category as constrained value in MVP (no ontology hard dependency yet).

## 2.3 attachments

Purpose:
- polymorphic association of assets to arbitrary model rows

Canonical proposal:
- id (PK)
- asset_id (FK -> assets.id)
- target_model (string)
- target_id (integer/string depending app PK policy)
- attachment_role (nullable string)
- active (bool)
- created
- modified

Historical drift mapped:
- attachmodel -> target_model
- damattachment/asset_id confusion -> asset_id only
- foreign_key -> target_id
- type -> attachment_role

Recommendation:
- adopt target_model/target_id naming in canonical contract
- keep compatibility aliases in migration scripts only

## 2.4 collected_assets

Purpose:
- explicit many-to-many collection relationship between assets

Proposed columns:
- id (PK)
- asset_id (FK -> assets.id)
- child_asset_id (FK -> assets.id)
- collection_type
- user_id
- created
- modified

Tree overlap decision:
- assets Tree covers hierarchical folders.
- collected_assets covers non-tree relationships (bookmark, playlist, logical grouping, symlink-like links).

Recommendation:
- Keep collected_assets.
- Restrict collection_type values and document semantics.

## 2.5 contributors

Purpose:
- canonical contributor identity for attribution

Columns:
- id (PK)
- name
- details
- created
- modified

Recommendation:
- Keep table; include in Phase 2 unless minimal usage is immediately needed.

## 2.6 attributions

Purpose:
- join assets to contributors with role

Columns:
- id (PK)
- asset_id (FK -> assets.id)
- contributor_id (FK -> contributors.id)
- type (role)
- created
- modified

Recommendation:
- Keep structure.
- In Phase 2, normalize role vocabulary to constrained set or lookup table if required.

## 2.7 meta_infos

Purpose:
- store extracted and manually entered metadata

Current concept:
- section, name, value appears across legacy usage.

Canonical recommendation:
- id (PK)
- asset_id (FK -> assets.id)
- section (nullable)
- key
- datatype (nullable)
- value
- language (nullable)
- source (nullable)
- created
- modified

MVP scope:
- Keep section/key/value (+ asset_id) for compatibility.
- Introduce datatype/source as nullable now if possible to avoid future migration churn.

## 2.8 data_blobs

Purpose:
- large inline text/blob payloads associated with assets (e.g., scratch content)

Columns:
- id (PK)
- asset_id (FK -> assets.id)
- blob_contents
- created
- modified

Recommendation:
- Keep separate table for large content isolation.
- Do not merge into assets in MVP.

## 2.9 file_storage

Purpose:
- canonical storage backend reference and file object metadata

Core columns (from legacy shape):
- id (PK)
- user_id
- foreign_key (asset reference or relation key)
- model
- filename
- filesize
- mime_type
- extension
- hash
- path
- adapter
- created
- modified

Recommendation:
- Treat as canonical storage object table in MVP.
- Access via StorageService abstraction, not direct controller logic.

## 3. Legacy Tables Review: keep/merge/replace/remove

- dams:
  - Recommendation: remove as active model.
  - Migration: map to assets where needed.

- data_dams:
  - Recommendation: replace with data_blobs.
  - Migration: data_dams.textdata -> data_blobs.blob_contents.

- dam_asset_types:
  - Recommendation: merge/replace with asset_types.
  - Migration: map legacy IDs/categories to asset_types.

## 4. ERD (Canonical)

```mermaid
erDiagram
    ASSETS ||--o{ ASSETS : parent_child
    ASSET_TYPES ||--o{ ASSETS : classifies
    ASSETS ||--o{ ATTACHMENTS : has
    ASSETS ||--o{ COLLECTED_ASSETS : parent_collection
    ASSETS ||--o{ COLLECTED_ASSETS : child_collection
    ASSETS ||--o{ META_INFOS : has
    ASSETS ||--o{ DATA_BLOBS : has
    ASSETS ||--o{ ATTRIBUTIONS : has
    CONTRIBUTORS ||--o{ ATTRIBUTIONS : contributes
    ASSETS ||--o{ FILE_STORAGE : stored_as
```

## 5. Associations Contract

## 5.1 Current (legacy highlights)
- Assets belongsTo ParentAssets, Users, AssetTypes
- Assets hasMany ChildAssets, Attachments, MetaInfos, Attributions, CollectedAssets variants
- Attachments polymorphism represented via model + foreign_key naming
- CollectedAssets links asset_id <-> child_asset_id

## 5.2 Recommended canonical associations
- Assets:
  - belongsTo AssetTypes
  - belongsTo Users
  - belongsTo ParentAsset (self)
  - hasMany ChildAssets (self)
  - hasMany Attachments
  - hasMany MetaInfos
  - hasOne/hasMany DataBlobs (depending usage)
  - hasMany Attributions
  - hasMany CollectedAssetsAsParent
  - hasMany CollectedAssetsAsChild
- Attachments:
  - belongsTo Assets
  - polymorphic target via target_model + target_id
- Attributions:
  - belongsTo Assets
  - belongsTo Contributors
- FileStorage:
  - belongsTo/associated to Assets via explicit relation strategy

## 5.3 Removed/retired associations
- Legacy dam*/data_dam* relation graph
- legacy attachmodel/damattachment naming artifacts
- table-layer HTML/rendering associations as domain logic

## 6. Migration Strategy

Principles:
- preserve capability, not legacy implementation details
- avoid one-shot mass migration
- run compatibility window with explicit logging

Suggested steps:

1. Introduce canonical tables/columns and compatibility mapping layer.
2. Migrate type dictionaries:
- dam_asset_types -> asset_types mapping table/script.
3. Migrate core records:
- dams -> assets
- data_dams -> data_blobs
4. Migrate attachments:
- map attachmodel/foreign_key/type to target_model/target_id/attachment_role.
5. Migrate sharing fields:
- publicklink -> public_link
- privacylevel -> privacy_level
6. Add read compatibility aliases/views if required during cutover.
7. Validate cardinality and referential integrity.
8. Decommission legacy tables after verification window.

## 7. MVP vs Phase 2 Schema Scope

MVP schema scope:
- assets
- asset_types
- attachments (canonical naming)
- collected_assets
- meta_infos (minimal shape)
- file_storage
- data_blobs (if scratch/text assets needed in MVP)

Phase 2 schema scope:
- richer metadata typing/language/source
- contributors + attributions workflows (if deferred)
- versioning/share-link token tables
- duplicate scan ledger tables

## 8. Validation and Security Constraints (Schema-Level)

- attachments uniqueness:
  - unique(asset_id, target_model, target_id, attachment_role?) depending role policy
- foreign keys with CASCADE/RESTRICT based on retention policy
- check constraints or enum validation for collection_type and visibility
- indexed search columns:
  - assets(name, asset_type_id, user_id, modified)
  - attachments(target_model, target_id)
  - meta_infos(asset_id, key)
- never store executable path input from clients directly in file_storage.path
