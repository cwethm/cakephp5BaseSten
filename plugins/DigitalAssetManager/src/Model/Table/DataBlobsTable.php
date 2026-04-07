<?php
namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DataBlobs Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Assets
 *
 * @method \DigitalAssetManager\Model\Entity\DataBlob get($primaryKey, $options = [])
 * @method \DigitalAssetManager\Model\Entity\DataBlob newEntity($data = null, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\DataBlob[] newEntities(array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\DataBlob|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \DigitalAssetManager\Model\Entity\DataBlob patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\DataBlob[] patchEntities($entities, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\DataBlob findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DataBlobsTable extends Table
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

        $this->setTable('data_blobs');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Assets', [
            'className' => 'DigitalAssetManager.Assets'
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
            ->requirePresence('blob_contents', 'create')
            ->notEmpty('blob_contents');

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

        return $rules;
    }
}
