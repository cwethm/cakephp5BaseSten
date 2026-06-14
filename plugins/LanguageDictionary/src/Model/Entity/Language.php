<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * Language Entity
 *
 * @property int $id
 * @property string $name                Human-readable language name (for example: English)
 * @property string|null $native_name    Native language name (for example: Secwepemctsín)
 * @property string|null $bcp47_tag      IETF language tag (for example: en-CA, shs)
 * @property string|null $iso_639_3      ISO 639-3 code (for example: eng, shs)
 * @property string $direction           Text direction (ltr, rtl, ttb)
 * @property bool $is_active             Active language flag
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
        'name' => true,
        'native_name' => true,
        'bcp47_tag' => true,
        'iso_639_3' => true,
        'direction' => true,
        'is_active' => true,
        'lexical_entries' => true,
        'forms' => true,
        'dictionaries' => true,
        'language_varieties' => true,
        'orthographies' => true,
    ];

    /**
     * Return a stable human-readable label using loaded row data only.
     */
    protected function _getDisplayLabel(): string
    {
        $name = (string)($this->get('name') ?? '');
        $nativeName = (string)($this->get('native_name') ?? '');

        if ($nativeName !== '' && $nativeName !== $name) {
            return sprintf('%s (%s)', $name, $nativeName);
        }

        if ($name !== '') {
            return $name;
        }

        return (string)($this->get('id') ?? '');
    }
}
