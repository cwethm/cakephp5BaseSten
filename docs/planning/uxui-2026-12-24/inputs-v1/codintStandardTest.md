-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Model/Table/SensesTable.php
---------------------------------------------------------------------------------------------

FOUND 5 ERRORS AFFECTING 5 LINES
---------------------------------------------------------------------------------------------

19 | ERROR | [x] Expected 1 line between description and annotations, found 0.
  23 | ERROR | [ ] Missing doc comment for function initialize()
  35 | ERROR | [ ] Double space found
  78 | ERROR | [ ] Missing doc comment for function validationDefault()
 122 | ERROR | [ ] Missing doc comment for function buildRules()
---------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
---------------------------------------------------------------------------------------------

FILE: ...rkspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Model/Table/UsageExamplesTable.php
-------------------------------------------------------------------------------------------------

FOUND 6 ERRORS AND 1 WARNING AFFECTING 6 LINES
-------------------------------------------------------------------------------------------------

14 | ERROR   | [ ] Missing doc comment for function initialize()
  56 | ERROR   | [ ] Missing doc comment for function validationDefault()
 124 | ERROR   | [ ] Missing doc comment for function buildRules()
 128 | WARNING | [ ] Line exceeds 120 characters; contains 121 characters
 144 | ERROR   | [x] The first expression of a multi-line control structure must be on the line
     |         |     after the opening parenthesis
 154 | ERROR   | [x] Each line in a multi-line control structure must be indented at least once;
     |         |     expected at least 12 spaces, but found 8
 154 | ERROR   | [x] The closing parenthesis of a multi-line control structure must be on the
     |         |     line after the last expression
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 3 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...paces/cakephp5BaseSten/plugins/LanguageDictionary/src/Model/Table/WorkflowStatusesTable.php
-------------------------------------------------------------------------------------------------

FOUND 3 ERRORS AFFECTING 3 LINES
-------------------------------------------------------------------------------------------------

12 | ERROR | Missing doc comment for function initialize()
 34 | ERROR | Missing doc comment for function validationDefault()
 51 | ERROR | Missing doc comment for function buildRules()
-------------------------------------------------------------------------------------------------

FILE: ...rkspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Model/Table/PartsOfSpeechTable.php
-------------------------------------------------------------------------------------------------

FOUND 3 ERRORS AFFECTING 3 LINES
-------------------------------------------------------------------------------------------------

12 | ERROR | Missing doc comment for function initialize()
 26 | ERROR | Missing doc comment for function validationDefault()
 43 | ERROR | Missing doc comment for function buildRules()
-------------------------------------------------------------------------------------------------

FILE: ...rkspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Presentation/CollationProfiles.php
-------------------------------------------------------------------------------------------------

FOUND 1 ERROR AFFECTING 1 LINE
-------------------------------------------------------------------------------------------------

19 | ERROR | Missing doc comment for function __construct()
-------------------------------------------------------------------------------------------------

FILE: ...aces/cakephp5BaseSten/plugins/LanguageDictionary/src/Presentation/NormalizationProfiles.php
-------------------------------------------------------------------------------------------------

FOUND 1 ERROR AFFECTING 1 LINE
-------------------------------------------------------------------------------------------------

21 | ERROR | Missing doc comment for function __construct()
-------------------------------------------------------------------------------------------------

FILE: ...paces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/FormRepresentationService.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AND 3 WARNINGS AFFECTING 4 LINES
-------------------------------------------------------------------------------------------------

62 | WARNING | Line exceeds 120 characters; contains 135 characters
  75 | ERROR   | Missing doc comment for function wouldCreateSecondPreferredRepresentation()
  75 | WARNING | Line exceeds 120 characters; contains 126 characters
 106 | WARNING | Line exceeds 120 characters; contains 143 characters
 115 | ERROR   | Missing doc comment for function representations()
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/EditorWriteResult.php
-----------------------------------------------------------------------------------------------

FOUND 6 ERRORS AFFECTING 6 LINES
-----------------------------------------------------------------------------------------------

10 | ERROR | Missing doc comment for function __construct()
 17 | ERROR | Missing doc comment for function success()
 22 | ERROR | Missing doc comment for function failure()
 27 | ERROR | Missing doc comment for function isSuccess()
 32 | ERROR | Missing doc comment for function getEntity()
 37 | ERROR | Missing doc comment for function getMessage()
-----------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/OrthographyContext.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AFFECTING 2 LINES
-------------------------------------------------------------------------------------------------

8 | ERROR | [ ] Missing doc comment for function __construct()
 11 | ERROR | [x] Multi-line function declaration must have a trailing comma after the last
    |       |     parameter
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/PrimaryMediaService.php
-------------------------------------------------------------------------------------------------

FOUND 6 ERRORS AND 1 WARNING AFFECTING 6 LINES
-------------------------------------------------------------------------------------------------

