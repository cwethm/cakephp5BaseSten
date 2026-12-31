# LanguageDictionary Phase 2 Test Manifest

## LexicalEntries (Slice 2.2)

### Table tests
- testTableCanBeLoaded: implemented and passing
- testInitializeConfiguresCoreAssociations: implemented and passing
- testInitializeConfiguresFormsAndSensesDependencyPolicy: implemented and passing

- testValidationAcceptsValidLexicalEntry: implemented and passing
- testValidationRequiresLanguageId: implemented and passing
- testValidationRequiresEntryTypeId: implemented and passing
- testValidationAllowsNullPartOfSpeech: implemented and passing
- testValidationRejectsInvalidUri: implemented and passing
- testValidationAllowsNullUriForDraft: implemented and passing
- testValidationRejectsZeroHomographNumber: implemented and passing
- testValidationRejectsNegativeHomographNumber: implemented and passing
- testValidationAcceptsNullHomographNumber: implemented and passing
- testValidationAcceptsPositiveHomographNumber: implemented and passing
- testValidationRejectsInvalidLockVersion: implemented and passing
- testValidationAcceptsPositiveLockVersion: implemented and passing

- testRulesRequireExistingLanguage: implemented and passing
- testRulesRequireExistingEntryType: implemented and passing
- testRulesRequireExistingPartOfSpeechWhenProvided: implemented and passing
- testRulesAllowNullPartOfSpeech: implemented and passing
- testRulesRequireExistingWorkflowStatus: implemented and passing
- testRulesRequireExistingVisibilityStatus: implemented and passing
- testRulesRejectDuplicateUri: implemented and passing
- testRulesAllowMultipleNullUris: implemented and passing

- testSavePersistsValidLexicalEntry: implemented and passing
- testDraftEntryCanSaveWithoutFormsOrSenses: implemented and passing

- testFindForEditorLoadsCoreGraph: implemented and passing
- testFindByCanonicalRepresentationReturnsOwningEntry: implemented and passing
- testFindByCanonicalRepresentationIgnoresNonCanonicalForms: implemented and passing

- testSuccessfulUpdateIncrementsLockVersion: implemented and passing
- testStaleLockVersionRejectsUpdate: implemented and passing
- testFailedUpdateDoesNotIncrementLockVersion: implemented and passing

### Entity tests
- testProtectedFieldsAreNotMassAssignable: implemented and passing
- testHeadwordUsesLoadedPreferredCanonicalRepresentation: implemented and passing
- testHeadwordFallsBackToDisplayHeadword: implemented and passing
- testDisplayLabelIncludesHomographNumber: implemented and passing
- testDisplayLabelOmitsHomographSuffixWhenNumberIsNull: implemented and passing
- testEntityContainsNoDatabaseLookup: implemented and passing

### Implementation notes
- URI behaviour: `uri` is nullable, validated as URL format when provided, and enforced as unique at application-rule and schema levels. Multiple `NULL` URIs are allowed.
- Locking behaviour: optimistic locking uses `lock_version`; create defaults to `1`; successful update increments by `1`; stale updates return `false` and set entity error on `lock_version`.
- findForEditor containment: contains only `Forms.FormRepresentations` and `Senses.SenseDefinitions` for the Slice 2.2 core graph.
- Canonical representation finder: exact-match finder on `FormRepresentations.representation` where `Forms.is_canonical = true` and `representation_type = 'written'`; non-canonical forms are excluded.
- Mass-assignment protections: protected from ordinary guarded assignment are `id`, `created`, `modified`, `display_headword`, and `sort_key`; required foreign keys remain assignable for create/update workflows.
