<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * @property \LanguageDictionary\Model\Table\FormsTable $Forms
 */
class FormPropertyAssignmentsTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('form_property_assignments');
        $this->setDisplayField('property_uri');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Forms', [
            'foreignKey' => 'form_id',
            'className' => 'LanguageDictionary.Forms',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('form_id')
            ->requirePresence('form_id', 'create')
            ->notEmptyString('form_id');

        $validator
            ->scalar('property_uri')
            ->maxLength('property_uri', 512)
            ->requirePresence('property_uri', 'create')
            ->notEmptyString('property_uri');

        $validator
            ->scalar('value_uri')
            ->maxLength('value_uri', 512)
            ->allowEmptyString('value_uri');

        $validator
            ->scalar('literal_value')
            ->allowEmptyString('literal_value');

        $validator
            ->scalar('literal_language_tag')
            ->maxLength('literal_language_tag', 35)
            ->allowEmptyString('literal_language_tag');

        $validator
            ->scalar('datatype_uri')
            ->maxLength('datatype_uri', 512)
            ->allowEmptyString('datatype_uri');

        $validator
            ->integer('source_id')
            ->allowEmptyString('source_id');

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
        $rules->add($rules->existsIn('form_id', 'Forms'));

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
        foreach (['property_uri', 'value_uri', 'literal_value', 'literal_language_tag', 'datatype_uri', 'source_id', 'lock_version'] as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        if (!isset($data['value_uri']) && isset($data['ontology_term_uri'])) {
            $data['value_uri'] = $data['ontology_term_uri'];
        }

        if (!isset($data['property_uri']) && isset($data['ontology_property_uri'])) {
            $data['property_uri'] = $data['ontology_property_uri'];
        }
    }
}