45 | WARNING | [ ] Line exceeds 120 characters; contains 137 characters
  64 | ERROR   | [ ] Missing doc comment for function validatePrimaryAttachment()
 103 | ERROR   | [ ] Missing doc comment for function matchesExpectedType()
 136 | ERROR   | [ ] Missing doc comment for function resolveFromAssetType()
 160 | ERROR   | [ ] Missing doc comment for function entries()
 160 | ERROR   | [x] Class \LanguageDictionary\Model\Table\LexicalEntriesTable should not be
     |         |     referenced via a fully qualified name, but via a use statement.
 168 | ERROR   | [ ] Missing doc comment for function attachments()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...ces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/LexicalEntryIdentityService.php
-------------------------------------------------------------------------------------------------

FOUND 1 ERROR AFFECTING 1 LINE
-------------------------------------------------------------------------------------------------

46 | ERROR | Missing doc comment for function lexicalEntries()
-------------------------------------------------------------------------------------------------

FILE: ...aseSten/plugins/LanguageDictionary/src/Service/OrthographyNormalizationServiceInterface.php
-------------------------------------------------------------------------------------------------

FOUND 3 ERRORS AFFECTING 3 LINES
-------------------------------------------------------------------------------------------------

8 | ERROR | Missing doc comment for function normalizeStoredValue()
 10 | ERROR | Missing doc comment for function createSearchValue()
 12 | ERROR | Missing doc comment for function createSortValue()
-------------------------------------------------------------------------------------------------

FILE: ...s/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/FormPropertyAssignmentService.php
-------------------------------------------------------------------------------------------------

FOUND 11 ERRORS AFFECTING 10 LINES
-------------------------------------------------------------------------------------------------

15 | ERROR | [x] Use statements should be sorted alphabetically. The first wrong one is
     |       |     LanguageDictionary\Model\Table\FormPropertyAssignmentsTable.
  33 | ERROR | [ ] Missing doc comment for function __construct()
 109 | ERROR | [ ] Missing doc comment for function delete()
 165 | ERROR | [ ] Missing doc comment for function validateSemanticAssignment()
 202 | ERROR | [x] Class name \LemonInterop\Semantic\SemanticValidationIssue in @param should be
     |       |     referenced via a fully qualified name.
 226 | ERROR | [ ] Missing doc comment for function setMultipleValueErrors()
 232 | ERROR | [ ] Missing doc comment for function countExistingAssignments()
 251 | ERROR | [ ] Missing doc comment for function normalizedString()
 262 | ERROR | [ ] Missing doc comment for function assignments()
 270 | ERROR | [ ] Missing doc comment for function forms()
 270 | ERROR | [x] Class \LanguageDictionary\Model\Table\FormsTable should not be referenced via
     |       |     a fully qualified name, but via a use statement
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 3 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...rkspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/MediaAttachmentService.php
-------------------------------------------------------------------------------------------------

FOUND 7 ERRORS AND 3 WARNINGS AFFECTING 7 LINES
-------------------------------------------------------------------------------------------------

86 | ERROR   | [ ] Unused variable $target.
 131 | WARNING | [ ] Line exceeds 120 characters; contains 135 characters
 158 | ERROR   | [ ] Missing doc comment for function requireTarget()
 171 | ERROR   | [ ] Missing doc comment for function assetTypeMismatch()
 171 | ERROR   | [x] Class \Cake\Database\Schema\TableSchemaInterface should not be referenced
     |         |     via a fully qualified name, but via a use statement.
 171 | WARNING | [ ] Line exceeds 120 characters; contains 125 characters
 208 | WARNING | [ ] Line exceeds 120 characters; contains 152 characters
 213 | ERROR   | [ ] Missing doc comment for function attachmentsFallbackEntity()
 218 | ERROR   | [ ] Missing doc comment for function attachments()
 218 | ERROR   | [x] Class \DigitalAssetManager\Model\Table\AttachmentsTable should not be
     |         |     referenced via a fully qualified name, but via a use statement
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/SenseService.php
-------------------------------------------------------------------------------------------------

FOUND 4 ERRORS AND 1 WARNING AFFECTING 4 LINES
-------------------------------------------------------------------------------------------------

92 | ERROR   | [ ] Missing doc comment for function delete()
 123 | WARNING | [ ] Line exceeds 120 characters; contains 144 characters
 132 | ERROR   | [ ] Missing doc comment for function senses()
 140 | ERROR   | [ ] Missing doc comment for function lexicalEntries()
 140 | ERROR   | [x] Class \LanguageDictionary\Model\Table\LexicalEntriesTable should not be
     |         |     referenced via a fully qualified name, but via a use statement
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/RelationshipService.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AFFECTING 2 LINES
-------------------------------------------------------------------------------------------------

132 | ERROR | [x] Class \Throwable should not be referenced via a fully qualified name, but via
     |       |     a use statement.
 151 | ERROR | [ ] Missing doc comment for function targetExists()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...5BaseSten/plugins/LanguageDictionary/src/Service/DefaultOrthographyNormalizationService.php
-------------------------------------------------------------------------------------------------

FOUND 4 ERRORS AFFECTING 4 LINES
-------------------------------------------------------------------------------------------------

10 | ERROR | Missing doc comment for function normalizeStoredValue()
 22 | ERROR | Missing doc comment for function createSearchValue()
 29 | ERROR | Missing doc comment for function createSortValue()
 34 | ERROR | Missing doc comment for function normalizeNfc()
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/FormService.php
-----------------------------------------------------------------------------------------

