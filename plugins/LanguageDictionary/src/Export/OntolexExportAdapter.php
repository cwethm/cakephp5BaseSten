<?php
declare(strict_types=1);

namespace LanguageDictionary\Export;

use Cake\Datasource\EntityInterface;
use LemonInterop\Export\AlphabetValidator;
use LemonInterop\Export\AuditReport;
use LemonInterop\Export\Dto\DefinitionDto;
use LemonInterop\Export\Dto\FormDto;
use LemonInterop\Export\Dto\LexicalEntryDto;
use LemonInterop\Export\Dto\RepresentationDto;
use LemonInterop\Export\Dto\SenseDto;
use LemonInterop\Export\Dto\UsageExampleDto;
use LemonInterop\Export\ExportConfig;
use LemonInterop\Export\LanguageTagBuilder;
use InvalidArgumentException;
use LemonInterop\Export\Term\Iri;
use LemonInterop\Export\Term\Literal;
use LemonInterop\Vocabulary\Skos;

/**
 * Entity -> DTO adapter (LanguageDictionary owns the data; LemonInterop stays pure).
 * Reads the new columns first and falls back to the legacy text columns that live cakephp_app still uses:
 * part_of_speech_ref->code ?? part_of_speech, entry_type_ref->code ?? entry_type, forms.form_type,
 * form_representations ?? forms.written_representation, sense_definitions ?? "translateable_as" forms ?? translated.
 *
 * Stage 1 (diagnostic) exports and reports; strict mode (stage 2) refuses entries with alphabet or tag problems.
 */
final class OntolexExportAdapter
{
    /** @var array<string, true> form types already reported as needing review (once per code, not per row) */
    private array $reviewedFormTypes = [];

    public function __construct(
        private readonly ExportConfig $config,
        private readonly LanguageTagBuilder $tags,
        private readonly AlphabetValidator $alphabet,
        private readonly AuditReport $audit,
        private readonly bool $strict = false,
    ) {
    }

    public function toEntryDto(EntityInterface $entry): ?LexicalEntryDto
    {
        $id = (int)$entry->get('id');
        $entryTypeCode = $this->code($entry->get('entry_type_ref')) ?? (string)$entry->get('entry_type');
        $entryType = $this->config->entryType($entryTypeCode);
        if ($entryType === null) {
            $this->audit->add('entry_type_unknown', 'lexical_entry', $id, 'entry type "' . $entryTypeCode . '"');
        } elseif (!empty($entryType['skip'])) {
            $this->audit->add('entry_skipped', 'lexical_entry', $id, 'entry type "' . $entryTypeCode . '" is not exported');

            return null;
        }

        $language = $entry->get('language');
        $languageTag = $this->languageTag($language, null, false);
        if ($languageTag === null) {
            $this->audit->add('language_tag_missing', 'lexical_entry', $id, 'entry language has no valid BCP 47 tag');

            return null;
        }

        /** @var list<\Cake\Datasource\EntityInterface> $forms */
        $forms = (array)$entry->get('forms');
        $canonical = $this->canonicalForm($forms);
        if ($canonical === null) {
            $this->audit->add('no_canonical_form', 'lexical_entry', $id, 'no canonical form');

            return null;
        }

        $canonicalDto = $this->formDto($canonical, $languageTag, $id);
        if ($canonicalDto === null) {
            return null;
        }
        $extraCanonicalReps = [];
        $otherForms = [];
        $legacyGlosses = [];
        foreach ($forms as $form) {
            if ($form === $canonical) {
                continue;
            }
            $role = $this->config->formType((string)$form->get('form_type')) ?? ['role' => 'otherForm'];
            switch ($role['role'] ?? 'otherForm') {
                case 'skip':
                    break;
                case 'gloss':
                    $legacyGlosses[] = trim((string)$form->get('written_representation'));
                    break;
                case 'representationOfCanonical':
                    $kind = ($role['property'] ?? '') === 'http://www.w3.org/ns/lemon/ontolex#phoneticRep'
                        ? RepresentationDto::PHONETIC : RepresentationDto::WRITTEN;
                    $tag = $this->languageTag($language, null, $kind === RepresentationDto::PHONETIC) ?? $languageTag;
                    $extraCanonicalReps[] = new RepresentationDto($kind, trim((string)$form->get('written_representation')), $tag);
                    break;
                case 'separateEntry':
                    $this->audit->add('needs_split', 'form', (int)$form->get('id'), 'language_variation form exported as otherForm until split (A7.8)');
                    // no break: stage 1 keeps it as another form
                default:
                    $dto = $this->formDto($form, $languageTag, $id, (array)($role['features'] ?? []));
                    if ($dto !== null) {
                        $otherForms[] = $dto;
                    }
            }
            $code = ExportConfig::normaliseCode((string)$form->get('form_type'));
            if (!empty($role['review']) && !isset($this->reviewedFormTypes[$code])) {
                $this->reviewedFormTypes[$code] = true;
                $this->audit->add('form_type_review', 'form_type', $code, 'mapping marked for owner review in ontolex_export.php (reported once)');
            }
        }
        if ($extraCanonicalReps !== []) {
            $canonicalDto = new FormDto($canonicalDto->id, array_merge($canonicalDto->representations, $extraCanonicalReps), $canonicalDto->features, $canonicalDto->order);
        }

        [$partOfSpeech, $features, $notes] = $this->partOfSpeech($entry, $entryType ?? []);
        $senses = $this->senses($entry, $legacyGlosses);

        return new LexicalEntryDto(
            $id,
            $this->lexiconKeys($entry, $languageTag),
            $canonicalDto,
            uri: $this->validUri($id, $entry->get('uri')),
            entryClass: $entryType['uri'] ?? null,
            partOfSpeech: $partOfSpeech,
            features: $features,
            otherForms: $otherForms,
            senses: $senses,
            historyNotes: $notes,
            iso6393: $language !== null ? $this->nullableString($language->get('iso_639_3')) : null,
        );
    }

