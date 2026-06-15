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
        'language_id' => true,
        'form_role_id' => true,
        'form_type' => true,
        'written_representation' => true,
        'is_canonical' => true,
        'order_index' => true,
        'lock_version' => true,
        'creator_id' => true,
        'modifier_id' => true,
        'created' => true,
        'modified' => true,
        'lexical_entry' => true,
        'language' => true,
        'form_role' => true,
        'form_representations' => true,
        'form_property_assignments' => true,
        'form_relations' => true,
    ];

    protected array $_virtual = [
        'written_rep',
    ];

    /**
     * Legacy compatibility accessor for templates still using written_rep.
     */
    protected function _getWrittenRep(): ?string
    {
        $value = $this->get('written_representation');

        return is_string($value) ? $value : null;
    }

    /**
     * Legacy compatibility mutator for templates still submitting written_rep.
     */
    protected function _setWrittenRep(mixed $value): ?string
    {
        return is_string($value) ? $value : null;
    }
}
