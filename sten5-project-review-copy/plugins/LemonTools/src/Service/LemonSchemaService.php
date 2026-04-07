<?php
declare(strict_types=1);

namespace LemonTools\Service;

use Cake\Collection\Collection;
use Cake\Core\Configure;
use Cake\Datasource\FactoryLocator;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;
use Cake\Utility\Inflector;
use LanguageDictionary\Model\Entity\LemonAttribute;

class LemonSchemaService
{
    /** @var \Cake\ORM\Table */
    protected Table $LemonAttributes;

    public function __construct()
    {
        $this->LemonAttributes = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributes');
    }

    public function getAttributeByField(string $field): ?LemonAttribute
    {
        /** @var LemonAttribute|null $attr */
        $attr = $this->LemonAttributes
            ->find()
            ->where(['local_name' => $field])
            ->first();

        return $attr;
    }

    public function getLexinfoOptions(string $category): array
    {
        $LexinfoValues = FactoryLocator::get('Table')->get('LanguageDictionary.LexinfoValues');

        return $LexinfoValues
            ->find('list', keyField: 'code', valueField: 'label')
            ->where(['category' => $category])
            ->orderAsc('label')
            ->toArray();
    }

    public function normalizeContextDomain(string $uri): string
    {
        return match (true) {
            str_contains($uri, 'LexicalEntry') => 'LexicalEntries',
            str_contains($uri, 'Form') => 'Forms',
            str_contains($uri, 'LexicalSense') => 'LexicalSenses',
            default => 'Generic',
        };
    }

    public function getAttributesForField(string $model, string $field): array
    {
        $uri = $this->resolveParentPropertyUri($model, $field);
        if (!$uri) {
            return [];
        }

        return $this->LemonAttributes->find()
            ->matching('LemonAttributeRelations', function (SelectQuery $q) use ($uri) {
                return $q->where([
                    'LemonAttributeRelations.relation_type' => 'rdfs:subPropertyOf',
                    'LemonAttributeRelations.related_uri' => $uri,
                ]);
            })
            ->all()
            ->combine('id', 'local_name')
            ->toArray();
    }

    protected function resolveParentPropertyUri(string $model, string $field): ?string
    {
        $map = [
            'Forms' => [
                'form_type' => 'http://lemon-model.net/lemon#lexicalForm',
            ],
            'LinguisticDescriptions' => [
                'lemon_attribute_id' => 'http://lemon-model.net/lemon#property',
            ],
        ];

        return $map[$model][$field] ?? null;
    }

    public function getAttributeOptions(string $field, ?string $contextDomain = null): array
    {
        if ($field === 'lemon_attribute_id') {
            $query = $this->LemonAttributes->find('list', [
                'keyField' => 'id',
                'valueField' => 'local_name',
            ]);

            if ($contextDomain !== null) {
                $query->matching('LemonAttributeDomains', function (SelectQuery $q) use ($contextDomain) {
                    return $q->where(['LemonAttributeDomains.class_uri' => $contextDomain]);
                });
            }

            return $query->toArray();
        }

        $attribute = $this->getAttributeByField($field);
        if (!$attribute) {
            return [];
        }

        // Optional narrowing by context domain if attribute has a domain_class.
        if ($contextDomain !== null && !empty($attribute->domain_class)) {
            if (strtolower((string)$attribute->domain_class) !== strtolower($contextDomain)) {
                return [];
            }
        }

        // Prefer range_class → lexinfo options
        if (!empty($attribute->range_class)) {
            return $this->getLexinfoOptions($attribute->range_class);
        }

        // Next: explicit enumeration
        if (!empty($attribute->value_list)) {
            $values = is_string($attribute->value_list)
                ? json_decode($attribute->value_list, true)
                : $attribute->value_list;
            if (is_array($values)) {
                return array_combine($values, $values);
            }
        }

        return [];
    }

    public function getAttributesForSubProperty(
        string $uri,
        string $keyField = 'uri',
        string $valueField = 'local_name',
        array $filters = []
    ): array {
        $query = $this->LemonAttributes->find()
            ->contain(['LemonAttributeLabels'])
            ->matching('LemonAttributeRelations', function (SelectQuery $q) use ($uri) {
                return $q->where([
                    'LemonAttributeRelations.relation_type' => 'rdfs:subPropertyOf',
                    'LemonAttributeRelations.related_uri' => $uri,
                ]);
            });

        if (!empty($filters['model_class'])) {
            $query->where(['model_class' => $filters['model_class']]);
        }
        if (!empty($filters['domain_class'])) {
            $query->matching('LemonAttributeDomains', function (SelectQuery $q) use ($filters) {
                return $q->where(['LemonAttributeDomains.class_uri' => $filters['domain_class']]);
            });
        }
        if (!empty($filters['language'])) {
            $lang = $filters['language'];

            return $query->all()->mapWithKeys(function ($attr) use ($lang, $keyField) {
                $label = (new Collection($attr->lemon_attribute_labels ?? []))
                        ->firstMatch(['language' => $lang])?->label
                    ?? $attr->local_name
                    ?? $attr->uri;

                return [$attr->{$keyField} => $label];
            })->toArray();
        }

        return $query->all()->combine($keyField, $valueField)->toArray();
    }

