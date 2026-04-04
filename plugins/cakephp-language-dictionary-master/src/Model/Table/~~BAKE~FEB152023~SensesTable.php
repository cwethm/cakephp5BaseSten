<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Senses Model
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable&\Cake\ORM\Association\BelongsTo $LexicalEntries
 * @property \LanguageDictionary\Model\Table\LinguisticDescriptionsTable&\Cake\ORM\Association\HasMany $LinguisticDescriptions
 * @property \LanguageDictionary\Model\Table\ClassificationCategoriesTable&\Cake\ORM\Association\BelongsToMany $ClassificationCategories
 *
 * @method \LanguageDictionary\Model\Entity\Sense get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SensesTable extends Table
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

        $this->setTable('senses');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries',
        ]);
        $this->hasMany('LinguisticDescriptions', [
            'foreignKey' => 'sense_id',
            'className' => 'LanguageDictionary.LinguisticDescriptions',
        ]);
        $this->belongsToMany('ClassificationCategories', [
            'foreignKey' => 'sense_id',
            'targetForeignKey' => 'classification_category_id',
            'joinTable' => 'classification_categories_senses',
            'className' => 'LanguageDictionary.ClassificationCategories',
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
            ->scalar('entry_name')
            ->maxLength('entry_name', 42)
            ->allowEmptyString('entry_name');

        $validator
            ->scalar('definition')
            ->allowEmptyString('definition');

        $validator
            ->integer('coverimg')
            ->allowEmptyString('coverimg');

        $validator
            ->integer('coversnd')
            ->allowEmptyString('coversnd');

        $validator
            ->scalar('reference')
            ->maxLength('reference', 255)
            ->allowEmptyString('reference');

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

        return $rules;
    }
}
