<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;
use Cake\Utility\Hash;
use Cake\Utility\Text;
use Cake\Event\Event;
use ArrayObject;
use Cake\Datasource\EntityInterface; 
use App\Event\VersionListener;
use Cake\Event\EventManager;
use Cake\I18n\Time;
use Cake\Datasource\ConnectionManager;
/**
 * Forms Model
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable&\Cake\ORM\Association\BelongsTo $LexicalEntries
 * @property \LanguageDictionary\Model\Table\LanguagesTable&\Cake\ORM\Association\BelongsTo $Languages
 * @property \LanguageDictionary\Model\Table\LinguisticDescriptionsTable&\Cake\ORM\Association\HasMany $LinguisticDescriptions
 *
 * @method \LanguageDictionary\Model\Entity\Form get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\Form newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Form[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Form|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Form saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Form patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Form[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Form findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FormsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config);

        $this->setTable('forms');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
    	 $this->addBehavior('Muffin/Slug.Slug', ['displayField' => ['written_representation']]);

        $this->addBehavior('Timestamp');
		$this->addBehavior('Josegonzalez/Version.Version');
//		$this->addBehavior('Muffin/Trash.Trash', []);

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries',
			'finder' => 'withTrashed'
        ]);
        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages',
        ]);
        $this->hasMany('LinguisticDescriptions', [
            'foreignKey' => 'form_id',
            'className' => 'LanguageDictionary.LinguisticDescriptions',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator)
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->scalar('slug')
            ->maxLength('slug', 255)
            ->allowEmptyString('slug');

        $validator
            ->scalar('form_type')
            ->maxLength('form_type', 42)
            ->requirePresence('form_type', 'create')
            ->allowEmptyString('form_type', false);

        $validator
            ->scalar('written_representation')
            ->maxLength('written_representation', 255)
            ->requirePresence('written_representation', 'create')
            ->allowEmptyString('written_representation', false);

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules)
    {
        $rules->add($rules->existsIn(['lexical_entry_id'], 'LexicalEntries'));
        $rules->add($rules->existsIn(['language_id'], 'Languages'));

        return $rules;
    }


    	/**
	* make beforeSave
	* check if this is a newEntity being created
	* make sense $data['sense'] = ['slug'=> slugFunction($data['name'],$data['translated']),''=>'']
	* if(entry_type==word){ add $data['canonical_form']=$data['name'] }
	/**/
	public function afterSave(Event $event, EntityInterface $entity, ArrayObject $options)
	{
		$entryTable = TableRegistry::getTableLocator()->get('LexicalEntries');
		if(!EMPTY($entity->lexical_entry_id))
		{
			$entry = $entryTable->get($entity->lexical_entry_id);
			$entry->modified = Time::now();
			$entry = $entryTable->save($entry);
		}
		if($entity->isNew() && !EMPTY($entity->form_type) && $entity->form_type == 'plural_form')
		{
			$ldTable = TableRegistry::getTableLocator()->get('LinguisticDescriptions');
			$ld_data = ['lexical_entry_id'=>$entity->lexical_entry_id, 'form_id'=>$entity->id, 'lemon_attribute_id'=>14, 'value'=>'plural'];
			$ldentry= $ldTable->findOrCreate($ld_data);
			if($ldentry->isNew())
			{
				$ldentry->modified = Time::now();
				$ldentry->created = Time::now();
				$ldentry = $ldTable->save($entry);
			}
		}
	}

}
