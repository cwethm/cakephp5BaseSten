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
class UsageExamplesTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('usage_examples');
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
        $this->belongsTo('TranslationLanguages', [
            'foreignKey' => 'translation_language_id',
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
            ->integer('language_variety_id')
            ->allowEmptyString('language_variety_id');

        $validator
            ->integer('orthography_id')
            ->allowEmptyString('orthography_id');

        $validator
            ->scalar('text')
            ->requirePresence('text', 'create')
            ->notEmptyString('text');

        $validator
            ->scalar('translation')
            ->allowEmptyString('translation');

        $validator
            ->integer('translation_language_id')
            ->allowEmptyString('translation_language_id');

        $validator->add('translation_language_id', 'requiredWhenTranslationProvided', [
            'rule' => static function (mixed $value, array $context): bool {
                $translation = $context['data']['translation'] ?? null;
                if (!is_string($translation) || trim($translation) === '') {
                    return true;
                }

                return $value !== null && $value !== '';
            },
            'message' => 'Please select a translation language when translation text is provided.',
        ]);

        $validator
            ->integer('speaker_contributor_id')
            ->allowEmptyString('speaker_contributor_id');

        $validator
            ->integer('source_id')
            ->allowEmptyString('source_id');

        $validator
            ->integer('visibility_status_id')
            ->allowEmptyString('visibility_status_id');

        $validator
            ->integer('order_index')
            ->allowEmptyString('order_index');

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
        $rules->add($rules->existsIn('sense_id', 'Senses'));
        $rules->add($rules->existsIn('language_id', 'Languages', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn('translation_language_id', 'TranslationLanguages', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn('language_variety_id', 'LanguageVarieties', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn('orthography_id', 'Orthographies', ['allowNullableNulls' => true]));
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
        foreach (
            [
            'language_id',
            'language_variety_id',
            'orthography_id',
            'translation_language_id',
            'speaker_contributor_id',
            'source_id',
            'visibility_status_id',
            'order_index',
            'lock_version',
            ] as $field
        ) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }
    }
}
