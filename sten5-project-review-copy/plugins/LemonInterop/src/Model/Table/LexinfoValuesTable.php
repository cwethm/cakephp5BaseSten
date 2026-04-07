<?php
declare(strict_types=1);

namespace LemonInterop\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LexinfoValues Model
 *
 * @method \LemonInterop\Model\Entity\LexinfoValue newEmptyEntity()
 * @method \LemonInterop\Model\Entity\LexinfoValue newEntity(array $data, array $options = [])
 * @method array<\LemonInterop\Model\Entity\LexinfoValue> newEntities(array $data, array $options = [])
 * @method \LemonInterop\Model\Entity\LexinfoValue get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \LemonInterop\Model\Entity\LexinfoValue findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \LemonInterop\Model\Entity\LexinfoValue patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\LemonInterop\Model\Entity\LexinfoValue> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \LemonInterop\Model\Entity\LexinfoValue|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \LemonInterop\Model\Entity\LexinfoValue saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\LemonInterop\Model\Entity\LexinfoValue>|\Cake\Datasource\ResultSetInterface<\LemonInterop\Model\Entity\LexinfoValue>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\LemonInterop\Model\Entity\LexinfoValue>|\Cake\Datasource\ResultSetInterface<\LemonInterop\Model\Entity\LexinfoValue> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\LemonInterop\Model\Entity\LexinfoValue>|\Cake\Datasource\ResultSetInterface<\LemonInterop\Model\Entity\LexinfoValue>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\LemonInterop\Model\Entity\LexinfoValue>|\Cake\Datasource\ResultSetInterface<\LemonInterop\Model\Entity\LexinfoValue> deleteManyOrFail(iterable $entities, array $options = [])
 */
class LexinfoValuesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('lexinfo_values');
        $this->setDisplayField('label');
        $this->setPrimaryKey('id');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('category')
            ->maxLength('category', 128)
            ->allowEmptyString('category');

        $validator
            ->scalar('uri')
            ->maxLength('uri', 512)
            ->requirePresence('uri', 'create')
            ->notEmptyString('uri');

        $validator
            ->scalar('label')
            ->maxLength('label', 128)
            ->allowEmptyString('label');

        $validator
            ->scalar('code')
            ->maxLength('code', 64)
            ->allowEmptyString('code');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        return $validator;
    }
}
