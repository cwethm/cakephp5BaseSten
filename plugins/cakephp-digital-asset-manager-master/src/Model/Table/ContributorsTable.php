<?php
namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Contributors Model
 *
 * @property \DigitalAssetManager\Model\Table\AttributionsTable|\Cake\ORM\Association\HasMany $Attributions
 *
 * @method \DigitalAssetManager\Model\Entity\Contributor get($primaryKey, $options = [])
 * @method \DigitalAssetManager\Model\Entity\Contributor newEntity($data = null, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Contributor[] newEntities(array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Contributor|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \DigitalAssetManager\Model\Entity\Contributor|bool saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \DigitalAssetManager\Model\Entity\Contributor patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Contributor[] patchEntities($entities, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Contributor findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ContributorsTable extends Table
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

        $this->setTable('contributors');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Attributions', [
            'foreignKey' => 'contributor_id',
            'className' => 'DigitalAssetManager.Attributions'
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->allowEmptyString('name', false);

        $validator
            ->scalar('details')
            ->allowEmptyString('details');

        return $validator;
    }
}
