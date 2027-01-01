<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int $language_id
 * @property int|null $parent_id
 * @property string $name
 * @property string $code
 * @property string|null $description
 * @property bool $is_active
 * @property int|null $display_order
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 */
class LanguageVariety extends Entity
{
    protected array $_accessible = [
        'language_id' => true,
        'parent_id' => true,
        'name' => true,
        'code' => true,
        'description' => true,
        'is_active' => true,
        'display_order' => true,
        'language' => true,
        'parent_variety' => true,
        'child_varieties' => true,
        'orthographies' => true,
    ];

    /**
     * _getDisplayLabel method.
     */
    protected function _getDisplayLabel(): string
    {
        $name = (string)($this->get('name') ?? '');
        if ($name !== '') {
            return $name;
        }

        return (string)($this->get('id') ?? '');
    }
}
