<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class FormPropertyAssignmentsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('form_property_assignments');
        $this->setDisplayField('property_uri');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Forms', [
            'foreignKey' => 'form_id',
            'className' => 'LanguageDictionary.Forms',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('form_id')
            ->requirePresence('form_id', 'create')
            ->notEmptyString('form_id');

        $validator
            ->scalar('property_uri')
            ->maxLength('property_uri', 512)
            ->requirePresence('property_uri', 'create')
            ->notEmptyString('property_uri');

        $validator
            ->scalar('value_uri')
            ->maxLength('value_uri', 512)
            ->allowEmptyString('value_uri');

        $validator
            ->scalar('literal_value')
            ->allowEmptyString('literal_value');

        $validator
            ->scalar('literal_language_tag')
            ->maxLength('literal_language_tag', 35)
            ->allowEmptyString('literal_language_tag');

        $validator
            ->scalar('datatype_uri')
            ->maxLength('datatype_uri', 512)
            ->allowEmptyString('datatype_uri');

        $validator
            ->integer('source_id')
            ->allowEmptyString('source_id');

        $validator
            ->integer('lock_version')
            ->allowEmptyString('lock_version')
            ->greaterThan('lock_version', 0);

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('form_id', 'Forms'));

        return $rules;
    }
}
