<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Model\Table;

use PHPUnit\Framework\TestCase;
use DigitalAssetManager\Model\Table\AssetTypesTable;
use DigitalAssetManager\Model\Table\AssetsTable;
use DigitalAssetManager\Model\Table\AssetStorageTable;
use DigitalAssetManager\Model\Table\AssetFieldValuesTable;
use DigitalAssetManager\Model\Table\AttachmentsTable;
use DigitalAssetManager\Model\Table\FileStorageTable;
use DigitalAssetManager\Model\Table\MetadataFieldOptionsTable;
use DigitalAssetManager\Model\Table\MetadataFieldsTable;
use DigitalAssetManager\Model\Table\MetadataTemplateAssignmentsTable;
use DigitalAssetManager\Model\Table\MetadataTemplatesTable;
use DigitalAssetManager\Model\Table\MetaInfosTable;

/**
 * DB-free model loading tests for the DigitalAssetManager plugin.
 *
 * These tests confirm that table classes, associations, validators, and
 * constants are configured correctly without requiring a live database
 * connection. Integration tests (with fixtures) come in a later phase.
 */
class TableLoadingTest extends TestCase
{
    // -----------------------------------------------------------------
    // AssetsTable
    // -----------------------------------------------------------------

    public function testAssetsTableLoads(): void
    {
        $table = new AssetsTable();
        $this->assertInstanceOf(AssetsTable::class, $table);
        $this->assertSame('assets', $table->getTable());
        $this->assertSame('name', $table->getDisplayField());
        $this->assertSame('id', $table->getPrimaryKey());
    }

    public function testAssetsTableHasExpectedAssociations(): void
    {
        $table = new AssetsTable();
        $this->assertTrue($table->hasAssociation('AssetTypes'));
        $this->assertTrue($table->hasAssociation('ParentAssets'));
        $this->assertTrue($table->hasAssociation('ChildAssets'));
        $this->assertTrue($table->hasAssociation('AssetStorage'));
        $this->assertTrue($table->hasAssociation('FileStorageRows'));
        $this->assertTrue($table->hasAssociation('MetaInfos'));
        $this->assertTrue($table->hasAssociation('Attachments'));
        $this->assertTrue($table->hasAssociation('AssetFieldValues'));
        $this->assertTrue($table->hasAssociation('MetadataTemplateAssignments'));
    }

    public function testAssetsTableValidatorRequiresName(): void
    {
        $table = new AssetsTable();
        $errors = $table->getValidator()->validate(['asset_type_id' => 1, 'user_id' => 1]);
        $this->assertArrayHasKey('name', $errors);
    }

    public function testAssetsTableValidatorRequiresAssetTypeId(): void
    {
        $table = new AssetsTable();
        $errors = $table->getValidator()->validate(['name' => 'Test Asset', 'user_id' => 1]);
        $this->assertArrayHasKey('asset_type_id', $errors);
    }

    // -----------------------------------------------------------------
    // AssetTypesTable
    // -----------------------------------------------------------------

    public function testAssetTypesTableLoads(): void
    {
        $table = new AssetTypesTable();
        $this->assertInstanceOf(AssetTypesTable::class, $table);
        $this->assertSame('asset_types', $table->getTable());
        $this->assertSame('name', $table->getDisplayField());
    }

    public function testAssetTypesTableHasAssetsAssociation(): void
    {
        $table = new AssetTypesTable();
        $this->assertTrue($table->hasAssociation('Assets'));
    }

    public function testAssetTypesTableValidatorRequiresFields(): void
    {
        $table = new AssetTypesTable();
        $errors = $table->getValidator()->validate([]);
        $this->assertArrayHasKey('category', $errors);
        $this->assertArrayHasKey('name', $errors);
        $this->assertArrayHasKey('description', $errors);
    }

    // -----------------------------------------------------------------
    // AttachmentsTable
    // -----------------------------------------------------------------

