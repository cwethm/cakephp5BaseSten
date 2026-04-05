<?php
namespace LemonTools\View\Helper;

use Cake\View\Helper;
use Cake\View\Helper\FormHelper;
use Cake\Utility\Inflector;
use LemonTools\View\Helper\Traits\ConfigTrait;  
use LemonTools\Service\LemonSchemaService;
use LemonTools\Service\RdfGraphService;
use Cake\Routing\Router;
use Cake\Datasource\FactoryLocator;
use LemonTools\View\Helper\Trait\DataFormatterTrait;
use Cake\Datasource\EntityInterface;

class DynamicFormHelper extends Helper
{
    use ConfigTrait;
    use DataFormatterTrait;
    protected FormHelper $Form;
    protected LemonSchemaService $Schema;
    protected RdfGraphService $Rdf;
    protected ?string $contextModel = null;
    protected ?string $contextDomain = null;

    protected array $_defaultConfig = [
        'bulkActions' => true,  // Enable by default
        'tableClass' => 'table table-striped table-bordered',
        'rowActions' => [],
        'formatters' => [
            'date' => ['format' => 'Y-m-d'],
            'boolean' => [
                'trueIcon' => '<i class="fas fa-check text-success"></i>',
                'falseIcon' => '<i class="fas fa-times text-danger"></i>'
            ],
            'badge' => ['class' => 'badge bg-primary']
        ]
    ];

    protected array $presentationConfig = [];

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->Form = $this->getView()->loadHelper('Form');
        $this->Schema = new LemonSchemaService();
        $this->Rdf = new RdfGraphService(
            WWW_ROOT . 'rdf/lemon.rdf',
            WWW_ROOT . 'rdf/lexinfo.ttl'
        );

        $view = $this->getView();
        $request = Router::getRequest();

        // Fallback order: view vars > query string
        $this->contextModel = $view->get('context_model')
            ?? $view->get('contextModel')
            ?? $request?->getQuery('context_model');

        // $this->contextDomain = $view->get('context_domain')
        //     ?? $view->get('contextDomain')
        //     ?? $request?->getQuery('context_domain')
        //     ?? strtolower((string) $this->contextModel);
        $this->contextDomain = $view->get('context_domain')
            ?? $view->get('contextDomain')
            ?? $request?->getQuery('context_domain')
            ?? $this->normalizeContextDomain($this->contextModel);

    }
    protected function normalizeContextDomain(?string $model): ?string
    {
        $knownUris = [
            'LexicalForm' => 'http://www.w3.org/ns/lemon/ontolex#LexicalForm',
            'Form' => 'http://www.w3.org/ns/lemon/ontolex#Form',
            'CanonicalForm' => 'http://www.w3.org/ns/lemon/ontolex#CanonicalForm',
            // Add more as needed
        ];
        return $knownUris[$model] ?? $model;
    }

// protected function resolveOptions(string $field, EntityInterface|array $entityData, array $options = []): array
// {
//     $options['label'] = $options['label'] ?? Inflector::humanize($field);

//     // Special handling for lemon_attribute_id
//     if ($field === 'lemon_attribute_id') {
//         $options['options'] = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributes')
//             ->find('list', ['keyField' => 'id', 'valueField' => 'local_name'])
//             ->where(function ($exp, $q) {
//                 return $exp->isNotNull('local_name');
//             })
//             ->orderAsc('local_name')
//             ->toArray();

//         $options['type'] = 'select';
//         $options['empty'] = 'Choose...';

//         return $options;
//     }

//     // Pull schema metadata
//     $meta = $this->Schema->getAttributeByField($field);
//     if (!$meta) {
//         return $options;
//     }

//     if (!empty($meta->description)) {
//         $options['help'] = $meta->description;
//     }

//     // Try schema-based options
//     if (empty($options['options'])) {
//         $options['options'] = $this->Schema->getAttributeOptions($field, $this->presentationConfig['context_domain'] );
//     }

//     // RDF fallback
//     if (empty($options['options'])) {
//         $rdfClass = $meta->rdfClassUri ?? null;

//         if (!$rdfClass && filter_var($this->presentationConfig['context_domain'] , FILTER_VALIDATE_URL)) {
//             $rdfClass = $this->presentationConfig['context_domain'] ;
//         }

//         if (!empty($rdfClass)) {
//             \Cake\Log\Log::debug("RDF fallback for $field using class URI: $rdfClass");
//             $rdfOptions = $this->Rdf->getPropertiesForClass($rdfClass);
//             $options['options'] = \Cake\Utility\Hash::combine($rdfOptions, '{n}.uri', '{n}.label');
//         }
//     }

//     // Set field type if we have options
//     if (!empty($options['options'])) {
//         $options['type'] = 'select';
//         $options['empty'] = 'Choose...';
//     }

