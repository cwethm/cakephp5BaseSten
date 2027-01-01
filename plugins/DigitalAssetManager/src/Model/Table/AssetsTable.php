<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Assets Model
 *
 * Core table of the DigitalAssetManager plugin. Represents a named, typed
 * digital asset that belongs to a user and optionally has a parent (tree
 * structure). Physical file data is stored in `asset_storage` (see
 * AssetStorageTable). Metadata key/value pairs live in `meta_infos`.
 * Polymorphic references to LanguageDictionary models live in `attachments`.
 *
 * Schema note:
 *   - Engine must be converted MyISAM → InnoDB (Phase 3 migration).
 *   - `privacy_level` column (Phase 2 migration) will replace legacy
 *     `privacylevel` SET type once it has been added non-destructively.
 *   - `public_link` will replace legacy `publicklink` (Phase 2 migration).
 *   - `trashed` soft-delete column will be added in Phase 2 migration.
 *
 * @property \DigitalAssetManager\Model\Table\AssetTypesTable&\Cake\ORM\Association\BelongsTo $AssetTypes
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\BelongsTo $ParentAssets
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\HasMany $ChildAssets
 * @property \DigitalAssetManager\Model\Table\MetaInfosTable&\Cake\ORM\Association\HasMany $MetaInfos
 * @property \DigitalAssetManager\Model\Table\AttachmentsTable&\Cake\ORM\Association\HasMany $Attachments
 * @property \DigitalAssetManager\Model\Table\AssetStorageTable&\Cake\ORM\Association\HasOne $AssetStorage
 * @property \DigitalAssetManager\Model\Table\FileStorageTable&\Cake\ORM\Association\HasMany $FileStorageRows
 * @property \DigitalAssetManager\Model\Table\AssetFieldValuesTable&\Cake\ORM\Association\HasMany $AssetFieldValues
 * @property \DigitalAssetManager\Model\Table\MetadataTemplateAssignmentsTable&\Cake\ORM\Association\HasMany $MetadataTemplateAssignments
 *
 * Phase 2 associations (not yet wired — backing classes unresolved):
 *   - CollectedAssets (tagged sets)
 *   - Attributions / Contributors / Speakers / Performers / Authors / Creators
 *
 * Legacy/dropped associations (kept only as comments):
 *   - ImageAssets, FileAssets, RasterImgAssets, VectorImgAssets, MediaAssets,
 *     DocumentAssets, DataBlobs, AudioAssets — were subtype hasOne tables that
 *     duplicated asset storage data. Replaced by AssetStorage in the canonical
 *     schema. Do NOT re-add without a migration plan.
 *   - FlexFields — orphaned in legacy code; no active Table class.
 */
class AssetsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('assets');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('AssetTypes', [
            'foreignKey' => 'asset_type_id',
            'className'  => 'DigitalAssetManager.AssetTypes',
        ]);

        // Self-referencing tree (parent/child)
        $this->belongsTo('ParentAssets', [
            'className'  => 'DigitalAssetManager.Assets',
            'foreignKey' => 'parent_id',
        ]);
        $this->hasMany('ChildAssets', [
            'className'  => 'DigitalAssetManager.Assets',
            'foreignKey' => 'parent_id',
        ]);

        // Physical file record (one-to-one, created in Phase 2 migration)
        $this->hasOne('AssetStorage', [
            'foreignKey' => 'asset_id',
            'className'  => 'DigitalAssetManager.AssetStorage',
        ]);

        // Metadata key/value pairs extracted from the file
        $this->hasMany('MetaInfos', [
            'foreignKey' => 'asset_id',
            'className'  => 'DigitalAssetManager.MetaInfos',
        ]);

        // Polymorphic references back to LanguageDictionary entities
        $this->hasMany('Attachments', [
            'foreignKey' => 'asset_id',
            'className'  => 'DigitalAssetManager.Attachments',
        ]);

        // Legacy/new file_storage rows (string foreign_key) used while
        // migration to canonical private storage is in progress.
        $this->hasMany('FileStorageRows', [
            'foreignKey' => 'foreign_key',
            'bindingKey' => 'id',
            'className'  => 'DigitalAssetManager.FileStorage',
            'conditions' => [
                'FileStorageRows.model IN' => FileStorageTable::ASSET_MODELS,
            ],
        ]);

        $this->hasMany('AssetFieldValues', [
            'foreignKey' => 'asset_id',
            'className' => 'DigitalAssetManager.AssetFieldValues',
        ]);
        $this->hasMany('MetadataTemplateAssignments', [
            'foreignKey' => 'asset_id',
            'className' => 'DigitalAssetManager.MetadataTemplateAssignments',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->integer('asset_type_id')
            ->requirePresence('asset_type_id', 'create')
            ->notEmptyString('asset_type_id');

        $validator
            ->integer('user_id')
            ->notEmptyString('user_id');

        $validator
            ->scalar('slug')
            ->maxLength('slug', 255)
            ->allowEmptyString('slug');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->scalar('checksum')
            ->maxLength('checksum', 64)
            ->allowEmptyString('checksum');

        $validator
            ->integer('sortorder')
            ->allowEmptyString('sortorder');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('asset_type_id', 'AssetTypes'));

        return $rules;
    }
}
