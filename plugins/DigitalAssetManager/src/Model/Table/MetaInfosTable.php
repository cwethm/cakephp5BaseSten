<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\Datasource\EntityInterface;
use Cake\ORM\Query\SelectQuery;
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
    public const SECTION_EXTRACTED = 'extracted';
    public const SECTION_FREE_FORM = 'free_form';
    public const SECTION_TEMPLATE = 'template';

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

    public function findFreeForm(SelectQuery $query): SelectQuery
    {
        return $query->where(['MetaInfos.section' => self::SECTION_FREE_FORM]);
    }

    public function findTemplateValues(SelectQuery $query): SelectQuery
    {
        return $query->where(['MetaInfos.section' => self::SECTION_TEMPLATE]);
    }

    public function upsertFreeForm(int $assetId, string $name, string $value): EntityInterface
    {
        $existing = $this->find()
            ->where([
                'asset_id' => $assetId,
                'name' => $name,
                'section' => self::SECTION_FREE_FORM,
            ])
            ->first();

        if ($existing === null) {
            $existing = $this->newEntity([
                'asset_id' => $assetId,
                'name' => $name,
                'section' => self::SECTION_FREE_FORM,
                'value' => $value,
            ]);
        } else {
            $existing = $this->patchEntity($existing, ['value' => $value]);
        }

        $saved = $this->save($existing);
        if ($saved === false) {
            throw new \RuntimeException('Failed to save free-form metadata.');
        }

        return $saved;
    }
}