FOUND 2 ERRORS AND 1 WARNING AFFECTING 3 LINES
-----------------------------------------------------------------------------------------

48 | WARNING | Line exceeds 120 characters; contains 124 characters
 61 | ERROR   | Missing doc comment for function wouldCreateSecondCanonicalForm()
 93 | ERROR   | Missing doc comment for function forms()
-----------------------------------------------------------------------------------------

FILE: ...rkspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/SenseDefinitionService.php
-------------------------------------------------------------------------------------------------

FOUND 4 ERRORS AFFECTING 3 LINES
-------------------------------------------------------------------------------------------------

84 | ERROR | [ ] Missing doc comment for function delete()
 136 | ERROR | [ ] Missing doc comment for function definitions()
 144 | ERROR | [ ] Missing doc comment for function senses()
 144 | ERROR | [x] Class \LanguageDictionary\Model\Table\SensesTable should not be referenced
     |       |     via a fully qualified name, but via a use statement
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/UsageExampleService.php
-------------------------------------------------------------------------------------------------

FOUND 5 ERRORS AND 1 WARNING AFFECTING 5 LINES
-------------------------------------------------------------------------------------------------

7 | ERROR   | [x] Use statements should be sorted alphabetically. The first wrong one is
     |         |     Cake\Datasource\EntityInterface.
  96 | ERROR   | [ ] Missing doc comment for function delete()
 172 | WARNING | [ ] Line exceeds 120 characters; contains 127 characters
 177 | ERROR   | [ ] Missing doc comment for function examples()
 185 | ERROR   | [ ] Missing doc comment for function senses()
 185 | ERROR   | [x] Class \LanguageDictionary\Model\Table\SensesTable should not be referenced
     |         |     via a fully qualified name, but via a use statement
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...paces/cakephp5BaseSten/plugins/LanguageDictionary/src/Service/CategoryMembershipService.php
-------------------------------------------------------------------------------------------------

FOUND 3 ERRORS AFFECTING 3 LINES
-------------------------------------------------------------------------------------------------

49 | ERROR | [x] There must be no whitespace after "fn" keyword.
 50 | ERROR | [x] There must be no whitespace after "fn" keyword.
 70 | ERROR | [ ] Missing doc comment for function senses()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...aces/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/UsageExamplesController.php
-------------------------------------------------------------------------------------------------

FOUND 5 ERRORS AND 5 WARNINGS AFFECTING 10 LINES
-------------------------------------------------------------------------------------------------

8 | ERROR   | [x] Use statements should be sorted alphabetically. The first wrong one is
    |         |     LanguageDictionary\Service\UsageExampleService.
 15 | ERROR   | [ ] Missing doc comment for function addForSense()
 27 | WARNING | [ ] Line exceeds 120 characters; contains 150 characters
 38 | WARNING | [ ] Line exceeds 120 characters; contains 132 characters
 43 | ERROR   | [ ] Missing doc comment for function editForSense()
 60 | WARNING | [ ] Line exceeds 120 characters; contains 159 characters
 71 | WARNING | [ ] Line exceeds 120 characters; contains 123 characters
 76 | ERROR   | [ ] Missing doc comment for function deleteForSense()
 92 | WARNING | [ ] Line exceeds 120 characters; contains 133 characters
 95 | ERROR   | [ ] Missing doc comment for function optionalList()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...rkspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/LanguagesController.php
-------------------------------------------------------------------------------------------------

FOUND 9 ERRORS AFFECTING 9 LINES
-------------------------------------------------------------------------------------------------

15 | ERROR | [ ] Missing doc comment for function index()
 23 | ERROR | [ ] Missing doc comment for function view()
 30 | ERROR | [ ] Missing doc comment for function add()
 38 | ERROR | [x] Missing blank line before return statement
 44 | ERROR | [x] Missing blank line before return statement
 47 | ERROR | [ ] Missing doc comment for function edit()
 55 | ERROR | [x] Missing blank line before return statement
 61 | ERROR | [x] Missing blank line before return statement
 64 | ERROR | [ ] Missing doc comment for function delete()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 4 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...s/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/MediaAttachmentsController.php
-------------------------------------------------------------------------------------------------

FOUND 6 ERRORS AND 4 WARNINGS AFFECTING 10 LINES
-------------------------------------------------------------------------------------------------

8 | ERROR   | [x] Use statements should be sorted alphabetically. The first wrong one is
    |         |     LanguageDictionary\Service\MediaAttachmentService.
 12 | ERROR   | [ ] Missing doc comment for function addForEntry()
 37 | ERROR   | [ ] Missing doc comment for function addForSense()
 39 | WARNING | [ ] Line exceeds 120 characters; contains 123 characters
 49 | WARNING | [ ] Line exceeds 120 characters; contains 147 characters
 62 | ERROR   | [ ] Missing doc comment for function addForForm()
 76 | WARNING | [ ] Line exceeds 120 characters; contains 136 characters
 79 | ERROR   | [ ] Missing doc comment for function addForExample()
 93 | WARNING | [ ] Line exceeds 120 characters; contains 161 characters
 96 | ERROR   | [ ] Missing doc comment for function optionalList()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...rkspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/RelationsController.php
