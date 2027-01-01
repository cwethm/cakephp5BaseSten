<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class VisibilityStatusesTable extends Table
{
    /**
     * initialize method.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('visibility_statuses');
        $this->setDisplayField('label');
        $this->setPrimaryKey('id');

        $this->hasMany('LexicalEntries', [
            'foreignKey' => 'visibility_status_id',
            'className' => 'LanguageDictionary.LexicalEntries',
        ]);
        $this->hasMany('Senses', [
            'foreignKey' => 'visibility_status_id',
            'className' => 'LanguageDictionary.Senses',
        ]);
        $this->hasMany('SenseDefinitions', [
            'foreignKey' => 'visibility_status_id',
            'className' => 'LanguageDictionary.SenseDefinitions',
        ]);
        $this->hasMany('UsageExamples', [
            'foreignKey' => 'visibility_status_id',
            'className' => 'LanguageDictionary.UsageExamples',
        ]);
    }

    /**
     * validationDefault method.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('code')
            ->maxLength('code', 64)
            ->requirePresence('code', 'create')
            ->notEmptyString('code');

        $validator
            ->scalar('label')
            ->maxLength('label', 128)
            ->requirePresence('label', 'create')
            ->notEmptyString('label');

        return $validator;
    }

    /**
     * buildRules method.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['code']), ['errorField' => 'code']);

        return $rules;
    }
}
