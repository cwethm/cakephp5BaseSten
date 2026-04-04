# STEN Platform — CakePHP 3→5 Unified Upgrade Roadmap

## Executive Summary

The STEN Indigenous Language Platform consists of **5 plugins** built on CakePHP 3 (EOL), targeting migration to a clean CakePHP 5 base application. This roadmap addresses dependency ordering, security-critical fixes, technical debt elimination, and phased implementation to minimize risk and maximize velocity.

---

## Plugin Inventory & Health Assessment

| Plugin | Role | CakePHP | Security Risk | Upgrade Effort |
|--------|------|---------|---------------|----------------|
| **DomMutationBinder** | Frontend JS (MutationObserver, AJAX) | N/A (pure JS) | Low | Low |
| **LemonTools** | Toolkit (Services, Helpers, Components) | 5 (partial) | Low | Medium |
| **LemonInterop** | Semantic interop (RDF/Lemon, Options) | 5 (partial) | Low | Medium |
| **LanguageDictionary** | Core domain (Entries, Senses, Forms) | 3 | Medium | High |
| **DigitalAssetManager** | File/media management | 3 (<4.0) | **CRITICAL** | Very High |

---

## Cross-Plugin Dependency Graph

```
                    ┌──────────────────┐
                    │ DomMutationBinder │  (standalone JS)
                    └────────┬─────────┘
                             │ used by
                    ┌────────▼─────────┐
                    │   LemonTools     │  (standalone PHP toolkit)
                    │ Services/Helpers │
                    └────────┬─────────┘
                             │ used by
                    ┌────────▼─────────┐
                    │  LemonInterop    │  (semantic bridge)
                    │ SchemaAdapter    │
                    └────────┬─────────┘
                             │ used by
              ┌──────────────▼──────────────┐
              │    LanguageDictionary        │
              │ LexicalEntries, Senses,     │
              │ Forms, Attributes, WordLists│
              └──────────────┬──────────────┘
                             │ coupled with
              ┌──────────────▼──────────────┐
              │   DigitalAssetManager       │
              │ Assets, Attachments, Media  │
              └─────────────────────────────┘
```

**Upgrade order must respect this dependency chain: bottom-up.**

---

## Phase 0: Security Triage (IMMEDIATE — Before Any Migration)

### 🔴 CRITICAL: Remote Code Execution in DigitalAssetManager

**Location:** `AssetsTable.php` — `exec()` calls with unsanitized filenames

```php
// VULNERABLE (current):
exec("ffmpeg -i " . $data['file']['tmp_name'] . " ...");
exec("exiftool -G -a " . $data['file']['tmp_name'] . " > " . $tmpFile);

// FIXED:
exec("ffmpeg -i " . escapeshellarg($data['file']['tmp_name']) . " ...");
exec("exiftool -G -a " . escapeshellarg($data['file']['tmp_name']) . " > " . escapeshellarg($tmpFile));
```

### 🔴 CRITICAL: CSRF Protection Disabled

**Location:** `AssetsController.php`, `AttachmentsController.php`

```php
// REMOVE THIS:
$this->Security->setConfig('validatePost', false);
```

### 🔴 CRITICAL: Overly Permissive Mass Assignment

**Location:** ALL Entity classes in DigitalAssetManager

```php
// VULNERABLE (current):
protected $_accessible = ['*' => true, 'id' => false];

// FIXED: Whitelist only necessary fields
protected $_accessible = [
    'name' => true,
    'description' => true,
    'asset_type_id' => true,
    // ... only fields that should be user-editable
];
```

### Action Items — Phase 0
- [ ] Patch `exec()` calls with `escapeshellarg()` in AssetsTable
- [ ] Re-enable CSRF validation in all controllers
- [ ] Restrict `$_accessible` in all Entity classes
- [ ] Add MIME type content validation for file uploads
- [ ] Audit `ShareRule.php` privacy level logic

---

## Phase 1: Foundation Layer (DomMutationBinder + LemonTools)

### 1a. DomMutationBinder (1-2 days)

