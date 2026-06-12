<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LdProperties Model
 *
 * @property \LanguageDictionary\Model\Table\LinguisticDescriptionsTable|\Cake\ORM\Association\BelongsTo $LinguisticDescriptions
 * @property \LanguageDictionary\Model\Table\LemonAttributesTable|\Cake\ORM\Association\BelongsTo $LemonAttributes
 *
 * @method \LanguageDictionary\Model\Entity\LdProperty get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\LdProperty newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LdProperty[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LdProperty|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LdProperty saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LdProperty patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LdProperty[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LdProperty findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LdPropertiesTable extends Table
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

        $this->setTable('ld_properties');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
//		// CakePHP5-TODO: Trash behavior - install muffin/trash ^4.0 // ->addBehavior('Muffin/Trash.Trash');

        $this->belongsTo('LinguisticDescriptions', [
            'foreignKey' => 'linguistic_description_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LinguisticDescriptions'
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
            ->scalar('value')
            ->maxLength('value', 255)
            ->allowEmptyString('value');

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
        $rules->add($rules->existsIn(['linguistic_description_id'], 'LinguisticDescriptions'));
        $rules->add($rules->existsIn(['lemon_attribute_id'], 'LemonAttributes'));

        return $rules;
    }
}
