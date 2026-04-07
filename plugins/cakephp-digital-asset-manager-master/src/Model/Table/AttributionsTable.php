<?php
namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Attributions Model
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable|\Cake\ORM\Association\BelongsTo $Assets
 * @property \DigitalAssetManager\Model\Table\ContributorsTable|\Cake\ORM\Association\BelongsTo $Contributors
 *
 * @method \DigitalAssetManager\Model\Entity\Attribution get($primaryKey, $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attribution newEntity($data = null, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attribution[] newEntities(array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attribution|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attribution|bool saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attribution patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attribution[] patchEntities($entities, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attribution findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AttributionsTable extends Table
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

        $this->setTable('attributions');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Assets', [
            'foreignKey' => 'asset_id',
            'joinType' => 'INNER',
            'className' => 'DigitalAssetManager.Assets'
        ]);
        $this->belongsTo('Contributors', [
            'foreignKey' => 'contributor_id',
            'joinType' => 'INNER',
            'className' => 'DigitalAssetManager.Contributors'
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
            ->allowEmptyString('id', 'create');

        $validator
            ->scalar('type')
            ->maxLength('type', 123)
            ->requirePresence('type', 'create')
            ->allowEmptyString('type', false);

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
        $rules->add($rules->existsIn(['contributor_id'], 'Contributors'));

        return $rules;
    }
}
