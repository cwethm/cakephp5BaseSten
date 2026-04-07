# STEN Platform CakePHP 5 Migration Roadmap

## Status: Phase 1 Complete (April 2026)

This document tracks the migration of STEN's `DigitalAssetManager` and `LanguageDictionary`
plugins from CakePHP 3.x to CakePHP 5.x.

---

## Phase 1 — Completed (Bootstrap-safe migration)

All critical breaking changes that prevented the plugins from loading have been fixed:

### Both Plugins
- ✅ Plugin class files created (`LanguageDictionaryPlugin.php`, `DigitalAssetManagerPlugin.php`)
- ✅ Routes files updated to CakePHP 5 closure format
- ✅ All `Table::initialize()`, `validationDefault()`, `buildRules()` — return type hints added
- ✅ All event method signatures updated to use `EventInterface`
- ✅ `$this->request->data` → `$this->request->getData()`
- ✅ `TableRegistry::get()` → `$this->getTableLocator()->get()`
- ✅ `Cake\I18n\Time` → `Cake\I18n\DateTime`
- ✅ `Cake\Network\Response` → `Cake\Http\Response`
- ✅ `sortWhitelist` → `sortableFields` in paginate config
- ✅ Auth component `->user('id')` → request identity pattern
- ✅ `Cake\Mailer\Email` → `Cake\Mailer\Mailer`
- ✅ Template files moved from `src/Template/` → `templates/` and `.ctp` → `.php`
- ✅ Namespace mappings added to root `composer.json`
- ✅ Both plugins registered in `config/plugins.php`

### LanguageDictionary
- ✅ Removed/commented incompatible behaviors: `Josegonzalez/Version`, `Elastic/ActivityLogger`,
  `Muffin/Slug`, `Muffin/Tags`, `Muffin/Trash`, `Muffin/Footprint`, `Kareylo/Comments`, `Utils/Stateable`
- ✅ Removed `SecurityComponent` references
- ✅ Removed `App\Event\VersionListener` references
- ✅ Removed orphan backup files (`~ files`, `Copy files`)
- ✅ Fixed brace count error in `LanguageToolComponent`

### DigitalAssetManager
- ✅ **Security**: `exec()` calls secured with `escapeshellarg()` — prevented OS command injection
- ✅ **Security**: Entity `$_accessible` arrays changed from wildcard `'*' => true` to explicit field lists
- ✅ **Security**: CSRF bypass removed (`_csrfToken` session delete, `validatePost: false`)
- ✅ Burzum/FileStorage table classes replaced with CakePHP 5 Table stubs (library abandoned)
- ✅ `DamHelper` rewritten as clean CakePHP 5 Helper stub (removed Burzum dependency)
- ✅ `MediaVersionsTrait`/`DocumentVersionsTrait` rewritten as clean namespaced stubs
- ✅ `Cake\Filesystem\Folder/File` imports commented out (removed in CakePHP 5)
- ✅ Removed orphan files (`dddd/` backup directory, `~~` files)
- ✅ Cookie component → `$this->request->getCookie()`
- ✅ `Imagine` library imports noted as TODO (needs `imagine/imagine ^1.x`)

---

## Phase 2 — Short Term (Next Sprint)

### Both Plugins: Fix CakePHP 5 Cookie Writing
Cookie writing was removed from the DAM's `AssetsController`. Replace with:
```php
// CakePHP 5 cookie writing in controllers
$this->response = $this->response->withCookie(
    new \Cake\Http\Cookie\Cookie('viewtype', 'icon')
);
```

### LanguageDictionary: Re-enable Behaviors
Install CakePHP 5 compatible versions of these behaviors:
```bash
composer require muffin/slug:^4.0     # Slug behavior
composer require muffin/trash:^4.0    # Soft delete
composer require muffin/tags:^4.0     # Tagging
composer require muffin/footprint:^4.0 # User stamps
```
Then uncomment the `$this->addBehavior(...)` lines marked with `CakePHP5-TODO`.

### DigitalAssetManager: Missing Helpers
Components removed during migration that should be replaced:
- `AuthLink` helper → replace with manual auth-aware link generation
- `AkkaCKEditor.CKEditor` helper → integrate CKEditor directly or use alternative

---

## Phase 3 — Medium Term (1-2 Sprints)

### DigitalAssetManager: File Storage Replacement
The `Burzum/FileStorage` library is **abandoned**. All file storage tables (`AudioAssetsTable`,
`ImageAssetsTable`, `VideoAssetsTable`, `FileAssetsTable`, `DocumentAssetsTable`,
`RasterImgAssetsTable`, `VectorImgAssetsTable`, `MediaAssetsTable`) are currently stubs.

**Recommended approach:**
1. Install `league/flysystem:^3.0` for storage abstraction
2. Install `josegonzalez/cakephp-upload:^6.0` for upload handling
3. Install `intervention/image:^3.0` for image processing (replaces Imagine)
4. Implement `StorageService` using Flysystem adapters (Local, S3, etc.)
5. Reimplement `DamHelper::imageUrl()` using Flysystem URLs
6. Reimplement `MediaVersionsTrait` for thumbnail variant management

### DigitalAssetManager: exiftool Shell Redirect
Line 389 in `AssetsTable.php` uses a shell redirect `>` which cannot be safely used with
`escapeshellarg`. Replace with `proc_open()`:
```php
$process = proc_open(
    'exiftool -G -a ' . escapeshellarg($data['file']['tmp_name']),
    [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
    $pipes
);
$output = stream_get_contents($pipes[1]);
// parse $output instead of reading from file
```

### Both Plugins: Version History
Re-enable version tracking behavior using CakePHP 5 compatible alternatives:
- `josegonzalez/cakephp-version` — check for v5 compatibility
- Or replace with `Cake\ORM\Behavior\CounterCacheBehavior` + custom versioning

---

## Phase 4 — Longer Term

### LanguageDictionary: Activity Logging
Re-implement `Elastic/ActivityLogger` functionality using CakePHP 5 event system:
- Use `Cake\Event\EventDispatcherTrait` to dispatch activity events
- Store in `activity_logs` table with custom `ActivityLogBehavior`

### DigitalAssetManager: Authorization
Full authorization migration:
- Implement `CakeDC/Auth` or `cake/authorization` policies for asset ownership
- Replace `ShareRule.php` (currently extends `CakeDC\Auth\Rbac\Rules\AbstractRule`)

### Usermgmt Plugin
The `Usermgmt` plugin is referenced in:
- `LexicalEntriesController` (Search component, Users association)
- `LinguisticDescriptionsController` (Search component)
- `FormsController` (Search component)

This plugin needs its own CakePHP 5 migration or replacement with the standard
`cakephp/authentication` + `cakephp/authorization` stack.

### StenUiComponents Plugin
Referenced in `LexicalEntriesController` and `WordListsController`.
Needs CakePHP 5 migration.

---

## Security Notes (Completed in Phase 1)

1. **OS Command Injection** — Fixed: `exec()` calls in `AssetsTable` now use `escapeshellarg()`
2. **Mass Assignment** — Fixed: Wildcard `'*' => true` removed from entity `$_accessible`; explicit field lists added
3. **CSRF Bypass** — Fixed: `validatePost: false` and `_csrfToken` session delete removed
4. **Security Component** — Removed: Deprecated in CakePHP 4, removed in CakePHP 5

---

## Testing

After Phase 2 is complete, run:
```bash
cd /path/to/app
php bin/cake server  # Test plugin loading
composer test        # Run PHPUnit tests
```

