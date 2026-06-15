<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * @property \LanguageDictionary\Model\Table\SensesTable $Senses
 */
class SenseDefinitionsTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('sense_definitions');
        $this->setDisplayField('text');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Senses', [
            'foreignKey' => 'sense_id',
            'className' => 'LanguageDictionary.Senses',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('DefinitionTypes', [
            'foreignKey' => 'definition_type_id',
            'className' => 'LanguageDictionary.DefinitionTypes',
            'joinType' => 'LEFT',
            'propertyName' => 'definition_type_ref',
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
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('sense_id')
            ->requirePresence('sense_id', 'create')
            ->notEmptyString('sense_id');

        $validator
            ->integer('language_id')
            ->allowEmptyString('language_id');

        $validator
            ->integer('definition_type_id')
            ->allowEmptyString('definition_type_id');

        $validator
            ->scalar('text')
            ->allowEmptyString('text');

        $validator
            ->scalar('definition')
            ->allowEmptyString('definition');

        $validator
            ->boolean('is_preferred')
            ->allowEmptyString('is_preferred');

        $validator
            ->integer('order_index')
            ->allowEmptyString('order_index');

        $validator
            ->integer('workflow_status_id')
            ->allowEmptyString('workflow_status_id');

        $validator
            ->integer('visibility_status_id')
            ->allowEmptyString('visibility_status_id');

        $validator
            ->integer('lock_version')
            ->allowEmptyString('lock_version')
            ->greaterThan('lock_version', 0);

        $validator->add('text', 'requiredText', [
            'rule' => static function (mixed $value, array $context): bool {
                if (is_string($value) && trim($value) !== '') {
                    return true;
                }

                $legacy = $context['data']['definition'] ?? null;

                return is_string($legacy) && trim($legacy) !== '';
            },
            'message' => 'Please provide definition text.',
        ]);

        return $validator;
    }

    /**
     * buildRules method.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('sense_id', 'Senses'));
        $rules->add($rules->existsIn('language_id', 'Languages', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn('definition_type_id', 'DefinitionTypes', ['allowNullableNulls' => true]));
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
        foreach (['language_id', 'definition_type_id', 'source_id', 'order_index', 'workflow_status_id', 'visibility_status_id', 'lock_version'] as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        if (!isset($data['text']) && isset($data['definition'])) {
            $data['text'] = $data['definition'];
        }

        if (!isset($data['definition']) && isset($data['text'])) {
            $data['definition'] = $data['text'];
        }
    }
}