    /**
     * @param list<\Cake\Datasource\EntityInterface> $forms
     */
    private function canonicalForm(array $forms): ?EntityInterface
    {
        foreach ($forms as $form) {
            if ((bool)$form->get('is_canonical') || ExportConfig::normaliseCode((string)$form->get('form_type')) === 'canonical') {
                return $form;
            }
        }

        return null;
    }

    /**
     * @param array<string, string> $features
     */
    private function formDto(EntityInterface $form, string $entryTag, int $entryId, array $features = []): ?FormDto
    {
        $reps = [];
        foreach ((array)$form->get('form_representations') as $rep) {
            $value = trim((string)($rep->get('value') ?? $rep->get('representation')));
            if ($value === '') {
                continue;
            }
            $code = ExportConfig::normaliseCode($this->code($rep->get('representation_type_ref')) ?? (string)$rep->get('representation_type'));
            $kind = in_array($code, ['phonetic', 'ipa'], true) ? RepresentationDto::PHONETIC : RepresentationDto::WRITTEN;
            $variety = $rep->get('language_variety') !== null ? (string)$rep->get('language_variety')->get('code') : null;
            $tag = $this->languageTag($rep->get('language'), $variety, $kind === RepresentationDto::PHONETIC) ?? $entryTag;
            $reps[] = new RepresentationDto($kind, $value, $tag, (bool)$rep->get('is_preferred'));
        }
        if ($reps === []) {
            $legacy = trim((string)$form->get('written_representation'));
            if ($legacy !== '') {
                $reps[] = new RepresentationDto(RepresentationDto::WRITTEN, $legacy, $entryTag, true);
            }
        }
        if ($reps === []) {
            $this->audit->add('empty_form', 'form', (int)$form->get('id'), 'form has no written representation');

            return null;
        }

        foreach ($reps as $rep) {
            $alphabet = $this->config->alphabet(explode('-', $rep->languageTag)[0]);
            if ($rep->kind !== RepresentationDto::WRITTEN || $alphabet === null) {
                continue;
            }
            $invalid = $this->alphabet->invalidCharacters($rep->value, $alphabet);
            if ($invalid !== []) {
                $this->audit->add('alphabet', 'form', (int)$form->get('id'), sprintf('entry %d "%s": %s', $entryId, $rep->value, implode(' ', $invalid)));
                if ($this->strict) {
                    return null;
                }
            }
        }

        foreach ((array)$form->get('form_property_assignments') as $assignment) {
            if ($assignment->get('value_uri')) {
                $features[(string)$assignment->get('property_uri')] = (string)$assignment->get('value_uri');
            }
        }

        $order = $form->get('order_index');

        return new FormDto((int)$form->get('id'), $reps, $features, $order !== null ? (int)$order : null);
    }

    /**
     * @param array<string, mixed> $entryType
     * @return array{0: string|null, 1: array<string, string>, 2: list<string>}
     */
    private function partOfSpeech(EntityInterface $entry, array $entryType): array
    {
        $features = (array)($entryType['features'] ?? []);
        if (!empty($entryType['suppress_part_of_speech'])) {
            return [null, $features, []];
        }
        $raw = $this->code($entry->get('part_of_speech_ref')) ?? (string)$entry->get('part_of_speech');
        if (ExportConfig::normaliseCode($raw) === '') {
            $this->audit->add('no_part_of_speech', 'lexical_entry', (int)$entry->get('id'), 'empty part of speech');

            return [null, $features, []];
        }
        $pos = $this->config->partOfSpeech($raw);
        if ($pos === null) {
            $this->audit->add('part_of_speech_unknown', 'lexical_entry', (int)$entry->get('id'), 'part of speech "' . $raw . '"');

            return [null, $features, []];
        }
        $uri = $pos['per_entry'][(int)$entry->get('id')] ?? $pos['uri'] ?? null;
        $features += (array)($pos['features'] ?? []);
        $notes = isset($pos['history_note']) ? [(string)$pos['history_note']] : [];

        return [$uri, $features, $notes];
    }