    public function getLabel(string $field): string
    {
        $attribute = $this->getAttributeByField($field);

        return $attribute?->local_name ?? Inflector::humanize($field);
    }

    public function getDescription(string $field): ?string
    {
        $attribute = $this->getAttributeByField($field);

        return $attribute?->description;
    }

    /**
     * Read presentation config for a model (from Configure or file) and enrich with smart defaults.
     */
    public function getPresentationConfig(string $modelAlias, ?array $override = null): array
    {
        $configPath = 'TableDefinitions/' . $modelAlias . 'Table.php';
        $file = CONFIG . $configPath;

        // Prefer Configure, then file include
        $pc = Configure::read($configPath);
        if (!$pc && file_exists($file)) {
            /** @var mixed $inc */
            $inc = include $file;
            $pc = $inc;
        }

        // Minimal sane defaults
        if (!is_array($pc)) {
            $pc = [
                'model'      => $modelAlias,
                'plugin'     => null,
                'controller' => Inflector::pluralize($modelAlias),
                'columns'    => [],
                'rowActions' => ['view', 'edit', 'delete'],
            ];
        }

        // Alias 'fields' to 'columns' for convenience
        if (empty($pc['fields'])) {
            $pc['fields'] = &$pc['columns'];
        }

        // Auto-enrich commonly used fields if not configured
        foreach ($pc['fields'] as $name => &$meta) {
            $meta['label'] ??= Inflector::humanize($name);

            // If options already supplied, leave as-is.
            if (!empty($meta['options'])) {
                continue;
            }

            // Heuristics for auto-populated selects
            if ($name === 'lemon_attribute_id') {
                $meta['auto_lemon_options'] = true;
                $meta['subPropertyOf'] = 'http://lemon-model.net/lemon#property';
                $meta['type'] = 'select';
            } elseif ($name === 'form_type') {
                $meta['auto_lemon_options'] = true;
                $meta['subPropertyOf'] = 'http://lemon-model.net/lemon#lexicalForm';
                $meta['type'] = 'select';
            } elseif ($this->looksLikeForeignKey($name)) {
                $meta['type'] = $meta['type'] ?? 'select';
            }
        }

        // Apply ad‑hoc overrides last
        if ($override) {
            $pc = array_replace_recursive($pc, $override);
        }

        return $pc;
    }

    public function getPresentationConfigFor(string $model, string $plugin): array
    {
        // 1) plugins/<Plugin>/config/TableDefinitions/<Model>Table.php
        $paths = [
            ROOT . "/plugins/{$plugin}/config/TableDefinitions/{$model}Table.php",
            CONFIG . "TableDefinitions/{$model}Table.php", // fallback: app-level
        ];
        foreach ($paths as $file) {
            if (is_file($file)) {
                /** @var array $cfg */
                $cfg = include $file;
                return is_array($cfg) ? $cfg : [];
            }
        }
        return [];
    }


    /** Very light heuristic: language_id, lexical_entry_id, etc. */
    protected function looksLikeForeignKey(string $field): bool
    {
        return str_ends_with($field, '_id');
    }

    /** Optional: map Cake model aliases → known class URIs for context scoping */
    public function classUriForModel(?string $modelAlias): ?string
    {
        if (!$modelAlias) {
            return null;
        }

        return match ($modelAlias) {
            'Forms', 'LexicalForm'             => 'http://www.w3.org/ns/lemon/ontolex#Form',
            'LexicalEntries', 'LexicalEntry'   => 'http://www.w3.org/ns/lemon/ontolex#LexicalEntry',
            'Senses', 'LexicalSense'           => 'http://www.w3.org/ns/lemon/ontolex#LexicalSense',
            default                            => null,
        };
    }

    public function getAttributesByModel(string $model): array
    {
        return $this->LemonAttributes
            ->find('list', keyField: 'id', valueField: 'local_name')
            ->where(['model_class' => $model])
            ->toArray();
    }

