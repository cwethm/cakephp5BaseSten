<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

class UsageExample extends Entity
{
    protected array $_accessible = [
        'sense_id' => true,
        'language_id' => true,
        'language_variety_id' => true,
        'orthography_id' => true,
        'text' => true,
        'translation' => true,
        'translation_language_id' => true,
        'speaker_contributor_id' => true,
        'source_id' => true,
        'visibility_status_id' => true,
        'order_index' => true,
        'lock_version' => true,
        'creator_id' => true,
        'modifier_id' => true,
        'created' => true,
        'modified' => true,
        'sense' => true,
        'language' => true,
        'translation_language' => true,
        'language_variety' => true,
        'orthography' => true,
        'visibility_status' => true,
    ];
}
