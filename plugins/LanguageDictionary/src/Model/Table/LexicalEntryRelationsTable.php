<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class LexicalEntryRelationsTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('lexical_entry_relations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('SourceLexicalEntries', [
            'foreignKey' => 'source_lexical_entry_id',
            'className' => 'LanguageDictionary.LexicalEntries',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('TargetLexicalEntries', [
            'foreignKey' => 'target_lexical_entry_id',
            'className' => 'LanguageDictionary.LexicalEntries',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('source_lexical_entry_id')
            ->requirePresence('source_lexical_entry_id', 'create')
            ->notEmptyString('source_lexical_entry_id');

        $validator
            ->integer('target_lexical_entry_id')
            ->requirePresence('target_lexical_entry_id', 'create')
            ->notEmptyString('target_lexical_entry_id');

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
        $rules->add($rules->existsIn('source_lexical_entry_id', 'SourceLexicalEntries'));
        $rules->add($rules->existsIn('target_lexical_entry_id', 'TargetLexicalEntries'));
        $rules->add($rules->isUnique([
            'source_lexical_entry_id',
            'target_lexical_entry_id',
            'relation_type_id',
        ], ['allowMultipleNulls' => true]), ['errorField' => 'target_lexical_entry_id']);

        return $rules;
    }
}
