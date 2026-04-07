<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FlexFields Model
 *
 * @property \LanguageDictionary\Model\Table\WordsTable|\Cake\ORM\Association\BelongsTo $Words
 * @property \LanguageDictionary\Model\Table\UsersTable|\Cake\ORM\Association\BelongsTo $Users
 *
 * @method \LanguageDictionary\Model\Entity\FlexField get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\FlexField newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\FlexField[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\FlexField|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\FlexField saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\FlexField patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\FlexField[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\FlexField findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FlexFieldsTable extends Table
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

        $this->setTable('flex_fields');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Words', [
            'foreignKey' => 'word_id', 
            'className' => 'LanguageDictionary.Words'
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'className' => 'LanguageDictionary.Users'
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
            ->scalar('flex_key')
            ->maxLength('flex_key', 131)
            ->requirePresence('flex_key', 'create')
            ->allowEmptyString('flex_key', false);

        $validator
            ->scalar('flex_value')
            ->maxLength('flex_value', 255)
            ->requirePresence('flex_value', 'create')
            ->allowEmptyString('flex_value', false);

        $validator
            ->scalar('second_value')
            ->maxLength('second_value', 123)
            ->allowEmptyString('second_value');

        $validator
            ->boolean('active')
            ->allowEmptyString('active');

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
        $rules->add($rules->existsIn(['word_id'], 'Words'));
        $rules->add($rules->existsIn(['user_id'], 'Users'));

        return $rules;
    }
}
