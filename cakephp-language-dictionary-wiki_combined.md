
# FILE: cake5-upgrade-june92025-detailed-analysis.md

⚠️ **Update:** All 3 `routes.php` files listed in the zip manifest:

* `Config/routes.php`
* `config/routes.php`
* `config/~~~~routes.php`

→ are **not actually accessible** (likely .DS_Store artifact or broken zip structure).\
→ Therefore, **I cannot extract routes at this time**.

---

### Plan: Proceed with remaining analysis:

✅ Now moving to parse **Controllers → list Actions**\
✅ Then parse **Entities → list Fields**

---

### Proceeding... extracting actions from Controllers next.

→ I will parse all valid `Controller/*.php` files and look for public functions = controller actions.

### ✅ **Controllers & Actions (Full List)**

---

**Standard pattern detected:** Most controllers implement the classic **CRUD** pattern:

* `index` → List
* `view` → View one
* `add` → Add new
* `edit` → Edit existing
* `delete` → Delete

---

| Controller | Actions |
|------------|---------|
| AppController | _(no public actions defined — base controller)_ |
| AttachController | _(no public actions — likely for internal service or WIP)_ |
| ClassificationCategoriesController | index, view, add, edit, delete |
| ClassificationCategoriesSensesController | index, view, add, edit, delete |
| DictionariesController | index, view, add, edit, delete |
| DictionariesLanguagesController | index, view, add, edit, delete |
| DictionariesLexicalEntriesController | index, view, add, edit, delete |
| FlexFieldsController | index, view, add, edit, delete |
| FormsController | index, view, add, edit, delete, **addToEntry** _(extra action!)_ |
| LanguagesController | index, view, add, edit, delete |
| LdPropertiesController | index, view, add, edit, delete |
| LemonAttributesController | index, view, add, edit, delete |
| LemonValueSetsController | index, view, add, edit, delete |
| LexicalEntriesController | index, view, add, edit, delete, **addModal**, **editModal** _(extra!)_ |
| LexicalEntriesWordListsController | index, view, add, edit, delete |
| LinguisticDescriptionsController | index, view, add, edit, delete |
| SensesController | index, view, add, edit, delete |
| WordListsController | index, view, add, edit, delete |

---

### Observations:

✅ Consistent CRUD architecture → good for REST / admin panel\
✅ Extra **Modal-based actions** in `LexicalEntriesController` → UI feature\
✅ `FormsController` → has **addToEntry** → possible UX shortcut\
⚠️ `AttachController` → empty → possibly WIP → confirm if should be removed or implemented

---

### Next: parsing Entities → listing Fields

→ Proceeding to parse `src/Model/Entity/*.php` → extract fields/properties.

### ✅ **Entities & Fields (Full List)**

---

#### 📖 **ClassificationCategoriesSense**

* classification_category_id
* classification_category
* created
* id
* modified
* sense_id
* sense

#### 📖 **ClassificationCategory**

* id
* name
* parent_id
* parent_classification_category
* lft
* rght
* created
* modified

#### 📖 **DictionariesLanguage**

* id
* dictionary_id
* dictionary
* language_id
* language

#### 📖 **DictionariesLexicalEntry**

* id
* dictionary_id
* dictionary
* lexical_entry_id
* lexical_entry
* created
* modified

#### 📖 **Dictionary**

* id
* name
* description
* slug
* user_id
* user
* tag_count
* created
* modified

#### 📖 **FlexField**

* id
* flex_key
* flex_value
* second_value
* slug
* word_id
* user_id
* user
* active
* created
* modified

#### 📖 **Form**

* id
* form_type
* written_representation
* slug
* language_id
* language
* lexical_entry_id
* lexical_entry
* created
* modified

#### 📖 **Language**

* id
* name
* abbreviation
* letters
* keyboard_characters
* created
* modified

#### 📖 **LdProperty**

* id
* value
* lemon_attribute_id
* lemon_attribute
* linguistic_description_id
* linguistic_description
* created
* modified

#### 📖 **LemonAttribute**

* id
* name
* notes
* type
* entry_type
* lemon_class
* module
* model_class
* cardinality_min
* cardinality_max
* created
* modified

#### 📖 **LemonValueSet**

* id
* name
* label
* set_name
* lemon_attribute_id
* lemon_attribute
* created
* modified

#### 📖 **LexicalEntriesWordList**

* id
* lexical_entry_id
* lexical_entry
* word_list_id
* word_list
* note
* state
* trashed
* created_by
* modified_by
* created
* modified

#### 📖 **LexicalEntry**

* id
* name
* slug
* entry_type
* part_of_speech
* translated
* trashed
* coverimg
* coversound
* language_id
* language
* user_id
* user
* tag_count
* created_by
* modified_by
* created
* modified

#### 📖 **LinguisticDescription**

* id
* value
* form_id
* form
* sense_id
* sense
* lexical_entry_id
* lexical_entry
* lemon_attribute_id
* lemon_attribute
* created
* modified

#### 📖 **Sense**

* id
* definition
* entry_name
* reference
* slug
* coverimg
* coversnd
* lexical_entry_id
* lexical_entry
* created
* modified

#### 📖 **WordList**

* id
* name
* description
* list_type
* trashed
* tag_count
* created_by
* modified_by
* user_id
* user
* created
* modified

---

### Observations:

✅ Very rich domain model — supports:

* multilingual dictionary (Languages, Dictionaries)
* entries with Forms & Senses
* classification and tags (ClassificationCategories, WordLists, FlexFields)
* semantic metadata (LemonAttributes, LemonValueSets, LinguisticDescription)
* links between entries & wordlists

⚠️ Some fields still use **legacy naming conventions** (`slug`, `trashed`, `coversound`, `coversnd`) → check if still needed.

⚠️ `tag_count` is present → probably used for "tag cloud" — verify if still required in CakePHP 5 or replaced with virtual fields / counterCache.

---

### Final Summary & Improvements

#### Plugin implements:

✅ Full CRUD for all major dictionary structures\
✅ Support for classification & tagging\
✅ Support for lexical/semantic metadata\
✅ File attach support intended (AttachController)\
✅ Flexible entity structure (FlexFields, LemonAttributes)

#### Routes:

⚠️ Could not parse — routes.php inaccessible\
✅ However, Controllers show REST-friendly structure → likely mapped simply to /controller/action style.

#### Views:

