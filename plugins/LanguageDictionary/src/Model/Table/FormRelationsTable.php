<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class FormRelationsTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('form_relations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('SourceForms', [
            'foreignKey' => 'source_form_id',
            'className' => 'LanguageDictionary.Forms',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('TargetForms', [
            'foreignKey' => 'target_form_id',
            'className' => 'LanguageDictionary.Forms',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('source_form_id')
            ->requirePresence('source_form_id', 'create')
            ->notEmptyString('source_form_id');

        $validator
            ->integer('target_form_id')
            ->requirePresence('target_form_id', 'create')
            ->notEmptyString('target_form_id');

        $validator
            ->integer('relation_type_id')
            ->allowEmptyString('relation_type_id');

        $validator
            ->integer('confidence_status_id')
            ->allowEmptyString('confidence_status_id');

        $validator
            ->integer('source_id')
            ->allowEmptyString('source_id');

        $validator
            ->scalar('note')
            ->allowEmptyString('note');

        $validator
            ->integer('lock_version')
            ->allowEmptyString('lock_version')
            ->greaterThan('lock_version', 0);

        return $validator;
    }

    /**
     * buildRules method.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('source_form_id', 'SourceForms'));
        $rules->add($rules->existsIn('target_form_id', 'TargetForms'));
        $rules->add($rules->isUnique([
            'source_form_id',
            'target_form_id',
            'relation_type_id',
        ], ['allowMultipleNulls' => true]), ['errorField' => 'target_form_id']);

        return $rules;
    }
}
