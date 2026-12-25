<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

class FormRepresentation extends Entity
{
    protected array $_accessible = [
        'form_id' => true,
        'representation_type_id' => true,
        'language_id' => true,
        'language_variety_id' => true,
        'orthography_id' => true,
        'value' => true,
        'representation' => true,
        'normalized_value' => true,
        'is_preferred' => true,
        'order_index' => true,
        'lock_version' => false,
        'creator_id' => true,
        'modifier_id' => true,
        'created' => true,
        'modified' => true,
        'form' => true,
        'representation_type' => true,
        'language' => true,
        'language_variety' => true,
        'orthography' => true,
    ];

    protected array $_virtual = [
        'display_value',
    ];

    /**
     * _getDisplayValue method.
     */
    protected function _getDisplayValue(): ?string
    {
        $value = $this->get('value');
        if (is_string($value) && $value !== '') {
            return $value;
        }

        $legacy = $this->get('representation');

        return is_string($legacy) ? $legacy : null;
    }
}
