<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

class FormPropertyAssignment extends Entity
{
    protected array $_accessible = [
        'form_id' => true,
        'property_uri' => true,
        'value_uri' => true,
        'literal_value' => true,
        'literal_language_tag' => true,
        'datatype_uri' => true,
        'source_id' => true,
        'lock_version' => true,
        'creator_id' => true,
        'modifier_id' => true,
        'created' => true,
        'modified' => true,
        'form' => true,
    ];
}
