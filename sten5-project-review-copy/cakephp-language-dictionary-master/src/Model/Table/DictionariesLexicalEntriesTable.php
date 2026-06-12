<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DictionariesLexicalEntries Model
 *
 * @property \LanguageDictionary\Model\Table\DictionariesTable|\Cake\ORM\Association\BelongsTo $Dictionaries
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable|\Cake\ORM\Association\BelongsTo $LexicalEntries
 *
 * @method \LanguageDictionary\Model\Entity\DictionariesLexicalEntry get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLexicalEntry newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLexicalEntry[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLexicalEntry|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLexicalEntry saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLexicalEntry patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLexicalEntry[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLexicalEntry findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DictionariesLexicalEntriesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('dictionaries_lexical_entries');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Dictionaries', [
            'foreignKey' => 'dictionary_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.Dictionaries'
        ]);
        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', 'create');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['dictionary_id'], 'Dictionaries'));
        $rules->add($rules->existsIn(['lexical_entry_id'], 'LexicalEntries'));

        return $rules;
    }
}
