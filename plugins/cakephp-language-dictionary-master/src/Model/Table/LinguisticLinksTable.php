<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LinguisticLinks Model
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable|\Cake\ORM\Association\BelongsTo $LexicalEntries
 * @property \LanguageDictionary\Model\Table\FksTable|\Cake\ORM\Association\BelongsTo $Fks
 * @property \LanguageDictionary\Model\Table\LemonAttributesTable|\Cake\ORM\Association\BelongsTo $LemonAttributes
 *
 * @method \LanguageDictionary\Model\Entity\LinguisticLink get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticLink newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticLink[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticLink|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticLink saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticLink patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticLink[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticLink findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LinguisticLinksTable extends Table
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

        $this->setTable('linguistic_links');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
        $this->belongsTo('Fks', [
            'foreignKey' => 'fk_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.Fks'
        ]);
        $this->belongsTo('LemonAttributes', [
            'foreignKey' => 'lemon_attribute_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LemonAttributes'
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
            ->scalar('LinkedModel')
            ->maxLength('LinkedModel', 37)
            ->allowEmptyString('LinkedModel');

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
        $rules->add($rules->existsIn(['lexical_entry_id'], 'LexicalEntries'));
        $rules->add($rules->existsIn(['fk_id'], 'Fks'));
        $rules->add($rules->existsIn(['lemon_attribute_id'], 'LemonAttributes'));

        return $rules;
    }
}
