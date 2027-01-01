<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use ArrayObject;
use Cake\Database\Expression\QueryExpression;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LexicalEntries Model
 *
 * A lexical entry is a single headword / lemma in a given language.
 * It can have multiple Forms (inflections) and multiple Senses (meanings).
 *
 * Associations (skeleton):
 *
 * @property \LanguageDictionary\Model\Table\LanguagesTable $Languages
 * @property \LanguageDictionary\Model\Table\DictionariesTable $Dictionaries
 * @property \LanguageDictionary\Model\Table\FormsTable $Forms
 * @property \LanguageDictionary\Model\Table\SensesTable $Senses
 * @property \LanguageDictionary\Model\Table\LexicalEntryRelationsTable $LexicalEntryRelations
 */
class LexicalEntriesTable extends Table
{
    /**
     * @param array<string, mixed> $config Table initialization config
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('lexical_entries');
        $this->setDisplayField('display_headword');
        $this->setPrimaryKey('id');

        $this->addBehavior('DigitalAssetManager.Attachable', [
            'model' => 'LexicalEntries',
        ]);
        $this->addBehavior('Timestamp');

        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('EntryTypes', [
            'foreignKey' => 'entry_type_id',
            'className' => 'LanguageDictionary.EntryTypes',
            'joinType' => 'INNER',
            'propertyName' => 'entry_type_ref',
        ]);
        $this->belongsTo('PartsOfSpeech', [
            'foreignKey' => 'part_of_speech_id',
            'className' => 'LanguageDictionary.PartsOfSpeech',
            'joinType' => 'LEFT',
            'propertyName' => 'part_of_speech_ref',
        ]);
        $this->belongsTo('WorkflowStatuses', [
            'foreignKey' => 'workflow_status_id',
            'className' => 'LanguageDictionary.WorkflowStatuses',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('VisibilityStatuses', [
            'foreignKey' => 'visibility_status_id',
            'className' => 'LanguageDictionary.VisibilityStatuses',
            'joinType' => 'INNER',
        ]);
        $this->belongsToMany('Dictionaries', [
            'foreignKey' => 'lexical_entry_id',
            'targetForeignKey' => 'dictionary_id',
            'joinTable' => 'dictionaries_lexical_entries',
            'className' => 'LanguageDictionary.Dictionaries',
        ]);
        $this->hasMany('Forms', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.Forms',
            'dependent' => false,
            'cascadeCallbacks' => false,
        ]);
        $this->hasMany('Senses', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.Senses',
            'dependent' => false,
            'cascadeCallbacks' => false,
        ]);
        $this->hasMany('LexicalEntryRelations', [
            'foreignKey' => 'source_lexical_entry_id',
            'className' => 'LanguageDictionary.LexicalEntryRelations',
            'dependent' => false,
            'cascadeCallbacks' => false,
        ]);
        $this->hasMany('Attachments', [
            'foreignKey' => 'foreign_key',
            'className' => 'DigitalAssetManager.Attachments',
            'conditions' => ['Attachments.model' => 'Words'],
            'dependent' => false,
            'cascadeCallbacks' => false,
        ]);
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator instance
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('language_id')
            ->requirePresence('language_id', 'create')
            ->notEmptyString('language_id');

        $validator
            ->integer('entry_type_id')
            ->requirePresence('entry_type_id', 'create')
            ->notEmptyString('entry_type_id');

        $validator
            ->integer('part_of_speech_id')
            ->allowEmptyString('part_of_speech_id');

        $validator
            ->integer('workflow_status_id')
            ->requirePresence('workflow_status_id', 'create')
            ->notEmptyString('workflow_status_id');

        $validator
            ->integer('visibility_status_id')
            ->requirePresence('visibility_status_id', 'create')
            ->notEmptyString('visibility_status_id');

        $validator
            ->scalar('display_headword')
            ->maxLength('display_headword', 255)
            ->allowEmptyString('display_headword');

        $validator
            ->scalar('sort_key')
            ->maxLength('sort_key', 255)
            ->allowEmptyString('sort_key');

        $validator
            ->scalar('uri')
            ->maxLength('uri', 512)
            ->allowEmptyString('uri')
            ->add('uri', 'validFormat', [
                'rule' => static function (mixed $value): bool {
                    if ($value === null || $value === '') {
                        return true;
                    }

                    return filter_var((string)$value, FILTER_VALIDATE_URL) !== false;
                },
                'message' => 'Please provide a valid URI.',
            ]);

        $validator
            ->integer('homograph_number')
            ->allowEmptyString('homograph_number')
            ->greaterThan('homograph_number', 0);

        $validator
            ->integer('lock_version')
            ->allowEmptyString('lock_version')
            ->greaterThan('lock_version', 0);

        $validator
            ->integer('creator_id')
            ->allowEmptyString('creator_id');

        $validator
            ->integer('modifier_id')
            ->allowEmptyString('modifier_id');

        $validator
            ->integer('primary_image_attachment_id')
            ->allowEmptyString('primary_image_attachment_id');

        $validator
            ->integer('primary_sound_attachment_id')
            ->allowEmptyString('primary_sound_attachment_id');

        return $validator;
    }

    /**
     * @param \Cake\ORM\RulesChecker $rules Rules checker
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('language_id', 'Languages'));
        $rules->add($rules->existsIn('entry_type_id', 'EntryTypes'));
        $rules->add($rules->existsIn('part_of_speech_id', 'PartsOfSpeech', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn('workflow_status_id', 'WorkflowStatuses'));
        $rules->add($rules->existsIn('visibility_status_id', 'VisibilityStatuses'));
        $rules->add($rules->isUnique(['uri'], ['allowMultipleNulls' => true]), ['errorField' => 'uri']);

        return $rules;
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface> $query Query instance
     * @param array<string, mixed> $options
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    public function findForEditor(SelectQuery $query, array $options): SelectQuery
    {
        $contain = [
            'Forms' => [],
            'Senses' => [],
            'Attachments',
            'LexicalEntryRelations',
        ];

        if ($this->hasPhysicalTable('form_representations')) {
            $contain['Forms'][] = 'FormRepresentations';
        }

        if ($this->hasPhysicalTable('sense_definitions')) {
            $contain['Senses'][] = 'SenseDefinitions';
        }

        return $query->contain($contain);
    }

    /**
     * Read model for OntoLex export batches.
     *
     * @param \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface> $query Query instance
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    public function findForExport(
        SelectQuery $query,
        int $afterId = 0,
        int $limit = 500,
        bool $includeDrafts = false,
        ?int $dictionaryId = null,
    ): SelectQuery {
        $forms = $this->Forms;
        $senses = $this->Senses;
        $definitions = $senses->SenseDefinitions;

        $query = $query
            ->contain([
                'Languages',
                'EntryTypes',
                'PartsOfSpeech',
                'WorkflowStatuses',
                'VisibilityStatuses',
                'Dictionaries',
                'Forms' => function (SelectQuery $q) use ($forms): SelectQuery {
                    if ($forms->getSchema()->hasColumn('trashed')) {
                        $q->where(['Forms.trashed IS' => null]);
                    }

                    $representationContain = [
                        'RepresentationTypes',
                        'Languages',
                    ];
                    if ($this->hasPhysicalTable('language_varieties')) {
                        $representationContain[] = 'LanguageVarieties';
                    }
                    if ($this->hasPhysicalTable('orthographies')) {
                        $representationContain[] = 'Orthographies';
                    }

                    return $q
                        ->contain([
                            'FormRoles',
                            'FormPropertyAssignments',
                            'FormRepresentations' => $representationContain,
                        ])
                        ->orderBy([
                            'Forms.is_canonical' => 'DESC',
                            'Forms.order_index' => 'ASC',
                            'Forms.id' => 'ASC',
                        ]);
                },
                'Senses' => function (SelectQuery $q) use ($senses, $definitions): SelectQuery {
                    if ($senses->getSchema()->hasColumn('trashed')) {
                        $q->where(['Senses.trashed IS' => null]);
                    }
                    $definitionContain = $definitions->getSchema()->hasColumn('language_id') ? ['Languages'] : [];
                    $usageExamplesContain = ['Languages'];
                    if ($this->hasPhysicalTable('language_varieties')) {
                        $usageExamplesContain[] = 'LanguageVarieties';
                    }

                    return $q
                        ->contain([
                            'SenseDefinitions' => $definitionContain,
                            'UsageExamples' => $usageExamplesContain,
                            'ClassificationCategories',
                        ])
                        ->orderBy(['Senses.sense_order' => 'ASC', 'Senses.id' => 'ASC']);
                },
            ])
            ->where([$this->aliasField('id') . ' >' => $afterId])
            ->orderBy([$this->aliasField('id') => 'ASC'])
            ->limit($limit);

        if ($this->getSchema()->hasColumn('trashed')) {
            $query->where([$this->aliasField('trashed') . ' IS' => null]);
        }
        if (!$includeDrafts) {
            $query->where(['WorkflowStatuses.code' => 'published', 'VisibilityStatuses.code' => 'public']);
        }
        if ($dictionaryId !== null) {
            $query->matching('Dictionaries', fn (SelectQuery $q) => $q->where(['Dictionaries.id' => $dictionaryId]));
        }

        return $query;
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface> $query Query instance
     * @param array<string, mixed> $options
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    public function findByCanonicalRepresentation(SelectQuery $query, array $options): SelectQuery
    {
        if (!$this->hasPhysicalTable('form_representations')) {
            return $query->where('1 = 0');
        }

        $representation = $options['representation'] ?? null;
        if (!is_string($representation) || $representation === '') {
            return $query->where('1 = 0');
        }

        return $query
            ->distinct([$this->getAlias() . '.id'])
            ->innerJoinWith(
                'Forms.FormRepresentations',
                static function (SelectQuery $q) use ($representation): SelectQuery {
                    return $q->where([
                        'Forms.is_canonical' => true,
                        'FormRepresentations.representation' => $representation,
                        'FormRepresentations.representation_type' => 'written',
                    ]);
                },
            );
    }

    /**
     * Select the preferred written representation of the canonical form, falling back to any written one.
     *
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    public function canonicalHeadwordQuery(): SelectQuery
    {
        return $this->Forms->find()
            ->select(['FormRepresentations.representation'])
            ->innerJoinWith('FormRepresentations', static function (SelectQuery $query): SelectQuery {
                return $query->where([
                    'FormRepresentations.representation_type' => 'written',
                    'FormRepresentations.representation !=' => '',
                ]);
            })
            ->where(['Forms.is_canonical' => true])
            ->where((new QueryExpression())->equalFields('Forms.lexical_entry_id', 'LexicalEntries.id'))
            ->orderBy([
                'Forms.id' => 'ASC',
                'FormRepresentations.is_preferred' => 'DESC',
                'FormRepresentations.id' => 'ASC',
            ])
            ->limit(1);
    }

    /**
     * @param \Cake\Event\EventInterface<\Cake\ORM\Table> $event Save event
     * @param \Cake\Datasource\EntityInterface $entity Entity being saved
     * @param \ArrayObject<string, mixed> $options Save options
     * @return void
     */
    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        if ($entity->isNew()) {
            $version = $entity->get('lock_version');
            if ($version === null || $version === '') {
                $entity->set('lock_version', 1);
            }

            return;
        }

        $id = $entity->get('id');
        if (!is_numeric($id)) {
            return;
        }

        $expected = (int)$entity->get('lock_version');
        $current = $this->find()
            ->select(['lock_version'])
            ->where([$this->getAlias() . '.id' => (int)$id])
            ->disableHydration()
            ->first();

        $currentVersion = (int)($current['lock_version'] ?? 0);
        if ($currentVersion !== $expected) {
            $entity->setError(
                'lock_version',
                ['stale' => 'The lexical entry has been modified by another request.'],
            );
            $event->stopPropagation();

            return;
        }

        $entity->set('lock_version', $currentVersion + 1);
    }

    /**
     * hasPhysicalTable method.
     */
    private function hasPhysicalTable(string $tableName): bool
    {
        return in_array(
            $tableName,
            $this->getConnection()->getSchemaCollection()->listTables(),
            true,
        );
    }
}