**Status:** Pure JavaScript library — no CakePHP dependency.

**Tasks:**
- [ ] Extract and place in `plugins/DomMutationBinder/`
- [ ] Verify MutationObserver, AJAX form submission, filter token logic
- [ ] Add to `webroot/js/` or configure as CakePHP 5 plugin asset
- [ ] Test with Bootstrap 5 modal/toast integration
- [ ] Document `data-*` attribute conventions

**Risk:** Low. No PHP code to migrate.

### 1b. LemonTools (1-2 weeks)

**Status:** Already partially CakePHP 5 compatible (services/helpers designed for 5).

**Tasks:**
- [ ] Create proper plugin structure:
  ```
  plugins/LemonTools/
  ├── composer.json (cakephp ^5.0, php >=8.2)
  ├── config/bootstrap.php (register DI services)
  ├── src/
  │   ├── LemonToolsPlugin.php (implements PluginInterface)
  │   ├── Service/ (all services)
  │   ├── View/Helper/ (all helpers)
  │   ├── Controller/Component/ (ModalFormComponent)
  │   └── Model/Behavior/ (DataPresentationBehavior)
  └── tests/
  ```
- [ ] Register services in DI container (`Application::services()`)
- [ ] Update all helpers to CakePHP 5 signatures
- [ ] Remove `.DS_Store` / macOS artifacts
- [ ] Fix `DataTableHelper::create()` — ensure `$options` always array (not false)
- [ ] Add PHPUnit tests for:
  - `LexicalEntrySearchService`
  - `LemonComplianceService`
  - `LemonExporterService`
  - `DataTableHelper` rendering
- [ ] Verify presentationConfig loading pattern:
  ```php
  // Robust pattern:
  $config = Configure::read('TableDefinitions.LexicalEntriesTable');
  if (!is_array($config)) {
      $config = include CONFIG . 'TableDefinitions/LexicalEntriesTable.php';
      Configure::write('TableDefinitions.LexicalEntriesTable', $config);
  }
  ```

**Known Bugs to Fix:**
| Bug | Fix |
|-----|-----|
| `presentationConfig` returns `false` → type error | Add `is_array()` guard |
| `limit()` expects int, gets string | Cast: `(int)$limit` |
| Plugin helper not found | Use `'LemonTools.DataTable'` prefix |
| Missing `use Cake\Core\Configure` | Add import statement |

**Risk:** Medium. Core architecture is sound; mainly syntax updates.

---

## Phase 2: Semantic Layer (LemonInterop)

### 2a. LemonInterop (1-2 weeks)

**Status:** Service-focused, modular design — good candidate for clean migration.

**Tasks:**
- [ ] Create plugin structure:
  ```
  plugins/LemonInterop/
  ├── composer.json
  ├── config/bootstrap.php
  ├── src/
  │   ├── LemonInteropPlugin.php
  │   ├── Service/
  │   │   ├── OptionResolverService.php
  │   │   ├── LemonSchemaAdapterService.php
  │   │   └── LexinfoOptionsService.php
  │   └── Controller/
  │       └── OptionsController.php (AJAX endpoint for dynamic options)
  └── tests/
  ```
- [ ] Register services in DI container
- [ ] Update `OptionResolverService`:
  - Harden schema introspection (ignore invalid constraint fields)
  - Support static values, lexinfo categories, generic table lookups
  - Validate `minCardinality` / `maxCardinality` constraints
- [ ] Update `LemonSchemaAdapterService`:
  - Resolve RDF class URIs → schema definitions
  - Bridge RDF concepts with CakePHP 5 ORM attributes
- [ ] Wire `OptionsController::value()` for AJAX-driven dependent fields
- [ ] Add tests for:
  - Schema resolution from RDF class URIs
  - Option constraint validation
  - Cross-paradigm data handling (relational → RDF)

**Dependencies:** Requires LemonTools services to be available.

**Risk:** Medium. Semantic/RDF logic is well-abstracted; main risk is ORM query syntax changes.

---

## Phase 3: Core Domain (LanguageDictionary)