    /**
     * Given a LemonAttribute, return the allowed option list for its values.
     * Priority: explicit range_class -> explicit value_list -> well-known lexinfo fallbacks -> []
     */
    public function getValueOptionsForAttribute(LemonAttribute $attr): array
    {
        // 1) Use range_class when present (e.g., "number", "gender", etc.)
        if (!empty($attr->range_class)) {
            return $this->getLexinfoOptions($attr->range_class);
        }

        // 2) Use explicit JSON/string value_list when present
        if (!empty($attr->value_list)) {
            $vals = is_string($attr->value_list)
                ? json_decode($attr->value_list, true)
                : $attr->value_list;

            return is_array($vals) ? array_combine($vals, $vals) : [];
        }

        // 3) Fallback map for common lexinfo attributes
        $uri = (string)($attr->uri ?? '');
        $fallback = match (true) {
            str_contains($uri, 'lexinfo#formNumberVariant') => 'number',
            str_contains($uri, 'lexinfo#gender')            => 'gender',
            str_contains($uri, 'lexinfo#person')            => 'person',
            default                                         => null,
        };
        if ($fallback) {
            return $this->getLexinfoOptions($fallback);
        }

        return [];
    }

    /** Convenience by id for the helper/UI */
    public function getValueOptionsForAttributeId(int $attributeId): array
    {
        /** @var LemonAttribute $attr */
        $attr = $this->LemonAttributes->get($attributeId);

        return $this->getValueOptionsForAttribute($attr);
    }

    // LemonSchemaService.php
    public function getValueWidgetForAttribute(
        ?int $attrId = null,
        ?string $attrUri = null,
        ?string $lang = null,
        ?string $model = null
    ): array {
        $LemonAttributes = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributes');

        $attr = null;
        if ($attrId) {
            // contain is optional; don't explode if the associations aren’t there
            try {
                $attr = $LemonAttributes->get($attrId, contain: ['LemonAttributeRanges', 'LemonAttributeRelations', 'LemonAttributeLabels']);
            } catch (\Throwable) {
                $attr = $LemonAttributes->get($attrId);
            }
        } elseif ($attrUri) {
            $attr = $LemonAttributes->find()->where(['uri' => $attrUri])->first();
        }

        if (!$attr) {
            return ['type' => 'text', 'empty' => ''];
        }

        // 1) datatype shortcuts
        $dt = (string)($attr->value_datatype ?? $attr->rdf_datatype ?? '');
        if (stripos($dt, 'boolean') !== false) return ['type' => 'checkbox'];
        if (preg_match('~(integer|decimal|double|float)~i', $dt)) return ['type' => 'number'];

        // 2) controlled vocabulary via range_class / range_class_uri
        $rangeUri = $attr->range_class_uri ?? null;
        if (!$rangeUri && !empty($attr->lemon_attribute_ranges[0]->class_uri)) {
            $rangeUri = $attr->lemon_attribute_ranges[0]->class_uri;
        }
        if (!empty($attr->range_class) && !$rangeUri) {
            // your legacy column might store a category key (e.g. "Number", "Tense")
            $opts = $this->getLexinfoOptions($attr->range_class);
            if ($opts) return ['type' => 'select', 'options' => $opts, 'empty' => 'Choose…'];
        }
        if ($rangeUri) {
            $opts = $this->optionsFromRange($rangeUri);
            if ($opts) return ['type' => 'select', 'options' => $opts, 'empty' => 'Choose…'];
        }

        // 3) explicit value_list
        if (!empty($attr->value_list)) {
            $vals = is_string($attr->value_list) ? json_decode($attr->value_list, true) : $attr->value_list;
            if (is_array($vals) && $vals) {
                return ['type' => 'select', 'options' => array_combine($vals, $vals), 'empty' => 'Choose…'];
            }
        }

        // 4) sensible fallback
        return ['type' => 'text', 'empty' => ''];
    }

    /**
     * Decide an appropriate widget type + options for a value input of an attribute.
     * Returns an array like: ['type' => 'text'|'number'|'checkbox'|'select', 'options' => [...], 'empty' => '...']
     */
    // public function getValueWidgetForAttribute(?int $attrId = null, ?string $attrUri = null): array
    // {
    //     $LemonAttributes = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributes');

    //     $attr = null;
    //     if ($attrId) {
    //         /** @var LemonAttribute $attr */
    //         $attr = $LemonAttributes->get($attrId, contain: ['LemonAttributeRanges', 'LemonAttributeRelations']);
    //     } elseif ($attrUri) {
    //         /** @var LemonAttribute|null $attr */
    //         $attr = $LemonAttributes->find()->where(['uri' => $attrUri])->first();
    //     }

    //     if (!$attr) {
    //         return ['type' => 'text', 'empty' => ''];
    //     }

    //     // Resolve range/data type → pick widget
    //     $xsd = $attr->value_datatype ?? null;     // your column if populated
    //     $range = $attr->range_class ?? null;      // legacy column (not used directly here)
    //     $rangeUri = $attr->range_class_uri ?? null; // normalized table, if you set it

