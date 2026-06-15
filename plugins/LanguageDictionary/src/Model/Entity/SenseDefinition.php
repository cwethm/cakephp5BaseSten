<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

class SenseDefinition extends Entity
{
    protected array $_accessible = [
        'sense_id' => true,
        'language_id' => true,
        'definition_type_id' => true,
        'text' => true,
        'definition' => true,
        'source_id' => true,
        'is_preferred' => true,
        'order_index' => true,
        'workflow_status_id' => true,
        'visibility_status_id' => true,
        'lock_version' => true,
        'creator_id' => true,
        'modifier_id' => true,
        'created' => true,
        'modified' => true,
        'sense' => true,
        'language' => true,
        'definition_type' => true,
        'workflow_status' => true,
        'visibility_status' => true,
    ];

    protected array $_virtual = [
        'display_text',
    ];

    /**
     * _getDisplayText method.
     */
    protected function _getDisplayText(): ?string
    {
        $text = $this->get('text');
        if (is_string($text) && $text !== '') {
            return $text;
        }

        $legacy = $this->get('definition');

        return is_string($legacy) ? $legacy : null;
    }
}
