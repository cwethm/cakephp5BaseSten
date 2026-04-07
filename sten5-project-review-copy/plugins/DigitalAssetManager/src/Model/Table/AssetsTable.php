<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class AssetsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('assets'); // Matches your DB table
        $this->setDisplayField('title'); // What shows when printed
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp'); // Auto-manage created/modified

        // $this->hasOne('MediaAsset', [
        //     'className' => 'FileStorage.FileStorage',
        //     'foreignKey' => 'foreign_key',
        //     'conditions' => ['model' => 'MediaAsset'],
        //     'dependent' => true,
        // ]);
        $this->hasOne('MediaAsset', [
            'className' => 'FileStorage.FileStorage',
            'foreignKey' => 'foreign_key',
            'bindingKey' => 'id',
            'conditions' => ['MediaAsset.model' => 'MediaAsset'], // FIXED: qualified
            'dependent' => true,
            'propertyName' => 'media_asset',
            'joinType' => 'INNER', // Optional but explicit
        ]);

        $this->hasMany('CoverImageSenses', [
            'className' => 'LanguageDictionary.Senses',
            'foreignKey' => 'coverimg',
            'propertyName' => 'cover_image_senses',
        ]);

        $this->hasMany('CoverSoundSenses', [
            'className' => 'LanguageDictionary.Senses',
            'foreignKey' => 'coversnd',
            'propertyName' => 'cover_sound_senses',
        ]);
        $this->hasMany('Attachments', [
            'foreignKey' => 'asset_id',
            'className' => 'DigitalAssetManager.Attachments'
        ]);     

    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('filename')
            ->maxLength('filename', 255)
            ->requirePresence('filename', 'create')
            ->notEmptyString('filename');

        $validator
            ->scalar('title')
            ->maxLength('title', 255)
            ->allowEmptyString('title');

        $validator
            ->scalar('mime_type')
            ->maxLength('mime_type', 255)
            ->requirePresence('mime_type', 'create')
            ->notEmptyString('mime_type');

        $validator
            ->integer('filesize')
            ->requirePresence('filesize', 'create')
            ->notEmptyString('filesize');

        return $validator;
    }
}
