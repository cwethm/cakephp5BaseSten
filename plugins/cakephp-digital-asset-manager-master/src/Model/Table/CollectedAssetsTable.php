<?php
namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CollectedAssets Model
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable|\Cake\ORM\Association\BelongsTo $Assets
 * @property |\Cake\ORM\Association\BelongsTo $ChildAssets
 * @property \DigitalAssetManager\Model\Table\UsersTable|\Cake\ORM\Association\BelongsTo $Users
 *
 * @method \DigitalAssetManager\Model\Entity\CollectedAsset get($primaryKey, $options = [])
 * @method \DigitalAssetManager\Model\Entity\CollectedAsset newEntity($data = null, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\CollectedAsset[] newEntities(array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\CollectedAsset|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \DigitalAssetManager\Model\Entity\CollectedAsset patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\CollectedAsset[] patchEntities($entities, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\CollectedAsset findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CollectedAssetsTable extends Table
{

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('collected_assets');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Assets', [
            'foreignKey' => 'asset_id',
            'joinType' => 'INNER',
            'className' => 'DigitalAssetManager.Assets'
        ]);
        $this->belongsTo('CollectedAsset', [
            'foreignKey' => 'child_asset_id',
            'joinType' => 'INNER',
            'className' => 'DigitalAssetManager.Assets'
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
            'className' => 'DigitalAssetManager.Users'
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
            ->allowEmpty('id', 'create');

        $validator
            ->scalar('collection_type')
            ->maxLength('collection_type', 144)
            ->requirePresence('collection_type', 'create')
            ->notEmpty('collection_type');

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
        $rules->add($rules->existsIn(['asset_id'], 'Assets'));
        $rules->add($rules->existsIn(['child_asset_id'], 'Assets'));
        $rules->add($rules->existsIn(['user_id'], 'Users'));

        return $rules;
    }
}
