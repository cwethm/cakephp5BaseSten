# plugin-staged-mutual-mvp code results report

## vendor/bin/phpunit \

  plugins/LanguageDictionary/tests/TestCase

- on second try after copilot smoothed 1 error, it's passing all tests now

Cannot load Xdebug - it was already loaded
PHPUnit 12.5.29 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.3.23
Configuration: /workspaces/cakephp5BaseSten/phpunit.xml.dist

...............................................................  63 / 129 ( 48%)
............................................................... 126 / 129 ( 97%)
...                                                             129 / 129 (100%)

Time: 00:44.498, Memory: 46.00 MB

OK (129 tests, 396 assertions)

#### error notresa

 --- Fixed. The Slice 2 test was asserting there is exactly one form on edit_for_entry.php, but Slice 6 added another top-level form on that page.

I updated Slice2EditorControllerTest.php to keep the important contract checks:

The scoped edit form exists exactly once.
No nested forms are present.
wsd

## vendor/bin/phpunit \
  --testdox \
  plugins/LanguageDictionary/tests/TestCase

-
Runtime:       PHP 8.3.23
Configuration: /workspaces/cakephp5BaseSten/phpunit.xml.dist

...............................................................  63 / 129 ( 48%)
............................................................... 126 / 129 ( 97%)
...                                                             129 / 129 (100%)

Time: 00:47.529, Memory: 46.00 MB

Category Membership Service (LanguageDictionary\Test\TestCase\Service\CategoryMembershipService)
 ✔ Update replaces memberships and ignores submitted sense fields
 ✔ Update without membership payload leaves memberships unchanged
 ✔ Update rejects unknown sense

Editor Graph Slice1Table (LanguageDictionary\Test\TestCase\Model\Table\EditorGraphSlice1Table)
 ✔ Lexical entry associations expose slice 1 graph
 ✔ Form associations expose representations and properties
 ✔ Sense associations expose definition example category graph
 ✔ Editor graph can be loaded from fixtures
 ✔ Core slice 1 tables persist rows

Form Property Assignment Service (LanguageDictionary\Test\TestCase\Service\FormPropertyAssignmentService)
 ✔ Create rejects duplicate non repeatable form property
 ✔ Update rejects assignment outside route parent

Form Property Assignments Controller (LanguageDictionary\Test\TestCase\Controller\FormPropertyAssignmentsController)
 ✔ Property add renders scoped form contract
 ✔ Property edit rejects assignment outside route parent

Form Representation Service (LanguageDictionary\Test\TestCase\Service\FormRepresentationService)
 ✔ Update uses route form and preserves unicode value
 ✔ Update rejects child outside route form
 ✔ Update rejects second preferred representation

Form Service (LanguageDictionary\Test\TestCase\Service\FormService)
 ✔ Update uses route entry and ignores submitted parent and children
 ✔ Update rejects child outside route parent
 ✔ Update rejects second canonical form

Language (LanguageDictionary\Test\TestCase\Model\Entity\Language)
 ✔ Display label uses native name when distinct
 ✔ Display label falls back to name

Language Varieties Table (LanguageDictionary\Test\TestCase\Model\Table\LanguageVarietiesTable)
 ✔ Initialize configures language association
 ✔ Initialize configures parent and children associations
 ✔ Validation requires language id
 ✔ Validation requires name
 ✔ Validation requires code
 ✔ Validation rejects invalid code
 ✔ Finders are defined

Language Variety (LanguageDictionary\Test\TestCase\Model\Entity\LanguageVariety)
 ✔ Display label falls back to name

Languages Table (LanguageDictionary\Test\TestCase\Model\Table\LanguagesTable)
 ✔ Validation requires name
 ✔ Validation accepts valid bcp 47 tag
 ✔ Validation rejects invalid bcp 47 tag
 ✔ Validation accepts valid iso 6393 code
 ✔ Validation rejects invalid iso 6393 code
 ✔ Validation accepts supported text direction
 ✔ Validation rejects unsupported text direction
 ✔ Finders are defined

Lexical Entries Controller (LanguageDictionary\Test\TestCase\Controller\LexicalEntriesController)
 ✔ Optional list returns empty array when lookup table is unavailable

Lexical Entries Table (LanguageDictionary\Test\TestCase\Model\Table\LexicalEntriesTable)
 ✔ Table can be loaded
 ✔ Initialize configures core associations
 ✔ Initialize configures forms and senses dependency policy
 ✔ Validation accepts valid lexical entry
 ✔ Validation requires language id
 ✔ Validation requires entry type id
 ✔ Validation allows null part of speech
 ✔ Validation rejects invalid uri
 ✔ Validation allows null uri for draft
 ✔ Validation rejects zero homograph number
 ✔ Validation rejects negative homograph number
 ✔ Validation accepts null homograph number
 ✔ Validation accepts positive homograph number
 ✔ Validation rejects invalid lock version with zero
 ✔ Validation rejects invalid lock version with negative
 ✔ Validation rejects invalid lock version with non_integer
 ✔ Validation accepts positive lock version
 ✔ Rules require existing language
 ✔ Rules require existing entry type
 ✔ Rules require existing part of speech when provided
 ✔ Rules allow null part of speech
 ✔ Rules require existing workflow status
 ✔ Rules require existing visibility status
 ✔ Rules reject duplicate uri
 ✔ Rules allow multiple null uris
 ✔ Save persists valid lexical entry
 ✔ Draft entry can save without forms or senses
 ✔ Find for editor loads core graph
 ✔ Find by canonical representation returns owning entry
 ✔ Find by canonical representation ignores non canonical forms
 ✔ Successful update increments lock version
 ✔ Stale lock version rejects update
 ✔ Failed update does not increment lock version

