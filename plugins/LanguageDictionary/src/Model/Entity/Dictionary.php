<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * Dictionary Entity
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \LanguageDictionary\Model\Entity\Language[] $languages
 * @property \LanguageDictionary\Model\Entity\LexicalEntry[] $lexical_entries
 */
class Dictionary extends Entity
{
    protected array $_accessible = [
        'name'            => true,
        'description'     => true,
        'created'         => true,
        'modified'        => true,
        'languages'       => true,
        'lexical_entries' => true,
    ];
}