-------------------------------------------------------------------------------------------------

FOUND 3 ERRORS AND 4 WARNINGS AFFECTING 7 LINES
-------------------------------------------------------------------------------------------------

11 | ERROR   | Missing doc comment for function addForEntry()
 13 | WARNING | Line exceeds 120 characters; contains 123 characters
 39 | ERROR   | Missing doc comment for function addForForm()
 51 | WARNING | Line exceeds 120 characters; contains 152 characters
 67 | ERROR   | Missing doc comment for function addForSense()
 69 | WARNING | Line exceeds 120 characters; contains 126 characters
 79 | WARNING | Line exceeds 120 characters; contains 155 characters
-------------------------------------------------------------------------------------------------

FILE: ...s/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/SenseDefinitionsController.php
-------------------------------------------------------------------------------------------------

FOUND 5 ERRORS AND 5 WARNINGS AFFECTING 10 LINES
-------------------------------------------------------------------------------------------------

8 | ERROR   | [x] Use statements should be sorted alphabetically. The first wrong one is
    |         |     LanguageDictionary\Service\SenseDefinitionService.
 17 | ERROR   | [ ] Missing doc comment for function addForSense()
 29 | WARNING | [ ] Line exceeds 120 characters; contains 153 characters
 40 | WARNING | [ ] Line exceeds 120 characters; contains 136 characters
 45 | ERROR   | [ ] Missing doc comment for function editForSense()
 62 | WARNING | [ ] Line exceeds 120 characters; contains 165 characters
 73 | WARNING | [ ] Line exceeds 120 characters; contains 127 characters
 78 | ERROR   | [ ] Missing doc comment for function deleteForSense()
 94 | WARNING | [ ] Line exceeds 120 characters; contains 136 characters
 97 | ERROR   | [ ] Missing doc comment for function optionalList()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...akephp5BaseSten/plugins/LanguageDictionary/src/Controller/FormRepresentationsController.php
-------------------------------------------------------------------------------------------------

FOUND 3 ERRORS AFFECTING 3 LINES
-------------------------------------------------------------------------------------------------

8 | ERROR | [x] Use statements should be sorted alphabetically. The first wrong one is
    |       |     LanguageDictionary\Service\FormRepresentationService.
 17 | ERROR | [ ] Missing doc comment for function editForForm()
 57 | ERROR | [ ] Missing doc comment for function optionalList()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...paces/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/DictionariesController.php
-------------------------------------------------------------------------------------------------

FOUND 9 ERRORS AFFECTING 9 LINES
-------------------------------------------------------------------------------------------------

15 | ERROR | [ ] Missing doc comment for function index()
 23 | ERROR | [ ] Missing doc comment for function view()
 30 | ERROR | [ ] Missing doc comment for function add()
 38 | ERROR | [x] Missing blank line before return statement
 45 | ERROR | [x] Missing blank line before return statement
 48 | ERROR | [ ] Missing doc comment for function edit()
 56 | ERROR | [x] Missing blank line before return statement
 63 | ERROR | [x] Missing blank line before return statement
 66 | ERROR | [ ] Missing doc comment for function delete()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 4 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...hp5BaseSten/plugins/LanguageDictionary/src/Controller/FormPropertyAssignmentsController.php
-------------------------------------------------------------------------------------------------

FOUND 3 ERRORS AND 5 WARNINGS AFFECTING 6 LINES
-------------------------------------------------------------------------------------------------

16 | ERROR   | Missing doc comment for function addForForm()
 28 | WARNING | Line exceeds 120 characters; contains 149 characters
 40 | ERROR   | Missing doc comment for function editForForm()
 40 | WARNING | Line exceeds 120 characters; contains 122 characters
 57 | WARNING | Line exceeds 120 characters; contains 161 characters
 69 | ERROR   | Missing doc comment for function deleteForForm()
 69 | WARNING | Line exceeds 120 characters; contains 123 characters
 84 | WARNING | Line exceeds 120 characters; contains 133 characters
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/AppController.php
----------------------------------------------------------------------------------------------

FOUND 1 ERROR AFFECTING 1 LINE
----------------------------------------------------------------------------------------------

16 | ERROR | Missing doc comment for function initialize()
----------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/FormsController.php
-------------------------------------------------------------------------------------------------

FOUND 14 ERRORS AFFECTING 14 LINES
-------------------------------------------------------------------------------------------------

8 | ERROR | [x] Use statements should be sorted alphabetically. The first wrong one is
     |       |     LanguageDictionary\Service\FormService.
  17 | ERROR | [ ] Missing doc comment for function index()
  25 | ERROR | [ ] Missing doc comment for function view()
  32 | ERROR | [ ] Missing doc comment for function add()
  40 | ERROR | [x] Missing blank line before return statement
  46 | ERROR | [ ] Double space found
  48 | ERROR | [x] Missing blank line before return statement
  51 | ERROR | [ ] Missing doc comment for function edit()
  59 | ERROR | [x] Missing blank line before return statement
  65 | ERROR | [ ] Double space found
  67 | ERROR | [x] Missing blank line before return statement
  70 | ERROR | [ ] Missing doc comment for function editForEntry()
 100 | ERROR | [ ] Missing doc comment for function optionalList()
 109 | ERROR | [ ] Missing doc comment for function delete()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 5 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...ces/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/LexicalEntriesController.php