    public function testAttachmentsTableLoads(): void
    {
        $table = new AttachmentsTable();
        $this->assertInstanceOf(AttachmentsTable::class, $table);
        $this->assertSame('attachments', $table->getTable());
    }

    public function testAttachmentsTableHasAssetsAssociation(): void
    {
        $table = new AttachmentsTable();
        $this->assertTrue($table->hasAssociation('Assets'));
    }

    public function testAttachmentsTableDefinesCanonicalModelConstants(): void
    {
        $this->assertSame('LexicalEntries', AttachmentsTable::ATTACHMENT_MODEL_LEXICAL_ENTRY);
        $this->assertSame('Senses', AttachmentsTable::ATTACHMENT_MODEL_SENSE);
        $this->assertSame('Forms', AttachmentsTable::ATTACHMENT_MODEL_FORM);
        $this->assertSame('LinguisticDescriptions', AttachmentsTable::ATTACHMENT_MODEL_LINGUISTIC_DESC);
        $this->assertSame('UsageExamples', AttachmentsTable::ATTACHMENT_MODEL_USAGE_EXAMPLE);
    }

    public function testAttachmentsTableModelsListContainsAllConstants(): void
    {
        $this->assertContains(AttachmentsTable::ATTACHMENT_MODEL_LEXICAL_ENTRY, AttachmentsTable::ATTACHMENT_MODELS);
        $this->assertContains(AttachmentsTable::ATTACHMENT_MODEL_SENSE, AttachmentsTable::ATTACHMENT_MODELS);
        $this->assertContains(AttachmentsTable::ATTACHMENT_MODEL_FORM, AttachmentsTable::ATTACHMENT_MODELS);
        $this->assertContains(AttachmentsTable::ATTACHMENT_MODEL_LINGUISTIC_DESC, AttachmentsTable::ATTACHMENT_MODELS);
        $this->assertContains(AttachmentsTable::ATTACHMENT_MODEL_USAGE_EXAMPLE, AttachmentsTable::ATTACHMENT_MODELS);
    }

    public function testAttachmentsTableValidatorRejectsUnknownModel(): void
    {
        $table = new AttachmentsTable();
        $errors = $table->getValidator()->validate([
            'asset_id'    => 1,
            'model'       => 'UnknownModel',
            'foreign_key' => 42,
        ]);
        $this->assertArrayHasKey('model', $errors);
    }

    public function testAttachmentsTableValidatorAcceptsLexicalEntryModel(): void
    {
        $table = new AttachmentsTable();
        $errors = $table->getValidator()->validate([
            'asset_id'    => 1,
            'model'       => AttachmentsTable::ATTACHMENT_MODEL_LEXICAL_ENTRY,
            'foreign_key' => 42,
        ]);
        $this->assertArrayNotHasKey('model', $errors);
    }

    public function testAttachmentsTableValidatorAcceptsLegacyLexicalEntryAlias(): void
    {
        $table = new AttachmentsTable();
        $errors = $table->getValidator()->validate([
            'asset_id'    => 1,
            'model'       => 'Words',
            'foreign_key' => 42,
        ]);
        $this->assertArrayNotHasKey('model', $errors);
    }

    public function testAttachmentsTableNormalizesLegacyAliasesToCanonicalModels(): void
    {
        $this->assertSame(
            AttachmentsTable::ATTACHMENT_MODEL_LEXICAL_ENTRY,
            AttachmentsTable::normalizeAttachmentModel('Words')
        );
        $this->assertSame(
            AttachmentsTable::ATTACHMENT_MODEL_LEXICAL_ENTRY,
            AttachmentsTable::normalizeAttachmentModel('LanguageDictionary.LexicalEntries')
        );
        $this->assertSame(
            AttachmentsTable::ATTACHMENT_MODEL_SENSE,
            AttachmentsTable::normalizeAttachmentModel('EntrySense')
        );
        $this->assertSame(
            AttachmentsTable::ATTACHMENT_MODEL_LINGUISTIC_DESC,
            AttachmentsTable::normalizeAttachmentModel('LemonTools.LinguisticDescriptions')
        );
    }

