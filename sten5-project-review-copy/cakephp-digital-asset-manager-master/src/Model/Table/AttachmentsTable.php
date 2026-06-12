<?php
namespace DigitalAssetManager\Model\Table;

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


/**
 * Attachments Model
 *
 * @property \AssetManager\Model\Table\AssetsTable|\Cake\ORM\Association\BelongsTo $Assets
 *
 * @method \AssetManager\Model\Entity\Attachment get($primaryKey, $options = [])
 * @method \AssetManager\Model\Entity\Attachment newEntity($data = null, array $options = [])
 * @method \AssetManager\Model\Entity\Attachment[] newEntities(array $data, array $options = [])
 * @method \AssetManager\Model\Entity\Attachment|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \AssetManager\Model\Entity\Attachment patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \AssetManager\Model\Entity\Attachment[] patchEntities($entities, array $data, array $options = [])
 * @method \AssetManager\Model\Entity\Attachment findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AttachmentsTable extends Table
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

        $this->setTable('attachments');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
    	// CakePHP5-TODO: Version behavior not yet migrated

		// CakePHP5-TODO: ActivityLogger behavior removed (was: Elastic/ActivityLogger.Logger with scope [Words, Users, Assets, Attachments])

        $this->belongsTo('Assets', [
            'foreignKey' => 'asset_id',
            'joinType' => 'INNER',
            'className' => 'DigitalAssetManager.Assets'
        ]);
        $this->belongsTo('Words', [
            'foreignKey' => 'foreign_key',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.Words',
            'conditions' => [
                'Words.model' => 'Words'
            	],
            ]); 
        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'foreign_key',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries',
            'conditions' => [
                'Attachments.model' => 'Words'
            	],
            ]); 
        $this->belongsTo('Sense', [
            'foreignKey' => 'foreign_key',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.Senses',
            'conditions' => [
                'Attachments.model' => 'EntrySense'
            	],
            ]); 
        $this->belongsTo('LinguisticDescriptions', [
            'foreignKey' => 'foreign_key',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LinguisticDescriptions',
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
            ->allowEmpty('id', 'create');

        $validator
            ->scalar('model')
            ->maxLength('model', 42)
            ->requirePresence('model', 'create')
            ->notEmpty('model');

        $validator
            ->integer('foreign_key')
            ->allowEmpty('foreign_key', 'create');

        $validator
            ->scalar('type')
            ->maxLength('type', 255)
            ->allowEmpty('type');

        $validator
            ->boolean('active')
            ->allowEmpty('active');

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
        $rules->add($rules->existsIn(['asset_id'], 'Assets'));
        $rules->add($rules->isUnique(['asset_id', 'model', 'foreign_key'], 'This asset has already been attached in this way.'));

        return $rules;
    }

	/** /	
public function beforeFind(CakeventventInterface $event, CakeORMQuerySelectSelectQuery $query, ArrayObject $options, bool $primary)
{
		$assTable = $this->getTableLocator()->get('Attachments');
	$assAttached = $assTable->find()
        ->select(['id', 'records' => 'count(*)'])
        ->group(['asset_id', 'model', 'foreign_key'])
        ->having(['count(*) > ' => 1]);
	$ids = [];
	foreach($assAttached as $assrow)
	{
		$ids[] = $assrow->id;
	}
	$assTable->deleteAll(['id IN' => $ids]);
}

	/**/
	/**
	* make afterSave
	* check if this is a newEntity being created
	* make sense $data['sense'] = ['slug'=> slugFunction($data['name'],$data['translated']),''=>'']
	* if(entry_type==word){ add $data['canonical_form']=$data['name'] }
	/**/
	public function afterSave(CakeventventInterface $event, EntityInterface $entity, ArrayObject $options)
	{
		$entryTable = $this->getTableLocator()->get('LexicalEntries');
		if(!EMPTY($entity->model) && $entity->model=='Words')
		{
			if($entry = $entryTable->find('all')->where(['LexicalEntries.id'=>$entity->foreign_key])->first())
			{
				$entry->modified = DateTime::now();
				$entry = $entryTable->save($entry);
			}
		}
	}
}
