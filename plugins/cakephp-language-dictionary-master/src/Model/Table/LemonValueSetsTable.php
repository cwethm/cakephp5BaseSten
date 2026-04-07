<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LemonValueSets Model
 *
 * @property \LanguageDictionary\Model\Table\LemonAttributesTable|\Cake\ORM\Association\BelongsTo $LemonAttributes
 *
 * @method \LanguageDictionary\Model\Entity\LemonValueSet get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonValueSet newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonValueSet[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonValueSet|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonValueSet saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonValueSet patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonValueSet[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonValueSet findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LemonValueSetsTable extends Table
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

        $this->setTable('lemon_value_sets');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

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
            ->scalar('set_name')
            ->maxLength('set_name', 42)
            ->allowEmptyString('set_name');

        $validator
            ->scalar('name')
            ->maxLength('name', 123)
            ->requirePresence('name', 'create')
            ->allowEmptyString('name', false);

        $validator
            ->scalar('label')
            ->maxLength('label', 131)
            ->requirePresence('label', 'create')
            ->allowEmptyString('label', false);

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
        $rules->add($rules->existsIn(['lemon_attribute_id'], 'LemonAttributes'));

        return $rules;
    }
	/**
	 * Used to get value sets for specified model_names
	 *
	 * @access public
	 * @return array
	 */
	public function getFormTypes($sel=true, $lemon_attribute_id=0 ) {
		// load lemonAttributes table
		// get list of lemon_attribute_id values whose lemon_class field 
		// is relevant to current table context 
		$result = $this->find()
				->select(['LemonValueSets.id', 'LemonValueSets.name', 'LemonValueSets.lemon_attribute_id'])
				->where(['LemonValueSets.lemon_attribute_id IN'=>[13],'LemonValueSets.name NOT IN'=>['translateable_as','canonical']])
				->order(['LemonValueSets.id', 'LemonValueSets.name'])
				->enableHydration(false)
				->toArray();

		$valueSets = [];

		if($sel) {
			$valueSets[''] = __('Select');
		}

		foreach($result as $row) {
			$valueSets[$row['name']] = $row['name'];
		} 
		return $valueSets;
	}
	/**
	 * Used to get value sets for specified model_names
	 *
	 * @access public
	 * @return array
	 */
	public function getFormLanguages($sel=true, $lemon_attribute_id=27 ) {
		// load lemonAttributes table
		// get list of lemon_attribute_id values whose lemon_class field 
		// is relevant to current table context 
		$result = $this->find()
				->select(['LemonValueSets.id', 'LemonValueSets.name', 'LemonValueSets.lemon_attribute_id', 'LemonValueSets.label'])
				->where(['LemonValueSets.lemon_attribute_id IN'=>[27],'LemonValueSets.name NOT IN'=>['translateable_as','canonical']])
				->order(['LemonValueSets.id', 'LemonValueSets.name'])
				->enableHydration(false)
				->toArray();

		$valueSets = [];

		if($sel) {
			$valueSets[''] = __('Select');
		}

		foreach($result as $row) {
			$valueSets[$row['name']] = $row['label'];
		} 
		return $valueSets;
	}
}