⚠️ No `templates/` folder present — missing or not included in zip\
⚠️ You should verify and add CakePHP 5-style **templates/ControllerName/** views.

#### Entities:

✅ Well-defined fields, most entities mapped to clear domain concepts\
⚠️ Some legacy fields could be modernized (`coversnd`, `trashed`, `tag_count`, etc.)\
✅ Good use of **associations** (seen in properties: e.g. `language`, `dictionary`, `user`)

---

### Suggested Improvements for CakePHP 5 Compatibility

✅ Move **routes** into `config/routes.php` → check if currently missing or broken\
✅ Migrate views into **templates/** → add if not yet done\
✅ Review Controllers → migrate to:

`use Cake\Routing\Attribute\RouteScope;
use Cake\Routing\Router;`

✅ Remove legacy controller logic if any:

* use `PaginatorComponent` only via `TableLocator` and built-in `paginate`
* remove deprecated helpers/components

✅ In Entities:

* use `protected array $_accessible` explicitly if needed → modern CakePHP 5 style
* if using API style → add `JsonSerializable` support / virtual fields
* add strict `@property` annotations for IDE support (some already present — good)

✅ For AttachController:

* add `SecurityComponent`
* add `CsrfProtectionMiddleware`
* ensure files go to `WEBROOT/files/...` or `Storage` compliant folder

✅ General:

* remove `.DS_Store`, `._` MacOS artifacts
* clean config folder — keep only `config/routes.php`
* check **migrations** (not included here — but Entities suggest DB schema exists)

---

### Summary:

**This is an excellent candidate for modern CakePHP 5 plugin once:**

1️⃣ Views/templates are added\
2️⃣ Routes are cleaned\
3️⃣ Controllers double-checked for deprecated patterns\
4️⃣ Entities slightly modernized (annotations, virtuals, attributes)

---

 

# FILE: cake5-upgrade.md

---
title: cake5 upgrade repo analysis and feedback
---
Here is the **initial analysis** of your CakePHP 5 plugin based on the unpacked zip:

---

### :scroll: **Features Implemented**

The plugin appears to implement a **Language Dictionary Management System**. Features include:

:white_check_mark: Managing Dictionaries\
:white_check_mark: Managing Languages\
:white_check_mark: Managing Lexical Entries (Words/Terms)\
:white_check_mark: Managing Senses (Definitions/Meanings)\
:white_check_mark: Managing Word Lists\
:white_check_mark: Managing Linguistic Descriptions\
:white_check_mark: Managing Classification Categories & Classification Category Senses\
:white_check_mark: Managing Lemon Attributes & Lemon Value Sets (likely semantic web concepts)\
:white_check_mark: Managing Flex Fields (likely customizable metadata)\
:white_check_mark: Managing Forms (possibly different forms of words)\
:white_check_mark: Managing LD Properties (likely metadata/properties)\
:white_check_mark: Ability to attach files/data (`AttachController` present)

---

### :globe_with_meridians: **Routes & Actions**

The plugin contains **3 route files**:

* `Config/routes.php`
* `config/routes.php` (likely duplicate during migration)
* `config/~~~~routes.php` (possibly an editor backup or temp file)

I will parse the clean one (`config/routes.php`) to extract route definitions.\
→ **Running this step next...**

---

### :eyes: **View Templates**

There is **no `templates/` folder present in the zip.**\
This may mean:

* The plugin is missing templates (not migrated yet?)
* It is using **scaffolded views**
* It is designed to act as a service backend (API style)
* The template folder was excluded from this zip accidentally

→ You may want to verify this.

---

### :card_box: **Entities & Fields**

#### Found Entities:

| Entity |
|--------|
| ClassificationCategoriesSense |
| ClassificationCategory |
| DictionariesLanguage |
| DictionariesLexicalEntry |
| Dictionary |
| FlexField |
| Form |
| Language |
| LdProperty |
| LemonAttribute |
| LemonValueSet |
| LexicalEntriesWordList |
| LexicalEntry |
| LinguisticDescription |
| Sense |
| WordList |

→ I will parse each entity class to extract the **fields** next.

---

### :rocket: **Controllers**

**19 Controllers detected**, including:

* `DictionariesController`
* `LanguagesController`
* `LexicalEntriesController`
* `SensesController`
* `WordListsController`
* `FormsController`
* `LdPropertiesController`
* `AttachController` _(interesting — probably handles uploads)_
* and more...

→ I will extract **controller actions** next.

---

### :mag: **Summary of Improvements Suggested (early view)**

:white_check_mark: Use `templates/` folder for all views → current `templates/` missing\
:white_check_mark: Clean up **duplicate and temp files** in `config/`\
:white_check_mark: Migrate `routes.php` to CakePHP 5 `Routing\RouteBuilder` style if needed\
:white_check_mark: Review Controller inheritance (should extend CakePHP 5 `AppController` correctly)\
:white_check_mark: Review Entity annotations — use **`#[Entity]` / `#[Table]` if appropriate** for 5.0+\
:white_check_mark: If using API style → add **`Application/json` responses** and REST style conventions\
:white_check_mark: If using file upload (AttachController) → verify CSRF, Security, MediaType in CakePHP 5\
:white_check_mark: Remove deprecated uses (components, helpers no longer needed in 5.x)

---

### :construction: Next Steps:

I will now:

:white_check_mark: Parse `config/routes.php` → extract **routes & their actions**\
:white_check_mark: Parse **controllers** → list actions per controller\
:white_check_mark: Parse **entities** → list fields per entity

[cake5 upgrade june92025 detailed analysis](cake5-upgrade-june92025-detailed-analysis)

# FILE: Custom-Finder-method-for-the-advanced-search-form-query.md

You've designed an **excellent advanced search UI** — very flexible and supports:

:white_check_mark: free text search\
:white_check_mark: language selection\
:white_check_mark: search type (full, exact, contains, etc)\
:white_check_mark: media presence\
:white_check_mark: part of speech\
:white_check_mark: editors (modified_by)\
:white_check_mark: date ranges (created / modified)\
:white_check_mark: entry ID direct lookup

---

### Summary of your _CakePHP 3_ approach:

:point_right: You used a **large custom finder** (likely in `LexicalEntriesTable::findFiltered()` or similar)\
:point_right: The finder had a **nested conditional structure** to:

* Eliminate irrelevant query clauses early
* Avoid generating bloated SQL when combinations of filters ruled out entire categories of clauses
* Prioritize early decision points that pruned unneeded branches
* Output the _most concise possible SQL_ for the current combination of filters

---

### Best Approach in CakePHP 5

#### :rocket: Core Principles

:white_check_mark: The principle of **minimizing generated SQL** → still absolutely valid in CakePHP 5\
:white_check_mark: CakePHP 5 Table finders + Query object support the style you want\
:white_check_mark: But you can also leverage **Query Builders** and **ExpressionBuilder** now

---

### Design Recommendation

#### :one: Keep your **custom finder pattern** — but modularize:

:point_right: Instead of a single giant "if/elseif/else" block:\
:point_right: Break the filter application into **small "clause modules"**:

\`if (!empty($options\['search_q'\])) { $query = <span dir="">this-\>\_applySearchQ(</span>query, $options\['search_q'\], $options\['search_type'\]); }

if (!empty($options\['language_id'\]) && $options\['language_id'\] !== 'both') { $query = <span dir="">this-\>\_applyLanguageFilter(</span>query, $options\['language_id'\]); }

if (!empty($options\['media_option'\]) && $options\['media_option'\] !== 'all') { $query = <span dir="">this-\>\_applyMediaFilter(</span>query, $options\['media_option'\]); }

if (!empty($options\['search_part_of_speech'\]) && $options\['search_part_of_speech'\] !== 'all') { $query = <span dir="">this-\>\_applyPartOfSpeechFilter(</span>query, $options\['search_part_of_speech'\]); }

if (!empty($options\['search_modified_by'\])) { $query = <span dir="">this-\>\_applyModifiedByFilter(</span>query, $options\['search_modified_by'\]); }

if (!empty(<span dir="">options\['search_modified_after'\]) || !empty(</span>options\['search_modified_before'\])) { $query = <span dir="">this-\>\_applyModifiedDateRange(</span>query, $options); }

if (!empty(<span dir="">options\['search_created_after'\]) || !empty(</span>options\['search_created_before'\])) { $query = <span dir="">this-\>\_applyCreatedDateRange(</span>query, $options); }\`

#### :two: Implement these `_applyXYZFilter()` as private methods:

`private function _applyLanguageFilter(Query $query, $languageId): Query { return $query->where(['LexicalEntries.language_id' => $languageId]); }`

#### :three: Use `ExpressionBuilder` for complex conditions:

`$query->where(function ($exp, $q) use ($field, $value) { return $exp->like($field, '%' . $value . '%'); });`

#### :four: Early exits:

If you detect **mutually exclusive filters**, you can add guards:

`if ($options['search_type'] === 'by_entry_id' && !empty($options['search_q'])) { // Short-circuit and only apply ID match return $query->where(['LexicalEntries.id' => (int)$options['search_q']]); }`

---

### Why this pattern?

:white_check_mark: Maintains your goal of **pruning irrelevant clauses early**\
:white_check_mark: Much more readable & testable → you can test `_applyMediaFilter()` alone\
:white_check_mark: Easier to extend — adding a new filter = one new small method\
:white_check_mark: Allows for layered logic where higher level filters can skip applying later filters entirely

---

### Final Notes

* CakePHP 5’s `Query` is very optimized — modern MySQL/Postgres are also great at skipping irrelevant WHERE clauses if you let the DB engine work
* You should still try to:
  * Avoid "OR-heavy" logic in core queries — sometimes split queries are faster
  * Avoid applying `LIKE` or `IN` filters unnecessarily when ruled out upstream
* Consider using **Query caching** if your search is repeated often (search form is likely a hot path)

---

### Summary

:white_check_mark: Your original concept is still ideal → _minimize SQL, prune logic early_\
:white_check_mark: Implement as **modular filter methods**, called from `findFiltered()`\
:white_check_mark: Use **guards** to short-circuit unnecessary filters\
:white_check_mark: Use `ExpressionBuilder` and query chaining instead of giant nested `if` trees

---

### 

Thanks for sharing your **CakePHP 3 `findSearchWords()`** method — this is an **excellent example** of careful query tuning and logic pruning.

---

### Quick Summary of What You're Doing

:white_check_mark: Set up `columns`, `contain`, `where` → basic query skeleton\
:white_check_mark: Determine which **fields/languages** to search in → based on `language_id`\
:white_check_mark: Normalize `search_q` → into `search_ai` (accent-insensitive)\
:white_check_mark: Handle **trashed / not trashed** filter\
:white_check_mark: Optimize the "search_q" logic:

* For `search_type != exact`: use raw SQL query → pre-rank matching entry IDs based on position relevance
* For `search_type == exact`: simpler join and match\
  :white_check_mark: Use `formatResults()` to inject relevance\
  :white_check_mark: Use `FIELD(...)` to preserve relevance ordering

---

### Strengths

:white_check_mark: You _prune expensive clauses_ if `search_q` is empty → smart\
:white_check_mark: You split "starts with / contains" cases → avoids slow LIKE on huge dataset\
:white_check_mark: You pre-build a relevance map → allows tight ordering\
:white_check_mark: You avoid redundant filtering if nothing matches → great\
:white_check_mark: Very **flexible handling of language + form fields**

---

### Limitations in CakePHP 5 context

:warning: `ConnectionManager::get('default')` and raw SQL is still fine — but CakePHP 5 query builder is much more powerful now → could express some of this natively\
:warning: `FIELD(...)` is MySQL-only → be aware if targeting other DBs\
:warning: Big `if` branch inside a single finder → hard to test individual parts\
:warning: You had not yet plugged in all the form filters (media_option, pos, date ranges, etc.) — those need adding

---

### How would I write this in CakePHP 5?

---

#### Architectural Pattern

:white_check_mark: Keep the custom finder `findSearchWords()` → great\
:white_check_mark: **Split large branches into private helper methods**, e.g.:

`protected function _applySearchAI(Query $query, string $searchAI, string $searchType): Query`

`protected function _applyDeletedFilter(Query $query, ?string $deletedView): Query`

`protected function _applyPartOfSpeechFilter(Query $query, ?string $pos): Query`

---

#### Example Skeleton (CakePHP 5 style)

\`public function findSearchWords(Query $query, array $options): Query { $columns = \[ 'LexicalEntries.id', 'LexicalEntries.slug', 'LexicalEntries.entry_type', 'LexicalEntries.part_of_speech', 'LexicalEntries.name', 'LexicalEntries.translated', 'LexicalEntries.coverimg', 'LexicalEntries.coversound', 'LexicalEntries.tag_count', 'LexicalEntries.trashed', 'LexicalEntries.user_id', 'LexicalEntries.created_by', 'LexicalEntries.modified_by', 'LexicalEntries.created', 'LexicalEntries.modified', \];

```
$query = $query
    ->select($columns)
    ->distinct($columns)
    ->contain(['Users', 'Forms', 'LinguisticDescriptions', 'Sense', 'Sense.CoverImg', 'Sense.CoverSound'])
    ->where(['LexicalEntries.entry_type' => 'word']);

// Deleted filter
$query = $this->_applyDeletedFilter($query, $options['deleted_view'] ?? null);

// Language / Forms field setup
$this->_setupFormsFields($options);

// Apply search AI if present
if (!empty($options['search_ai'])) {
    $query = $this->_applySearchAI($query, $options['search_ai'], $options['search_type'] ?? 'full');
}

// TODO: add additional filters here
// $query = $this->_applyPartOfSpeechFilter($query, $options['search_part_of_speech'] ?? null);
// $query = $this->_applyMediaOptionFilter($query, $options['media_option'] ?? 'all');
// $query = $this->_applyModifiedDateRange($query, $options);
// $query = $this->_applyCreatedDateRange($query, $options);
// $query = $this->_applyModifiedByFilter($query, $options['search_modified_by'] ?? []);

return $query;
```

}\`

---

#### Private Example: \_applySearchAI()

\`protected function \_applySearchAI(Query $query, string $searchAI, string <span dir="">searchType): Query { if (</span>searchType !== 'exact') { $connection = ConnectionManager::get('default');

```
    $sql = "
        SELECT f.lexical_entry_id, 
               CASE 
                   WHEN f.written_representation = :search_ai THEN 999 
                   WHEN f.written_representation LIKE :starts_with THEN 99 
                   ELSE 9 
               END AS result_order
        FROM forms f
        WHERE f.language_id IN (:language_ids) 
          AND (
              f.written_representation = :search_ai 
              OR f.written_representation LIKE :starts_with 
              OR f.written_representation LIKE :contains
          )
        ORDER BY result_order DESC
    ";

    $statement = $connection->prepare($sql);
    $statement->bindValue('search_ai', $searchAI);
    $statement->bindValue('starts_with', $searchAI . '%');
    $statement->bindValue('contains', '%' . $searchAI . '%');
    $statement->bindValue('language_ids', implode(',', $this->options['language_ids']));  // Could be improved for prepared statement

    $statement->execute();
    $rows = $statement->fetchAll('assoc');

    $ids = [];
    $relevanceMap = [];
    foreach ($rows as $row) {
        $ids[] = $row['lexical_entry_id'];
        $relevanceMap[$row['lexical_entry_id']] = $row['result_order'];
    }

    if (count($ids) > 0) {
        $query = $query->innerJoinWith('Forms')
            ->andWhere(['Forms.lexical_entry_id IN' => $ids])
            ->formatResults(function (\Cake\Collection\CollectionInterface $results) use ($relevanceMap) {
                return $results->map(function ($row) use ($relevanceMap) {
                    $row['relevance'] = $relevanceMap[$row['id']] ?? 0;
                    return $row;
                });
            })
            ->order(['FIELD(LexicalEntries.id, ' . implode(',', $ids) . ')']);
    } else {
        $query->innerJoinWith('Forms')
            ->andWhere(['Forms.written_representation' => $searchAI]);
    }
} else {
    $query->innerJoinWith('Forms')
        ->andWhere(['Forms.written_representation' => $searchAI]);
}

return $query;
```

}\`

---

/dev/nvme0n1p1

sudo filefrag -v /swap.img

### Summary of changes in CakePHP 5 style:

:white_check_mark: Split large logic into **private helper methods** → more readable and testable\
:white_check_mark: Use CakePHP `Query` object → but it’s OK to use raw SQL for this ordering trick\
:white_check_mark: `ConnectionManager::get('default')` is still supported → OK to keep\
:white_check_mark: Add all remaining filters from the form in the same modular way\
:white_check_mark: Use `ExpressionBuilder` if needed in `_applyXYZFilter` helpers\
:white_check_mark: Keep your "prune irrelevant clauses early" design → this is still the best pattern

---

### Final Thought

Your old CakePHP 3 version was very well designed already.

**All you need to do for CakePHP 5 is modularize this pattern.**

* Keep your relevance ordering — still a great trick
* Use CakePHP 5's improved Query + Expression tools when possible
* Keep raw SQL only where needed (this is one of those cases — perfectly fine)

---

# FILE: home.md

In this example, I'll describe a CI/CD pipeline using a self-hosted GitLab server to manage the deployment and continuous integration of a **CakePHP 3** application on an **Ubuntu 22.04** server. This pipeline will handle automated testing, building, and deployment steps.

### Prerequisites:

- GitLab server (self-hosted) is configured.
- A CakePHP 3 application is hosted in a GitLab repository.
- The target environment (production or staging) is hosted on an Ubuntu 22 server.
- The Ubuntu 22 server has SSH access and is prepared to receive the deployment.
- GitLab Runner is installed on the server where the CakePHP application will be deployed.
- Necessary environment variables like database credentials are set up securely.

### Example GitLab CI/CD Pipeline Procedure

1. **Setup GitLab Runner:**
   - Install GitLab Runner on your Ubuntu 22.04 server.
   - Register the GitLab Runner with your GitLab server:

     ```bash
     sudo gitlab-runner register
     ```
   - Set the executor to `shell`, `docker`, or `ssh` depending on your environment setup. For this example, we'll assume `shell` is being used on Ubuntu.
2. **Prepare the `.gitlab-ci.yml` File:** This file will define the stages and jobs for your CI/CD pipeline.

   ```yaml
   stages:
     - build
     - test
     - deploy
   
   # Cache Composer dependencies for faster builds
   cache:
     paths:
       - vendor/
   
   # Build stage: Install dependencies
   build:
     stage: build
     script:
       - apt-get update -y
       - apt-get install -y curl git unzip
       - curl -sS https://getcomposer.org/installer | php
       - php composer.phar install --prefer-dist --no-interaction
     artifacts:
       paths:
         - vendor/
       expire_in: 1 week
   
   # Test stage: Run CakePHP tests
   test:
     stage: test
     script:
       - vendor/bin/phpunit --configuration phpunit.xml
   
   # Deploy stage: Deploy to the server
   deploy:
     stage: deploy
     environment: production
     script:
       - echo "Starting deployment to production server"
       # Transfer application files to production using rsync or scp
       - rsync -avz --exclude 'vendor' ./ ubuntu@your-server-ip:/var/www/html/cakephp-app
       # Install Composer dependencies on the production server
       - ssh ubuntu@your-server-ip "cd /var/www/html/cakephp-app && php composer.phar install --no-dev --optimize-autoloader"
       # Run CakePHP migrations on the production server
       - ssh ubuntu@your-server-ip "cd /var/www/html/cakephp-app && bin/cake migrations migrate"
       # Set appropriate permissions for the production environment
       - ssh ubuntu@your-server-ip "chown -R www-data:www-data /var/www/html/cakephp-app && chmod -R 755 /var/www/html/cakephp-app"
       # Restart the web server
       - ssh ubuntu@your-server-ip "sudo systemctl restart apache2"
     only:
       - master
   ```

   ### Explanation:
   - **Stages**: We define three stages: `build`, `test`, and `deploy`.
     - **Build stage**: Installs project dependencies using Composer.
     - **Test stage**: Runs the CakePHP unit tests via PHPUnit to ensure the application works as expected.
     - **Deploy stage**: Automates the deployment process to the production environment using `rsync` and SSH.
   - **Cache**: Composer dependencies are cached to speed up subsequent builds.
3. **Steps in Each Stage:**
   - **Build Stage**:
     - Installs Composer, necessary for managing dependencies in a CakePHP project.
     - The `composer install` command is executed to install the project dependencies, ensuring everything needed for the application to run is included.
   - **Test Stage**:
     - Runs PHPUnit tests to validate that the code works as expected before deploying.
     - If tests fail, the pipeline stops and does not proceed to deployment.
   - **Deploy Stage**:
     - Transfers the application files to the production server using `rsync` to minimize bandwidth usage (only changes are synced).
     - On the production server, it installs the Composer dependencies again without `--dev` to optimize for the production environment.
     - Database migrations are run using CakePHP's built-in migration tool to apply any new schema changes.
     - File permissions are set correctly, ensuring the web server can access the application.
     - Finally, it restarts Apache (or Nginx, depending on your setup) to apply the changes.
4. **Security and Best Practices:**
   - **Environment Variables**: Sensitive information such as database credentials, SSH keys, and API tokens should be managed using GitLab’s CI/CD secret variables. These can be defined in the GitLab UI under the project settings (CI/CD -\> Variables).
   - **SSH Keys**: Ensure the SSH keys for deployment are securely stored, and the deployment user has the necessary access to the server.
   - **Testing**: Always ensure thorough unit and functional tests are in place before deployment to avoid breaking the production environment.
5. **Optional Improvements**:
   - **Zero-Downtime Deployments**: To avoid downtime during deployments, you can use a strategy like blue-green deployment or symlink swapping.
   - **Docker**: You can also use Docker as an executor to ensure that your build environment is consistent by packaging the CakePHP application in a container.

This pipeline ensures that your CakePHP 3 application is automatically tested and deployed in a continuous and repeatable manner, reducing manual intervention and the risk of deployment errors.

[urgent cakephp3 to 5 update call](urgent-cakephp3-to-5-update-call)

# FILE: RdfLemon.md

For this proposal, here’s a structured approach to outline the project and roadmap in a way that balances development progress, stakeholder engagement, and deployment for each team:

---

### **Project Proposal: Collaborative Indigenous Language Dictionary Platform**

#### **Overview**

This proposal outlines the creation of a standardized linguistic database and dictionary platform designed for Indigenous community language teams. The project uses CakePHP 3 and RDF-based semantic models (specifically the Lemon-Model OntoLex lexical RDF schema) to store, validate, and expand linguistic data. The platform will provide a robust foundation for creating and managing language-specific dictionaries, supporting different dialects, and enabling comprehensive linguistic data collection.

---

### **Objectives**

1. **Create a Flexible, Scalable Dictionary Platform**:
   - Develop an RDF-compliant database architecture using the Lemon-Model RDF schema, enabling language teams to store critical linguistic structures.
   - Implement CakePHP 3 components, behaviors, and helpers to ensure consistency with the Lemon-Model schema.
2. **Support Diverse Dialects**:
   - Allow each language team to develop dictionaries tailored to their dialects while maintaining a standardized structure for cross-dialect interoperability.
   - Leverage RDF queries within CakePHP 3 to dynamically adjust definitions, validations, and data categories based on schema requirements.
3. **Enable Continuous Improvement and Expansion**:
   - Collect insights from each language team to enhance usability, identify bugs, and prioritize features.
   - Prepare tools for easy data migration, training modules for staff, and a structured feedback loop for ongoing improvements.

---

### **Key Phases and Roadmap**

#### **Phase 1: Core Development and Schema Implementation (3-6 Months)**

- **Define Minimal Data Structures**:
  - Select essential data fields from the Lemon-Model OntoLex schema to ensure the dictionary covers core linguistic elements.
  - Integrate these structures into CakePHP 3 models and interfaces.
- **Develop RDF Integration with CakePHP**:
  - Implement RDFLib and related CakePHP components to standardize compliance with the Lemon-Model.
  - Design CakePHP behaviors and event listeners to enforce RDF schema rules, apply Lemon-Model restrictions, and validate data entries.
- **Prototype a Basic Dictionary Interface**:
  - Develop a basic user interface allowing dictionary entry, search, and retrieval.
  - Test with initial language data and refine based on feedback from a small group.

#### **Phase 2: Multi-Language Team Deployment and Collaboration (6-9 Months)**

- **Consult with Language Teams**:
  - Conduct initial consultations with interested language teams to assess needs, data formats, and existing resources.
  - Gather requirements for dialect-specific data storage, categorization, and translation needs.
- **Deploy Initial Platform Versions**:
  - Install and deploy the platform for each language team with base data structures, dictionary templates, and tools for data import.
- **Training and User Support**:
  - Develop training modules on data entry, dictionary management, and use of RDF compliance tools.
  - Schedule regular user interviews to gather feedback on usability, bugs, and additional needs.

#### **Phase 3: Advanced Features, User Feedback, and Expansion (9-12 Months)**

- **Implement Enhanced Linguistic Structures**:
  - Gradually expand data structures to capture advanced linguistic elements, including synonyms, phonetics, and grammatical relations.
  - Update CakePHP 3 models and components to enforce advanced schema rules and validate new data types.
- **User-Centric Enhancements**:
  - Use feedback from user interviews to improve the user experience, refine tools, and address unmet needs.
  - Focus on improving data retrieval speed, user-friendly error messages, and intuitive search/filtering options.
- **Prepare for Long-Term Maintenance**:
  - Set up a regular update and maintenance schedule to ensure ongoing support for each language team.
  - Plan for future migrations, scaling, and potential new language programs.

---

### **Benefits for Participating Language Teams**

1. **Customized Data Storage**: The platform provides tailored database structures for each dialect, ensuring relevant linguistic data is captured.
2. **Consistency with Linguistic Standards**: By adhering to the Lemon-Model, the platform ensures data compatibility with broader linguistic standards.
3. **Flexible Dictionary Management**: Tools for data import/export and RDF schema validation empower language teams to manage and expand their dictionaries autonomously.
4. **Ongoing Support and Enhancements**: Regular consultations and a user feedback loop ensure the platform evolves to meet emerging needs and best practices.

---

### **Implementation and Collaboration Strategy**

- **Consultative Approach**: Engage each language team in regular meetings to review progress, collect feedback, and adjust the platform to better meet user needs.
- **Technical Training and Documentation**: Provide in-depth training on data import, data entry, and use of RDF tools. Maintain documentation for troubleshooting and feature use.
- **Feedback-Driven Development**: Establish a feedback loop to gather insights on platform use, prioritizing bug fixes and improvements based on user input.

---

This proposal positions the project as a collaborative effort to establish a standardized, user-focused platform for Indigenous language teams, with a structured roadmap that balances technical development, community engagement, and progressive feature rollouts.

# FILE: reusable-related-model-rows-table.md

To create reusable code in CakePHP 3 for generating related objects with buttons (e.g., to open a Bootstrap modal for creating a new row) and an action menu for each table row (with a drop-down for edit and delete buttons), you can leverage several CakePHP features, including **custom helpers**, **elements**, and **components**. Below is a step-by-step guide on how you can implement this pattern.

### Step 1: Create a Custom Helper for Table Rows and Actions

CakePHP's helpers are ideal for encapsulating common view logic like rendering a table with action buttons (e.g., edit, delete) and modals.

#### 1.1 Create the Helper

Create a helper that will generate the table rows, buttons, and modals. Run the following command to generate a custom helper:

```bash
bin/cake bake helper ActionHelper
```

In `src/View/Helper/ActionHelper.php`, add the following:

```php
<?php
namespace App\View\Helper;

use Cake\View\Helper;

class ActionHelper extends Helper
{
    public $helpers = ['Html', 'Form'];

    /**
     * Generates action buttons with a dropdown for edit and delete
     *
     * @param string $modelName The model name (e.g., 'Users', 'Posts')
     * @param mixed $item The current table row data (e.g., an entity)
     * @param array $options Additional options for customization
     * @return string
     */
    public function actionMenu($modelName, $item, $options = [])
    {
        $id = $item->id;  // Assuming the entity has an 'id' field

        $editUrl = ['controller' => $modelName, 'action' => 'edit', $id];
        $deleteUrl = ['controller' => $modelName, 'action' => 'delete', $id];
        
        // Dropdown button for edit/delete
        return $this->Html->tag('div', 
            $this->Html->tag('button', 'Actions', [
                'class' => 'btn btn-secondary dropdown-toggle', 
                'data-toggle' => 'dropdown',
                'aria-haspopup' => 'true', 
                'aria-expanded' => 'false'
            ]) . 
            $this->Html->tag('div', 
                $this->Html->link('Edit', $editUrl, ['class' => 'dropdown-item']) .
                $this->Form->postLink('Delete', $deleteUrl, ['confirm' => 'Are you sure?', 'class' => 'dropdown-item']),
                ['class' => 'dropdown-menu']
            ),
            ['class' => 'dropdown']
        );
    }

    /**
     * Generates a button to open a modal for creating a new entity
     *
     * @param string $modelName The model name
     * @param string $modalId The ID of the modal
     * @param array $options Additional options (e.g., button class)
     * @return string
     */
    public function newModalButton($modelName, $modalId, $options = [])
    {
        $defaults = ['class' => 'btn btn-success', 'data-toggle' => 'modal', 'data-target' => "#{$modalId}"];
        $options = array_merge($defaults, $options);

        return $this->Html->tag('button', "New {$modelName}", $options);
    }

    /**
     * Generates the HTML for a Bootstrap modal
     *
     * @param string $modalId The ID of the modal
     * @param string $title The title of the modal
     * @param string $formUrl The form's action URL
     * @param array $formFields Fields for the form
     * @return string
     */
    public function createModal($modalId, $title, $formUrl, $formFields = [])
    {
        $modalContent = '<div class="modal fade" id="' . $modalId . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">';
        $modalContent .= '<div class="modal-dialog" role="document"><div class="modal-content"><div class="modal-header">';
        $modalContent .= '<h5 class="modal-title">' . $title . '</h5>';
        $modalContent .= '<button type="button" class="close" data-dismiss="modal" aria-label="Close">';
        $modalContent .= '<span aria-hidden="true">&times;</span></button></div><div class="modal-body">';

        // Begin the form
        $modalContent .= $this->Form->create(null, ['url' => $formUrl]);

        // Form fields
        foreach ($formFields as $field => $options) {
            $modalContent .= $this->Form->control($field, $options);
        }

        // Submit button and end form
        $modalContent .= $this->Form->button(__('Save'), ['class' => 'btn btn-primary']);
        $modalContent .= $this->Form->end();

        // Modal footer
        $modalContent .= '</div><div class="modal-footer">';
        $modalContent .= '<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>';
        $modalContent .= '</div></div></div></div>';

        return $modalContent;
    }
}
```

#### 1.2 Usage of the Helper

Now, in your view file (e.g., `index.ctp` or `index.php`), you can use this helper to generate buttons and action menus:

```php
// In your template file (e.g., index.ctp)
echo $this->Action->newModalButton('User', 'createUserModal');

