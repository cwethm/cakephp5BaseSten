<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Attachments Model
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable&\Cake\ORM\Association\BelongsTo $Assets
 *
 * @method \DigitalAssetManager\Model\Entity\Attachment newEmptyEntity()
 * @method \DigitalAssetManager\Model\Entity\Attachment newEntity(array $data, array $options = [])
 * @method array<\DigitalAssetManager\Model\Entity\Attachment> newEntities(array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attachment get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \DigitalAssetManager\Model\Entity\Attachment findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attachment patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\DigitalAssetManager\Model\Entity\Attachment> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attachment|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Attachment saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\Attachment>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\Attachment>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\Attachment>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\Attachment> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\Attachment>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\Attachment>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\DigitalAssetManager\Model\Entity\Attachment>|\Cake\Datasource\ResultSetInterface<\DigitalAssetManager\Model\Entity\Attachment> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AttachmentsTable extends Table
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

        $this->setTable('attachments');
        $this->setDisplayField('model');

        $this->addBehavior('Timestamp');
        // assocs
       $this->belongsTo('Assets', [
            'className' => 'DigitalAssetManager.Assets',
            'foreignKey' => 'asset_id',
        ]);
        // This should be a generic polymorphic association
        $this->belongsTo('LexicalEntries', [
            'polymorphic' => true,
            'foreignKey' => 'Attachments.foreign_key',
            'conditions' => [
                'Attachments.model' => 'LexicalEntries' // or make this dynamic
            ],
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
        // This should be a generic polymorphic association
        $this->belongsTo('Senses', [
            'polymorphic' => true,
            'foreignKey' => 'Attachments.foreign_key',
            'conditions' => [
                'Attachments.model' => 'Senses' // or make this dynamic
            ],
            'className' => 'LanguageDictionary.Senses'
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
        // $validator
        //     ->nonNegativeInteger('id')
        //     ->requirePresence('id', 'create')
        //     ->notEmptyString('id');

        $validator
            ->integer('asset_id')
            ->notEmptyString('asset_id');

        $validator
            ->scalar('model')
            ->maxLength('model', 42)
            ->requirePresence('model', 'create')
            ->notEmptyString('model');

        $validator
            ->integer('foreign_key')
            ->requirePresence('foreign_key', 'create')
            ->notEmptyString('foreign_key');

        $validator
            ->scalar('type')
            ->maxLength('type', 255)
            ->allowEmptyString('type');

        $validator
            ->boolean('active')
            ->notEmptyString('active');

        $validator
            ->dateTime('trashed')
            ->allowEmptyDateTime('trashed');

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
