<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class AssetFieldValuesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('asset_field_values');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Assets', [
            'foreignKey' => 'asset_id',
            'className' => 'DigitalAssetManager.Assets',
        ]);
        $this->belongsTo('MetadataFields', [
            'foreignKey' => 'metadata_field_id',
            'className' => 'DigitalAssetManager.MetadataFields',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('asset_id')
            ->notEmptyString('asset_id');

        $validator
            ->integer('metadata_field_id')
            ->notEmptyString('metadata_field_id');

        $validator
            ->scalar('value_text')
            ->allowEmptyString('value_text');

        $validator
            ->numeric('value_number')
            ->allowEmptyString('value_number');

        $validator
            ->date('value_date')
            ->allowEmptyDate('value_date');

        $validator
            ->boolean('value_boolean')
            ->allowEmptyString('value_boolean');

        $validator
            ->integer('value_contributor_id')
            ->allowEmptyString('value_contributor_id');

        $validator
            ->scalar('value_reference_model')
            ->maxLength('value_reference_model', 255)
            ->allowEmptyString('value_reference_model');

        $validator
            ->integer('value_reference_id')
            ->allowEmptyString('value_reference_id');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('asset_id', 'Assets'));
        $rules->add($rules->existsIn('metadata_field_id', 'MetadataFields'));

        return $rules;
    }
}