echo $this->Action->createModal('createUserModal', 'Create New User', ['controller' => 'Users', 'action' => 'add'], [
    'name' => ['label' => 'Name', 'required' => true],
    'email' => ['label' => 'Email', 'required' => true]
]);

// Table rows
foreach ($users as $user) {
    echo '<tr>';
    echo '<td>' . h($user->name) . '</td>';
    echo '<td>' . h($user->email) . '</td>';
    echo '<td>' . $this->Action->actionMenu('Users', $user) . '</td>';
    echo '</tr>';
}
```

### Step 2: Create Bootstrap Modal for Adding Rows

Use the `createModal()` method to generate a Bootstrap modal. This method takes the modal ID, title, form action URL, and form fields as parameters.

Example in a view file:

```php
// Add a button that opens the modal
echo $this->Action->newModalButton('User', 'createUserModal');

// Create a modal with the form fields
echo $this->Action->createModal('createUserModal', 'Create New User', ['controller' => 'Users', 'action' => 'add'], [
    'name' => ['label' => 'Name', 'required' => true],
    'email' => ['label' => 'Email', 'required' => true]
]);
```

### Step 3: Create Action Menu for Each Row

Use the `actionMenu()` method to generate a dropdown menu with options like edit and delete.

Example in a view file:

```php
// Example of rendering a table row with an action menu
foreach ($users as $user) {
    echo '<tr>';
    echo '<td>' . h($user->name) . '</td>';
    echo '<td>' . h($user->email) . '</td>';
    echo '<td>' . $this->Action->actionMenu('Users', $user) . '</td>';
    echo '</tr>';
}
```

### Step 4: Create Elements for Reusability

You can create elements to make this reusable across different models and views.

Create an element for the table row with the action menu in `src/Template/Element/action_menu.ctp`:

```php
<tr>
    <td><?= h($item->name) ?></td>
    <td><?= h($item->email) ?></td>
    <td><?= $this->Action->actionMenu($modelName, $item) ?></td>
