<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Synonyms Model
 *
 * @property \LanguageDictionary\Model\Table\DictionariesTable|\Cake\ORM\Association\BelongsTo $Dictionaries
 * @property \LanguageDictionary\Model\Table\LanguagesTable|\Cake\ORM\Association\BelongsTo $Languages
 * @property \LanguageDictionary\Model\Table\WordsTable|\Cake\ORM\Association\BelongsTo $Words
 *
 * @method \LanguageDictionary\Model\Entity\Synonym get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\Synonym newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Synonym[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Synonym|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Synonym saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Synonym patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Synonym[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Synonym findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SynonymsTable extends Table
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

        $this->setTable('synonyms');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Dictionaries', [
            'foreignKey' => 'dictionary_id',
            'className' => 'LanguageDictionary.Dictionaries'
        ]);
        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages'
        ]);
        $this->belongsTo('Words', [
            'foreignKey' => 'word_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.Words'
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

        $validator
            ->scalar('slug')
            ->maxLength('slug', 255)
            ->allowEmptyString('slug');

        $validator
            ->boolean('approved')
            ->allowEmptyString('approved');

        $validator
            ->boolean('initial_primary')
            ->allowEmptyString('initial_primary');

        $validator
            ->scalar('synonym')
            ->maxLength('synonym', 300)
            ->requirePresence('synonym', 'create')
            ->allowEmptyString('synonym', false);

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmptyString('modified_by');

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
        $rules->add($rules->existsIn(['language_id'], 'Languages'));
        $rules->add($rules->existsIn(['word_id'], 'Words'));

        return $rules;
    }
}