-------------------------------------------------------------------------------------------------

FOUND 15 ERRORS AFFECTING 14 LINES
-------------------------------------------------------------------------------------------------

8 | ERROR | [x] Use statements should be sorted alphabetically. The first wrong one is
     |       |     LanguageDictionary\Service\LexicalEntryIdentityService.
  18 | ERROR | [ ] Missing doc comment for function index()
  26 | ERROR | [ ] Missing doc comment for function view()
  38 | ERROR | [ ] Missing doc comment for function add()
  46 | ERROR | [x] Missing blank line before return statement
  53 | ERROR | [x] Missing blank line before return statement
  56 | ERROR | [ ] Missing doc comment for function edit()
  67 | ERROR | [ ] Missing doc comment for function identity()
  88 | ERROR | [x] The first expression of a multi-line control structure must be on the line
     |       |     after the opening parenthesis
  96 | ERROR | [x] Each line in a multi-line control structure must be indented at least once;
     |       |     expected at least 12 spaces, but found 8
  96 | ERROR | [x] The closing parenthesis of a multi-line control structure must be on the line
     |       |     after the last expression
 106 | ERROR | [ ] Missing doc comment for function editPrimaryMedia()
 130 | ERROR | [ ] Missing doc comment for function delete()
 144 | ERROR | [ ] Missing doc comment for function setEditorOptions()
 162 | ERROR | [ ] Missing doc comment for function optionalList()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 6 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/SensesController.php
-------------------------------------------------------------------------------------------------

FOUND 15 ERRORS AFFECTING 15 LINES
-------------------------------------------------------------------------------------------------

8 | ERROR | [x] Use statements should be sorted alphabetically. The first wrong one is
     |       |     LanguageDictionary\Service\SenseService.
  17 | ERROR | [ ] Missing doc comment for function index()
  25 | ERROR | [ ] Missing doc comment for function view()
  32 | ERROR | [ ] Missing doc comment for function add()
  40 | ERROR | [x] Missing blank line before return statement
  47 | ERROR | [x] Missing blank line before return statement
  50 | ERROR | [ ] Missing doc comment for function edit()
  58 | ERROR | [x] Missing blank line before return statement
  65 | ERROR | [x] Missing blank line before return statement
  68 | ERROR | [ ] Missing doc comment for function addForEntry()
  94 | ERROR | [ ] Missing doc comment for function editForEntry()
 141 | ERROR | [ ] Missing doc comment for function deleteForEntry()
 157 | ERROR | [ ] Missing doc comment for function delete()
 171 | ERROR | [ ] Missing doc comment for function optionalList()
 180 | ERROR | [ ] Missing doc comment for function hasPhysicalTable()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 5 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...es/cakephp5BaseSten/plugins/LanguageDictionary/src/Controller/SenseCategoriesController.php
-------------------------------------------------------------------------------------------------

FOUND 3 ERRORS AND 1 WARNING AFFECTING 4 LINES
-------------------------------------------------------------------------------------------------

8 | ERROR   | [x] Use statements should be sorted alphabetically. The first wrong one is
    |         |     LanguageDictionary\Service\CategoryMembershipService.
 12 | ERROR   | [ ] Missing doc comment for function editForSense()
 26 | WARNING | [ ] Line exceeds 120 characters; contains 152 characters
 39 | ERROR   | [ ] Missing doc comment for function optionalList()
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...php5BaseSten/plugins/LanguageDictionary/templates/FormPropertyAssignments/edit_for_form.php
-------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 1 WARNING AFFECTING 1 LINE
-------------------------------------------------------------------------------------------------

26 | WARNING | Line exceeds 120 characters; contains 129 characters
-------------------------------------------------------------------------------------------------

FILE: ...cakephp5BaseSten/plugins/LanguageDictionary/templates/FormRepresentations/edit_for_form.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AND 3 WARNINGS AFFECTING 5 LINES
-------------------------------------------------------------------------------------------------

17 | WARNING | [ ] Line exceeds 120 characters; contains 155 characters
 18 | WARNING | [ ] Line exceeds 120 characters; contains 127 characters
 24 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 25 | ERROR   | [x] Line indented incorrectly; expected at least 8 spaces, found 4
 27 | WARNING | [ ] Line exceeds 120 characters; contains 138 characters
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Languages/index.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AND 4 WARNINGS AFFECTING 6 LINES
-------------------------------------------------------------------------------------------------

3 | WARNING | [x] @var type hint is not formatted properly, expected
    |         |     "\Cake\Collection\CollectionInterface|array<\LanguageDictionary\Model\Entity\Language>"
 29 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 40 | WARNING | [ ] Line exceeds 120 characters; contains 133 characters
 41 | WARNING | [ ] Line exceeds 120 characters; contains 138 characters
 44 | ERROR   | [ ] Double space found
 61 | WARNING | [ ] Line exceeds 120 characters; contains 135 characters
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Languages/view.php
------------------------------------------------------------------------------------------

