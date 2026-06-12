<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;
use DigitalAssetManager\Model\Table\AttachmentsTable;

/**
 * Attachment Entity
 *
 * Represents a polymorphic link between a digital asset and a target model
 * record. The `model` field must contain one of the
 * AttachmentsTable::ATTACHMENT_MODEL_* constants.
 *
 * @property int $id
 * @property int $asset_id
 * @property string $model       One of AttachmentsTable::ATTACHMENT_MODELS
 * @property int $foreign_key    PK of the target record
 * @property string|null $type   Optional sub-type tag (e.g. 'cover', 'thumbnail')
 * @property bool $active
 * @property \Cake\I18n\DateTime|null $trashed
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset $asset
 */
class Attachment extends Entity
{
    protected array $_accessible = [
        'asset_id'    => true,
        'model'       => true,
        'foreign_key' => true,
        'type'        => true,
        'active'      => true,
        'trashed'     => true,
        'created'     => true,
        'modified'    => true,
        'asset'       => true,
    ];
}
