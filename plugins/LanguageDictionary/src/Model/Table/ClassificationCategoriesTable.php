<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ClassificationCategories Model
 *
 * @property \LanguageDictionary\Model\Table\ClassificationCategoriesTable|\Cake\ORM\Association\BelongsTo $ParentClassificationCategories
 * @property \LanguageDictionary\Model\Table\ClassificationCategoriesTable|\Cake\ORM\Association\HasMany $ChildClassificationCategories
 * @property \LanguageDictionary\Model\Table\SensesTable|\Cake\ORM\Association\BelongsToMany $Senses
 *
 * @method \LanguageDictionary\Model\Entity\ClassificationCategory get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategory newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategory[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategory saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategory[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 * @mixin \Cake\ORM\Behavior\TreeBehavior
 */
class ClassificationCategoriesTable extends Table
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

        $this->setTable('classification_categories');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('Tree');

        $this->belongsTo('ParentClassificationCategories', [
            'className' => 'LanguageDictionary.ClassificationCategories',
            'foreignKey' => 'parent_id'
        ]);
        $this->hasMany('ChildClassificationCategories', [
            'className' => 'LanguageDictionary.ClassificationCategories',
            'foreignKey' => 'parent_id'
        ]);
        $this->belongsToMany('Senses', [
            'foreignKey' => 'classification_category_id',
            'targetForeignKey' => 'sense_id',
            'joinTable' => 'classification_categories_senses',
            'className' => 'LanguageDictionary.Senses'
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->allowEmptyString('name', false);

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
        $rules->add($rules->existsIn(['parent_id'], 'ParentClassificationCategories'));

        return $rules;
    }
	
	public function printTree(Array $data, $returnTree = '', Array $options)
	{
		foreach($data as $elm)
		{
			if(EMPTY($returnTree))
			{
				$hiddencheckshowsibs = 1;
				$extraclass = "show-children";
			} 
		    $returnTree .= '<li data-folderid="'.$elm['id'].'"';
		      if(isset($elm['children'])) { $returnTree .=  ' class="has-children"'; }
		      $returnTree .= '>';
		    
		    if(isset($elm['children']))
		    {
            	$returnTree .=  '<div class="bg-dark text-light"><input type="checkbox" name ="group-selected-'.$elm['id'].'" class="checkselected bg-dark text-light" id="group-selected-'.$elm['id'].'" data-folderid="'.$elm['id'].'"';
				if(!EMPTY($elm['senses']) && !EMPTY($options['lexical_entry_id']))
				{
				    foreach($elm['senses'] as $checkit)
				    {
				        if($checkit['lexical_entry_id'] == $options['lexical_entry_id'])
				        {
         					$returnTree .= ' checked=checked';
     					}
				    }
				}
				if(!EMPTY($elm['parent_id']))
				{
					$returnTree .= ' data-parentid="'.$elm['parent_id'].'"';
				}
				$returnTree .= '></div>';
            	$returnTree .=  '<input type="checkbox" name ="group-'.$elm['id'].'" class="groupchecked" id="group-'.$elm['id'].'" data-folderid="'.$elm['id'].'">';
            	$returnTree .=  '<label for="group-'.$elm['id'].'">';
     			$returnTree .=  '<a data-folderid="'.$elm['id'].'">'.$elm['name'].'</a></label>';
	    		$returnTree .=  '<ul';
		    	if(EMPTY($hiddencheckshowsibs))
		    	{
		    		$returnTree .=  ' class="'.$extraclass.'"';
		    	}
	    		$returnTree .=  '>';
	            
		        $returnTree .=  $this->printTree($elm['children'],'', $options);
		        $returnTree .=  '</ul>';
		    }
		    else
		    {
			    $returnTree .= '<a href="#" class="folders" data-folderid="'.$elm['id'].'">'.$elm['name'].'</a>';
		    }
		    $returnTree .= '</li>';
		}
		return $returnTree;
	}
	
}
