<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class FileUploadsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('file_uploads');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp'); // Adds created/modified auto fields
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->uuid('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->scalar('original_filename')
            ->maxLength('original_filename', 255)
            ->notEmptyString('original_filename');

        $validator
            ->scalar('filename')
            ->maxLength('filename', 255)
            ->notEmptyString('filename');

        $validator
            ->scalar('mime_type')
            ->maxLength('mime_type', 255)
            ->notEmptyString('mime_type');

        $validator
            ->integer('filesize')
            ->notEmptyString('filesize');

        $validator
            ->scalar('model')
            ->maxLength('model', 255)
            ->allowEmptyString('model');

        $validator
            ->uuid('foreign_key')
            ->allowEmptyString('foreign_key');

        return $validator;
    }
}
S