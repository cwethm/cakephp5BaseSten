<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LexicalEntries Model
 *
 * A lexical entry is a single headword / lemma in a given language.
 * It can have multiple Forms (inflections) and multiple Senses (meanings).
 *
 * Associations (skeleton):
 * @property \LanguageDictionary\Model\Table\LanguagesTable&\Cake\ORM\Association\BelongsTo $Languages
 * @property \LanguageDictionary\Model\Table\FormsTable&\Cake\ORM\Association\HasMany $Forms
 * @property \LanguageDictionary\Model\Table\SensesTable&\Cake\ORM\Association\HasMany $Senses
 * @property \LanguageDictionary\Model\Table\DictionariesTable&\Cake\ORM\Association\BelongsToMany $Dictionaries
 */
class LexicalEntriesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('lexical_entries');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('DigitalAssetManager.Attachable', [
            'model' => 'LexicalEntries',
        ]);
        $this->addBehavior('Timestamp');

        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className'  => 'LanguageDictionary.Languages',
        ]);
        $this->hasMany('Forms', [
            'foreignKey' => 'lexical_entry_id',
            'className'  => 'LanguageDictionary.Forms',
        ]);
        $this->hasMany('Senses', [
            'foreignKey' => 'lexical_entry_id',
            'className'  => 'LanguageDictionary.Senses',
        ]);
        $this->belongsToMany('Dictionaries', [
            'foreignKey'       => 'lexical_entry_id',
            'targetForeignKey' => 'dictionary_id',
            'joinTable'        => 'dictionaries_lexical_entries',
            'className'        => 'LanguageDictionary.Dictionaries',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->integer('language_id')
            ->notEmptyString('language_id');

        $validator
            ->scalar('part_of_speech')
            ->maxLength('part_of_speech', 50)
            ->allowEmptyString('part_of_speech');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('language_id', 'Languages'));
        return $rules;
    }
}
