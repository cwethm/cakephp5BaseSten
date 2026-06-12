<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * MetaInfos Model
 *
 * Stores arbitrary key/value metadata extracted from or associated with a
 * digital asset. Each row has a `name` (predicate), an optional `section`
 * for grouping (e.g. 'EXIF', 'IPTC', 'XMP'), and a `value`.
 *
 * This is the canonical metadata table. The `asset_metadata` table created
 * by migration 20250406053134_CreateAssetMetadata is an orphaned artifact
 * with a different predicate/value schema and no active Table class.
 * See docs/DAM-destructive-migration-audit.md for the audit details.
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\BelongsTo $Assets
 */
class MetaInfosTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('meta_infos');
        $this->setDisplayField('name');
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('section')
            ->maxLength('section', 137)
            ->allowEmptyString('section');

        $validator
            ->scalar('value')
            ->requirePresence('value', 'create')
            ->notEmptyString('value');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('asset_id', 'Assets'));

        return $rules;
    }
}
