<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LemonAttributes Model
 *
 * @property \LanguageDictionary\Model\Table\LemonValueSetsTable|\Cake\ORM\Association\HasMany $LemonValueSets
 * @property \LanguageDictionary\Model\Table\LinguisticDescriptionsTable|\Cake\ORM\Association\HasMany $LinguisticDescriptions
 * @property \LanguageDictionary\Model\Table\LinguisticLinksTable|\Cake\ORM\Association\HasMany $LinguisticLinks
 *
 * @method \LanguageDictionary\Model\Entity\LemonAttribute get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonAttribute newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonAttribute[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonAttribute|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonAttribute saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonAttribute patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonAttribute[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LemonAttribute findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LemonAttributesTable extends Table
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

        $this->setTable('lemon_attributes');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('LemonValueSets', [
            'foreignKey' => 'lemon_attribute_id',
            'className' => 'LanguageDictionary.LemonValueSets'
        ]);
        $this->hasMany('LinguisticDescriptions', [
            'foreignKey' => 'lemon_attribute_id',
            'className' => 'LanguageDictionary.LinguisticDescriptions'
        ]);
        $this->hasMany('LdProperties', [
            'foreignKey' => 'lemon_attribute_id',
            'className' => 'LanguageDictionary.LdProperties'
        ]);
        $this->hasMany('LinguisticLinks', [
            'foreignKey' => 'lemon_attribute_id',
            'className' => 'LanguageDictionary.LinguisticLinks'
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
            ->scalar('lemon_class')
            ->maxLength('lemon_class', 55)
            ->requirePresence('lemon_class', 'create')
            ->allowEmptyString('lemon_class', false);

        $validator
            ->scalar('module')
            ->maxLength('module', 55)
            ->requirePresence('module', 'create')
            ->allowEmptyString('module', false);

        $validator
            ->scalar('model_class')
            ->maxLength('model_class', 163)
            ->requirePresence('model_class', 'create')
            ->allowEmptyString('model_class', false);

        $validator
            ->scalar('name')
            ->maxLength('name', 221)
            ->requirePresence('name', 'create')
            ->allowEmptyString('name', false);

        $validator
            ->scalar('type')
            ->maxLength('type', 31)
            ->requirePresence('type', 'create')
            ->allowEmptyString('type', false);

        $validator
            ->scalar('entry_type')
            ->maxLength('entry_type', 82)
            ->allowEmptyString('entry_type');

        $validator
            ->scalar('notes')
            ->maxLength('notes', 255)
            ->requirePresence('notes', 'create')
            ->allowEmptyString('notes', false);

        return $validator;
    }

	/**
	 * Used to get value sets for specified model_names
	 *
	 * @access public
	 * @return array
	 */
	public function getLemonAttributes($options=[]) {
		
		$lemonAttributes = [];

		if($options['sel']) {
			$lemonAttributes[''] = __('Select');
		} 
		$whereq = ['LemonAttributes.lemon_class'=>$options['lemonclass'], 'LemonAttributes.id NOT IN'=>[13]];  
		$result = $this->find()
				->contain(['LemonValueSets'])
				->select(['LemonAttributes.id', 'LemonAttributes.name', 'LemonAttributes.lemon_class', 'LemonAttributes.entry_type' ])
				->where($whereq)
				->order(['LemonAttributes.name'=>'ASC'])
				->enableHydration(false)
				->toArray();

		foreach($result as $row) {
			$vals = [];
			foreach($row['lemon_value_sets'] as $value)
			{
				$vals[] = ['group'=>$value['lemon_attribute_id'], $value['name']=>$value['label']];
			}
			//$lemonAttributes[$row['name']] = [$row['id'] => $vals];
			unset($vals);
			if(!EMPTY($options['entryPos']))
			{
				// explode comma separated values 
				$pos_array = explode(' ', $row['entry_type']);
				if(in_array($options['entryPos'], $pos_array)||in_array('all', $pos_array))
				{
					$lemonAttributes[$row['id']] = $row['name'];
				}
			}
			else
			{
				$lemonAttributes[$row['id']] = $row['name'];
			}
		}
		return $lemonAttributes;
		//return $result;
	}

}
