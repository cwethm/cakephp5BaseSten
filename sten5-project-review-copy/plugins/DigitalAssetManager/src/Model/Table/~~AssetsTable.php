<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Assets Model
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\BelongsTo $ParentAssets
 * @property \DigitalAssetManager\Model\Table\AssetTypesTable&\Cake\ORM\Association\BelongsTo $AssetTypes
 * @property \DigitalAssetManager\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\HasMany $ChildAssets
 * @property \DigitalAssetManager\Model\Table\AttachmentsTable&\Cake\ORM\Association\HasMany $Attachments
 * @property \DigitalAssetManager\Model\Table\MetaInfosTable&\Cake\ORM\Association\HasMany $MetaInfos
 * @property \DigitalAssetManager\Model\Table\Tested-assetMetadataTable&\Cake\ORM\Association\HasMany $Tested-assetMetadata
 * @property \DigitalAssetManager\Model\Table\Trested-attachmentsTable&\Cake\ORM\Association\HasMany $Trested-attachments
 * @property \DigitalAssetManager\Model\Table\Trested-metaInfosTable&\Cake\ORM\Association\HasMany $Trested-metaInfos
 *
 * @method \DigitalAssetManager\Model\Entity\Asset newEmptyEntity()
 * @method \DigitalAssetManager\Model\Entity\Asset newEntity(array $data, array $options = [])
 * @method array<\DigitalAssetManager\Model\Entity\Asset> newEntities(array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Asset get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \DigitalAssetManager\Model\Entity\Asset findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Asset patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\DigitalAssetManager\Model\Entity\Asset> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Asset|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Asset saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\Asset>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\Asset>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\Asset>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\Asset> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\Asset>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\Asset>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\Asset>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\Asset> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 * @mixin \Cake\ORM\Behavior\TreeBehavior
 */
class AssetsTable extends Table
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

        $this->setTable('assets');
        $this->setPrimaryKey('id'); // 👈 explicitly declare it
        $this->setDisplayField('name');

        $this->addBehavior('Timestamp');
        $this->addBehavior('Tree');

        $this->belongsTo('ParentAssets', [
            'className' => 'DigitalAssetManager.Assets',
            'foreignKey' => 'parent_id',
        ]);
        $this->belongsTo('AssetTypes', [
            'foreignKey' => 'asset_type_id',
            'joinType' => 'INNER',
            'className' => 'DigitalAssetManager.AssetTypes',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
            'className' => 'Usermgmt.Users',
        ]);
        $this->hasMany('ChildAssets', [
            'className' => 'DigitalAssetManager.Assets',
            'foreignKey' => 'parent_id',
        ]);
        $this->hasMany('MetaInfos', [
            'foreignKey' => 'asset_id',
            'className' => 'DigitalAssetManager.MetaInfos',
        ]);
        $this->hasMany('Attachments', [
            'foreignKey' => 'asset_id',
            'className' => 'DigitalAssetManager.Attachments',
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
            ->nonNegativeInteger('id')
            ->requirePresence('id', 'create')
            ->notEmptyString('id');

        $validator
            ->integer('parent_id')
            ->allowEmptyString('parent_id');

        $validator
            ->integer('asset_type_id')
            ->notEmptyString('asset_type_id');

        $validator
            ->scalar('slug')
            ->maxLength('slug', 255)
            ->requirePresence('slug', 'create')
            ->notEmptyString('slug');

        $validator
            ->integer('tag_count')
            ->notEmptyString('tag_count');

        $validator
            ->integer('sortorder')
            ->notEmptyString('sortorder');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('description')
            ->maxLength('description', 16777215)
            ->allowEmptyString('description');

        $validator
            ->integer('user_id')
            ->notEmptyString('user_id');

        $validator
            ->scalar('privacylevel')
            ->allowEmptyString('privacylevel');

        $validator
            ->notEmptyString('publicklink');

        $validator
            ->scalar('checksum')
            ->maxLength('checksum', 64)
            ->allowEmptyString('checksum');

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
        $rules->add($rules->existsIn(['parent_id'], 'ParentAssets'), ['errorField' => 'parent_id']);
        $rules->add($rules->existsIn(['asset_type_id'], 'AssetTypes'), ['errorField' => 'asset_type_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
