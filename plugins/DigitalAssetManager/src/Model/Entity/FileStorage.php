<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * FileStorage Entity
 *
 * Mirrors rows from the legacy/new `file_storage` table used for original
 * binary storage references.
 *
 * @property string $id
 * @property string|null $user_id
 * @property string|null $foreign_key
 * @property string|null $model
 * @property string $filename
 * @property int|null $filesize
 * @property string|null $mime_type
 * @property string|null $extension
 * @property string|null $hash
 * @property string|null $path
 * @property string|null $adapter
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 */
class FileStorage extends Entity
{
    protected array $_accessible = [
        'user_id' => true,
        'foreign_key' => true,
        'model' => true,
        'filename' => true,
        'filesize' => true,
        'mime_type' => true,
        'extension' => true,
        'hash' => true,
        'path' => true,
        'adapter' => true,
        'created' => true,
        'modified' => true,
    ];
}