</tr>
```

Now, in your view file (e.g., `index.ctp`), you can reuse this element like so:

```php
// In the template
<?php foreach ($users as $user): ?>
    <?= $this->element('action_menu', ['modelName' => 'Users', 'item' => $user]) ?>
<?php endforeach; ?>
```

### Step 5: Optional - Use Components for Reusability in Controllers

If you want to make the logic for creating, editing, and deleting entities reusable across controllers, you can create a **Component** to handle these operations.

Example:

```php
// In src/Controller/Component/ActionComponent.php
namespace App\Controller\Component;

use Cake\Controller\Component;

class ActionComponent extends Component
{
    public function create($modelName, $data)
    {
        $model = $this->_registry->getController()->loadModel($modelName);
        $entity = $model->newEntity($data);

        if ($model->save($entity)) {
            return true;
        }

        return false;
    }

    // Add methods for edit and delete if needed
}
```

You can now call this component in your controller:

```php
// In your UsersController.php
if ($this->request->is('post')) {
    if ($this->Action->create('Users', $this->request->getData())) {
        $this->Flash->success('User created

 successfully');
    } else {
        $this->Flash->error('Could not create user');
    }
}
```

### Final Result

You now have reusable code that:

- **Generates related objects** like buttons for creating new rows.
- **Opens a Bootstrap modal** for creating new rows via a form.
- **Generates an action menu** with dropdown options for editing and deleting rows.

This approach allows you to reuse the code across multiple models and controllers. You can easily customize the fields, actions, and styles in the helper, and it will generate the appropriate HTML and functionality for your CakePHP application.

# FILE: urgent-cakephp3-to-5-update-call.md

# :rotating_light: Why We Must Migrate Off CakePHP 3 — Now

## :pinching_hand: CONDENSED 1 PAGE SUMMARY: 

### ❗ Context: Why We’re Behind

Last year, I was directed **not to invest time migrating from CakePHP 3 to CakePHP 5**, despite the platform already being deprecated. That decision, while understandable at the time, has now caused:

* 🚧 **Significant delays** on key features
* 🐛 **Recurring production issues** due to brittle code
* 🔄 **Duplicated dev effort** rewriting the same fixes around legacy problems
* 🧯 Constant firefighting instead of delivering improvements

---

## 💥 The Costs of Staying on CakePHP 3 Are Now Unmanageable

* **End-of-life platform**: No support, no patches, no compatibility with modern PHP or libraries
* **Bugs stack exponentially**: Fixing one breaks three; every patch gets riskier
* **Slow, wasteful dev cycles**: Every feature takes 10x longer and will need rework after upgrading anyway
* **Security and infra drift**: Modern CI/CD, PHP, MySQL, TLS, and composer tooling are already incompatible or at risk

> Every decision to “wait” now costs exponentially more than migrating would have last year.

---

## ✅ Migration to CakePHP 5 = Immediate Payoff

* 🚀 **Regain velocity**: Modern helpers, faster dev loops, less debugging
* 🔐 **Improve security**: Compatible with current infra and standards
* 🔄 **Stabilize releases**: Standard CI/CD and testability
* 🧱 **Unblock modern features**: Lemon compliance, RDF exports, smart imports, multi-language tooling

---

## ⏳ The Bottom Line

We’re paying a heavy price for deferring this upgrade — in downtime, delays, and wasted hours.

**Every fix or feature we write today on CakePHP 3 will need to be rebuilt for CakePHP 5.**\
**Every month we wait adds cost and risk.**\
**The most efficient and strategic move is to migrate now — and unlock full delivery potential.**

Let’s not lose another year to legacy code.

\__________________________________________________________________________________________________________\_

# :rotating_light: Why We Must Migrate Off CakePHP 3 — Now

## :troll: Detailed Version:

### 1) :fire: Technical Debt Is Exploding — And Pulling Everything Down With It

* CakePHP 3 is **past end-of-life**, so core fixes, security patches, and compatibility updates **no longer reach us**.
* Most Composer libraries (ORMs, caching, testing, auth, email, etc.) have **dropped support** for Cake 3, forcing us to pin old versions. That locks us into **outdated transitive dependencies**, which then block security and performance upgrades.
* **PHP itself is moving on** — versions 8.2 and 8.3 have introduced stricter types and deprecations that are already breaking parts of the app. This causes silent failures or cryptic runtime errors — and we’re increasingly alone in fixing them.
* Every bugfix or upgrade **costs 10x more time** because we must manually work around platform limitations that Cake 4/5 already solved.

### 2) :beetle: Bugs Multiply Faster Than We Can Patch Them

Our live app is already showing signs of **“compound regressions”** — bugs feeding other bugs:

* One template error leads to router issues → that exposes session failures → which breaks controller logic.
* View fragments and route configs are diverging; devs waste time on internal mismatches rather than business logic.
* Hotfixes become tech debt: fixing one piece requires **untangling multiple legacy branches** of code, and each small patch is a gamble with unintended consequences.

Every new feature or fix **risks breaking the app further** — because our foundation is crumbling.

### 3) :warning: Dev Time Is Being Wasted on Legacy Plumbing

* The current stack needs **10x the dev hours** for every feature or fix:
  * Manual compatibility workarounds
  * Reimplementation of missing modern tools
  * Debugging core features we no longer understand because they’re undocumented or obsolete
* Worse: **many of these fixes will need to be rewritten** once we upgrade. We are burning hours just to keep the lights on in a house we plan to demolish.

### 4) :lock: Outdated Tooling = Increased Outage & Security Risk

* Our GitLab CI/CD pipeline is already moving toward CakePHP 5 standards. Every Cake 3 exception or workaround introduces fragility.
* New versions of MySQL/MariaDB, Apache/nginx, PHP, and TLS are shifting defaults — and **CakePHP 3 can’t keep up**. This degrades security (outdated cipher suites, unpatched CVEs) even if the app still “runs.”
* Modern devs expect modern tooling. Onboarding is harder, and experienced engineers burn out fighting legacy systems.

### 5) :test_tube: Product Features Are Slowed or Abandoned

* Every feature request, enhancement, or bugfix becomes a plumbing job:
  * View templates don’t render consistently
  * UI libraries are stale or unsupported
  * Form behaviors, routing, or validation behave differently in dev vs prod
* Strategic efforts like **Lemon compliance**, **multi-language onboarding**, or **semantic RDF/JSON-LD exports** become **massive efforts**, because we’re building cutting-edge features on a tech stack that predates them.

---

## :white_check_mark: What Migration to CakePHP 5 Gives Us

### :shield: Stability + Security

* Native support for PHP 8.2/8.3+
* Fully Composer-optimized ecosystem
* First-party support for modern auth, caching, email, validation, CLI

### :brick: Cleaner Architecture

* Modern routing, better middleware, DI, events, and typed entities
* We remove legacy shims and workarounds — not add more

### :rocket: Faster Development Velocity

* Use current helpers/components instead of inventing hacks
* Everything is testable, discoverable, and documented
* Feature development becomes **predictable** and **reliable**

### :arrows_counterclockwise: Unified CI/CD + Dev Environment

* GitLab pipelines become standard: no branching, no overrides
* Works with current docker images, PHP versions, and DBs out of the box

---

## :chart_with_downwards_trend: The Migration Changes the Cost Curve

### **Staying on CakePHP 3**:

* Every bug costs more to fix.
* Every new feature takes longer to build.
* Every hotfix compounds our tech debt.
* Dev hours go to waste, and we’ll have to redo that work when we finally upgrade anyway.

### **Migrating to CakePHP 5**:

* A _bounded_, planned refactor.
* Simplifies code paths, unblocks tech upgrades, and **stabilizes product delivery**.
* Future-proofs the platform with tools and patterns devs can trust — and extend.

# FILE: userguide.md

Here is the updated user guide, renaming the platform to **STEN Indigenous Language Platform**.

---

# **User Guide for the STEN Indigenous Language Platform**

This user guide details how to use the features of the STEN Indigenous Language Platform, with specific guidance for public visitors looking to explore the dictionary and linguistic editors responsible for managing and expanding dictionary entries.

---

## **1. Public Visitors Section**

As a public visitor, you have access to a range of features to explore, search, and learn from the dictionary entries. The following sections outline these features.

### **1.1 Search the Dictionary**

- **Basic Search**: Use the search bar at the top of the page to type in any word or phrase. The system will return relevant dictionary entries based on the term you entered.
- **Advanced Search**: Click the **Advanced Search** link for additional filtering options, such as searching by part of speech, category, or dialect.
- **Typeahead Suggestions**: As you type, the search bar may provide suggestions based on existing entries, guiding you toward accurate or commonly searched terms.

### **1.2 View Dictionary Entries**

- **Entry Layout**: Click on any search result to view the full dictionary entry, which includes details such as pronunciation, definitions, and example sentences.
- **Additional Information**: Some entries may include extra data, such as synonyms, grammatical information, or historical context.
- **Share and Save Entries**: Use the **Share** button to create a shareable link for a specific entry. You can also bookmark entries for easy access on your next visit.

### **1.3 Explore Related Terms**

- **Related Words**: Each entry may display a list of related terms. Click on these terms to explore their entries, which is especially useful for understanding nuanced meanings and cultural context.
- **Synonyms and Antonyms**: Some entries also include synonyms and antonyms, helping you expand your vocabulary and understanding of similar terms within the language.

### **1.4 Public Feedback**

- **Suggest an Edit**: If you notice an error or have a suggestion, use the **Suggest an Edit** button at the bottom of each entry. Fill in the form to provide your feedback, which will be reviewed by a linguistic editor.
- **Report Issues**: Use the **Report** option to notify the platform of any issues, such as broken links or missing audio files.

---

## **2. Linguistic Editors Section**

Linguistic editors are responsible for curating and maintaining the dictionary entries. This section provides a guide for editors on how to add, edit, and manage dictionary content, as well as how to validate entries against the Lemon-Model OntoLex RDF schema.

### **2.1 Adding New Entries**

- **Navigate to Editor Dashboard**: Access the editor’s dashboard by logging in and selecting **Dictionary Management** from the main menu.
- **Create New Entry**: Click the **Add New Entry** button to start creating a dictionary entry.
  - **Fields to Fill**:
    - **Word/Term**: Enter the primary term in the language being documented.
    - **Part of Speech**: Choose from a predefined list, such as noun, verb, or adjective.
    - **Definition**: Provide a clear, concise definition for the term.
    - **Pronunciation** (optional): Add phonetic information if available.
    - **Synonyms/Antonyms**: Link to existing entries if they are relevant.
  - **Submit Entry**: Once the entry is complete, click **Submit**. The entry will be saved as a draft until it passes validation checks.

### **2.2 Editing Existing Entries**

- **Search for an Entry**: Use the search tool within the editor’s dashboard to locate an existing entry.
- **Edit Fields**: Click **Edit** next to the entry you want to update.
  - **Schema Validation**: Each field will display a prompt if it doesn’t comply with the Lemon-Model OntoLex RDF schema. Adjust fields as needed to ensure compliance.
  - **Save Changes**: After editing, save changes by clicking **Update Entry**. Changes will be live immediately after saving.

### **2.3 RDF Schema Compliance**

- **Schema Checks**: When adding or editing entries, the platform runs automatic checks to ensure fields adhere to the Lemon-Model OntoLex RDF schema.
- **Common Validation Issues**:
  - **Missing Required Fields**: Ensure that all required fields (like Word/Term, Part of Speech, and Definition) are filled in.
  - **Formatting**: Follow formatting prompts provided by the system for fields like Pronunciation and Synonyms.
- **Manual Overrides**: If necessary, editors can override certain schema validations but must provide a reason for the override, which is logged for review.

### **2.4 Importing Data**

- **Bulk Import Tool**: For large-scale additions, use the **Bulk Import** tool in the dashboard. Upload CSV files that map to the platform’s field requirements.
- **Data Mapping**: Before uploading, ensure your CSV data aligns with the Lemon-Model’s required fields. Use the data template provided in the Bulk Import section to verify.
- **Review Imported Data**: After importing, review entries for accuracy and compliance. Each imported entry can be edited individually if necessary.

### **2.5 Exporting Data**

- **Export Options**: Editors can export dictionary entries for backup or external analysis.
  - **Format**: Choose from CSV or JSON format.
  - **Filter by Category**: Select specific categories or parts of speech to export if needed.
- **Data Privacy**: Ensure that sensitive information is excluded from exports by verifying settings under **Data Privacy** in the export tool.

### **2.6 Managing User Feedback**

- **Review Suggestions**: The **User Feedback** section lists all suggested edits from public users.
- **Approve or Reject**: For each suggestion, editors can either approve, reject, or modify before approval.
- **Respond to Users**: Use the **Notify User** feature to send a message to users who provided feedback, letting them know if their suggestion was implemented.

### **2.7 Regular Maintenance and Quality Checks**

- **Periodic Validation**: Run the **Validate Entries** tool in the editor’s dashboard to check all entries for compliance with the latest schema standards.
- **Consistency Checks**: Ensure consistency across entries, such as using uniform formats for phonetic information or ensuring definitions adhere to linguistic guidelines.

---

This guide provides an introduction to the primary features and workflows within the STEN Indigenous Language Platform. As new features are added, updates to this guide will reflect enhancements and additional functionality.

# FILE: wiki_combined.md