### 3a. LanguageDictionary (3-4 weeks)

**Status:** Largest plugin. 18 controllers, 16 entities, complex associations. Currently CakePHP 3.

**Structural Tasks:**
- [ ] Create CakePHP 5 plugin structure with `PluginInterface`
- [ ] Update `composer.json`: `"cakephp/cakephp": "^5.0"`, `"php": ">=8.2"`
- [ ] Reconstruct `config/routes.php` (currently missing/corrupted)
- [ ] Create `templates/` directory with views for all 18 controllers
- [ ] Remove macOS artifacts (`.DS_Store`, `._*` files)

**Controller Migration (18 controllers):**
- [ ] Replace `$this->request->data` → `$this->request->getData()`
- [ ] Replace `$this->request->query` → `$this->request->getQuery()`
- [ ] Update `PaginatorComponent` usage to CakePHP 5 `$this->paginate()`
- [ ] Remove deprecated `SecurityComponent` → use `CsrfProtectionMiddleware`
- [ ] Fix `AttachController` — implement or remove (currently empty WIP)
- [ ] Verify `FormsController::addToEntry()` custom action
- [ ] Verify `LexicalEntriesController::addModal()` / `editModal()` modal actions

**Entity Migration (16 entities):**
- [ ] Add explicit `protected array $_accessible` (whitelist fields)
- [ ] Add `@property` annotations for IDE support
- [ ] Modernize legacy field names:
  | Old | New | Notes |
  |-----|-----|-------|
  | `coversnd` | `cover_sound_id` | FK to assets.id |
  | `coversound` | `cover_sound_id` | Inconsistent with above |
  | `coverimg` | `cover_image_id` | FK to assets.id |
  | `trashed` | Keep or use SoftDelete plugin | Evaluate CakePHP 5 soft-delete packages |
  | `tag_count` | Verify counterCache or virtual field | May cause N+1 |

**Table/Association Migration:**
- [ ] Update all `hasOne`/`hasMany`/`belongsTo`/`belongsToMany` to CakePHP 5 syntax
- [ ] Fix `CoverImageAsset` / `CoverSoundAsset` associations:
  ```php
  // CORRECT pattern (FK is in source table):
  $this->hasOne('CoverSoundAsset', [
      'className' => 'DigitalAssetManager.Assets',
      'foreignKey' => 'id',
      'bindingKey' => 'cover_sound_id',
      'conditions' => ['CoverSoundAsset.asset_type_id' => 4],
  ]);
  ```
- [ ] Update `ClassificationCategory` TreeBehavior for CakePHP 5
- [ ] Verify nested set (`lft`/`rght`) operations

**Custom Finder Migration:**
- [ ] Modularize `findSearchWords()` into private helper methods:
  - `_applyTextSearch()`
  - `_applyLanguageFilter()`
  - `_applyPartOfSpeechFilter()`
  - `_applyMediaFilter()`
  - `_applyDateRangeFilter()`
  - `_applyModifiedByFilter()`
- [ ] Update relevance ranking SQL for CakePHP 5 query builder
- [ ] Cast all pagination params to int: `(int)$options['limit']`
- [ ] Implement incomplete filters (media_option, POS, date ranges)

**Database Migration:**
- [ ] Create CakePHP 5 migration files for schema
- [ ] Rename fields if standardizing (`coversnd` → `cover_sound_id`)
- [ ] Add foreign key constraints where missing
- [ ] Verify `FlexFields.word_id` FK target

**Testing:**
- [ ] Write PHPUnit tests for all 18 controllers (basic CRUD)
- [ ] Write unit tests for custom finder with each filter
- [ ] Write integration tests for entry → forms → senses → descriptions flow
- [ ] Create test fixtures for all 16 tables

**Risk:** High. Largest codebase with most dependencies and missing views/routes.

---

## Phase 4: Asset Management (DigitalAssetManager)

### 4a. DigitalAssetManager (4-6 weeks)

**Status:** Most complex plugin. 1800+ line controller, 10+ deprecated dependencies, critical security issues. CakePHP 3 only.