    public function testAttachmentsTableCanResolveTableAliasToAttachmentModelAliases(): void
    {
        $aliases = AttachmentsTable::getModelAliasesForTableAlias('LanguageDictionary.LexicalEntries');

        $this->assertContains('LexicalEntries', $aliases);
        $this->assertContains('Words', $aliases);
        $this->assertContains('LanguageDictionary.LexicalEntries', $aliases);
    }

    public function testAttachmentsTableCanResolveTargetTableNameForAlias(): void
    {
        $this->assertSame(
            'lexical_entries',
            AttachmentsTable::getTargetTableNameForModel('Words')
        );
        $this->assertSame(
            'senses',
            AttachmentsTable::getTargetTableNameForModel('Senses')
        );
    }

    public function testAttachmentsTableValidatorRequiresModelPresence(): void
    {
        $table = new AttachmentsTable();
        $errors = $table->getValidator()->validate(['asset_id' => 1, 'foreign_key' => 1]);
        $this->assertArrayHasKey('model', $errors);
    }

    // -----------------------------------------------------------------
    // MetaInfosTable
    // -----------------------------------------------------------------

    public function testMetaInfosTableLoads(): void
    {
        $table = new MetaInfosTable();
        $this->assertInstanceOf(MetaInfosTable::class, $table);
        $this->assertSame('meta_infos', $table->getTable());
    }

    public function testMetaInfosTableHasAssetsAssociation(): void
    {
        $table = new MetaInfosTable();
        $this->assertTrue($table->hasAssociation('Assets'));
    }

    public function testMetaInfosTableDefinesLayerSections(): void
    {
        $this->assertSame('extracted', MetaInfosTable::SECTION_EXTRACTED);
        $this->assertSame('free_form', MetaInfosTable::SECTION_FREE_FORM);
        $this->assertSame('template', MetaInfosTable::SECTION_TEMPLATE);
    }

    public function testMetaInfosTableValidatorRequiresNameAndValue(): void
    {
        $table = new MetaInfosTable();
        $errors = $table->getValidator()->validate(['asset_id' => 1]);
        $this->assertArrayHasKey('name', $errors);
        $this->assertArrayHasKey('value', $errors);
    }

    // -----------------------------------------------------------------
    // AssetStorageTable
    // -----------------------------------------------------------------

    public function testAssetStorageTableLoads(): void
    {
        $table = new AssetStorageTable();
        $this->assertInstanceOf(AssetStorageTable::class, $table);
        $this->assertSame('asset_storage', $table->getTable());
    }

    public function testAssetStorageTableHasAssetsAssociation(): void
    {
        $table = new AssetStorageTable();
        $this->assertTrue($table->hasAssociation('Assets'));
    }

    public function testAssetStorageTableDefinesAdapterConstants(): void
    {
        $this->assertSame('local', AssetStorageTable::ADAPTER_LOCAL);
        $this->assertSame('s3', AssetStorageTable::ADAPTER_S3);
        $this->assertContains(AssetStorageTable::ADAPTER_LOCAL, AssetStorageTable::ADAPTERS);
    }

    public function testAssetStorageTableValidatorRequiresAdapterPathFilename(): void
    {
        $table = new AssetStorageTable();
        $errors = $table->getValidator()->validate(['asset_id' => 1]);
        $this->assertArrayHasKey('adapter', $errors);
        $this->assertArrayHasKey('path', $errors);
        $this->assertArrayHasKey('filename', $errors);
    }

    public function testAssetStorageTableValidatorRejectsUnknownAdapter(): void
    {
        $table = new AssetStorageTable();
        $errors = $table->getValidator()->validate([
            'asset_id' => 1,
            'adapter'  => 'ftp',
            'path'     => '/files',
            'filename' => 'test.jpg',
        ]);
        $this->assertArrayHasKey('adapter', $errors);
    }

