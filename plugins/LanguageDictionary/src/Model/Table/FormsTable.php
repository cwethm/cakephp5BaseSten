<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Forms Model
 *
 * A form is a surface/inflected realisation of a lexical entry in a given language
 * (e.g. "ran" is a form of "run").  It may also carry LinguisticDescriptions.
 *
 * Associations (skeleton):
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable $LexicalEntries
 * @property \LanguageDictionary\Model\Table\LanguagesTable $Languages
 */
class FormsTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('forms');
        $this->setDisplayField('written_representation');
        $this->setPrimaryKey('id');

        $this->addBehavior('DigitalAssetManager.Attachable', [
            'model' => 'Forms',
        ]);
        $this->addBehavior('Timestamp');

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LexicalEntries',
        ]);
        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages',
        ]);
        $this->belongsTo('FormRoles', [
            'foreignKey' => 'form_role_id',
            'className' => 'LanguageDictionary.FormRoles',
            'joinType' => 'LEFT',
        ]);
        $this->hasMany('FormRepresentations', [
            'foreignKey' => 'form_id',
            'className' => 'LanguageDictionary.FormRepresentations',
        ]);
        $this->hasMany('FormPropertyAssignments', [
            'foreignKey' => 'form_id',
            'className' => 'LanguageDictionary.FormPropertyAssignments',
            'dependent' => false,
            'cascadeCallbacks' => false,
        ]);
        $this->hasMany('FormRelations', [
            'foreignKey' => 'source_form_id',
            'className' => 'LanguageDictionary.FormRelations',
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
            ->integer('language_id')
            ->allowEmptyString('language_id');

        $validator
            ->integer('form_role_id')
            ->allowEmptyString('form_role_id');

        $validator
            ->scalar('written_representation')
            ->maxLength('written_representation', 258)
            ->allowEmptyString('written_representation');

        $validator
            ->scalar('form_type')
            ->maxLength('form_type', 64)
            ->allowEmptyString('form_type');

        $validator
            ->boolean('is_canonical')
            ->allowEmptyString('is_canonical');

        $validator
            ->integer('order_index')
            ->allowEmptyString('order_index');

        $validator
            ->integer('lock_version')
            ->allowEmptyString('lock_version')
            ->greaterThan('lock_version', 0);

        $validator->add('written_representation', 'requiredValue', [
            'rule' => static function (mixed $value, array $context): bool {
                if (is_string($value) && trim($value) !== '') {
                    return true;
                }

                $data = $context['data'] ?? [];
                $legacy = $data['written_rep'] ?? null;

                return is_string($legacy) && trim($legacy) !== '';
            },
            'message' => 'Please provide a written representation.',
        ]);

        return $validator;
    }

    /**
     * buildRules method.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('lexical_entry_id', 'LexicalEntries'));
        $rules->add($rules->existsIn('language_id', 'Languages', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn('form_role_id', 'FormRoles', ['allowNullableNulls' => true]));

        return $rules;
    }

    /**
     * Support the legacy written_rep field name while the editor migrates to written_representation.
     *
     * @param \Cake\Event\EventInterface<\Cake\ORM\Table> $event Event instance
     * @param \ArrayObject<string, mixed> $data Incoming request data
     * @param \ArrayObject<string, mixed> $options Marshal options
     * @return void
     */
    public function beforeMarshal(EventInterface $event, ArrayObject $data, ArrayObject $options): void
    {
        foreach (['language_id', 'form_role_id', 'order_index', 'lock_version'] as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        if (!isset($data['written_representation']) && isset($data['written_rep'])) {
            $data['written_representation'] = $data['written_rep'];
        }
    }
}
