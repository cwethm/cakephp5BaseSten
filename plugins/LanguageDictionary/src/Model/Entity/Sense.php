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
        'definition'       => true,
        'order'            => true,
        'created'          => true,
        'modified'         => true,
        'lexical_entry'    => true,
    ];
}
