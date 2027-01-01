<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

class LexicalEntryRelation extends Entity
{
    protected array $_accessible = [
        'source_lexical_entry_id' => true,
        'target_lexical_entry_id' => true,
        'relation_type_id' => true,
        'confidence_status_id' => true,
        'source_id' => true,
        'note' => true,
        'lock_version' => true,
        'created' => true,
        'modified' => true,
        'source_lexical_entry' => true,
        'target_lexical_entry' => true,
    ];
}
