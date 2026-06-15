<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use LanguageDictionary\Presentation\CollationProfiles;
use LanguageDictionary\Presentation\NormalizationProfiles;

/**
 * @property \LanguageDictionary\Model\Table\LanguageVarietiesTable $LanguageVarieties
 */
class OrthographiesTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('orthographies');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages',
        ]);

        $this->belongsTo('LanguageVarieties', [
            'foreignKey' => 'language_variety_id',
            'className' => 'LanguageDictionary.LanguageVarieties',
        ]);
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('language_id')
            ->requirePresence('language_id', 'create')
            ->notEmptyString('language_id');

        $validator
            ->integer('language_variety_id')
            ->allowEmptyString('language_variety_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('code')
            ->maxLength('code', 100)
            ->requirePresence('code', 'create')
            ->notEmptyString('code')
            ->add('code', 'format', [
                'rule' => static fn(mixed $value): bool => preg_match('/^[a-z0-9_-]+$/', (string)$value) === 1,
                'message' => 'Orthography code can contain lowercase letters, numbers, underscores, and hyphens only.',
            ]);

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->scalar('normalization_profile')
            ->maxLength('normalization_profile', 100)
            ->allowEmptyString('normalization_profile')
            ->inList('normalization_profile', NormalizationProfiles::ALL, 'Unknown normalization profile.');

        $validator
            ->scalar('collation_profile')
            ->maxLength('collation_profile', 100)
            ->allowEmptyString('collation_profile')
            ->inList('collation_profile', CollationProfiles::ALL, 'Unknown collation profile.');

        $validator
            ->boolean('is_default')
            ->requirePresence('is_default', 'create')
            ->notEmptyString('is_default');

        $validator
            ->boolean('is_active')
            ->requirePresence('is_active', 'create')
            ->notEmptyString('is_active');

        $validator
            ->integer('display_order')
            ->allowEmptyString('display_order');

        return $validator;
    }

    /**
     * buildRules method.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['language_id'], 'Languages'), ['errorField' => 'language_id']);
        $rules->add($rules->existsIn(['language_variety_id'], 'LanguageVarieties'), ['errorField' => 'language_variety_id']);

        $rules->add(function ($entity): bool {
            $varietyId = $entity->get('language_variety_id');
            if ($varietyId === null || $varietyId === '') {
                return true;
            }

            $variety = $this->LanguageVarieties->find()
                ->select(['id', 'language_id'])
                ->where(['id' => (int)$varietyId])
                ->disableHydration()
                ->first();

            if ($variety === null) {
                return true;
            }

            return (int)$variety['language_id'] === (int)$entity->get('language_id');
        }, 'varietyWithinLanguage', [
            'errorField' => 'language_variety_id',
            'message' => 'Selected language variety must belong to the selected language.',
        ]);

        $rules->add(function ($entity): bool {
            $conditions = [
                'language_id' => $entity->get('language_id'),
                'code' => $entity->get('code'),
            ];

            $varietyId = $entity->get('language_variety_id');
            if ($varietyId === null || $varietyId === '') {
                $conditions['language_variety_id IS'] = null;
            } else {
                $conditions['language_variety_id'] = (int)$varietyId;
            }

            $query = $this->find()->where($conditions);
            if ($entity->get('id') !== null) {
                $query->where(['id !=' => (int)$entity->get('id')]);
            }

            return !$query->count();
        }, 'uniqueCodeInScope', [
            'errorField' => 'code',
            'message' => 'Orthography code must be unique within its language/variety scope.',
        ]);

        $rules->add(function ($entity): bool {
            if (!$entity->get('is_default')) {
                return true;
            }

            $conditions = [
                'language_id' => $entity->get('language_id'),
                'is_default' => true,
            ];

            $varietyId = $entity->get('language_variety_id');
            if ($varietyId === null || $varietyId === '') {
                $conditions['language_variety_id IS'] = null;
            } else {
                $conditions['language_variety_id'] = (int)$varietyId;
            }

            $query = $this->find()->where($conditions);
            if ($entity->get('id') !== null) {
                $query->where(['id !=' => (int)$entity->get('id')]);
            }

            return !$query->count();
        }, 'singleDefaultPerScope', [
            'errorField' => 'is_default',
            'message' => 'Only one default orthography is allowed per language/variety scope.',
        ]);

        return $rules;
    }

    /**
     * findActive method.
     *
     * @param \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface> $query Query instance
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    public function findActive(SelectQuery $query): SelectQuery
    {
        return $query
            ->where([$this->getAlias() . '.is_active' => true])
            ->orderBy([
                $this->getAlias() . '.display_order' => 'ASC',
                $this->getAlias() . '.name' => 'ASC',
            ]);
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface> $query Query instance
     * @param array<string,mixed> $options
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    public function findForLanguageVariety(SelectQuery $query, array $options): SelectQuery
    {
        $languageId = $options['language_id'] ?? null;
        if (!is_numeric($languageId)) {
            return $query->where('1 = 0');
        }

        $query = $query->where([$this->getAlias() . '.language_id' => (int)$languageId]);

        $varietyId = $options['language_variety_id'] ?? null;
        if ($varietyId === null || $varietyId === '') {
            return $query
                ->where([$this->getAlias() . '.language_variety_id IS' => null])
                ->orderBy([
                    $this->getAlias() . '.display_order' => 'ASC',
                    $this->getAlias() . '.name' => 'ASC',
                ]);
        }

        return $query
            ->where([
                'OR' => [
                    [$this->getAlias() . '.language_variety_id' => (int)$varietyId],
                    [$this->getAlias() . '.language_variety_id IS' => null],
                ],
            ])
            ->orderBy([
                $this->getAlias() . '.language_variety_id' => 'DESC',
                $this->getAlias() . '.display_order' => 'ASC',
                $this->getAlias() . '.name' => 'ASC',
            ]);
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface> $query Query instance
     * @param array<string,mixed> $options
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    public function findDefault(SelectQuery $query, array $options): SelectQuery
    {
        $languageId = $options['language_id'] ?? null;
        if (!is_numeric($languageId)) {
            return $query->where('1 = 0');
        }

        $query = $query
            ->where([
                $this->getAlias() . '.language_id' => (int)$languageId,
                $this->getAlias() . '.is_default' => true,
                $this->getAlias() . '.is_active' => true,
            ]);

        $varietyId = $options['language_variety_id'] ?? null;
        if ($varietyId === null || $varietyId === '') {
            return $query
                ->where([$this->getAlias() . '.language_variety_id IS' => null])
                ->orderBy([$this->getAlias() . '.display_order' => 'ASC']);
        }

        return $query
            ->where([
                'OR' => [
                    [$this->getAlias() . '.language_variety_id' => (int)$varietyId],
                    [$this->getAlias() . '.language_variety_id IS' => null],
                ],
            ])
            ->orderBy([
                $this->getAlias() . '.language_variety_id' => 'DESC',
                $this->getAlias() . '.display_order' => 'ASC',
            ]);
    }
}
