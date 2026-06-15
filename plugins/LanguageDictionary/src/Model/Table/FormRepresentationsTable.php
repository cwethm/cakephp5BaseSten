<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class FormRepresentationsTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('form_representations');
        $this->setDisplayField('value');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Forms', [
            'foreignKey' => 'form_id',
            'className' => 'LanguageDictionary.Forms',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('RepresentationTypes', [
            'foreignKey' => 'representation_type_id',
            'className' => 'LanguageDictionary.RepresentationTypes',
            'joinType' => 'LEFT',
            'propertyName' => 'representation_type_ref',
        ]);
        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('LanguageVarieties', [
            'foreignKey' => 'language_variety_id',
            'className' => 'LanguageDictionary.LanguageVarieties',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('Orthographies', [
            'foreignKey' => 'orthography_id',
            'className' => 'LanguageDictionary.Orthographies',
            'joinType' => 'LEFT',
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
            ->integer('representation_type_id')
            ->allowEmptyString('representation_type_id');

        $validator
            ->integer('language_id')
            ->allowEmptyString('language_id');

        $validator
            ->integer('language_variety_id')
            ->allowEmptyString('language_variety_id');

        $validator
            ->integer('orthography_id')
            ->allowEmptyString('orthography_id');

        $validator
            ->scalar('value')
            ->maxLength('value', 258)
            ->allowEmptyString('value');

        $validator
            ->scalar('representation')
            ->maxLength('representation', 258)
            ->allowEmptyString('representation');

        $validator
            ->boolean('is_preferred')
            ->allowEmptyString('is_preferred');

        $validator
            ->integer('order_index')
            ->allowEmptyString('order_index');

        $validator
            ->integer('lock_version')
            ->allowEmptyString('lock_version')
            ->greaterThan('lock_version', 0);

        $validator->add('value', 'requiredValue', [
            'rule' => static function (mixed $value, array $context): bool {
                if (is_string($value) && trim($value) !== '') {
                    return true;
                }

                $legacy = $context['data']['representation'] ?? null;

                return is_string($legacy) && trim($legacy) !== '';
            },
            'message' => 'Please provide a representation value.',
        ]);

        return $validator;
    }

    /**
     * buildRules method.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('form_id', 'Forms'));
        $rules->add($rules->existsIn('representation_type_id', 'RepresentationTypes', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn('language_id', 'Languages', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn('language_variety_id', 'LanguageVarieties', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn('orthography_id', 'Orthographies', ['allowNullableNulls' => true]));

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
        foreach (['representation_type_id', 'language_id', 'language_variety_id', 'orthography_id', 'order_index', 'lock_version'] as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        if (!isset($data['value']) && isset($data['representation'])) {
            $data['value'] = $data['representation'];
        }
    }
}
