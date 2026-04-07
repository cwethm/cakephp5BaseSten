<?php
namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * MetaInfos Model
 *
 * @property \Cake\ORM\Association\BelongsToMany $Assets
 *
 * @method \DigitalAssetManager\Model\Entity\MetaInfo get($primaryKey, $options = [])
 * @method \DigitalAssetManager\Model\Entity\MetaInfo newEntity($data = null, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\MetaInfo[] newEntities(array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\MetaInfo|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \DigitalAssetManager\Model\Entity\MetaInfo patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\MetaInfo[] patchEntities($entities, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\MetaInfo findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class MetaInfosTable extends Table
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

        $this->setTable('meta_infos');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Assets');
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
            ->requirePresence('name', 'create')
            ->notEmpty('name');

        $validator
            ->requirePresence('value', 'create')
            ->notEmpty('value');

        return $validator;
    }
}
