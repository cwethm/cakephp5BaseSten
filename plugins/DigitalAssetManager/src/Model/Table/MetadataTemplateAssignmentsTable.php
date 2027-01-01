<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class MetadataTemplateAssignmentsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('metadata_template_assignments');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Assets', [
            'foreignKey' => 'asset_id',
            'className' => 'DigitalAssetManager.Assets',
        ]);
        $this->belongsTo('MetadataTemplates', [
            'foreignKey' => 'metadata_template_id',
            'className' => 'DigitalAssetManager.MetadataTemplates',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('asset_id')
            ->allowEmptyString('asset_id');

        $validator
            ->integer('asset_type_id')
            ->allowEmptyString('asset_type_id');

        $validator
            ->integer('user_group_id')
            ->allowEmptyString('user_group_id');

        $validator
            ->integer('metadata_template_id')
            ->notEmptyString('metadata_template_id');

        $validator
            ->boolean('active')
            ->allowEmptyString('active');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('metadata_template_id', 'MetadataTemplates'));

        return $rules;
    }
}
