<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * MetaInfos Model
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\BelongsTo $Assets
 *
 * @method \DigitalAssetManager\Model\Entity\MetaInfo newEmptyEntity()
 * @method \DigitalAssetManager\Model\Entity\MetaInfo newEntity(array $data, array $options = [])
 * @method array<\DigitalAssetManager\Model\Entity\MetaInfo> newEntities(array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\MetaInfo get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \DigitalAssetManager\Model\Entity\MetaInfo findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\MetaInfo patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\DigitalAssetManager\Model\Entity\MetaInfo> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\MetaInfo|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\MetaInfo saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\MetaInfo>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\MetaInfo>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\MetaInfo>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\MetaInfo> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\MetaInfo>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\MetaInfo>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\MetaInfo>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\MetaInfo> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class MetaInfosTable extends Table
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

        $this->setTable('meta_infos');
        $this->setDisplayField('name');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Assets', [
            'foreignKey' => 'asset_id',
            'joinType' => 'INNER',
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
            ->integer('asset_id')
            ->notEmptyString('asset_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('section')
            ->maxLength('section', 137)
            ->allowEmptyString('section');

        $validator
            ->scalar('value')
            ->maxLength('value', 16777215)
            ->requirePresence('value', 'create')
            ->notEmptyString('value');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['asset_id'], 'Assets'), ['errorField' => 'asset_id']);

        return $rules;
    }
}
