<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class MetadataFieldsTable extends Table
{
    /**
     * @var list<string>
     */
    public const FIELD_TYPES = [
        'short_text',
        'long_text',
        'number',
        'yes_no',
        'date',
        'partial_date',
        'single_choice',
        'multiple_choice',
        'url',
        'language',
        'contributor',
        'record_reference',
    ];

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('metadata_fields');
        $this->setDisplayField('label');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('MetadataTemplates', [
            'foreignKey' => 'metadata_template_id',
            'className' => 'DigitalAssetManager.MetadataTemplates',
        ]);
        $this->hasMany('MetadataFieldOptions', [
            'foreignKey' => 'metadata_field_id',
            'className' => 'DigitalAssetManager.MetadataFieldOptions',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('metadata_template_id')
            ->notEmptyString('metadata_template_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('label')
            ->maxLength('label', 255)
            ->requirePresence('label', 'create')
            ->notEmptyString('label');

        $validator
            ->scalar('field_type')
            ->requirePresence('field_type', 'create')
            ->notEmptyString('field_type')
            ->inList('field_type', self::FIELD_TYPES);

        $validator
            ->boolean('required')
            ->allowEmptyString('required');

        $validator
            ->boolean('repeatable')
            ->allowEmptyString('repeatable');

        $validator
            ->boolean('searchable')
            ->allowEmptyString('searchable');

        $validator
            ->integer('sort_order')
            ->allowEmptyString('sort_order');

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