FOUND 3 ERRORS AND 1 WARNING AFFECTING 4 LINES
------------------------------------------------------------------------------------------

25 | ERROR   | [ ] Double space found
 30 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 33 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 34 | WARNING | [ ] Line exceeds 120 characters; contains 126 characters
------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
------------------------------------------------------------------------------------------

FILE: ...s/cakephp5BaseSten/plugins/LanguageDictionary/templates/SenseDefinitions/edit_for_sense.php
-------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 5 WARNINGS AFFECTING 5 LINES
-------------------------------------------------------------------------------------------------

19 | WARNING | Line exceeds 120 characters; contains 140 characters
 20 | WARNING | Line exceeds 120 characters; contains 127 characters
 24 | WARNING | Line exceeds 120 characters; contains 141 characters
 25 | WARNING | Line exceeds 120 characters; contains 145 characters
 31 | WARNING | Line exceeds 120 characters; contains 133 characters
-------------------------------------------------------------------------------------------------

FILE: ...es/cakephp5BaseSten/plugins/LanguageDictionary/templates/SenseDefinitions/add_for_sense.php
-------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 5 WARNINGS AFFECTING 5 LINES
-------------------------------------------------------------------------------------------------

20 | WARNING | Line exceeds 120 characters; contains 140 characters
 21 | WARNING | Line exceeds 120 characters; contains 127 characters
 25 | WARNING | Line exceeds 120 characters; contains 141 characters
 26 | WARNING | Line exceeds 120 characters; contains 145 characters
 31 | WARNING | Line exceeds 120 characters; contains 121 characters
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Forms/index.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AND 3 WARNINGS AFFECTING 5 LINES
-------------------------------------------------------------------------------------------------

3 | WARNING | [x] @var type hint is not formatted properly, expected
    |         |     "\Cake\Collection\CollectionInterface|array<\LanguageDictionary\Model\Entity\Form>"
 26 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 34 | WARNING | [ ] Line exceeds 120 characters; contains 129 characters
 35 | WARNING | [ ] Line exceeds 120 characters; contains 134 characters
 38 | ERROR   | [ ] Double space found
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Forms/edit_for_entry.php
------------------------------------------------------------------------------------------------

FOUND 9 ERRORS AND 1 WARNING AFFECTING 10 LINES
------------------------------------------------------------------------------------------------

16 | WARNING | [ ] Line exceeds 120 characters; contains 128 characters
  30 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  41 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  56 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
  61 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  72 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  92 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
 117 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 127 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 136 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 9 MARKED SNIFF VIOLATIONS AUTOMATICALLY
------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Forms/add.php
-------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 2 WARNINGS AFFECTING 2 LINES
-------------------------------------------------------------------------------------

12 | WARNING | Line exceeds 120 characters; contains 124 characters
 15 | WARNING | Line exceeds 120 characters; contains 138 characters
-------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Forms/view.php
--------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 1 WARNING AFFECTING 1 LINE
--------------------------------------------------------------------------------------

19 | WARNING | Line exceeds 120 characters; contains 154 characters
--------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Forms/edit.php
--------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 2 WARNINGS AFFECTING 2 LINES
--------------------------------------------------------------------------------------

12 | WARNING | Line exceeds 120 characters; contains 124 characters
 15 | WARNING | Line exceeds 120 characters; contains 138 characters
--------------------------------------------------------------------------------------

FILE: ...es/cakephp5BaseSten/plugins/LanguageDictionary/templates/MediaAttachments/add_for_entry.php
-------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 2 WARNINGS AFFECTING 2 LINES
-------------------------------------------------------------------------------------------------

13 | WARNING | Line exceeds 120 characters; contains 123 characters
 20 | WARNING | Line exceeds 120 characters; contains 164 characters
-------------------------------------------------------------------------------------------------

FILE: ...workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Relations/add_for_form.php
-------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 1 WARNING AFFECTING 1 LINE
-------------------------------------------------------------------------------------------------

14 | WARNING | Line exceeds 120 characters; contains 122 characters
-------------------------------------------------------------------------------------------------

FILE: ...orkspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Relations/add_for_sense.php
-------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 2 WARNINGS AFFECTING 2 LINES
-------------------------------------------------------------------------------------------------

14 | WARNING | Line exceeds 120 characters; contains 123 characters
 24 | WARNING | Line exceeds 120 characters; contains 123 characters
-------------------------------------------------------------------------------------------------

FILE: ...orkspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Relations/add_for_entry.php
-------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 2 WARNINGS AFFECTING 2 LINES
-------------------------------------------------------------------------------------------------

14 | WARNING | Line exceeds 120 characters; contains 123 characters
 22 | WARNING | Line exceeds 120 characters; contains 172 characters
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Dictionaries/index.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AND 4 WARNINGS AFFECTING 6 LINES
-------------------------------------------------------------------------------------------------

