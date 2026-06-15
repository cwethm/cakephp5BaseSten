<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class LanguageVarietiesTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('language_varieties');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages',
        ]);

        $this->belongsTo('ParentVarieties', [
            'foreignKey' => 'parent_id',
            'className' => 'LanguageDictionary.LanguageVarieties',
        ]);

        $this->hasMany('ChildVarieties', [
            'foreignKey' => 'parent_id',
            'className' => 'LanguageDictionary.LanguageVarieties',
        ]);

        $this->hasMany('Orthographies', [
            'foreignKey' => 'language_variety_id',
            'className' => 'LanguageDictionary.Orthographies',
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
            ->integer('parent_id')
            ->allowEmptyString('parent_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('code')
            ->maxLength('code', 50)
            ->requirePresence('code', 'create')
            ->notEmptyString('code')
            ->add('code', 'format', [
                'rule' => static fn(mixed $value): bool => preg_match('/^[a-z0-9_-]+$/', (string)$value) === 1,
                'message' => 'Variety code can contain lowercase letters, numbers, underscores, and hyphens only.',
            ]);

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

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
        $rules->add($rules->existsIn(['parent_id'], 'ParentVarieties'), ['errorField' => 'parent_id']);
        $rules->add($rules->isUnique(['language_id', 'code']), ['errorField' => 'code']);

        $rules->add(function ($entity): bool {
            $parentId = $entity->get('parent_id');
            if ($parentId === null || $parentId === '') {
                return true;
            }

            $id = $entity->get('id');

            return (int)$parentId !== (int)$id;
        }, 'noSelfParent', [
            'errorField' => 'parent_id',
            'message' => 'A variety cannot be its own parent.',
        ]);

        $rules->add(function ($entity): bool {
            $parentId = $entity->get('parent_id');
            if ($parentId === null || $parentId === '') {
                return true;
            }

            $parent = $this->find()
                ->select(['id', 'language_id'])
                ->where(['id' => (int)$parentId])
                ->disableHydration()
                ->first();

            if ($parent === null) {
                return true;
            }

            return (int)$parent['language_id'] === (int)$entity->get('language_id');
        }, 'parentWithinLanguage', [
            'errorField' => 'parent_id',
            'message' => 'Parent variety must belong to the same language.',
        ]);

        $rules->add(function ($entity): bool {
            $entityId = $entity->get('id');
            $parentId = $entity->get('parent_id');
            if ($entityId === null || $parentId === null || $parentId === '') {
                return true;
            }

            $visited = [(int)$entityId => true];
            $current = (int)$parentId;

            while ($current !== 0) {
                if (isset($visited[$current])) {
                    return false;
                }
                $visited[$current] = true;

                $next = $this->find()
                    ->select(['parent_id'])
                    ->where(['id' => $current])
                    ->disableHydration()
                    ->first();

                if ($next === null || $next['parent_id'] === null) {
                    break;
                }

                $current = (int)$next['parent_id'];
            }

            return true;
        }, 'noCircularParent', [
            'errorField' => 'parent_id',
            'message' => 'Circular variety parent relationships are not allowed.',
        ]);

        return $rules;
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery<\LanguageDictionary\Model\Table\EntityInterface> $query Query instance
     * @param array<string,mixed> $options
     * @return \Cake\ORM\Query\SelectQuery<\LanguageDictionary\Model\Table\EntityInterface>
     */
    public function findForLanguage(SelectQuery $query, array $options): SelectQuery
    {
        $languageId = $options['language_id'] ?? null;
        if (!is_numeric($languageId)) {
            return $query->where('1 = 0');
        }

        return $query
            ->where([$this->getAlias() . '.language_id' => (int)$languageId])
            ->orderBy([
                $this->getAlias() . '.display_order' => 'ASC',
                $this->getAlias() . '.name' => 'ASC',
            ]);
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery<\LanguageDictionary\Model\Table\EntityInterface> $query Query instance
     * @param array<string,mixed> $options
     * @return \Cake\ORM\Query\SelectQuery<\LanguageDictionary\Model\Table\EntityInterface>
     */
    public function findSelectable(SelectQuery $query, array $options = []): SelectQuery
    {
        $query = $query->where([$this->getAlias() . '.is_active' => true]);

        $languageId = $options['language_id'] ?? null;
        if (is_numeric($languageId)) {
            $query = $query->where([$this->getAlias() . '.language_id' => (int)$languageId]);
        }

        return $query->orderBy([
            $this->getAlias() . '.display_order' => 'ASC',
            $this->getAlias() . '.name' => 'ASC',
        ]);
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery<\LanguageDictionary\Model\Table\EntityInterface> $query Query instance
     * @param array<string,mixed> $options
     * @return \Cake\ORM\Query\SelectQuery<\LanguageDictionary\Model\Table\EntityInterface>
     */
    public function findTree(SelectQuery $query, array $options = []): SelectQuery
    {
        $languageId = $options['language_id'] ?? null;
        if (is_numeric($languageId)) {
            $query = $query->where([$this->getAlias() . '.language_id' => (int)$languageId]);
        }

        // Phase 1 simple tree ordering; recursive materialization is deferred.
        return $query->orderBy([
            $this->getAlias() . '.parent_id' => 'ASC',
            $this->getAlias() . '.display_order' => 'ASC',
            $this->getAlias() . '.name' => 'ASC',
        ]);
    }
}
