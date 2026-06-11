<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * Language Entity
 *
 * @property int $id
 * @property string $name          Human-readable language name (e.g. "English")
 * @property string|null $iso_code BCP-47 / ISO 639 code (e.g. "en", "fr")
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \LanguageDictionary\Model\Entity\LexicalEntry[] $lexical_entries
 * @property \LanguageDictionary\Model\Entity\Form[] $forms
 * @property \LanguageDictionary\Model\Entity\Dictionary[] $dictionaries
 */
class Language extends Entity
{
    protected array $_accessible = [
        'name'     => true,
        'iso_code' => true,
        'created'  => true,
        'modified' => true,
        'lexical_entries' => true,
        'forms'           => true,
        'dictionaries'    => true,
    ];
}
