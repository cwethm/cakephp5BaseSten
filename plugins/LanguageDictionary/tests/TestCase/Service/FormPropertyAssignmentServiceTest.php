<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LemonInterop\Contract\SemanticAssignmentValidatorInterface;
use LemonInterop\Semantic\SemanticAssignment;
use LemonInterop\Semantic\SemanticSeverity;
use LemonInterop\Semantic\SemanticValidationIssue;
use LemonInterop\Semantic\SemanticValidationResult;
use LanguageDictionary\Service\FormPropertyAssignmentService;
use LemonInterop\Vocabulary\LexInfo;

class FormPropertyAssignmentServiceTest extends TestCase
{
    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.FormPropertyAssignments',
    ];

    public function testCreateSavesValidAssignment(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->create(2, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::PLURAL,
        ]);

        self::assertTrue($result->isSuccess());
        self::assertSame(2, (int)$result->getEntity()->get('form_id'));

        $saved = TableRegistry::getTableLocator()->get('LanguageDictionary.FormPropertyAssignments')->find()
            ->where([
                'form_id' => 2,
                'property_uri' => LexInfo::NUMBER,
                'value_uri' => LexInfo::PLURAL,
            ])
            ->first();
        self::assertNotNull($saved);
    }

    public function testUpdateSavesValidAssignment(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->update(1, 1, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::SINGULAR,
            'lock_version' => 1,
        ]);

        self::assertTrue($result->isSuccess());

        $updated = TableRegistry::getTableLocator()->get('LanguageDictionary.FormPropertyAssignments')->get(1);
        self::assertSame(LexInfo::SINGULAR, (string)$updated->get('value_uri'));
        self::assertSame(1, (int)$updated->get('form_id'));
    }

    public function testDeleteDeletesValidAssignment(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->delete(1, 1);

        self::assertTrue($result->isSuccess());
        self::assertNull(
            TableRegistry::getTableLocator()->get('LanguageDictionary.FormPropertyAssignments')->find()
                ->where(['id' => 1])
                ->first(),
        );
    }

    public function testCreateRejectsUnsupportedPropertyUri(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->create(2, [
            'property_uri' => 'https://example.org/unknown-property',
            'value_uri' => LexInfo::SINGULAR,
        ]);

        self::assertFalse($result->isSuccess());
        self::assertSame('unsupported_property', array_key_first($result->getEntity()->getError('property_uri')));
    }

    public function testCreateRejectsPropertyWithWrongDomainClass(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->create(2, [
            'property_uri' => LexInfo::PART_OF_SPEECH,
            'value_uri' => LexInfo::NOUN,
        ]);

        self::assertFalse($result->isSuccess());
        self::assertSame('invalid_domain', array_key_first($result->getEntity()->getError('property_uri')));
    }

    public function testCreateRejectsMissingValue(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->create(2, [
            'property_uri' => LexInfo::NUMBER,
        ]);

        self::assertFalse($result->isSuccess());
        self::assertSame('missing_value', array_key_first($result->getEntity()->getError('value_uri')));
    }

    public function testCreateRejectsOntologyTermAndLiteralValueTogether(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->create(2, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::PLURAL,
            'literal_value' => 'plural',
        ]);

        self::assertFalse($result->isSuccess());
        self::assertSame('multiple_value_types', array_key_first($result->getEntity()->getError('value_uri')));
        self::assertSame('multiple_value_types', array_key_first($result->getEntity()->getError('literal_value')));
    }

    public function testCreateRejectsInvalidValueType(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->create(2, [
            'property_uri' => LexInfo::NUMBER,
            'literal_value' => 'plural',
        ]);

        self::assertFalse($result->isSuccess());
        self::assertSame('invalid_value_type', array_key_first($result->getEntity()->getError('literal_value')));
    }

    public function testCreateRejectsInvalidControlledValue(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->create(2, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::NOUN,
        ]);

        self::assertFalse($result->isSuccess());
        self::assertSame('invalid_controlled_value', array_key_first($result->getEntity()->getError('value_uri')));
    }

    public function testCreateUsesRouteFormParentAndIgnoresSubmittedFormId(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->create(2, [
            'form_id' => 1,
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::PLURAL,
        ]);

        self::assertTrue($result->isSuccess());
        self::assertSame(2, (int)$result->getEntity()->get('form_id'));
    }

    public function testUpdateUsesRouteFormParentAndIgnoresSubmittedFormId(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->update(1, 1, [
            'form_id' => 2,
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::SINGULAR,
            'lock_version' => 1,
        ]);

        self::assertTrue($result->isSuccess());

        $updated = TableRegistry::getTableLocator()->get('LanguageDictionary.FormPropertyAssignments')->get(1);
        self::assertSame(1, (int)$updated->get('form_id'));
    }

    public function testUpdateLeavesSiblingAssignmentsUnchanged(): void
    {
        $assignments = TableRegistry::getTableLocator()->get('LanguageDictionary.FormPropertyAssignments');
        $connection = $assignments->getConnection();
        $connection->insert('form_property_assignments', [
            'id' => 99,
            'form_id' => 1,
            'property_uri' => 'https://example.org/custom-property',
            'value_uri' => null,
            'literal_value' => 'sibling',
            'literal_language_tag' => null,
            'datatype_uri' => null,
            'source_id' => null,
            'lock_version' => 1,
            'creator_id' => null,
            'modifier_id' => null,
            'created' => '2026-01-01 00:00:00',
            'modified' => '2026-01-01 00:00:00',
        ]);

        $siblingBefore = $assignments->get(99);

        $result = (new FormPropertyAssignmentService())->update(1, 1, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::SINGULAR,
            'lock_version' => 1,
        ]);

        self::assertTrue($result->isSuccess());

        $siblingAfter = $assignments->get(99);
        self::assertSame((string)$siblingBefore->get('property_uri'), (string)$siblingAfter->get('property_uri'));
        self::assertSame((string)$siblingBefore->get('literal_value'), (string)$siblingAfter->get('literal_value'));
        self::assertSame((int)$siblingBefore->get('form_id'), (int)$siblingAfter->get('form_id'));
    }

    public function testCreateRejectsDuplicateNonRepeatableFormProperty(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->create(1, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::PLURAL,
        ]);

        self::assertFalse($result->isSuccess());
        self::assertSame('non_repeatable_property', array_key_first($result->getEntity()->getError('property_uri')));
    }

    public function testUpdateRejectsAssignmentOutsideRouteParent(): void
    {
        $this->expectException(RecordNotFoundException::class);

        (new FormPropertyAssignmentService())->update(2, 1, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::PLURAL,
        ]);
    }

    public function testCreatePersistsDeprecatedWarningsOnEntityWithoutFailing(): void
    {
        $validator = new DeprecatedWarningsOnlyValidator();
        $service = new FormPropertyAssignmentService($validator);

        $result = $service->create(2, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::SINGULAR,
        ]);

        self::assertTrue($result->isSuccess());
        $warnings = $result->getEntity()->get('warnings');
        self::assertIsArray($warnings);
        self::assertSame(
            ['deprecated_property', 'deprecated_value'],
            array_map(static fn (array $warning): string => (string)($warning['code'] ?? ''), $warnings),
        );
    }

    public function testUpdatePersistsDeprecatedWarningsOnEntityWithoutFailing(): void
    {
        $validator = new DeprecatedWarningsOnlyValidator();
        $service = new FormPropertyAssignmentService($validator);

        $result = $service->update(1, 1, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::SINGULAR,
            'lock_version' => 1,
        ]);

        self::assertTrue($result->isSuccess());
        $warnings = $result->getEntity()->get('warnings');
        self::assertIsArray($warnings);
        self::assertSame(
            ['deprecated_property', 'deprecated_value'],
            array_map(static fn (array $warning): string => (string)($warning['code'] ?? ''), $warnings),
        );
    }
}

class DeprecatedWarningsOnlyValidator implements SemanticAssignmentValidatorInterface
{
    public function validate(SemanticAssignment $assignment): SemanticValidationResult
    {
        return new SemanticValidationResult([
            new SemanticValidationIssue(
                code: 'deprecated_property',
                severity: SemanticSeverity::WARNING,
                message: 'This property is deprecated.',
                path: 'propertyUri',
                propertyUri: (string)$assignment->propertyUri,
                valueUri: null,
            ),
            new SemanticValidationIssue(
                code: 'deprecated_value',
                severity: SemanticSeverity::WARNING,
                message: 'This value is deprecated.',
                path: 'ontologyTermUri',
                propertyUri: (string)$assignment->propertyUri,
                valueUri: $assignment->ontologyTermUri,
            ),
        ]);
    }
}
