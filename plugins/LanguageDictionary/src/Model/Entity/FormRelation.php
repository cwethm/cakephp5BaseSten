<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

class FormRelation extends Entity
{
    protected array $_accessible = [
        'source_form_id' => true,
        'target_form_id' => true,
        'relation_type_id' => true,
        'confidence_status_id' => true,
        'source_id' => true,
        'note' => true,
        'lock_version' => true,
        'created' => true,
        'modified' => true,
        'source_form' => true,
        'target_form' => true,
    ];
}
