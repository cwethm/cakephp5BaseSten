<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * Form Entity
 *
 * @property int $id
 * @property int $lexical_entry_id
 * @property int|null $language_id
 * @property string $written_rep   The surface/inflected spelling
 * @property string|null $form_type  e.g. plural, past-tense, genitive
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \LanguageDictionary\Model\Entity\LexicalEntry $lexical_entry
 * @property \LanguageDictionary\Model\Entity\Language $language
 */
class Form extends Entity
{
    protected array $_accessible = [
        'lexical_entry_id' => true,
        'language_id'      => true,
        'written_rep'      => true,
        'form_type'        => true,
        'created'          => true,
        'modified'         => true,
        'lexical_entry'    => true,
        'language'         => true,
    ];
}