    public function testAssetStorageTableValidatorAcceptsLocalAdapter(): void
    {
        $table = new AssetStorageTable();
        $errors = $table->getValidator()->validate([
            'asset_id' => 1,
            'adapter'  => AssetStorageTable::ADAPTER_LOCAL,
            'path'     => '/files/2026',
            'filename' => 'photo.jpg',
        ]);
        $this->assertArrayNotHasKey('adapter', $errors);
        $this->assertArrayNotHasKey('path', $errors);
        $this->assertArrayNotHasKey('filename', $errors);
    }

    // -----------------------------------------------------------------
    // FileStorageTable
    // -----------------------------------------------------------------

    public function testFileStorageTableLoads(): void
    {
        $table = new FileStorageTable();
        $this->assertInstanceOf(FileStorageTable::class, $table);
        $this->assertSame('file_storage', $table->getTable());
        $this->assertSame('filename', $table->getDisplayField());
    }

    public function testFileStorageTableDefinesSupportedAssetModels(): void
    {
        $this->assertContains(FileStorageTable::ATTACHMENT_MODEL_ASSETS, FileStorageTable::ASSET_MODELS);
        $this->assertContains(FileStorageTable::ATTACHMENT_MODEL_IMAGE_ASSET, FileStorageTable::ASSET_MODELS);
        $this->assertContains(FileStorageTable::ATTACHMENT_MODEL_FILE_ASSET, FileStorageTable::ASSET_MODELS);
        $this->assertContains(FileStorageTable::ATTACHMENT_MODEL_MEDIA_ASSET, FileStorageTable::ASSET_MODELS);
        $this->assertContains(FileStorageTable::ATTACHMENT_MODEL_DOCUMENT_ASSET, FileStorageTable::ASSET_MODELS);
    }

    public function testFileStorageTableValidatorRequiresIdAndFilenameOnCreate(): void
    {
        $table = new FileStorageTable();
        $errors = $table->getValidator()->validate([]);
        $this->assertArrayHasKey('id', $errors);
        $this->assertArrayHasKey('filename', $errors);
    }

    // -----------------------------------------------------------------
    // Metadata template tables (skeletons)
    // -----------------------------------------------------------------

    public function testMetadataTemplatesTableLoads(): void
    {
        $table = new MetadataTemplatesTable();
        $this->assertSame('metadata_templates', $table->getTable());
        $this->assertTrue($table->hasAssociation('MetadataFields'));
    }

    public function testMetadataFieldsTableLoadsAndDefinesFieldTypes(): void
    {
        $table = new MetadataFieldsTable();
        $this->assertSame('metadata_fields', $table->getTable());
        $this->assertTrue($table->hasAssociation('MetadataTemplates'));
        $this->assertTrue($table->hasAssociation('MetadataFieldOptions'));
        $this->assertContains('date', MetadataFieldsTable::FIELD_TYPES);
        $this->assertContains('contributor', MetadataFieldsTable::FIELD_TYPES);
    }

    public function testMetadataFieldOptionsTableLoads(): void
    {
        $table = new MetadataFieldOptionsTable();
        $this->assertSame('metadata_field_options', $table->getTable());
        $this->assertTrue($table->hasAssociation('MetadataFields'));
    }

    public function testMetadataTemplateAssignmentsTableLoads(): void
    {
        $table = new MetadataTemplateAssignmentsTable();
        $this->assertSame('metadata_template_assignments', $table->getTable());
        $this->assertTrue($table->hasAssociation('Assets'));
        $this->assertTrue($table->hasAssociation('MetadataTemplates'));
    }

    public function testAssetFieldValuesTableLoads(): void
    {
        $table = new AssetFieldValuesTable();
        $this->assertSame('asset_field_values', $table->getTable());
        $this->assertTrue($table->hasAssociation('Assets'));
        $this->assertTrue($table->hasAssociation('MetadataFields'));
    }
}
