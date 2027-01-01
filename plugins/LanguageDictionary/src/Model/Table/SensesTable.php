<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Senses Model
 *
 * A sense captures one meaning / definition of a lexical entry.
 * A single entry (e.g. "bank") can have many senses.
 *
 * Associations (skeleton):
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable $LexicalEntries
 */
class SensesTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('senses');
        $this->setDisplayField('definition');
        $this->setPrimaryKey('id');

        $this->addBehavior('DigitalAssetManager.Attachable', [
            'model' => 'Senses',
        ]);
        $this->addBehavior('Timestamp');

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LexicalEntries',
        ]);
        $this->belongsTo('WorkflowStatuses', [
            'foreignKey' => 'workflow_status_id',
            'className' => 'LanguageDictionary.WorkflowStatuses',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('VisibilityStatuses', [
            'foreignKey' => 'visibility_status_id',
            'className' => 'LanguageDictionary.VisibilityStatuses',
            'joinType' => 'LEFT',
        ]);
        $this->hasMany('SenseDefinitions', [
            'foreignKey' => 'sense_id',
            'className' => 'LanguageDictionary.SenseDefinitions',
        ]);
        $this->hasMany('UsageExamples', [
            'foreignKey' => 'sense_id',
            'className' => 'LanguageDictionary.UsageExamples',
            'dependent' => false,
            'cascadeCallbacks' => false,
        ]);
        $this->belongsToMany('ClassificationCategories', [
            'foreignKey' => 'sense_id',
            'targetForeignKey' => 'classification_category_id',
            'joinTable' => 'classification_categories_senses',
            'className' => 'LanguageDictionary.ClassificationCategories',
        ]);
        $this->hasMany('SenseRelations', [
            'foreignKey' => 'source_sense_id',
            'className' => 'LanguageDictionary.SenseRelations',
            'dependent' => false,
            'cascadeCallbacks' => false,
        ]);
        $this->hasMany('Attachments', [
            'foreignKey' => 'foreign_key',
            'className' => 'DigitalAssetManager.Attachments',
            'conditions' => ['Attachments.model' => 'EntrySense'],
            'dependent' => false,
            'cascadeCallbacks' => false,
        ]);
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('lexical_entry_id')
            ->requirePresence('lexical_entry_id', 'create')
            ->notEmptyString('lexical_entry_id');

        $validator
            ->integer('sense_order')
            ->allowEmptyString('sense_order');

        $validator
            ->integer('workflow_status_id')
            ->allowEmptyString('workflow_status_id');

        $validator
            ->integer('visibility_status_id')
            ->allowEmptyString('visibility_status_id');

        $validator
            ->scalar('editorial_label')
            ->maxLength('editorial_label', 255)
            ->allowEmptyString('editorial_label');

        $validator
            ->scalar('editorial_note')
            ->allowEmptyString('editorial_note');

        $validator
            ->scalar('definition')
            ->allowEmptyString('definition');

        $validator
            ->integer('order')
            ->allowEmptyString('order');

        $validator
            ->integer('lock_version')
            ->allowEmptyString('lock_version')
            ->greaterThan('lock_version', 0);

        return $validator;
    }

    /**
     * buildRules method.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('lexical_entry_id', 'LexicalEntries'));
        $rules->add($rules->existsIn('workflow_status_id', 'WorkflowStatuses', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn('visibility_status_id', 'VisibilityStatuses', ['allowNullableNulls' => true]));

        return $rules;
    }

    /**
     * @param \Cake\Event\EventInterface<\Cake\ORM\Table> $event Event instance
     * @param \ArrayObject<string, mixed> $data Incoming request data
     * @param \ArrayObject<string, mixed> $options Marshal options
     * @return void
     */
    public function beforeMarshal(EventInterface $event, ArrayObject $data, ArrayObject $options): void
    {
        foreach (['sense_order', 'workflow_status_id', 'visibility_status_id', 'lock_version'] as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        if (!isset($data['editorial_note']) && isset($data['definition'])) {
            $data['editorial_note'] = $data['definition'];
        }
    }
}
