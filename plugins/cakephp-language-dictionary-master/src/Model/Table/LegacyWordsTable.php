<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LegacyWords Model
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable|\Cake\ORM\Association\BelongsTo $LexicalEntries
 * @property \LanguageDictionary\Model\Table\UsersTable|\Cake\ORM\Association\BelongsTo $Users
 *
 * @method \LanguageDictionary\Model\Entity\LegacyWord get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\LegacyWord newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LegacyWord[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LegacyWord|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LegacyWord saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LegacyWord patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LegacyWord[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LegacyWord findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LegacyWordsTable extends Table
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

        $this->setTable('legacy_words');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
            'className' => 'Usermgmt.Users'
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
            ->scalar('denotes')
            ->maxLength('denotes', 277)
            ->allowEmptyString('denotes');

        $validator
            ->scalar('other_form')
            ->maxLength('other_form', 35)
            ->allowEmptyString('other_form');

        $validator
            ->scalar('category')
            ->maxLength('category', 42)
            ->allowEmptyString('category');

        $validator
            ->scalar('joe')
            ->maxLength('joe', 99)
            ->allowEmptyString('joe');

        $validator
            ->scalar('old_comments')
            ->maxLength('old_comments', 1569)
            ->allowEmptyString('old_comments');

        $validator
            ->scalar('serial_number')
            ->maxLength('serial_number', 4)
            ->allowEmptyString('serial_number');

        $validator
            ->scalar('last_date_edit')
            ->maxLength('last_date_edit', 10)
            ->allowEmptyString('last_date_edit');

        $validator
            ->scalar('dictionary_level')
            ->maxLength('dictionary_level', 40)
            ->allowEmptyString('dictionary_level');

        $validator
            ->scalar('sample_sentence')
            ->maxLength('sample_sentence', 120)
            ->allowEmptyString('sample_sentence');

        $validator
            ->scalar('subject_1')
            ->maxLength('subject_1', 131)
            ->allowEmptyString('subject_1');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmptyString('modified_by');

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
        $rules->add($rules->existsIn(['lexical_entry_id'], 'LexicalEntries'));
        $rules->add($rules->existsIn(['user_id'], 'Users'));

        return $rules;
    }
}