//     return $options;
// }
// protected function resolveOptions(string $field, EntityInterface|array $entityData, array $options = []): array
// {
//     // Label default
//     $options['label'] ??= Inflector::humanize($field);

//     // Special case: lemon_attribute_id → select list
//     if ($field === 'lemon_attribute_id') {
//         $options['options'] = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributes')
//             ->find('list', ['keyField' => 'id', 'valueField' => 'local_name'])
//             ->where(function ($exp) {
//                 return $exp->isNotNull('local_name');
//             })
//             ->orderAsc('local_name')
//             ->toArray();

//         $options['type'] = 'select';
//         $options['empty'] = 'Choose...';

//         return $options;
//     }

//     // Get metadata for field
//     $meta = $this->Schema->getAttributeByField($field);
//     if (!$meta) {
//         return $options;
//     }

//     // Add help text if available
//     if (!empty($meta->description)) {
//         $options['help'] = $meta->description;
//     }

//     // Determine context domain
//     $contextDomain = $options['context_domain'] ?? $this->contextDomain;

//     // First attempt: get options from schema
//     $options['options'] ??= $this->Schema->getAttributeOptions($field, $contextDomain);

//     // RDF fallback
//     if (empty($options['options'])) {
//         $rdfClass = $meta->rdfClassUri ?? null;

//         // Fallback to contextDomain if it's a full URI
//         if (!$rdfClass && filter_var($contextDomain, FILTER_VALIDATE_URL)) {
//             $rdfClass = $contextDomain;
//         }

//         if (!empty($rdfClass)) {
//             \Cake\Log\Log::debug("RDF fallback for `$field` using class URI: $rdfClass");
//             $rdfOptions = $this->Rdf->getPropertiesForClass($rdfClass);
//             $options['options'] = \Cake\Utility\Hash::combine($rdfOptions, '{n}.uri', '{n}.label');
//         }
//     }

//     // Finalize field type if options are present
//     if (!empty($options['options'])) {
//         $options['type'] = 'select';
//         $options['empty'] = 'Choose...';
//     }

