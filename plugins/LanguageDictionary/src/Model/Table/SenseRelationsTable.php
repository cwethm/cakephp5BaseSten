<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class SenseRelationsTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('sense_relations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('SourceSenses', [
            'foreignKey' => 'source_sense_id',
            'className' => 'LanguageDictionary.Senses',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('TargetSenses', [
            'foreignKey' => 'target_sense_id',
            'className' => 'LanguageDictionary.Senses',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('source_sense_id')
            ->requirePresence('source_sense_id', 'create')
            ->notEmptyString('source_sense_id');

        $validator
            ->integer('target_sense_id')
            ->requirePresence('target_sense_id', 'create')
            ->notEmptyString('target_sense_id');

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
        $rules->add($rules->existsIn('source_sense_id', 'SourceSenses'));
        $rules->add($rules->existsIn('target_sense_id', 'TargetSenses'));
        $rules->add($rules->isUnique([
            'source_sense_id',
            'target_sense_id',
            'relation_type_id',
        ], ['allowMultipleNulls' => true]), ['errorField' => 'target_sense_id']);

        return $rules;
    }
}
