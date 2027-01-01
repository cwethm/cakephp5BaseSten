<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Dictionaries Model
 *
 * A dictionary groups lexical entries under a name and one or more languages.
 *
 * Associations (skeleton):
 *
 * @property \LanguageDictionary\Model\Table\LanguagesTable $Languages
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable $LexicalEntries
 */
class DictionariesTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('dictionaries');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsToMany('Languages', [
            'foreignKey' => 'dictionary_id',
            'targetForeignKey' => 'language_id',
            'joinTable' => 'dictionaries_languages',
            'className' => 'LanguageDictionary.Languages',
        ]);
        $this->belongsToMany('LexicalEntries', [
            'foreignKey' => 'dictionary_id',
            'targetForeignKey' => 'lexical_entry_id',
            'joinTable' => 'dictionaries_lexical_entries',
            'className' => 'LanguageDictionary.LexicalEntries',
        ]);
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        return $validator;
    }

    /**
     * buildRules method.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['name']), ['errorField' => 'name']);

        return $rules;
    }
}
