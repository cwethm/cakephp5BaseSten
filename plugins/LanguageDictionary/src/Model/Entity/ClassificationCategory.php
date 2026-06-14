<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

class ClassificationCategory extends Entity
{
    protected array $_accessible = [
        'parent_id' => true,
        'name' => true,
        'created' => true,
        'modified' => true,
        'parent_category' => true,
        'child_categories' => true,
        'senses' => true,
    ];
}
