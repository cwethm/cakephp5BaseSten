<?php
namespace LemonTools\Service;

use Cake\Datasource\FactoryLocator;
use Cake\Utility\Inflector;

class LemonPresentationBuilder
{
    protected array $modelAliases = [
        'LexicalEntry' => 'LexicalEntries',
        'Form' => 'Forms',
        'Sense' => 'Senses',
        'Frame' => 'SyntacticBehaviors',
        // Add more model mappings here
    ];

    public function build(string $modelClass): array
    {
        $LemonAttributes = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributes');
        $attributes = $LemonAttributes->find()
            ->contain([
                'LemonAttributeLabels' => fn($q) => $q->where(['language' => 'en']),
                'LemonAttributeComments',
                'LemonAttributeRanges',
                'LemonAttributeEnumerations',
                'LemonAttributeTriggers'
            ])
            ->matching('LemonAttributeDomains', fn($q) =>
                $q->where(['LemonAttributeDomains.class_uri LIKE' => "%$modelClass%"]))
            ->all();

        $fields = [];
        $relations = [];
        $tableColumns = [];
        $rowActions = [
            ['type' => 'view'],
            ['type' => 'edit'],
            ['type' => 'delete'],
        ];

        foreach ($attributes as $attr) {
            $name = $attr->local_name ?? basename($attr->uri);
            $label = $attr->lemon_attribute_labels[0]->label ?? Inflector::humanize($name);
            $description = $attr->lemon_attribute_comments[0]->comment ?? null;
            $rangeUri = $attr->lemon_attribute_ranges[0]->class_uri ?? null;
            $type = $this->resolveType($rangeUri);

            $field = [
                'label' => $label,
                'description' => $description,
                'type' => $type,
                'required' => $attr->required,
                'default' => $attr->default_value,
            ];

            if ($attr->is_multivalued) {
                $field['widget'] = 'token';
            } elseif ($attr->is_boolean) {
                $field['widget'] = 'checkbox';
            } elseif ($type === 'select') {
                $field['options'] = collection($attr->lemon_attribute_enumerations)->combine('code', 'label')->toArray();
            }

            if (!empty($attr->lemon_attribute_triggers)) {
                $trigger = $attr->lemon_attribute_triggers[0];
                $field['trigger'] = [
                    'depends_on' => $trigger->triggering_field,
                    'show_if' => $trigger->trigger_value
                ];
            }

            $fields[$name] = $field;
            $tableColumns[$name] = [
                'label' => $label,
                'format' => $type === 'boolean' ? 'yesno' : 'text'
            ];

            if (str_contains($rangeUri, 'LexicalEntry') || str_contains($rangeUri, 'Form')) {
                $relations[$name] = [
                    'type' => 'belongsTo',
                    'model' => $this->mapRangeToModel($rangeUri)
                ];
            }
        }

        return [
            'fields' => $fields,
            'relations' => $relations,
            'tableColumns' => $tableColumns,
            'rowActions' => $rowActions,
            'formLayout' => [
                'type' => 'accordion',
                'sections' => [
                    ['title' => 'General', 'fields' => array_keys($fields)]
                ]
            ]
        ];
    }

    protected function resolveType(?string $rangeUri): string
    {
        return match (true) {
            str_contains($rangeUri, 'boolean') => 'boolean',
            str_contains($rangeUri, 'string') => 'text',
            str_contains($rangeUri, 'int'),
            str_contains($rangeUri, 'decimal') => 'number',
            str_contains($rangeUri, 'Form') => 'form-reference',
            str_contains($rangeUri, 'LexicalEntry') => 'entry-reference',
            default => 'text',
        };
    }

    protected function mapRangeToModel(?string $rangeUri): string
    {
        foreach ($this->modelAliases as $fragment => $model) {
            if ($rangeUri && str_contains($rangeUri, $fragment)) {
                return $model;
            }
        }
        return 'Unknown';
    }
}