//     return $options;
// }
    // protected function resolveOptions(string $field, EntityInterface|array $entityData, array $config = []): array
    // {
    //     $options['label'] ??= Inflector::humanize($field);

    //     // Special case: lemon_attribute_id → select list
    //     if ($field === 'lemon_attribute_id') {
    //         $options['options'] = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributes')
    //             ->find('list', ['keyField' => 'id', 'valueField' => 'local_name'])
    //             ->where(fn($exp) => $exp->isNotNull('local_name'))
    //             ->orderAsc('local_name')
    //             ->toArray();

    //         $options['type'] = 'select';
    //         $options['empty'] = 'Choose...';
    //         return $options;
    //     }

    //     // Get field metadata
    //     $meta = $this->Schema->getAttributeByField($field);
    //     // \Cake\Log\Log::warning("DynamicFormHelper: resolveOptions return var: ". pr($meta) );
    //     if (!empty($meta->description)) {
    //         $options['help'] = $meta->description;
    //     }

    //     // Determine RDF class URI
    //     $contextDomain = $options['context_domain']
    //         ?? $this->presentationConfig['context_domain'] ?? null;
    //     if(isset($this->presentationConfig['rdf_class'] )){ 
    //         $rdfClass = $this->presentationConfig['rdf_class'] ?? null;
    //     }
    //     // Fallback to schema RDF URI if needed
    //     if (empty($rdfClass) && !empty($meta->rdfClassUri)) {
    //         $rdfClass = $meta->rdfClassUri;
    //     }

    //     // RDF-first strategy
    //     if (!empty($rdfClass) && filter_var($rdfClass, FILTER_VALIDATE_URL) ) {
    //         \Cake\Log\Log::debug("RDF resolveOptions: `$field` using class URI: $rdfClass");
    //         $rdfOptions = $this->Rdf->getPropertiesForClass($rdfClass);
    //         if(EMPTY($config['columns'][$field]['type']) || $config['columns'][$field]['type'] == 'select'){ 
    //             $options['options'] = \Cake\Utility\Hash::combine($rdfOptions, '{n}.uri', '{n}.label');
    //         }
    //     }

    //     // Fallback: schema-defined options if RDF gave nothing
    //     if (empty($options['options'] ) && EMPTY($config['columns'][$field]['type']) || empty($options['options'] ) &&  $config['columns'][$field]['type'] == 'select' ) {
    //         $options['options'] = $this->Schema->getAttributeOptions($field, $contextDomain);
    //     }

    //     // Make it a select if we now have options
    //     if (!empty($options['options'])) {
    //         $options['type'] = 'select';
    //         $options['empty'] = 'Choose...';
    //     }
    //     if( !EMPTY($config['columns'][$field]['type']) && $config['columns'][$field]['type'] == 'text' )
    //     {
    //         unset($options['options']);
    //     }
    //     if( !EMPTY($config['columns'][$field]['type'])  )
    //     {
    //         $options['type'] = $config['columns'][$field]['type'];
    //     }
    //     // \Cake\Log\Log::warning("DynamicFormHelper: resolveOptions return var: ". pr($options) );
    //     return $options;
    // }
    protected function resolveOptions(string $field, EntityInterface|array $entityData, array $options = []): array
    {
        $options['label'] ??= Inflector::humanize($field);
        $contextDomain = $options['context_domain'] ?? $this->contextDomain;

        // 🟡 Special case: lemon_attribute_id
        if ($field === 'lemon_attribute_id') {
            $lemonAttr = $entityData->lemon_attribute ?? null;

            if ($lemonAttr && !$entityData->isNew()) {
                // Read-only display of attribute name + hidden ID field
                $options = [
                    'type' => 'text',
                    'value' => $lemonAttr->local_name ?? '—',
                    'readonly' => true,
                    'label' => 'Attribute',
                    'templates' => [
                        'inputContainer' => '{{content}}' . $this->Form->hidden('lemon_attribute_id', [
                            'value' => $entityData->lemon_attribute_id
                        ])
                    ]
                ];
                return $options;
            }

            // New entity: select dropdown
            $options['options'] = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributes')
                ->find('list', ['keyField' => 'id', 'valueField' => 'local_name'])
                ->where(function ($exp) {
                    return $exp->isNotNull('local_name');
                })
                ->orderAsc('local_name')
                ->toArray();

            $options['type'] = 'select';
            $options['empty'] = 'Choose...';
            return $options;
        }

        // 🔍 Get schema meta if available
        $meta = $this->Schema->getAttributeByField($field);

        // 📘 Use help description from schema
        if ($meta && !empty($meta->description)) {
            $options['help'] = $meta->description;
        }

        // 🧪 Dynamic handling of `value` field for linguistic_descriptions
        if ($field === 'value' && isset($entityData->lemon_attribute)) {
            $attr = $entityData->lemon_attribute;
            $rdfDatatype = $attr->rdf_datatype ?? null;
            $rdfClass = $attr->rdf_class_uri ?? $contextDomain;

            // 🧬 Infer type from datatype
            if ($rdfDatatype === 'http://www.w3.org/2001/XMLSchema#boolean') {
                $options['type'] = 'checkbox';
            } elseif ($rdfDatatype === 'http://www.w3.org/2001/XMLSchema#integer') {
                $options['type'] = 'number';
            } elseif ($rdfDatatype === 'http://www.w3.org/2001/XMLSchema#string') {
                $options['type'] = 'text';
            } elseif (str_contains($rdfDatatype, 'email')) {
                $options['type'] = 'email';
            } elseif (str_contains($rdfDatatype, 'media')) {
                $options['type'] = 'media'; // 🍋 Use custom control with modal file picker
                $options['preview'] = true;
            } else {
                $options['type'] = 'text'; // default fallback
            }

            // 🎯 Fallback RDF options (e.g., isocat:tense)
            if (empty($options['options']) && $rdfClass) {
                $rdfOptions = $this->Rdf->getPropertiesForClass($rdfClass);

                if (!empty($rdfOptions[$attr->uri]['range'])) {
                    $enumOptions = $this->Rdf->getEnumeratedValues($rdfOptions[$attr->uri]['range']);
                    if ($enumOptions) {
                        $options['type'] = 'select';
                        $options['options'] = $enumOptions;
                        $options['empty'] = 'Choose...';
                    }
                }
            }

            return $options;
        }

        // 🧭 Schema options
        $options['options'] ??= $this->Schema->getAttributeOptions($field, $contextDomain);

        // 🌐 RDF fallback for general properties
        if (empty($options['options']) && $meta?->rdfClassUri) {
            $rdfOptions = $this->Rdf->getPropertiesForClass($meta->rdfClassUri);
            $options['options'] = Hash::combine($rdfOptions, '{n}.uri', '{n}.label');
        }

        // 🧰 If options are present, make it a select
        if (!empty($options['options'])) {
            $options['type'] ??= 'select';
            $options['empty'] = 'Choose...';
        }

        return $options;
    }

    // public function control(string $field, EntityInterface|array $entityData, ?array $options = [], ?array $presentationConfig = []): string
    // {
    //     $this->presentationConfig = $presentationConfig;
    //     $options = $this->resolveOptions($field, $entityData, $presentationConfig);
    //     return $this->Form->control($field, $options);
    // }
    // public function control(string $field, EntityInterface|array $entityData, ?array $options = [], ?array $presentationConfig = []): string
    // {
    //     $this->presentationConfig = $presentationConfig;
    //     $options = $this->resolveOptions($field, $entityData, $presentationConfig);
    //     $options = $this->_sanitizeFieldOptions($options, $field);

    //     return $this->Form->control($field, $options);
    // }
    public function control(string $field, EntityInterface|array $entityData, ?array $options = [], ?array $presentationConfig = []): string
    {
        $this->presentationConfig = $presentationConfig;

        $options = $this->resolveOptions($field, $entityData, $presentationConfig);
        $options = $this->_sanitizeFieldOptions($options, $field);

        return $this->Form->control($field, $options);
    }


    public function autoFields(array $presentationConfig, $entityData): string
    {
        $this->presentationConfig = $presentationConfig;
        $config = $this->Schema->getPresentationConfig($presentationConfig['model'] ?? null, $presentationConfig);

        $config['columns'] ??= [];
        $config['tableClass'] ??= $this->_defaultConfig['tableClass'];

        $fieldsHtml = '';
        foreach ($config['columns'] as $field => $column) {
            if (!($column['visible'] ?? true)) continue;
            
            if (isset($column['formatter']) && is_callable($column['formatter'])) {
                // $formatted = $this->_formatValue(null, $column, $entityData->toArray());
                $formatted = $this->_formatValue(null, $column, $entityData);
            } else {
                $value = $this->_extractValue($entityData, $field);
                $formatted = $this->_formatValue($value, $column, $entityData);
            }

            $attrs = $this->_columnAttributes($field, $column);
            if (is_scalar($formatted)) {
                    $attrs['value'] = (string)$formatted;
            }
            $attrs['label'] = h($column['label'] ?? ucfirst($field));
            // Avoid passing arrays or objects as attribute values 

            $fieldsHtml .= $this->control($field, $entityData, $attrs );
        } 
        return $fieldsHtml;
    }

    // public function _columnAttributes( string $field, array $column ): array
    // {
    //     // code...
    //     $attrs = [];
    //     // $attrs .= isset($column['class']) ? ' class="' . h($column['class']) . '"' : '';
    //     if( isset($column['class']) ){
    //          $attrs['class' ] = $column['class'] ;
    //     }
    //     if( isset($column['visible']) && $column['visible'] == false ){
    //          $attrs['type'] =  "hidden";
    //     }
    //     return $attrs;
    // }   
    public function _columnAttributes(string $field, array $column): array
    {
        $attrs = [];

        if (!empty($column['class'])) {
            $attrs['class'] = h($column['class']);
        }

        if (isset($column['visible']) && $column['visible'] === false) {
            $attrs['type'] = 'hidden';
        }
        if (isset($column['type'])  ) {
            $attrs['type'] = $column['type'];
        }

        return $attrs;
    }

    /**
     * Sanitize form field attributes by converting or removing invalid types.
     */
    protected function _sanitizeFieldOptions(array $options, string $field): array
    {
        $scalarKeys = ['label', 'value', 'type', 'class', 'placeholder', 'help', 'title'];

        foreach ($scalarKeys as $key) {
            if (!isset($options[$key])) {
                continue;
            }

            if (is_array($options[$key])) {
                // Attempt to convert to string if safe, otherwise remove
                if ($key === 'class') {
                    $options[$key] = implode(' ', $options[$key]);
                } elseif ($key === 'value' && count($options[$key]) === 1) {
                    $options[$key] = (string)array_values($options[$key])[0];
                } else {
                    \Cake\Log\Log::warning("DynamicFormHelper: Removed array value for `$key` on `$field`");
                    unset($options[$key]);
                }
            } elseif (is_object($options[$key])) {
                \Cake\Log\Log::warning("DynamicFormHelper: Removed object value for `$key` on `$field`");
                unset($options[$key]);
            }
        }

        return $options;
    }


    protected function _extractValue($item, string $field)
    {
        return is_array($item) ? ($item[$field] ?? null) : ($item->{$field} ?? null);
    }

    protected function _formatValue($value, array $column, $item = null)
    {
        $formatter = $column['formatter'] ?? null;

        if (is_string($formatter) && method_exists($this, $formatter)) {
            return $this->{$formatter}($item);
        }

        // Leverage the trait for general handling
        $raw = $this->formatValue($value, $column, $item);

        // Now handle any helper-based formatting overrides
        switch ($formatter) {
            case 'badge':
                $class = $column['class'] ?? 'badge bg-secondary';
                return $this->Html->tag('span', h($raw), ['class' => $class]);

            case 'link':
                $url = $column['url'] ?? '#';
                $text = $column['text'] ?? $raw;
                return $this->Html->link($text, $url, ['escape' => false]);

            default:
                return h($raw);
        }
    }
}
