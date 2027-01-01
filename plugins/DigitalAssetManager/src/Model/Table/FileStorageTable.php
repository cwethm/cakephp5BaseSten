<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use InvalidArgumentException;

/**
 * FileStorage Model
 *
 * Provides read access to `file_storage` rows used to resolve original files.
 */
class FileStorageTable extends Table
{
    public const ADAPTER_LOCAL = 'local';

    public const ATTACHMENT_MODEL_ASSETS = 'Assets';
    public const ATTACHMENT_MODEL_IMAGE_ASSET = 'ImageAsset';
    public const ATTACHMENT_MODEL_FILE_ASSET = 'FileAsset';
    public const ATTACHMENT_MODEL_MEDIA_ASSET = 'MediaAsset';
    public const ATTACHMENT_MODEL_DOCUMENT_ASSET = 'DocumentAsset';

    /**
     * Models used in file_storage to point at DAM asset records.
     *
     * @var list<string>
     */
    public const ASSET_MODELS = [
        self::ATTACHMENT_MODEL_ASSETS,
        self::ATTACHMENT_MODEL_IMAGE_ASSET,
        self::ATTACHMENT_MODEL_FILE_ASSET,
        self::ATTACHMENT_MODEL_MEDIA_ASSET,
        self::ATTACHMENT_MODEL_DOCUMENT_ASSET,
    ];

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('file_storage');
        $this->setDisplayField('filename');
        $this->setPrimaryKey('id');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('id')
            ->maxLength('id', 36)
            ->requirePresence('id', 'create')
            ->notEmptyString('id');

        $validator
            ->scalar('filename')
            ->maxLength('filename', 255)
            ->requirePresence('filename', 'create')
            ->notEmptyString('filename');

        $validator
            ->integer('filesize')
            ->allowEmptyString('filesize');

        $validator
            ->scalar('path')
            ->maxLength('path', 1024)
            ->allowEmptyString('path');

        $validator
            ->scalar('adapter')
            ->maxLength('adapter', 64)
            ->allowEmptyString('adapter');

        $validator
            ->scalar('foreign_key')
            ->maxLength('foreign_key', 36)
            ->allowEmptyString('foreign_key');

        $validator
            ->scalar('model')
            ->maxLength('model', 128)
            ->allowEmptyString('model');

        return $validator;
    }

    /**
     * Finder for rows that can resolve a given DAM asset ID.
     *
     * Usage:
     *   $table->find('forAsset', ['asset_id' => 42]);
     */
    public function findForAsset(SelectQuery $query, array $options): SelectQuery
    {
        if (!array_key_exists('asset_id', $options)) {
            throw new InvalidArgumentException('Missing required option: asset_id');
        }

        $assetId = (int)$options['asset_id'];
        if ($assetId <= 0) {
            throw new InvalidArgumentException('Option asset_id must be a positive integer');
        }

        return $query
            ->where([
                'FileStorage.foreign_key' => (string)$assetId,
                'FileStorage.model IN' => self::ASSET_MODELS,
            ])
            ->orderBy([
                'FileStorage.modified' => 'DESC',
                'FileStorage.created' => 'DESC',
            ]);
    }
}
