<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

class FormRole extends Entity
{
    protected array $_accessible = [
        'code' => true,
        'label' => true,
        'forms' => true,
    ];
}