**Dependency Replacement Plan:**

| Old Dependency | Status | Replacement |
|----------------|--------|-------------|
| `Burzum/FileStorage` | **ABANDONED** | `josegonzalez/cakephp-upload` or custom Flysystem adapter |
| `CakeDC/Users` | Cake5 version exists | Update to `^13.0` (Cake5 compatible) |
| `Muffin/Slug` | Cake5 version exists | Update to `^4.0` |
| `Muffin/Tags` | Cake5 version exists | Update to `^4.0` |
| `Josegonzalez/Version` | Check compat | Update or replace with custom Behavior |
| `Elastic/ActivityLogger` | Unknown | Evaluate; may need replacement |
| `AkkaCKEditor` | Likely abandoned | Replace with CKEditor 5 standalone build |
| `Kareylo/Comments` | Unknown | Evaluate; may need custom implementation |
| `php-ffmpeg` | 0.10 → 1.x | Update to `^1.0` |
| `imagine/imagine` | 0.6 → 1.x | Update to `^1.0` |

**Code Cleanup — Remove Orphaned Code:**
- [ ] Delete `src/Lib/dddd/` duplicate backup directory
- [ ] Delete legacy entities: `Dam.php`, `DamAssetType.php`, `DataDam.php`
- [ ] Fix `LinkAssets.php` — not extending Table class (broken)
- [ ] Fix `RasterImgAssetsTable.php` — uploads as `AudioAsset` (mislabeled)
- [ ] Delete legacy test files: `DamAssetTypesControllerTest.php`, `DamsControllerTest.php`
- [ ] Remove `webroot/Untitled Folder/` (contains unrelated 3D modeling zip)
- [ ] Remove commented-out code blocks throughout

**Controller Migration (10 controllers, ~50 actions):**
- [ ] Replace ALL `$this->request->data` → `$this->request->getData()`
- [ ] Replace `new Event()` → `EventManager::instance()->dispatch()`
- [ ] Remove `_serialize` view variable pattern
- [ ] Update `Cookie` component → use middleware-based approach or `$this->request->getCookie()`
- [ ] Consolidate duplicate pane methods (`getPreviewPane`/`getPreviewPaneBm`)
- [ ] Refactor `AssetsController` — 1800+ lines must be broken into:
  - `AssetsController` (CRUD)
  - `AssetUploadController` (upload, quickupload)
  - `AssetBrowseController` (browse, preview, details)
  - `AssetShareController` (share, sendmail)

**File Storage Replacement (Burzum → Flysystem):**
- [ ] Create `FileStorageService` using League\Flysystem
- [ ] Migrate upload handling from Burzum events to direct service calls
- [ ] Update all 8 typed asset tables (Image, Audio, Video, Document, File, etc.)
- [ ] Implement proper file validation:
  ```php
  // Content-based validation, not just MIME header
  $finfo = new \finfo(FILEINFO_MIME_TYPE);
  $actualMime = $finfo->file($uploadedFile->getStream()->getMetadata('uri'));
  ```

**Template Migration:**
- [ ] Move `src/Template/` → `templates/` (CakePHP 5 convention)
- [ ] Update all `.ctp` files → `.php` extension
- [ ] Replace `AuthLink->isAuthorized()` with CakePHP 5 authorization
- [ ] Update all Helpers to use plugin prefix

**Event System Migration:**
- [ ] Replace `DocumentListener`, `MediaListener` → CakePHP 5 EventListenerInterface
- [ ] Replace `DocumentVersionsTrait`, `MediaVersionsTrait` → modern event dispatch
- [ ] Register events in plugin bootstrap

**Risk:** Very High. Most dependencies are abandoned or incompatible. File storage replacement is the biggest single task.

---

## Phase 5: Integration & Testing (2-3 weeks)

### 5a. Cross-Plugin Integration
- [ ] Load all plugins in `config/plugins.php`:
  ```php
  return [
      'DebugKit' => ['onlyDebug' => true],
      'Bake' => ['onlyCli' => true, 'optional' => true],
      'Migrations' => ['onlyCli' => true],
      'DomMutationBinder' => [],
      'LemonTools' => [],
      'LemonInterop' => [],
      'LanguageDictionary' => ['routes' => true],
      'DigitalAssetManager' => ['routes' => true],
  ];
  ```
