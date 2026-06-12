<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;
use Cake\Utility\Hash;
use Cake\Utility\Text;
use Cake\Event\Event;
use ArrayObject;
use Cake\Datasource\EntityInterface; 
use Cake\Event\EventManager;
use Cake\I18n\DateTime;
// CakePHP5-TODO: VersionTrait removed

/**
 * LinguisticDescriptions Model
 *
 * @property \LanguageDictionary\Model\Table\FormsTable|\Cake\ORM\Association\BelongsTo $Forms
 * @property \LanguageDictionary\Model\Table\LemonAttributesTable|\Cake\ORM\Association\BelongsTo $LemonAttributes
 *
 * @method \LanguageDictionary\Model\Entity\LinguisticDescription get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticDescription newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticDescription[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticDescription|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticDescription saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticDescription patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticDescription[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LinguisticDescription findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LinguisticDescriptionsTable extends Table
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

        $this->setTable('linguistic_descriptions');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
		// CakePHP5-TODO: Version behavior not yet migrated // ->addBehavior('Josegonzalez/Version.Version');
//		// CakePHP5-TODO: Trash behavior - install muffin/trash ^4.0 // ->addBehavior('Muffin/Trash.Trash');

        $this->belongsTo('LexicalEntries', [
//            'dependent' => true,
//            'cascadeCallbacks' => true,
            'foreignKey' => 'lexical_entry_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
        $this->belongsTo('Forms', [
            'foreignKey' => 'form_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.Forms'
        ]);
        $this->belongsTo('Senses', [
            'foreignKey' => 'sense_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.Senses'
        ]);
        $this->belongsTo('LemonAttributes', [
            'foreignKey' => 'lemon_attribute_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LemonAttributes'
        ]);
        $this->hasMany('LdProperties', [
            'foreignKey' => 'linguistic_description_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LdProperties',
        ]); 
		/**/
        $this->belongsToMany('Assets', [ 
            'through' => 'attachments',
            'joinTable' => 'attachments',
            'foreignKey' => 'foreign_key',
            'targetForeignKey' => 'asset_id',
            'className' => 'LanguageDictionary.Assets'
        ]);
        $this->hasMany('Attachments', [
            'className' => 'DigitalAssetManager.Attachments',
            'foreignKey' => 'foreign_key',
        ]); 
		/**/ 
        $this->belongsToMany('Sounds', [
            'through' => 'attachments',
            'joinTable' => 'attachments',
            'foreignKey' => 'foreign_key',
            'className' => 'DigitalAssetManager.Assets',
            'conditions' => [
                'Sounds.asset_type_id' => 4
            ],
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
        $rules->add($rules->existsIn(['form_id'], 'Forms'));
        $rules->add($rules->existsIn(['lemon_attribute_id'], 'LemonAttributes'));
 
        return $rules;
    }
	
	/**
	* make beforeSave
	* check if this is a newEntity being created
	* make sense $data['sense'] = ['slug'=> slugFunction($data['name'],$data['translated']),''=>'']
	* if(entry_type==word){ add $data['canonical_form']=$data['name'] }
	/**/
	public function afterSave(CakeventventInterface $event, EntityInterface $entity, ArrayObject $options)
	{
		$formTable = $this->getTableLocator()->get('Forms');
		$senseTable = $this->getTableLocator()->get('Senses');
		$entryTable = $this->getTableLocator()->get('LexicalEntries');
		if(!EMPTY($entity->form_id))
		{
			$form = $formTable->get($entity->form_id);
			if(!EMPTY($form->lexical_entry_id))
			{
				$entry = $entryTable->get($form->lexical_entry_id);
				$entry->modified = DateTime::now();
				$entry = $entryTable->save($entry);
			}
		}
		if(!EMPTY($entity->sense_id))
		{
			$sense = $senseTable->get($entity->sense_id);
			if(!EMPTY($sense->lexical_entry_id))
			{
				$entry = $entryTable->get($sense->lexical_entry_id);
				$entry->modified = DateTime::now();
				$entry = $entryTable->save($entry);
			}
		}
		if(!EMPTY($entity->lexical_entry_id))
		{
			$entry = $entryTable->get($entity->lexical_entry_id);
			$entry->modified = DateTime::now();
			$entry = $entryTable->save($entry);
		}
	}
	
	
    public function findDefaultLd(SelectQuery $query, array $options)
    {
		//$options['objectclass'];
		$LDP = $this->LdProperties->find()->where(['lemon_attribute_id'=>25, 'value'=>1]);
		$ld_ids = [];
		foreach($LDP as $lds)
		{
			$ld_ids[] = $lds->linguistic_description_id;
		}
        return $query->where(['DefaultSentence.id IN' => $ld_ids]);
    }
}