    /**
     * @param list<string> $legacyGlosses glosses stored as "translateable_as" forms
     * @return list<\LemonInterop\Export\Dto\SenseDto>
     */
    private function senses(EntityInterface $entry, array $legacyGlosses): array
    {
        $glossProperty = $this->config->vocabUri() . 'gloss';
        $english = $this->tags->build('en');
        $legacyGlosses = array_values(array_filter($legacyGlosses));
        if ($legacyGlosses === [] && trim((string)$entry->get('translated')) !== '') {
            $legacyGlosses = [trim((string)$entry->get('translated'))];
        }

        $senses = [];
        foreach ((array)$entry->get('senses') as $index => $sense) {
            $definitions = [];
            foreach ((array)$sense->get('sense_definitions') as $definition) {
                $text = trim((string)($definition->get('text') ?? $definition->get('definition')));
                $tag = $this->languageTag($definition->get('language'), null, false) ?? $english;
                if ($text !== '' && $tag !== null) {
                    // definition_type is a lookup entity (definition_type_ref) on the new schema, a text column on live.
                    $type = $this->code($definition->get('definition_type_ref')) ?? $this->code($definition->get('definition_type'))
                        ?? (is_string($definition->get('definition_type')) ? $definition->get('definition_type') : null);
                    $definitions[] = new DefinitionDto($text, $tag, $this->config->definitionType($type) ?? $glossProperty);
                }
            }
            if ($definitions === [] && trim((string)$sense->get('definition')) !== '' && $english !== null) {
                $definitions[] = new DefinitionDto(trim((string)$sense->get('definition')), $english, Skos::DEFINITION);
            }
            if ($index === 0 && $english !== null && $definitions === []) {
                foreach ($legacyGlosses as $gloss) {
                    $definitions[] = new DefinitionDto($gloss, $english, $glossProperty);
                }
            }

            $examples = [];
            foreach ((array)$sense->get('usage_examples') as $example) {
                $values = [];
                $tag = $this->languageTag($example->get('language'), null, false);
                if ($tag !== null && trim((string)$example->get('text')) !== '') {
                    $values[] = new Literal(trim((string)$example->get('text')), $tag);
                }
                if ($english !== null && trim((string)$example->get('translation')) !== '') {
                    $values[] = new Literal(trim((string)$example->get('translation')), $english);
                }
                if ($values !== []) {
                    $examples[] = new UsageExampleDto((int)$example->get('id'), $values, $example->get('order_index') !== null ? (int)$example->get('order_index') : null);
                }
            }

            $categories = array_map(static fn ($c): int => (int)$c->get('id'), (array)$sense->get('classification_categories'));
            $order = $sense->get('sense_order');
            $senses[] = new SenseDto((int)$sense->get('id'), $definitions, $examples, $categories, $order !== null ? (int)$order : null);
        }
        if ($senses === []) {
            $this->audit->add('no_sense', 'lexical_entry', (int)$entry->get('id'), 'entry has no sense; its gloss is not exported');
        }

        return $senses;
    }

    /**
     * @return list<string>
     */
    private function lexiconKeys(EntityInterface $entry, string $languageTag): array
    {
        $keys = [];
        foreach ((array)$entry->get('dictionaries') as $dictionary) {
            $keys[] = (int)$dictionary->get('id') . '-' . explode('-', $languageTag)[0];
        }
        if ($keys === []) {
            $this->audit->add('no_dictionary', 'lexical_entry', (int)$entry->get('id'), 'in no dictionary: default lexicon used');
            $keys[] = $this->config->defaultLexicon()['key'];
        }
        sort($keys);

        return array_values(array_unique($keys));
    }

    private function languageTag(?EntityInterface $language, ?string $variety, bool $phonetic): ?string
    {
        if ($language === null) {
            return null;
        }
        $primary = $this->nullableString($language->get('bcp47_tag'));
        $primary ??= $this->config->languageFallback((int)$language->get('id'));

        return $this->tags->build($primary, $variety, $phonetic);
    }

    /**
     * lexical_entries.uri is used as the entry IRI only when it is a valid absolute IRI; otherwise the ID-based IRI is used.
     */
    private function validUri(int $entryId, mixed $value): ?string
    {
        $uri = $this->nullableString($value);
        if ($uri === null) {
            return null;
        }
        try {
            return (new Iri($uri))->value;
        } catch (InvalidArgumentException) {
            $this->audit->add('invalid_uri', 'lexical_entry', $entryId, 'lexical_entries.uri is not a valid IRI; ID-based IRI used');

            return null;
        }
    }

    private function code(mixed $lookup): ?string
    {
        return $lookup instanceof EntityInterface ? $this->nullableString($lookup->get('code')) : null;
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string)$value);

        return $value === '' ? null : $value;
    }
}