- [ ] Verify cross-plugin associations (LanguageDictionary ↔ DigitalAssetManager)
- [ ] Test AJAX flows (DomMutationBinder → LemonTools Helpers → Controller)
- [ ] Test semantic resolution (LemonInterop → LanguageDictionary models)

### 5b. End-to-End Testing
- [ ] Search → View → Edit → Save flow for LexicalEntries
- [ ] File upload → metadata extraction → attachment to entry
- [ ] Modal form creation (addModal, editModal)
- [ ] Advanced search with all filters
- [ ] Bulk actions (delete, export)
- [ ] RDF/Turtle export of lexical data

### 5c. CI/CD Pipeline Update
- [ ] Update `.gitlab-ci.yml` for CakePHP 5:
  ```yaml
  stages:
    - build
    - lint
    - test
    - deploy

  build:
    stage: build
    image: php:8.3-cli
    script:
      - composer install --prefer-dist --no-interaction
    artifacts:
      paths: [vendor/]

  lint:
    stage: lint
    script:
      - vendor/bin/phpcs --standard=vendor/cakephp/cakephp-codesniffer/CakePHP src/
      - vendor/bin/phpstan analyse src/ --level=5

  test:
    stage: test
    services:
      - mysql:8.4
    script:
      - vendor/bin/phpunit --configuration phpunit.xml.dist

  deploy:
    stage: deploy
    only: [main]
    script:
      - rsync -avz --exclude='vendor' --exclude='tests' --exclude='.git' ./ $DEPLOY_USER@$DEPLOY_HOST:$DEPLOY_PATH
      - ssh $DEPLOY_USER@$DEPLOY_HOST "cd $DEPLOY_PATH && composer install --no-dev --optimize-autoloader"
      - ssh $DEPLOY_USER@$DEPLOY_HOST "cd $DEPLOY_PATH && bin/cake migrations migrate"
      - ssh $DEPLOY_USER@$DEPLOY_HOST "chown -R www-data:www-data $DEPLOY_PATH && chmod -R 755 $DEPLOY_PATH"
      - ssh $DEPLOY_USER@$DEPLOY_HOST "sudo systemctl restart apache2"
  ```

---

## Phase 6: Polish & Documentation (1-2 weeks)

- [ ] Add README for each plugin with usage examples
- [ ] Document presentationConfig conventions
- [ ] Document data-* attribute conventions for DomMutationBinder
- [ ] Add PHPDoc to all service classes
- [ ] Run PHPStan level 5+ on all plugins
- [ ] Run CakePHP CodeSniffer on all plugins
- [ ] Verify accessibility (ARIA attributes in helpers)
- [ ] Performance test with large datasets (1000+ lexical entries)

---

## Risk Register

| Risk | Likelihood | Impact | Mitigation |
|------|-----------|--------|------------|
| Burzum/FileStorage has no Cake5 replacement | **High** | **Critical** | Build Flysystem adapter early; prototype in Phase 1 |
| Template reconstruction takes longer than expected | High | High | Use `bake` to generate scaffolded views first; customize later |
| Cross-plugin association breakage | Medium | High | Test each plugin independently before integration |
| MySQL FIELD() syntax in search ranking | Low | Medium | PostgreSQL-incompatible but OK if staying MySQL |
| Data migration for renamed fields | Medium | Medium | Create reversible migrations; test on copy of production data |
| CakeDC/Users API changes in Cake5 version | Medium | Medium | Review changelog; may need auth flow updates |
| DomMutationBinder JS breaks with Bootstrap 5.3+ | Low | Low | Pin Bootstrap version; abstract DOM selectors |

---

## Pitfalls & Traps Identified From Analysis

