<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Senses Model
 *
 * A sense captures one meaning / definition of a lexical entry.
 * A single entry (e.g. "bank") can have many senses.
 *
 * Associations (skeleton):
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable&\Cake\ORM\Association\BelongsTo $LexicalEntries
 */
class SensesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('senses');
        $this->setDisplayField('definition');
        $this->setPrimaryKey('id');

        $this->addBehavior('DigitalAssetManager.Attachable', [
            'model' => 'Senses',
        ]);
        $this->addBehavior('Timestamp');

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'className'  => 'LanguageDictionary.LexicalEntries',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('lexical_entry_id')
            ->notEmptyString('lexical_entry_id');

        $validator
            ->scalar('definition')
            ->allowEmptyString('definition');

        $validator
            ->integer('order')
            ->allowEmptyString('order');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('lexical_entry_id', 'LexicalEntries'));
        return $rules;
    }
}
