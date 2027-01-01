<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

class WorkflowStatus extends Entity
{
    protected array $_accessible = [
        'code' => true,
        'label' => true,
        'lexical_entries' => true,
        'senses' => true,
        'sense_definitions' => true,
    ];
}