3 | WARNING | [x] @var type hint is not formatted properly, expected
    |         |     "\Cake\Collection\CollectionInterface|array<\LanguageDictionary\Model\Entity\Dictionary>"
 25 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 32 | WARNING | [ ] Line exceeds 120 characters; contains 135 characters
 33 | WARNING | [ ] Line exceeds 120 characters; contains 140 characters
 36 | ERROR   | [ ] Double space found
 53 | WARNING | [ ] Line exceeds 120 characters; contains 135 characters
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Dictionaries/add.php
--------------------------------------------------------------------------------------------

FOUND 2 ERRORS AFFECTING 2 LINES
--------------------------------------------------------------------------------------------

15 | ERROR | Double space found
 16 | ERROR | Double space found
--------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Dictionaries/view.php
---------------------------------------------------------------------------------------------

FOUND 3 ERRORS AND 2 WARNINGS AFFECTING 5 LINES
---------------------------------------------------------------------------------------------

21 | ERROR   | [ ] Double space found
 23 | WARNING | [ ] Line exceeds 120 characters; contains 122 characters
 26 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 29 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 30 | WARNING | [ ] Line exceeds 120 characters; contains 127 characters
---------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
---------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Dictionaries/edit.php
---------------------------------------------------------------------------------------------

FOUND 2 ERRORS AFFECTING 2 LINES
---------------------------------------------------------------------------------------------

15 | ERROR | Double space found
 16 | ERROR | Double space found
---------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/LexicalEntries/index.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AND 4 WARNINGS AFFECTING 6 LINES
-------------------------------------------------------------------------------------------------

3 | WARNING | [x] @var type hint is not formatted properly, expected
    |         |     "\Cake\Collection\CollectionInterface|array<\LanguageDictionary\Model\Entity\LexicalEntry>"
 26 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 34 | WARNING | [ ] Line exceeds 120 characters; contains 130 characters
 35 | WARNING | [ ] Line exceeds 120 characters; contains 135 characters
 38 | ERROR   | [ ] Double space found
 55 | WARNING | [ ] Line exceeds 120 characters; contains 135 characters
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...cakephp5BaseSten/plugins/LanguageDictionary/templates/LexicalEntries/edit_primary_media.php
-------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 1 WARNING AFFECTING 1 LINE
-------------------------------------------------------------------------------------------------

29 | WARNING | Line exceeds 120 characters; contains 164 characters
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/LexicalEntries/view.php
-----------------------------------------------------------------------------------------------

FOUND 5 ERRORS AFFECTING 5 LINES
-----------------------------------------------------------------------------------------------

22 | ERROR | [ ] Double space found
 27 | ERROR | [x] Expected 1 space after closing parenthesis; found 0
 30 | ERROR | [x] Expected 1 space after closing parenthesis; found 0
 36 | ERROR | [x] Expected 1 space after closing parenthesis; found 0
 39 | ERROR | [x] Expected 1 space after closing parenthesis; found 0
-----------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 4 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-----------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/LexicalEntries/edit.php
-----------------------------------------------------------------------------------------------

FOUND 13 ERRORS AND 4 WARNINGS AFFECTING 17 LINES
-----------------------------------------------------------------------------------------------

21 | WARNING | [ ] Line exceeds 120 characters; contains 122 characters
  22 | WARNING | [ ] Line exceeds 120 characters; contains 137 characters
  23 | WARNING | [ ] Line exceeds 120 characters; contains 138 characters
  24 | WARNING | [ ] Line exceeds 120 characters; contains 144 characters
  33 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  43 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  57 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
  62 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  71 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  73 | ERROR   | [x] Useless parentheses.
  84 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
  97 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 107 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 116 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
 134 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 144 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 153 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
-----------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 13 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-----------------------------------------------------------------------------------------------

FILE: ...aces/cakephp5BaseSten/plugins/LanguageDictionary/templates/UsageExamples/edit_for_sense.php
-------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 6 WARNINGS AFFECTING 6 LINES
-------------------------------------------------------------------------------------------------

19 | WARNING | Line exceeds 120 characters; contains 127 characters
 20 | WARNING | Line exceeds 120 characters; contains 143 characters
 21 | WARNING | Line exceeds 120 characters; contains 134 characters
 24 | WARNING | Line exceeds 120 characters; contains 139 characters
 27 | WARNING | Line exceeds 120 characters; contains 145 characters
 34 | WARNING | Line exceeds 120 characters; contains 127 characters
-------------------------------------------------------------------------------------------------

FILE: ...paces/cakephp5BaseSten/plugins/LanguageDictionary/templates/UsageExamples/add_for_sense.php
-------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 5 WARNINGS AFFECTING 5 LINES
-------------------------------------------------------------------------------------------------

20 | WARNING | Line exceeds 120 characters; contains 127 characters
 21 | WARNING | Line exceeds 120 characters; contains 143 characters
 22 | WARNING | Line exceeds 120 characters; contains 134 characters
 25 | WARNING | Line exceeds 120 characters; contains 139 characters
 28 | WARNING | Line exceeds 120 characters; contains 145 characters
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Senses/index.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AND 3 WARNINGS AFFECTING 5 LINES
-------------------------------------------------------------------------------------------------

