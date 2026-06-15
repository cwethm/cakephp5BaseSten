<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * Sense Entity
 *
 * @property int $id
 * @property int $lexical_entry_id
 * @property string|null $definition  Full prose definition
 * @property int|null $order          Display order within the entry
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \LanguageDictionary\Model\Entity\LexicalEntry $lexical_entry
 */
class Sense extends Entity
{
    protected array $_accessible = [
        'lexical_entry_id' => true,
        'sense_order' => true,
        'workflow_status_id' => true,
        'visibility_status_id' => true,
        'editorial_label' => true,
        'editorial_note' => true,
        'definition'       => true,
        'order'            => true,
        'lock_version' => true,
        'creator_id' => true,
        'modifier_id' => true,
        'created'          => true,
        'modified'         => true,
        'lexical_entry'    => true,
        'workflow_status' => true,
        'visibility_status' => true,
        'sense_definitions' => true,
        'usage_examples' => true,
        'classification_categories' => true,
        'attachments' => true,
        'sense_relations' => true,
    ];
}
