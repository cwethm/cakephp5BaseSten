<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use DigitalAssetManager\Model\Entity\Asset;
use DigitalAssetManager\Model\Entity\AssetType;
use DigitalAssetManager\Model\Entity\Attachment;
use DigitalAssetManager\Model\Table\AttachmentsTable;
use LanguageDictionary\Model\Entity\LexicalEntry;
use LanguageDictionary\Model\Table\LexicalEntriesTable;
use Throwable;

class PrimaryMediaService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'primary_image_attachment_id',
        'primary_sound_attachment_id',
        'lock_version',
    ];

    /**
     * @param array<string, mixed> $payload
     */
    public function update(int $entryId, array $payload): EditorWriteResult
    {
        $entries = $this->entries();
        $entry = $entries->get($entryId);
        if (!$entry instanceof LexicalEntry) {
            throw new RecordNotFoundException('Lexical entry not found in the requested scope.');
        }

        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        $data = EditorPayload::emptyStringsToNull($data, self::ALLOWED_FIELDS);

        $entry = $entries->patchEntity($entry, $data, [
            'fields' => self::ALLOWED_FIELDS,
            'associated' => [],
        ]);

        if ($entry->hasErrors()) {
            return EditorWriteResult::failure($entry, 'Primary media could not be updated.');
        }

        try {
            $attachments = $this->attachments();
        } catch (Throwable) {
            $entry->setError('primary_image_attachment_id', ['unavailable' => 'Attachments are not available in this environment yet.']);

            return EditorWriteResult::failure($entry, 'Primary media could not be updated.');
        }
        if (!$this->validatePrimaryAttachment($entry, 'primary_image_attachment_id', 'image', $attachments)) {
            return EditorWriteResult::failure($entry, 'Primary media could not be updated.');
        }
        if (!$this->validatePrimaryAttachment($entry, 'primary_sound_attachment_id', 'sound', $attachments)) {
            return EditorWriteResult::failure($entry, 'Primary media could not be updated.');
        }

        $saved = $entries->save($entry, ['associated' => []]);
        if ($saved === false) {
            return EditorWriteResult::failure($entry, 'Primary media could not be updated.');
        }

        return EditorWriteResult::success($saved, 'Primary media has been updated.');
    }

    /**
     * validatePrimaryAttachment method.
     */
    private function validatePrimaryAttachment(
        LexicalEntry $entry,
        string $field,
        string $expectedType,
        AttachmentsTable $attachments,
    ): bool {
        $value = $entry->get($field);
        if ($value === null || $value === '') {
            return true;
        }
        if (!is_numeric($value)) {
            $entry->setError($field, ['invalid' => 'Please select a valid attachment.']);

            return false;
        }

        $attachment = $attachments->find()
            ->where([
                'Attachments.id' => (int)$value,
                'Attachments.model' => AttachmentsTable::ATTACHMENT_MODEL_LEXICAL_ENTRY,
                'Attachments.foreign_key' => (int)$entry->id,
            ])
            ->first();

        if (!$attachment instanceof Attachment) {
            $entry->setError($field, ['ownership' => 'The selected attachment does not belong to this lexical entry.']);

            return false;
        }

        if (!$this->matchesExpectedType($attachment, $expectedType)) {
            $entry->setError($field, ['incompatible' => 'The selected attachment type is incompatible.']);

            return false;
        }

        return true;
    }

    /**
     * matchesExpectedType method.
     */
    private function matchesExpectedType(Attachment $attachment, string $expectedType): bool
    {
        $role = strtolower((string)($attachment->type ?? ''));
        $imageRoles = ['image', 'cover_image', 'primary_image'];
        $soundRoles = ['sound', 'audio', 'cover_sound', 'primary_sound'];

        if ($expectedType === 'image') {
            if (in_array($role, $imageRoles, true)) {
                return true;
            }

            if (in_array($role, $soundRoles, true)) {
                return false;
            }

            return $this->resolveFromAssetType($attachment, 'image');
        }

        if ($expectedType === 'sound') {
            if (in_array($role, $soundRoles, true)) {
                return true;
            }

            if (in_array($role, $imageRoles, true)) {
                return false;
            }

            return $this->resolveFromAssetType($attachment, 'sound');
        }

        return false;
    }

    /**
     * resolveFromAssetType method.
     */
    private function resolveFromAssetType(Attachment $attachment, string $expectedType): bool
    {
        try {
            $attachmentWithAsset = $this->attachments()->find()
                ->where(['Attachments.id' => (int)$attachment->id])
                ->contain(['Assets.AssetTypes'])
                ->first();
        } catch (Throwable) {
            return false;
        }

        if (!$attachmentWithAsset instanceof Attachment) {
            return false;
        }

        $asset = $attachmentWithAsset->get('asset');
        if (!$asset instanceof Asset) {
            return false;
        }

        $assetType = $asset->get('asset_type');
        if (!$assetType instanceof AssetType) {
            return false;
        }

        $assetTypeName = strtolower((string)$assetType->get('name'));
        $assetTypeCategory = strtolower((string)$assetType->get('category'));

        if ($expectedType === 'image') {
            return str_contains($assetTypeName, 'image') || str_contains($assetTypeCategory, 'image');
        }

        return str_contains($assetTypeName, 'audio')
            || str_contains($assetTypeCategory, 'audio')
            || str_contains($assetTypeName, 'sound')
            || str_contains($assetTypeCategory, 'sound');
    }

    /**
     * entries method.
     */
    private function entries(): LexicalEntriesTable
    {
        /** @var \LanguageDictionary\Model\Table\LexicalEntriesTable $table */
        $table = $this->fetchTable('LanguageDictionary.LexicalEntries');

        return $table;
    }

    /**
     * attachments method.
     */
    private function attachments(): AttachmentsTable
    {
        /** @var \DigitalAssetManager\Model\Table\AttachmentsTable $table */
        $table = $this->fetchTable('DigitalAssetManager.Attachments');

        return $table;
    }
}
