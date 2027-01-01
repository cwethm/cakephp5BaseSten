<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Forms Model
 *
 * A form is a surface/inflected realisation of a lexical entry in a given language
 * (e.g. "ran" is a form of "run").  It may also carry LinguisticDescriptions.
 *
 * Associations (skeleton):
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable&\Cake\ORM\Association\BelongsTo $LexicalEntries
 * @property \LanguageDictionary\Model\Table\LanguagesTable&\Cake\ORM\Association\BelongsTo $Languages
 */
class FormsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('forms');
        $this->setDisplayField('written_rep');
        $this->setPrimaryKey('id');

        $this->addBehavior('DigitalAssetManager.Attachable', [
            'model' => 'Forms',
        ]);
        $this->addBehavior('Timestamp');

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'className'  => 'LanguageDictionary.LexicalEntries',
        ]);
        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className'  => 'LanguageDictionary.Languages',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('lexical_entry_id')
            ->notEmptyString('lexical_entry_id');

        $validator
            ->scalar('written_rep')
            ->maxLength('written_rep', 255)
            ->requirePresence('written_rep', 'create')
            ->notEmptyString('written_rep');

        $validator
            ->scalar('form_type')
            ->maxLength('form_type', 50)
            ->allowEmptyString('form_type');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('lexical_entry_id', 'LexicalEntries'));
        return $rules;
    }
}
