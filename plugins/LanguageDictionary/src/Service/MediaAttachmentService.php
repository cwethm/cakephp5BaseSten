<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Database\Schema\TableSchemaInterface;
use Cake\Datasource\EntityInterface;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use DigitalAssetManager\Model\Table\AttachmentsTable;
use Throwable;

class MediaAttachmentService
{
    use LocatorAwareTrait;

    /**
     * @var array<string, array{table: string, idField: string, model: string}>
     */
    private const TARGETS = [
        'entry' => [
            'table' => 'LanguageDictionary.LexicalEntries',
            'idField' => 'id',
            'model' => AttachmentsTable::ATTACHMENT_MODEL_LEXICAL_ENTRY,
        ],
        'sense' => [
            'table' => 'LanguageDictionary.Senses',
            'idField' => 'id',
            'model' => AttachmentsTable::ATTACHMENT_MODEL_SENSE,
        ],
        // Form and usage-example targets are intentionally unsupported until DAM model constants exist.
        'form' => [
            'table' => 'LanguageDictionary.Forms',
            'idField' => 'id',
            'model' => '',
        ],
        'example' => [
            'table' => 'LanguageDictionary.UsageExamples',
            'idField' => 'id',
            'model' => '',
        ],
    ];

    private const ALLOWED_FIELDS = [
        'asset_id',
        'type',
        'active',
    ];

    /**
     * @param array<string, mixed> $payload
     */
    public function createForEntry(int $entryId, array $payload): EditorWriteResult
    {
        return $this->createForTarget('entry', $entryId, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createForSense(int $senseId, array $payload): EditorWriteResult
    {
        return $this->createForTarget('sense', $senseId, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createForForm(int $formId, array $payload): EditorWriteResult
    {
        return $this->createForTarget('form', $formId, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createForExample(int $exampleId, array $payload): EditorWriteResult
    {
        return $this->createForTarget('example', $exampleId, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function createForTarget(string $targetType, int $targetId, array $payload): EditorWriteResult
    {
        $this->requireTarget($targetType, $targetId);
        try {
            $attachments = $this->attachments();
        } catch (Throwable) {
            return EditorWriteResult::failure(
                $this->attachmentsFallbackEntity(),
                'Attachments are not available in this environment yet.',
            );
        }
        $schema = $attachments->getSchema();

        if (!$schema->hasColumn('model') || !$schema->hasColumn('foreign_key') || !$schema->hasColumn('asset_id')) {
            return EditorWriteResult::failure(
                $attachments->newEmptyEntity(),
                'Attachments are not available in this environment yet.',
            );
        }

        $config = self::TARGETS[$targetType];
        if ($config['model'] === '') {
            $entity = $attachments->newEmptyEntity();
            $entity->setError('asset_id', [
                'unsupportedTarget' => 'Attachments for this target type are not available yet.',
            ]);

            return EditorWriteResult::failure(
                $entity,
                'Attachments for this target type are not available yet.',
            );
        }

        $data = $this->normalizePayload($payload);
        $data['model'] = $config['model'];
        $data['foreign_key'] = $targetId;

        $attachment = $attachments->newEntity($data, [
            'fields' => array_merge(self::ALLOWED_FIELDS, ['model', 'foreign_key']),
            'associated' => [],
        ]);

        if ($attachment->hasErrors()) {
            return EditorWriteResult::failure($attachment, 'The attachment could not be saved.');
        }

        if ($this->assetTypeMismatch($attachment, $schema)) {
            return EditorWriteResult::failure($attachment, 'The selected asset is not compatible with the requested attachment role.');
        }

        try {
            $saved = $attachments->getConnection()->transactional(function () use ($attachments, $attachment): mixed {
                return $attachments->saveOrFail($attachment);
            });
        } catch (Throwable) {
            return EditorWriteResult::failure($attachment, 'The attachment could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The attachment has been saved.');
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function normalizePayload(array $payload): array
    {
        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        $data = EditorPayload::emptyStringsToNull($data, ['asset_id', 'type', 'active']);

        if (array_key_exists('active', $data)) {
            $data['active'] = filter_var((string)$data['active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        }

        return $data;
    }

    /**
     * requireTarget method.
     */
    private function requireTarget(string $targetType, int $targetId): EntityInterface
    {
        $config = self::TARGETS[$targetType] ?? null;
        if ($config === null) {
            throw new RecordNotFoundException('Unknown attachment target type.');
        }

        /** @var \Cake\ORM\Table $table */
        $table = $this->fetchTable($config['table']);

        return $table->get($targetId);
    }

    /**
     * assetTypeMismatch method.
     */
    private function assetTypeMismatch(EntityInterface $attachment, TableSchemaInterface $schema): bool
    {
        $role = $attachment->get('type');
        $assetId = $attachment->get('asset_id');

        if (!is_string($role) || $role === '' || !is_numeric($assetId)) {
            return false;
        }
        if (!$schema->hasColumn('type')) {
            return false;
        }

        $roleLower = strtolower($role);
        $expectsImage = in_array($roleLower, ['image', 'cover_image', 'primary_image'], true);
        $expectsSound = in_array($roleLower, ['sound', 'audio', 'cover_sound', 'primary_sound'], true);
        if (!$expectsImage && !$expectsSound) {
            return false;
        }

        try {
            /** @var \DigitalAssetManager\Model\Table\AssetsTable $assets */
            $assets = $this->fetchTable('DigitalAssetManager.Assets');
            $asset = $assets->find()
                ->where(['Assets.id' => (int)$assetId])
                ->contain(['AssetTypes'])
                ->first();
        } catch (Throwable) {
            return false;
        }

        if ($asset === null) {
            return false;
        }

        $name = strtolower((string)($asset->asset_type->name ?? ''));
        $category = strtolower((string)($asset->asset_type->category ?? ''));
        $isImage = str_contains($name, 'image') || str_contains($category, 'image');
        $isSound = str_contains($name, 'audio') || str_contains($category, 'audio') || str_contains($name, 'sound') || str_contains($category, 'sound');

        return ($expectsImage && !$isImage) || ($expectsSound && !$isSound);
    }

    /**
     * attachmentsFallbackEntity method.
     */
    private function attachmentsFallbackEntity(): EntityInterface
    {
        return $this->fetchTable('LanguageDictionary.LexicalEntries')->newEmptyEntity();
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
