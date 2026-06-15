<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int $language_id
 * @property int|null $language_variety_id
 * @property string $name
 * @property string $code
 * @property string|null $description
 * @property string|null $normalization_profile
 * @property string|null $collation_profile
 * @property bool $is_default
 * @property bool $is_active
 * @property int|null $display_order
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 */
class Orthography extends Entity
{
    protected array $_accessible = [
        'language_id' => true,
        'language_variety_id' => true,
        'name' => true,
        'code' => true,
        'description' => true,
        'normalization_profile' => true,
        'collation_profile' => true,
        'is_default' => true,
        'is_active' => true,
        'display_order' => true,
        'language' => true,
        'language_variety' => true,
    ];

    /**
     * isLanguageWide method.
     */
    public function isLanguageWide(): bool
    {
        return $this->get('language_variety_id') === null;
    }

    /**
     * _getDisplayLabel method.
     */
    protected function _getDisplayLabel(): string
    {
        $name = (string)($this->get('name') ?? '');
        if ($name === '') {
            $name = (string)($this->get('id') ?? '');
        }

        if ((bool)$this->get('is_default')) {
            return $name . ' (default)';
        }

        return $name;
    }
}
