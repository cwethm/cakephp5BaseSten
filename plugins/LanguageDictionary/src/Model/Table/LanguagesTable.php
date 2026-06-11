<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Languages Model
 *
 * Core lookup table for natural languages (e.g. English, French, Swahili).
 *
 * Associations (skeleton — full wiring added in phase 2):
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable&\Cake\ORM\Association\HasMany $LexicalEntries
 * @property \LanguageDictionary\Model\Table\FormsTable&\Cake\ORM\Association\HasMany $Forms
 * @property \LanguageDictionary\Model\Table\DictionariesTable&\Cake\ORM\Association\BelongsToMany $Dictionaries
 */
class LanguagesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('languages');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('LexicalEntries', [
            'foreignKey' => 'language_id',
            'className'  => 'LanguageDictionary.LexicalEntries',
        ]);
        $this->hasMany('Forms', [
            'foreignKey' => 'language_id',
            'className'  => 'LanguageDictionary.Forms',
        ]);
        $this->belongsToMany('Dictionaries', [
            'foreignKey'       => 'language_id',
            'targetForeignKey' => 'dictionary_id',
            'joinTable'        => 'dictionaries_languages',
            'className'        => 'LanguageDictionary.Dictionaries',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('iso_code')
            ->maxLength('iso_code', 10)
            ->allowEmptyString('iso_code');

        return $validator;
    }
}