3 | WARNING | [x] @var type hint is not formatted properly, expected
    |         |     "\Cake\Collection\CollectionInterface|array<\LanguageDictionary\Model\Entity\Sense>"
 25 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 32 | WARNING | [ ] Line exceeds 120 characters; contains 130 characters
 33 | WARNING | [ ] Line exceeds 120 characters; contains 135 characters
 36 | ERROR   | [ ] Double space found
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Senses/edit_for_entry.php
-------------------------------------------------------------------------------------------------

FOUND 15 ERRORS AND 2 WARNINGS AFFECTING 17 LINES
-------------------------------------------------------------------------------------------------

18 | WARNING | [ ] Line exceeds 120 characters; contains 141 characters
  19 | WARNING | [ ] Line exceeds 120 characters; contains 145 characters
  33 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  43 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  62 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
  75 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  77 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
  81 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
  94 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 104 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 123 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
 136 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 146 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 155 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
 168 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 178 | ERROR   | [x] Expected 1 space after closing parenthesis; found 0
 187 | ERROR   | [x] Expected 1 space after ELSE keyword; 0 found
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 15 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Senses/add.php
--------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 1 WARNING AFFECTING 1 LINE
--------------------------------------------------------------------------------------

11 | WARNING | Line exceeds 120 characters; contains 124 characters
--------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Senses/add_for_entry.php
------------------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 2 WARNINGS AFFECTING 2 LINES
------------------------------------------------------------------------------------------------

20 | WARNING | Line exceeds 120 characters; contains 141 characters
 21 | WARNING | Line exceeds 120 characters; contains 145 characters
------------------------------------------------------------------------------------------------

FILE: /workspaces/cakephp5BaseSten/plugins/LanguageDictionary/templates/Senses/view.php
---------------------------------------------------------------------------------------

FOUND 0 ERRORS AND 1 WARNING AFFECTING 1 LINE
---------------------------------------------------------------------------------------

18 | WARNING | Line exceeds 120 characters; contains 156 characters
---------------------------------------------------------------------------------------

FILE: ...ephp5BaseSten/plugins/LanguageDictionary/tests/TestCase/Service/PrimaryMediaServiceTest.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AFFECTING 2 LINES
-------------------------------------------------------------------------------------------------

64 | ERROR | [x] Use single instead of double quotes for simple strings.
 69 | ERROR | [x] Use single instead of double quotes for simple strings
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...aseSten/plugins/LanguageDictionary/tests/TestCase/Service/CategoryMembershipServiceTest.php
-------------------------------------------------------------------------------------------------

FOUND 3 ERRORS AFFECTING 3 LINES
-------------------------------------------------------------------------------------------------

43 | ERROR | [x] There must be no whitespace after "fn" keyword.
 57 | ERROR | [x] There must be no whitespace after "fn" keyword.
 70 | ERROR | [x] There must be no whitespace after "fn" keyword
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 3 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...aseSten/plugins/LanguageDictionary/tests/TestCase/Controller/Slice6EditorControllerTest.php
-------------------------------------------------------------------------------------------------

FOUND 2 ERRORS AFFECTING 2 LINES
-------------------------------------------------------------------------------------------------

108 | ERROR | [x] Use single instead of double quotes for simple strings.
 113 | ERROR | [x] Use single instead of double quotes for simple strings
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 2 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...aseSten/plugins/LanguageDictionary/tests/TestCase/Controller/Slice5EditorControllerTest.php
-------------------------------------------------------------------------------------------------

FOUND 1 ERROR AFFECTING 1 LINE
-------------------------------------------------------------------------------------------------

104 | ERROR | [x] There must be no whitespace after "fn" keyword
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...aseSten/plugins/LanguageDictionary/tests/TestCase/Controller/Slice2EditorControllerTest.php
-------------------------------------------------------------------------------------------------

FOUND 4 ERRORS AFFECTING 3 LINES
-------------------------------------------------------------------------------------------------

7 | ERROR | [x] Use statements should be sorted alphabetically. The first wrong one is
    |       |     Cake\Datasource\ConnectionManager.
 82 | ERROR | [x] The first expression of a multi-line control structure must be on the line
    |       |     after the opening parenthesis
 90 | ERROR | [x] Each line in a multi-line control structure must be indented at least once;
    |       |     expected at least 12 spaces, but found 8
 90 | ERROR | [x] The closing parenthesis of a multi-line control structure must be on the line
    |       |     after the last expression
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 4 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

FILE: ...eSten/plugins/LanguageDictionary/tests/TestCase/Controller/LexicalEntriesControllerTest.php
-------------------------------------------------------------------------------------------------

FOUND 1 ERROR AFFECTING 1 LINE
-------------------------------------------------------------------------------------------------

10 | ERROR | [x] Use statements should be sorted alphabetically. The first wrong one is
    |       |     ReflectionMethod
-------------------------------------------------------------------------------------------------

PHPCBF CAN FIX THE 1 MARKED SNIFF VIOLATIONS AUTOMATICALLY
-------------------------------------------------------------------------------------------------

Time: 2.25 secs; Memory: 22MB
@cwethm ➜ /workspaces/cakephp5BaseSten (main) $
