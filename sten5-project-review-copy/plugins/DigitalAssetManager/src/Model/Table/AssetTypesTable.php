<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AssetTypes Model
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\HasMany $Assets
 *
 * @method \DigitalAssetManager\Model\Entity\AssetType newEmptyEntity()
 * @method \DigitalAssetManager\Model\Entity\AssetType newEntity(array $data, array $options = [])
 * @method array<\DigitalAssetManager\Model\Entity\AssetType> newEntities(array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\AssetType get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \DigitalAssetManager\Model\Entity\AssetType findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\AssetType patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\DigitalAssetManager\Model\Entity\AssetType> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\AssetType|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\AssetType saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\AssetType>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\AssetType>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\AssetType>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\AssetType> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\AssetType>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\AssetType>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\AssetType>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\AssetType> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AssetTypesTable extends Table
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

        $this->setTable('asset_types');
        $this->setDisplayField('name');

        $this->addBehavior('Timestamp');

        $this->hasMany('Assets', [
            'foreignKey' => 'asset_type_id',
            'className' => 'DigitalAssetManager.Assets',
        ]);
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
            ->integer('id')
            ->requirePresence('id', 'create')
            ->notEmptyString('id');

        $validator
            ->scalar('category')
            ->maxLength('category', 227)
            ->requirePresence('category', 'create')
            ->notEmptyString('category');

        $validator
            ->scalar('name')
            ->maxLength('name', 77)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('description')
            ->maxLength('description', 16777215)
            ->requirePresence('description', 'create')
            ->notEmptyString('description');

        return $validator;
    }
}