### Architecture Pitfalls
1. **Tight coupling between DAM ↔ LanguageDictionary** — AssetsTable directly references `LexicalEntries`, `Senses`, `LinguisticDescriptions`. Should use events or interfaces instead.
2. **1800-line controller** — AssetsController is a god class. Must be decomposed before migration or it will be unmaintainable.
3. **Polymorphic attachments** — `Attachments.model` stores arbitrary model names. No validation means any model string is accepted.
4. **Duplicate code** — `src/Lib/dddd/` is a copy of `src/Lib/` — evidence of "backup by copying" instead of version control.

### Data Model Pitfalls
5. **Inconsistent FK naming** — `coverimg` vs `coversound` vs `coversnd` across different plugins/models.
6. **`tag_count` denormalization** — Present in multiple entities but unclear if counterCache is configured. Stale counts = data integrity bugs.
7. **`trashed` soft-delete without scope** — Queries must always filter `WHERE trashed IS NULL`. Easy to forget and expose "deleted" data.
8. **`FlexFields.word_id`** — References `words` table but entity model uses `LexicalEntries`. FK target mismatch from legacy rename.

### Security Pitfalls
9. **`exec()` without escaping** — Command injection via uploaded filenames. Must fix before any deployment.
10. **`'*' => true` mass assignment** — Every field writable via form submission. Attacker can modify `user_id`, `asset_type_id`, etc.
11. **CSRF disabled** — POST requests vulnerable to cross-site forgery.
12. **No upload content validation** — MIME type headers are spoofable; need `finfo` content detection.

### Process Pitfalls
13. **Missing views in archives** — LanguageDictionary has no `templates/` directory. Either lost in zip packaging or never committed.
14. **Missing routes** — Multiple route files inaccessible or corrupted. Routes must be reconstructed from controller actions.
15. **No automated tests for security-critical paths** — File upload, bulk delete, share/email actions have zero test coverage.
16. **Config files returning non-arrays** — `include` without `return` statement gives `1` instead of array. Silent type error.

### Migration-Specific Traps
17. **CakePHP 3 `Query` → CakePHP 5 `SelectQuery`** — Different class; type hints will break.
18. **`beforeFind` signature change** — Parameters differ between Cake 3 and 5.
19. **Event constructor change** — `new Event('name', $subject, $data)` → different dispatch pattern.
20. **Template location** — `src/Template/` → `templates/` (root-level). All paths change.
21. **Helper loading** — Must use plugin prefix: `'LemonTools.DataTable'`, not `'DataTable'`.
22. **`$this->request->data`** → `$this->request->getData()` — present in dozens of locations.

---

## Estimated Timeline

| Phase | Duration | Dependencies |
|-------|----------|-------------|
| Phase 0: Security Triage | 2-3 days | None |
| Phase 1: Foundation (DomMutationBinder + LemonTools) | 2 weeks | Phase 0 |
| Phase 2: Semantic (LemonInterop) | 1-2 weeks | Phase 1 |
| Phase 3: Core Domain (LanguageDictionary) | 3-4 weeks | Phase 2 |
| Phase 4: Assets (DigitalAssetManager) | 4-6 weeks | Phase 3 |
| Phase 5: Integration & Testing | 2-3 weeks | Phase 4 |
| Phase 6: Polish & Docs | 1-2 weeks | Phase 5 |
| **Total** | **~14-20 weeks** | |

**Recommended approach:** Phases 1-2 can often overlap. Phase 3 and 4 are the heaviest and most sequential. Expect Phase 4 (DAM) to surface the most surprises due to abandoned dependencies.

---

## Quick Wins (Do First for Momentum)

1. Extract all zips into `plugins/` with correct names
2. Delete all `.DS_Store` / `._*` / `dddd/` artifacts
3. Patch `exec()` calls with `escapeshellarg()` (30 minutes, eliminates RCE)
4. Set up DomMutationBinder as static JS asset (1 hour)
5. Create `plugins.php` entries for all plugins (15 minutes)
6. Run `composer require` for Cake5-compatible versions of Muffin/Slug, Muffin/Tags
7. Generate scaffolded views with `bin/cake bake` for LanguageDictionary entities
