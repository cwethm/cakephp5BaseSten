<?php
declare(strict_types=1);

namespace LanguageDictionary\Model\Entity;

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
    protected array $_accessible = [
        'name'           => true,
        'language_id'    => true,
        'part_of_speech' => true,
        'created'        => true,
        'modified'       => true,
        'language'       => true,
        'forms'          => true,
        'senses'         => true,
        'dictionaries'   => true,
    ];
}
