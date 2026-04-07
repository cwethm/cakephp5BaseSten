<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Languages Model
 *
 * @property \LanguageDictionary\Model\Table\FormsTable|\Cake\ORM\Association\HasMany $Forms
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable|\Cake\ORM\Association\HasMany $LexicalEntries
 * @property \LanguageDictionary\Model\Table\DictionariesTable|\Cake\ORM\Association\BelongsToMany $Dictionaries
 *
 * @method \LanguageDictionary\Model\Entity\Language get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\Language newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Language[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Language|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Language saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Language patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Language[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Language findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LanguagesTable extends Table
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

        $this->setTable('languages');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Forms', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Forms'
        ]);
        $this->hasMany('LexicalEntries', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
        $this->belongsToMany('Dictionaries', [
            'foreignKey' => 'language_id',
            'targetForeignKey' => 'dictionary_id',
            'joinTable' => 'dictionaries_languages',
            'className' => 'LanguageDictionary.Dictionaries'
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
            ->scalar('abbreviation')
            ->maxLength('abbreviation', 10)
            ->requirePresence('abbreviation', 'create')
            ->allowEmptyString('abbreviation', false);

        $validator
            ->scalar('letters')
            ->maxLength('letters', 255)
            ->allowEmptyString('letters');

        $validator
            ->scalar('keyboard_characters')
            ->maxLength('keyboard_characters', 255)
            ->allowEmptyString('keyboard_characters');

        return $validator;
    }
    
    
	/**
	 * Used to get all settings
	 *
	 * @access public
	 * @return array
	 */
	public function getAllLDSettings() {

		$result = $this->find()->toArray();

		return $result;
	}
}
