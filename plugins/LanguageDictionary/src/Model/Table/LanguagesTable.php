<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Languages Model
 *
 * Core lookup table for natural languages (e.g. English, French, Swahili).
 *
 * Associations (skeleton — full wiring added in phase 2):
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable $LexicalEntries
 * @property \LanguageDictionary\Model\Table\FormsTable $Forms
 * @property \LanguageDictionary\Model\Table\DictionariesTable $Dictionaries
 */
class LanguagesTable extends Table
{
    public const DIRECTION_LTR = 'ltr';
    public const DIRECTION_RTL = 'rtl';
    public const DIRECTION_TTB = 'ttb';

    /** @var list<string> */
    public const DIRECTIONS = [
        self::DIRECTION_LTR,
        self::DIRECTION_RTL,
        self::DIRECTION_TTB,
    ];

    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('languages');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('LexicalEntries', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.LexicalEntries',
        ]);
        $this->hasMany('Forms', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Forms',
        ]);
        $this->hasMany('LanguageVarieties', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.LanguageVarieties',
        ]);
        $this->hasMany('Orthographies', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Orthographies',
        ]);
        $this->belongsToMany('Dictionaries', [
            'foreignKey' => 'language_id',
            'targetForeignKey' => 'dictionary_id',
            'joinTable' => 'dictionaries_languages',
            'className' => 'LanguageDictionary.Dictionaries',
        ]);
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('native_name')
            ->maxLength('native_name', 255)
            ->allowEmptyString('native_name');

        $validator
            ->scalar('bcp47_tag')
            ->maxLength('bcp47_tag', 35)
            ->allowEmptyString('bcp47_tag')
            ->add('bcp47_tag', 'format', [
                'rule' => static function (mixed $value): bool {
                    if ($value === null || $value === '') {
                        return true;
                    }

                    return preg_match('/^[A-Za-z]{1,8}(?:-[A-Za-z0-9]{1,8})*$/', (string)$value) === 1;
                },
                'message' => 'BCP 47 tags must be subtags separated by hyphens (for example: en, en-CA, shs).',
            ]);

        $validator
            ->scalar('iso_639_3')
            ->lengthBetween('iso_639_3', [3, 3])
            ->allowEmptyString('iso_639_3')
            ->add('iso_639_3', 'format', [
                'rule' => static function (mixed $value): bool {
                    if ($value === null || $value === '') {
                        return true;
                    }

                    return preg_match('/^[a-z]{3}$/', strtolower((string)$value)) === 1;
                },
                'message' => 'ISO 639-3 codes must contain exactly three letters.',
            ]);

        $validator
            ->scalar('direction')
            ->requirePresence('direction', 'create')
            ->inList('direction', self::DIRECTIONS)
            ->notEmptyString('direction');

        $validator
            ->boolean('is_active')
            ->requirePresence('is_active', 'create')
            ->notEmptyString('is_active');

        return $validator;
    }

    /**
     * buildRules method.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['name']), ['errorField' => 'name']);
        $rules->add($rules->isUnique(['bcp47_tag']), ['errorField' => 'bcp47_tag']);
        $rules->add($rules->isUnique(['iso_639_3']), ['errorField' => 'iso_639_3']);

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
            ->orderBy([$this->getAlias() . '.name' => 'ASC']);
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface> $query Query instance
     * @param array<string,mixed> $options
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    public function findForDictionary(SelectQuery $query, array $options): SelectQuery
    {
        $dictionaryId = $options['dictionary_id'] ?? null;
        if (!is_numeric($dictionaryId)) {
            return $query->where('1 = 0');
        }

        return $query
            ->matching('Dictionaries', static function (SelectQuery $q) use ($dictionaryId): SelectQuery {
                return $q->where(['Dictionaries.id' => (int)$dictionaryId]);
            })
            ->orderBy([$this->getAlias() . '.name' => 'ASC']);
    }

    /**
     * findWithVarieties method.
     *
     * @param \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface> $query Query instance
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    public function findWithVarieties(SelectQuery $query): SelectQuery
    {
        return $query->contain([
            'LanguageVarieties' => static function (SelectQuery $q): SelectQuery {
                return $q
                    ->where(['LanguageVarieties.is_active' => true])
                    ->orderBy([
                        'LanguageVarieties.display_order' => 'ASC',
                        'LanguageVarieties.name' => 'ASC',
                    ]);
            },
        ]);
    }

    /**
     * Prevent hard delete of referenced language rows.
     *
     * @param \Cake\Event\EventInterface<\Cake\ORM\Table> $event Delete event
     * @param \Cake\Datasource\EntityInterface $entity Entity to delete
     * @param \ArrayObject<string,mixed> $options Delete options
     * @return void
     */
    public function beforeDelete(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        $id = $entity->get('id');
        if (!is_numeric($id)) {
            return;
        }

        $languageId = (int)$id;
        $hasEntries = $this->LexicalEntries->exists(['language_id' => $languageId]);
        $hasForms = $this->Forms->exists(['language_id' => $languageId]);

        if ($hasEntries || $hasForms) {
            $event->stopPropagation();
            $event->setResult(false);
        }
    }
}
