<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AssetStorage Model — SKELETON (no migration yet)
 *
 * Represents the physical file record for a digital asset. One asset has at
 * most one primary storage record. This table does not yet exist in the
 * database; it will be created in the Phase 2 non-destructive migration.
 *
 * Adapter values must come from the ADAPTER_* constants. The initial
 * supported adapter is 'local'. Flysystem v3 integration is a Phase 2 item.
 *
 * This class intentionally does NOT include:
 *   - Filesystem write logic
 *   - Upload handling
 *   - Variant/thumbnail generation
 * Those are Phase 2 items, blocked until a storage service abstraction exists.
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\BelongsTo $Assets
 */
class AssetStorageTable extends Table
{
    /** Local filesystem adapter (default) */
    public const ADAPTER_LOCAL = 'local';

    /** S3-compatible object storage adapter (Phase 2) */
    public const ADAPTER_S3 = 's3';

    /** All currently defined adapter identifiers */
    public const ADAPTERS = [
        self::ADAPTER_LOCAL,
        self::ADAPTER_S3,
    ];

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('asset_storage');
        $this->setDisplayField('filename');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Assets', [
            'foreignKey' => 'asset_id',
            'className'  => 'DigitalAssetManager.Assets',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('asset_id')
            ->notEmptyString('asset_id');

        $validator
            ->scalar('adapter')
            ->maxLength('adapter', 64)
            ->requirePresence('adapter', 'create')
            ->notEmptyString('adapter')
            ->inList('adapter', self::ADAPTERS);

        $validator
            ->scalar('path')
            ->maxLength('path', 512)
            ->requirePresence('path', 'create')
            ->notEmptyString('path');

        $validator
            ->scalar('filename')
            ->maxLength('filename', 255)
            ->requirePresence('filename', 'create')
            ->notEmptyString('filename');

        $validator
            ->scalar('extension')
            ->maxLength('extension', 50)
            ->allowEmptyString('extension');

        $validator
            ->scalar('mime_type')
            ->maxLength('mime_type', 128)
            ->allowEmptyString('mime_type');

        $validator
            ->integer('filesize')
            ->allowEmptyString('filesize');

        $validator
            ->scalar('hash')
            ->maxLength('hash', 64)
            ->allowEmptyString('hash');

        $validator
            ->integer('width')
            ->allowEmptyString('width');

        $validator
            ->integer('height')
            ->allowEmptyString('height');

        $validator
            ->integer('duration')
            ->allowEmptyString('duration');

        $validator
            ->boolean('is_primary')
            ->notEmptyString('is_primary');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('asset_id', 'Assets'));

        return $rules;
    }
}