Lexical Entry (LanguageDictionary\Test\TestCase\Model\Entity\LexicalEntry)
 ✔ Protected fields are not mass assignable
 ✔ Headword uses loaded preferred canonical representation
 ✔ Headword falls back to display headword
 ✔ Display label includes homograph number
 ✔ Display label omits homograph suffix when number is null
 ✔ Entity contains no database lookup

Lexical Entry Identity Service (LanguageDictionary\Test\TestCase\Service\LexicalEntryIdentityService)
 ✔ Update changes only allowlisted identity fields
 ✔ Stale lock version fails without changing entry

Orthographies Table (LanguageDictionary\Test\TestCase\Model\Table\OrthographiesTable)
 ✔ Validation requires language id
 ✔ Validation requires name
 ✔ Validation requires code
 ✔ Rules reject unknown normalization profile
 ✔ Rules reject unknown collation profile
 ✔ Finders are defined

Orthography (LanguageDictionary\Test\TestCase\Model\Entity\Orthography)
 ✔ Is language wide true when variety null
 ✔ Display label appends default flag

Orthography Normalization Service (LanguageDictionary\Test\TestCase\Service\OrthographyNormalizationService)
 ✔ Normalizes to nfc
 ✔ Creates case folded search value
 ✔ Handles configured apostrophe variants
 ✔ Preserves authoritative source spelling

Primary Media Service (LanguageDictionary\Test\TestCase\Service\PrimaryMediaService)
 ✔ Update accepts owned compatible attachments and can clear sound
 ✔ Update rejects attachment outside entry ownership
 ✔ Update rejects incompatible attachment type

Relationship Service (LanguageDictionary\Test\TestCase\Service\RelationshipService)
 ✔ Create for entry binds source to route and saves
 ✔ Create for sense rejects wrong target scope
 ✔ Create for form rejects duplicate edge
 ✔ Create for entry rejects unknown source

Sense Definition Service (LanguageDictionary\Test\TestCase\Service\SenseDefinitionService)
 ✔ Update uses route sense and preserves legacy definition mirror
 ✔ Update rejects child outside route parent

Sense Service (LanguageDictionary\Test\TestCase\Service\SenseService)
 ✔ Update uses route entry and ignores submitted parent and children
 ✔ Update rejects child outside route parent

Slice2Editor Controller (LanguageDictionary\Test\TestCase\Controller\Slice2EditorController)
 ✔ Lexical entry edit renders identity form contract
 ✔ Identity patch updates only identity and ignores nested data
 ✔ Form edit renders scoped form contract
 ✔ Form patch uses route parent and does not edit representations
 ✔ Form edit rejects child outside route parent
 ✔ Representation edit renders scoped form contract
 ✔ Representation patch uses route form and preserves unicode
 ✔ Representation edit rejects child outside route form

Slice4Editor Controller (LanguageDictionary\Test\TestCase\Controller\Slice4EditorController)
 ✔ Sense edit renders scoped form contract
 ✔ Sense patch uses route parent and does not edit definitions
 ✔ Sense edit rejects child outside route parent
 ✔ Definition edit renders scoped form contract
 ✔ Definition edit rejects child outside route sense

Slice5Editor Controller (LanguageDictionary\Test\TestCase\Controller\Slice5EditorController)
 ✔ Category edit renders scoped form contract
 ✔ Category patch replaces memberships and does not edit sense fields
 ✔ Category edit rejects unknown sense
 ✔ Usage example edit renders scoped form contract
 ✔ Usage example patch uses route sense and preserves unicode and newlines
 ✔ Usage example edit rejects child outside route sense

Slice6Editor Controller (LanguageDictionary\Test\TestCase\Controller\Slice6EditorController)
 ✔ Primary media edit renders contract
 ✔ Primary media patch rejects attachment outside ownership
 ✔ Entry attachment add renders typed form and no model field
 ✔ Entry attachment post uses typed route ownership
 ✔ Entry relation add renders contract
 ✔ Entry relation post binds source to route and rejects tampering

Usage Example Service (LanguageDictionary\Test\TestCase\Service\UsageExampleService)
 ✔ Update uses route sense and preserves unicode and newlines
 ✔ Update requires translation language when translation provided
 ✔ Update rejects child outside route parent

OK (129 tests, 396 assertions)
