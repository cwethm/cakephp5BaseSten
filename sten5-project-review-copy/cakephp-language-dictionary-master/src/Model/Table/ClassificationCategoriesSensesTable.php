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

/**
 * ClassificationCategoriesSenses Model
 *
 * @property \LanguageDictionary\Model\Table\SensesTable|\Cake\ORM\Association\BelongsTo $Senses
 * @property \LanguageDictionary\Model\Table\ClassificationCategoriesTable|\Cake\ORM\Association\BelongsTo $ClassificationCategories
 *
 * @method \LanguageDictionary\Model\Entity\ClassificationCategoriesSense get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategoriesSense newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategoriesSense[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategoriesSense|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategoriesSense saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategoriesSense patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategoriesSense[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\ClassificationCategoriesSense findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ClassificationCategoriesSensesTable extends Table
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

        $this->setTable('classification_categories_senses');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Senses', [
            'foreignKey' => 'sense_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.Senses'
        ]);
        $this->belongsTo('ClassificationCategories', [
            'foreignKey' => 'classification_category_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.ClassificationCategories'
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
        $rules->add($rules->existsIn(['sense_id'], 'Senses'));
        $rules->add($rules->existsIn(['classification_category_id'], 'ClassificationCategories'));

        return $rules;
    } 
}
