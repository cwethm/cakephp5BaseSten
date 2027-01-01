<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

class VisibilityStatus extends Entity
{
    protected array $_accessible = [
        'code' => true,
        'label' => true,
        'lexical_entries' => true,
        'senses' => true,
        'sense_definitions' => true,
        'usage_examples' => true,
    ];
}
