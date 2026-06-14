<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

use Cake\Datasource\EntityInterface;
use Cake\ORM\Entity;

/**
 * LexicalEntry Entity
 *
 * @property int $id
 * @property string $name            The headword / lemma (citation form)
 * @property int $language_id
 * @property string|null $part_of_speech  e.g. noun, verb, adjective
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \LanguageDictionary\Model\Entity\Language $language
 * @property \LanguageDictionary\Model\Entity\Form[] $forms
 * @property \LanguageDictionary\Model\Entity\Sense[] $senses
 * @property \LanguageDictionary\Model\Entity\Dictionary[] $dictionaries
 */
class LexicalEntry extends Entity
{
    protected array $_virtual = [
        'headword',
        'display_label',
    ];

    protected array $_accessible = [
        'language_id' => true,
        'entry_type_id' => true,
        'part_of_speech_id' => true,
        'workflow_status_id' => true,
        'visibility_status_id' => true,
        'homograph_number' => true,
        'uri' => true,
        'lock_version' => true,
        'creator_id' => true,
        'modifier_id' => true,
        'primary_image_attachment_id' => true,
        'primary_sound_attachment_id' => true,
        'language' => true,
        'dictionaries' => true,
        'tags' => true,
        'forms' => true,
        'senses' => true,
        'lexical_entry_relations' => true,
        'attachments' => true,
    ];

    /**
     * Resolve the current headword from loaded canonical representation data.
     */
    protected function _getHeadword(): ?string
    {
        $forms = $this->get('forms');
        if (is_iterable($forms)) {
            foreach ($forms as $form) {
                if (!$this->asBool($this->readField($form, 'is_canonical'))) {
                    continue;
                }

                $representations = $this->readField($form, 'form_representations');
                $preferred = $this->findWrittenRepresentation($representations, true);
                if ($preferred !== null) {
                    return $preferred;
                }

                $fallback = $this->findWrittenRepresentation($representations, false);
                if ($fallback !== null) {
                    return $fallback;
                }
            }
        }

        $displayHeadword = $this->get('display_headword');
        if (is_string($displayHeadword) && $displayHeadword !== '') {
            return $displayHeadword;
        }

        return null;
    }

    /**
     * Build display label using the headword and optional homograph number.
     */
    protected function _getDisplayLabel(): string
    {
        $headword = $this->_getHeadword() ?? '';
        $homographNumber = $this->get('homograph_number');

        if (!is_int($homographNumber) || $homographNumber <= 0) {
            return $headword;
        }

        return sprintf('%s (%d)', $headword, $homographNumber);
    }

    /**
     * @param mixed $representations
     */
    private function findWrittenRepresentation(mixed $representations, bool $preferredOnly): ?string
    {
        if (!is_iterable($representations)) {
            return null;
        }

        foreach ($representations as $representation) {
            $type = $this->readField($representation, 'representation_type');
            if ($type !== 'written') {
                continue;
            }
            if ($preferredOnly && !$this->asBool($this->readField($representation, 'is_preferred'))) {
                continue;
            }

            $value = $this->readField($representation, 'representation');
            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param mixed $value
     * @return bool
     */
    private function asBool(mixed $value): bool
    {
        return $value === true || $value === 1 || $value === '1';
    }

    /**
     * @param mixed $row
     * @param string $field
     * @return mixed
     */
    private function readField(mixed $row, string $field): mixed
    {
        if (is_array($row)) {
            return $row[$field] ?? null;
        }
        if ($row instanceof EntityInterface) {
            return $row->get($field);
        }

        return null;
    }
}