    //     // Prefer normalized ranges table if present
    //     if (empty($rangeUri) && !empty($attr->lemon_attribute_ranges)) {
    //         $first = $attr->lemon_attribute_ranges[0] ?? null;
    //         $rangeUri = $first?->class_uri ?? null;
    //     }

    //     // Datatype → simple widgets
    //     if ($xsd && str_contains($xsd, 'boolean')) {
    //         return ['type' => 'checkbox'];
    //     }
    //     if ($xsd && (str_contains($xsd, 'integer') || str_contains($xsd, 'decimal'))) {
    //         return ['type' => 'number'];
    //     }
    //     if ($xsd && str_contains($xsd, 'string')) {
    //         return ['type' => 'text', 'empty' => ''];
    //     }

    //     // Range class URI → controlled vocabulary select
    //     if ($rangeUri) {
    //         $options = $this->optionsFromRange($rangeUri);
    //         if (!empty($options)) {
    //             return ['type' => 'select', 'options' => $options, 'empty' => 'Choose…'];
    //         }
    //     }

    //     // Explicit enumeration → select
    //     if (!empty($attr->value_list)) {
    //         $vals = is_string($attr->value_list) ? json_decode($attr->value_list, true) : $attr->value_list;
    //         if (is_array($vals)) {
    //             return ['type' => 'select', 'options' => array_combine($vals, $vals), 'empty' => 'Choose…'];
    //         }
    //     }

    //     // Default
    //     return ['type' => 'text', 'empty' => ''];
    // }
    protected function optionsFromRange(string $rangeUri): array
    {
        $map = [
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Number'       => 'Number',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#PartOfSpeech' => 'PartOfSpeech',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Tense'        => 'Tense',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Mood'         => 'Mood',
            // add others as needed
        ];
        $category = $map[$rangeUri] ?? null;
        if (!$category) return [];

        $LexinfoValues = FactoryLocator::get('Table')->get('LanguageDictionary.LexinfoValues');
        return $LexinfoValues
            ->find('list', ['keyField' => 'code', 'valueField' => 'label'])
            ->where(['category' => $category])
            ->orderAsc('label')
            ->toArray();
    }

    // /** Resolve a range class URI to options (via LexinfoValues table). */
    // protected function optionsFromRange(string $rangeUri): array
    // {
    //     // Map URI → category code in LexinfoValues
    //     $map = [
    //         'http://www.lexinfo.net/ontology/3.0/lexinfo#Number' => 'Number',
    //         'http://www.lexinfo.net/ontology/3.0/lexinfo#Tense'  => 'Tense',
    //         'http://www.lexinfo.net/ontology/3.0/lexinfo#Mood'   => 'Mood',
    //         // add as needed
    //     ];
    //     $category = $map[$rangeUri] ?? null;
    //     if (!$category) {
    //         return [];
    //     }

    //     $LexinfoValues = FactoryLocator::get('Table')->get('LanguageDictionary.LexinfoValues');

    //     return $LexinfoValues
    //         ->find('list', keyField: 'code', valueField: 'label')
    //         ->where(['category' => $category])
    //         ->orderAsc('label')
    //         ->toArray();
    // }

    /**
     * Build a compact "widget spec" for quick form rendering by attribute id.
     * Returns ['type' => 'select'|'number'|'checkbox'|'text', 'options' => [...], 'empty' => '…']
     */
    public function buildWidgetSpecForAttributeId(int $id): array
    {
        /** @var LemonAttribute $attr */
        $attr = $this->LemonAttributes->get($id, contain: ['LemonAttributeRelations', 'LemonAttributeDomains']);

        // (A) lexinfo range → select
        if (!empty($attr->range_class)) {
            $options = $this->getLexinfoOptions($attr->range_class);

            return ['type' => 'select', 'options' => $options, 'empty' => 'Choose…'];
        }

        // (B) example: detect FK/selects by specific URI
        if ($attr->uri === 'http://lemon-model.net/lemon#language') {
            $langs = FactoryLocator::get('Table')->get('LanguageDictionary.Languages')
                ->find('list', keyField: 'id', valueField: 'name')
                ->orderAsc('name')
                ->toArray();

            return ['type' => 'select', 'options' => $langs, 'empty' => 'Choose…'];
        }

        // (C) datatype fallback
        $dt = (string)($attr->rdf_datatype ?? '');
        return match (true) {
            str_contains($dt, 'boolean') => ['type' => 'checkbox', 'value' => false],
            str_contains($dt, 'integer'), str_contains($dt, 'decimal') => ['type' => 'number'],
            default => ['type' => 'text', 'empty' => ''],
        };
    }
}
