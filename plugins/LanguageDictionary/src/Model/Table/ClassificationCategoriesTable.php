<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class ClassificationCategoriesTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('classification_categories');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('ParentCategories', [
            'foreignKey' => 'parent_id',
            'className' => 'LanguageDictionary.ClassificationCategories',
        ]);
        $this->hasMany('ChildCategories', [
            'foreignKey' => 'parent_id',
            'className' => 'LanguageDictionary.ClassificationCategories',
        ]);
        $this->belongsToMany('Senses', [
            'foreignKey' => 'classification_category_id',
            'targetForeignKey' => 'sense_id',
            'joinTable' => 'classification_categories_senses',
            'className' => 'LanguageDictionary.Senses',
        ]);
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('parent_id')
            ->allowEmptyString('parent_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        return $validator;
    }

    /**
     * buildRules method.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('parent_id', 'ParentCategories', ['allowNullableNulls' => true]));

        return $rules;
    }
}
