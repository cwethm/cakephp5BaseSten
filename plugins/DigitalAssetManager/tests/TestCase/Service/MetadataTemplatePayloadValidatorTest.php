<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Service;

use DigitalAssetManager\Service\MetadataTemplatePayloadValidator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class MetadataTemplatePayloadValidatorTest extends TestCase
{
    public function testValidateUpsertPayloadNormalizesTemplateAndFields(): void
    {
        $validator = new MetadataTemplatePayloadValidator();

        $result = $validator->validateUpsertPayload([
            'template_id' => '12',
            'name' => ' Language recording ',
            'description' => 'Template for audio records',
            'active' => '1',
            'fields' => [
                [
                    'name' => 'speaker',
                    'label' => 'Speaker',
                    'field_type' => 'contributor',
                    'required' => 'true',
                    'repeatable' => false,
                    'searchable' => true,
                    'sort_order' => '5',
                    'help_text' => 'Linked contributor',
                    'options' => [],
                ],
                [
                    'name' => 'dialect',
                    'label' => 'Dialect',
                    'field_type' => 'single_choice',
                    'options' => [
                        ['value' => 'northern', 'label' => 'Northern'],
                        ['value' => 'southern', 'label' => 'Southern', 'active' => '0'],
                    ],
                ],
            ],
        ]);

        $this->assertSame(12, $result['templateId']);
        $this->assertSame('Language recording', $result['name']);
        $this->assertTrue($result['active']);
        $this->assertCount(2, $result['fields']);
        $this->assertSame('speaker', $result['fields'][0]['name']);
        $this->assertTrue($result['fields'][0]['required']);
        $this->assertSame(5, $result['fields'][0]['sortOrder']);
        $this->assertSame(2, $result['fields'][1]['sortOrder']);
        $this->assertCount(2, $result['fields'][1]['options']);
        $this->assertSame('southern', $result['fields'][1]['options'][1]['value']);
        $this->assertFalse($result['fields'][1]['options'][1]['active']);
    }

    public function testValidateUpsertPayloadRejectsDuplicateFieldNames(): void
    {
        $validator = new MetadataTemplatePayloadValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateUpsertPayload([
            'name' => 'Template',
            'fields' => [
                ['name' => 'speaker', 'label' => 'Speaker', 'field_type' => 'short_text'],
                ['name' => 'Speaker', 'label' => 'Another speaker', 'field_type' => 'short_text'],
            ],
        ]);
    }

    public function testValidateUpsertPayloadRejectsInvalidFieldType(): void
    {
        $validator = new MetadataTemplatePayloadValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateUpsertPayload([
            'name' => 'Template',
            'fields' => [
                ['name' => 'speaker', 'label' => 'Speaker', 'field_type' => 'made_up_type'],
            ],
        ]);
    }

    public function testValidateAssignmentPayloadRequiresScope(): void
    {
        $validator = new MetadataTemplatePayloadValidator();

        $this->expectException(InvalidArgumentException::class);
        $validator->validateAssignmentPayload([
            'metadata_template_id' => 3,
        ]);
    }

    public function testValidateAssignmentPayloadNormalizesValues(): void
    {
        $validator = new MetadataTemplatePayloadValidator();

        $result = $validator->validateAssignmentPayload([
            'assignment_id' => '7',
            'metadata_template_id' => '3',
            'asset_type_id' => '8',
            'active' => 'false',
        ]);

        $this->assertSame(7, $result['assignmentId']);
        $this->assertSame(3, $result['metadataTemplateId']);
        $this->assertNull($result['assetId']);
        $this->assertSame(8, $result['assetTypeId']);
        $this->assertNull($result['userGroupId']);
        $this->assertFalse($result['active']);
    }

    public function testValidateAssignmentPayloadAllowsAssignmentIdOnlyForUpdates(): void
    {
        $validator = new MetadataTemplatePayloadValidator();

        $result = $validator->validateAssignmentPayload([
            'assignment_id' => 42,
            'metadata_template_id' => 7,
            'active' => false,
        ]);

        $this->assertSame(42, $result['assignmentId']);
        $this->assertSame(7, $result['metadataTemplateId']);
        $this->assertNull($result['assetId']);
        $this->assertNull($result['assetTypeId']);
        $this->assertNull($result['userGroupId']);
        $this->assertFalse($result['active']);
    }
}
