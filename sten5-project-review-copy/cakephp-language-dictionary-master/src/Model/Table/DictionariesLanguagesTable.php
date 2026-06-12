<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DictionariesLanguages Model
 *
 * @property \LanguageDictionary\Model\Table\DictionariesTable|\Cake\ORM\Association\BelongsTo $Dictionaries
 * @property \LanguageDictionary\Model\Table\LanguagesTable|\Cake\ORM\Association\BelongsTo $Languages
 *
 * @method \LanguageDictionary\Model\Entity\DictionariesLanguage get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLanguage newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLanguage[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLanguage|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLanguage saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLanguage patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLanguage[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\DictionariesLanguage findOrCreate($search, callable $callback = null, $options = [])
 */
class DictionariesLanguagesTable extends Table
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

        $this->setTable('dictionaries_languages');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Dictionaries', [
            'foreignKey' => 'dictionary_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.Dictionaries'
        ]);
        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.Languages'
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
        $rules->add($rules->existsIn(['language_id'], 'Languages'));

        return $rules;
    }
}
