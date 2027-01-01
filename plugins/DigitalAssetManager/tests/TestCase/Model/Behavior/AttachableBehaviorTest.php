<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Model\Behavior;

use DigitalAssetManager\Model\Table\AttachmentsTable;
use LanguageDictionary\Model\Table\FormsTable;
use LanguageDictionary\Model\Table\LexicalEntriesTable;
use LanguageDictionary\Model\Table\SensesTable;
use PHPUnit\Framework\TestCase;

class AttachableBehaviorTest extends TestCase
{
    public function testLexicalEntriesTableLoadsAttachableBehaviorWithLegacyAliasSupport(): void
    {
        $table = new LexicalEntriesTable();

        $this->assertTrue($table->behaviors()->has('Attachable'));
        $this->assertTrue($table->hasAssociation('Attachments'));
        $this->assertTrue($table->hasAssociation('AttachedAssets'));

        $behavior = $table->behaviors()->get('Attachable');
        $this->assertSame(
            AttachmentsTable::ATTACHMENT_MODEL_LEXICAL_ENTRY,
            $behavior->getCanonicalAttachmentModel()
        );
        $this->assertContains('Words', $behavior->getAttachmentModelAliases());
    }

    public function testSensesTableLoadsAttachableBehaviorWithLegacyAliasSupport(): void
    {
        $table = new SensesTable();

        $this->assertTrue($table->behaviors()->has('Attachable'));
        $this->assertTrue($table->hasAssociation('Attachments'));
        $this->assertTrue($table->hasAssociation('AttachedAssets'));

        $behavior = $table->behaviors()->get('Attachable');
        $this->assertSame(
            AttachmentsTable::ATTACHMENT_MODEL_SENSE,
            $behavior->getCanonicalAttachmentModel()
        );
        $this->assertContains('EntrySense', $behavior->getAttachmentModelAliases());
    }

    public function testFormsTableLoadsAttachableBehavior(): void
    {
        $table = new FormsTable();

        $this->assertTrue($table->behaviors()->has('Attachable'));
        $this->assertTrue($table->hasAssociation('Attachments'));
        $this->assertTrue($table->hasAssociation('AttachedAssets'));

        $behavior = $table->behaviors()->get('Attachable');
        $this->assertSame(
            AttachmentsTable::ATTACHMENT_MODEL_FORM,
            $behavior->getCanonicalAttachmentModel()
        );
    }
}
