<?php
namespace LemonTools\View\Helper;

use Cake\Log\Log;
use Cake\View\Helper;
use Cake\View\Helper\FormHelper;
use Cake\Utility\Inflector;
use Cake\Collection\Collection;
use Cake\Utility\Hash;
use Cake\Routing\Router;
use Cake\Datasource\FactoryLocator;
use Cake\Datasource\EntityInterface;
use LemonTools\View\Helper\Traits\ConfigTrait;
use LemonTools\Service\LemonSchemaService;
use LemonTools\Service\RdfGraphService;
use LemonTools\View\Helper\Trait\DataFormatterTrait;
use LemonInterop\Service\OptionResolverService;

class DynamicFormHelper extends Helper
{
    use ConfigTrait;
    use DataFormatterTrait;

    protected array $helpers = ['Html'];
    protected OptionResolverService $OptionResolver;
    protected LemonSchemaAdapterService $schemaAdapter;
    protected FormHelper $Form;
    protected LemonSchemaService $Schema;
    protected RdfGraphService $Rdf;
    protected ?string $contextModel = null;
    protected ?string $contextDomain = null;

    protected array $_defaultConfig = [
        'bulkActions' => true,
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

        $this->Form   = $this->getView()->loadHelper('Form');
        $this->Schema = new LemonSchemaService();
        $this->Rdf    = new RdfGraphService(
            WWW_ROOT . 'rdf/lemon.rdf',
            WWW_ROOT . 'rdf/lexinfo.ttl'
        );

        // Provide a resolver (allow override via helper config)
        $this->OptionResolver = $config['optionResolver'] ?? new OptionResolverService();

        // existing context init...
        $view    = $this->getView();
        $request = Router::getRequest();

        $this->contextModel = $view->get('context_model')
            ?? $view->get('contextModel')
            ?? $request?->getQuery('context_model');

        $this->contextDomain = $view->get('context_domain')
            ?? $view->get('contextDomain')
            ?? $request?->getQuery('context')
            ?? $request?->getQuery('context_domain')
            ?? $this->normalizeContextDomain($this->contextModel);
    }

    protected function normalizeContextDomain(?string $model): ?string
    {
        $knownUris = [
            'LexicalForm' => 'http://www.w3.org/ns/lemon/ontolex#LexicalForm',
            'Form' => 'http://www.w3.org/ns/lemon/ontolex#Form',
            'CanonicalForm' => 'http://www.w3.org/ns/lemon/ontolex#CanonicalForm',
        ];
        return $knownUris[$model] ?? $model;
    }

protected function resolveOptions(
    string $field,
    EntityInterface|array $entityData,
    array $options = [],
    ?array $presentationConfig = []
): array {
    // Label & current value
    $options['label'] ??= Inflector::humanize($field);
    $currentValue = is_array($entityData)
        ? ($entityData[$field] ?? null)
        : ($entityData->{$field} ?? null);
    if (!array_key_exists('value', $options) && $currentValue !== null) {
        $options['value'] = $currentValue;
    }

    // Field config & context domain (define BEFORE any use)
    $fieldCfg = $presentationConfig['fields'][$field]
        ?? $presentationConfig['columns'][$field]
        ?? [];

    $contextDomain =
        ($fieldCfg['context_domain']       ?? null)     // per-field override
        ?? ($presentationConfig['context_domain'] ?? null)
        ?? $this->Schema->classUriForModel($this->contextModel)
        ?? $this->contextDomain;

    // ---- 1) Generic path via OptionResolverService when config provides a spec
    $propertySpec = $fieldCfg['option_property'] ?? null;
    if (
        !$propertySpec
        && (!empty($fieldCfg['source']) || !empty($fieldCfg['values']) || !empty($fieldCfg['predicate']))
    ) {
        $propertySpec = [
            'source'      => $fieldCfg['source']      ?? null,
            'values'      => $fieldCfg['values']      ?? null,
            'predicate'   => $fieldCfg['predicate']   ?? null,
            'constraints' => $fieldCfg['constraints'] ?? [],
        ];
    }

    if ($propertySpec) {
        $items = $this->OptionResolver->resolve($propertySpec); // [{value,label},...]
        if (!empty($items)) {
            // caller-supplied options win; add sane defaults if missing
            $options += ['type' => 'select', 'empty' => 'Choose…'];
            $options['options'] = \Cake\Utility\Hash::combine($items, '{n}.value', '{n}.label');
            return $options;
        }
        // fall through to other strategies if resolver yielded nothing
    }

    // ---- 2) SPECIAL: lemon_attribute_id via resolver (no direct Table call)
    if ($field === 'lemon_attribute_id') {
        $items = $this->OptionResolver->resolve([
            'predicate' => $contextDomain,
        ]);

        $options += ['type' => 'select', 'empty' => 'Choose…'];
        if (!empty($items)) {
            $options['options'] = \Cake\Utility\Hash::combine($items, '{n}.value', '{n}.label');
        } else {
            // keep an empty array instead of leaving it unset to avoid rendering oddities
            $options['options'] = [];
        }

        // Dependent value control wiring
        $options['data-options-target'] = '#value';
        $options['data-options-url']    = \Cake\Routing\Router::url([
            'plugin'     => 'LemonTools',
            'controller' => 'Options',
            'action'     => 'value',
        ]) . '?attr_id=:value';

        $options['data-options-params'] = json_encode([
            'domain_class' => $presentationConfig['context_domain'] ?? ''
        ], JSON_UNESCAPED_SLASHES);

        // normalize entity access (object or array)
        $existingAttrId = is_array($entityData)
            ? ($entityData['lemon_attribute_id'] ?? null)
            : ($entityData->lemon_attribute_id ?? null);

        if (!empty($existingAttrId)) {
            $options['value']        = $existingAttrId;
            $options['data-selected'] = (string)$existingAttrId;
        }

        return $options;
    }

    // ---- 3) form_type (uses $contextDomain)
    if ($field === 'form_type' && empty($options['options'])) {
        $opts = $this->Schema->getAttributesForSubProperty(
            'http://lemon-model.net/lemon#lexicalForm',
            'uri',
            'local_name',
            !empty($contextDomain) ? ['domain_class' => $contextDomain] : []
        );
        if (!empty($opts)) {
            $options += ['type' => 'select', 'empty' => 'Choose...'];
            $options['options'] = $opts;
            return $options;
        }
    }

    // ---- 4) value control: predictable id + let binder populate
    if ($field === 'value') {
        $options['type']  = 'select'; // binder may transform to text/etc. based on attr
        $options['empty'] = $options['empty'] ?? '';
        $existing = is_array($entityData) ? ($entityData['value'] ?? null) : ($entityData->value ?? null);
        if ($existing !== null) {
            $options['data-selected'] = (string)$existing;
        }
        $options['id'] ??= 'value';
        return $options;
    }

    // ---- 5) Generic schema-backed options, with RDF fallback
    $meta = $this->Schema->getAttributeByField($field);
    if ($meta && !empty($meta->description)) {
        $options['help'] = $meta->description;
    }

    $options['options'] ??= $this->Schema->getAttributeOptions($field, $contextDomain);

    if (empty($options['options']) && !empty($meta?->rdfClassUri)) {
        $rdfProps = $this->Rdf->getPropertiesForClass($meta->rdfClassUri);
        if (!empty($rdfProps)) {
            $options['options'] = \Cake\Utility\Hash::combine($rdfProps, '{n}.uri', '{n}.label');
        }
    }

    if (!empty($options['options']) && empty($options['type'])) {
        $options['type']  = 'select';
        $options['empty'] = $options['empty'] ?? 'Choose...';
    }

    // Respect columns that are explicitly text-only
    if (!empty($presentationConfig['columns'][$field]['type'])
        && $presentationConfig['columns'][$field]['type'] === 'text'
    ) {
        unset($options['options']);
        $options['type'] = 'text';
    }

    return $options;
}
 
    // public function control(string $field, EntityInterface|array $entityData, ?array $options = [], ?array $presentationConfig = []): string
    // {
    //     $this->presentationConfig = $presentationConfig;
    //     if (empty($this->presentationConfig['fields']) && !empty($this->presentationConfig['columns'])) {
    //         $this->presentationConfig['fields'] = $this->presentationConfig['columns'];
    //     }
    //     $options = $this->resolveOptions($field, $entityData, $options, $presentationConfig);
    //     $options = $this->_sanitizeFieldOptions($options, $field);
    //     return $this->Form->control($field, $options);
    // }
    public function control(string $field, EntityInterface|array $entityData, ?array $options = [], ?array $presentationConfig = []): string
    {
        $this->presentationConfig = $presentationConfig;
        $options = $this->resolveOptions($field, $entityData, $options, $presentationConfig);

        // ensure predictable ids for binder targets
        if ($field === 'value') {
            $options['id'] ??= 'value';
        }
        if ($field === 'lemon_attribute_id') {
            $options['id'] ??= 'lemon-attribute-id';
        }

        $options = $this->_sanitizeFieldOptions($options, $field);
        return $this->Form->control($field, $options);
    }

    public function autoFields(array $presentationConfig, $entityData): string
    {
        
        // Log to debug.log
        Log::debug('DynamicFormHelper->autoFields called with: ' . print_r([
            'entityData' => $entityData,
            'presentationConfig' => $presentationConfig
        ], true));
        $this->presentationConfig = $presentationConfig;
        if (empty($presentationConfig['fields']) && !empty($presentationConfig['columns'])) {
            $presentationConfig['fields'] = $presentationConfig['columns'];
        }
        $fields = $presentationConfig['fields'] ?? [];
        $fieldsHtml = '';

        foreach ($fields as $field => $meta) {
            if (!($meta['visible'] ?? true)) continue;
            $value = $this->_extractValue($entityData, $field);
            $formatted = $this->_formatValue($value, $meta, $entityData);
            $attrs = $this->_columnAttributes($field, $meta);
            if (is_scalar($formatted)) $attrs['value'] = (string)$formatted;
            $attrs['label'] = h($meta['label'] ?? ucfirst($field));
            $fieldsHtml .= $this->control($field, $entityData, $attrs, $presentationConfig);
        }
        return $fieldsHtml;
    }

    public function _columnAttributes(string $field, array $column): array
    {
        $attrs = [];
        if (!empty($column['class'])) $attrs['class'] = h($column['class']);
        if (($column['visible'] ?? true) === false) $attrs['type'] = 'hidden';
        if (!empty($column['type'])) $attrs['type'] = $column['type'];
        return $attrs;
    }

    protected function _sanitizeFieldOptions(array $options, string $field): array
    {
        $scalarKeys = ['label', 'value', 'type', 'class', 'placeholder', 'help', 'title'];
        foreach ($scalarKeys as $key) {
            if (!isset($options[$key])) continue;
            if (is_array($options[$key])) {
                if ($key === 'class') {
                    $options[$key] = implode(' ', $options[$key]);
                } elseif ($key === 'value' && count($options[$key]) === 1) {
                    $options[$key] = (string)array_values($options[$key])[0];
                } else {
                    unset($options[$key]);
                }
            } elseif (is_object($options[$key])) {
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

        $raw = $this->formatValue($value, $column, $item);
        return match ($formatter) {
            'badge' => $this->Html->tag('span', h($raw), ['class' => $column['class'] ?? 'badge bg-secondary']),
            'link' => $this->Html->link($column['text'] ?? $raw, $column['url'] ?? '#', ['escape' => false]),
            default => h($raw),
        };
    }

    public function renderFields(array $presentationConfig, array $data = []): string
    {
        $html = '';
        $fields = $presentationConfig['fields'] ?? $presentationConfig['columns'] ?? [];

        foreach ($fields as $name => $field) {
            $options = [
                'label' => $field['label'] ?? Inflector::humanize($name),
                'value' => $data[$name] ?? $field['default'] ?? null,
                'required' => $field['required'] ?? false,
                'placeholder' => $field['description'] ?? '',
            ];

            $type = $field['type'] ?? 'text';
            $widget = $field['widget'] ?? null;

            if ($widget === 'checkbox') {
                $html .= $this->Form->control($name, array_merge($options, ['type' => 'checkbox']));
            } elseif ($widget === 'token') {
                $options['type'] = 'text';
                $options['data-tokenfield'] = 'true';
                $html .= $this->Form->control($name, $options);
            } elseif ($type === 'form-reference' || $type === 'entry-reference') {
                $options['type'] = 'text';
                $options['readonly'] = true;
                $html .= $this->Form->control($name, $options);
            } else {
                $options['type'] = $type;
                $html .= $this->Form->control($name, $options);
            }
        }

        return $html;
    }

    public function renderAccordion(array $presentationConfig, array $data = []): string
    {
        $html = '';
        $layout = $presentationConfig['formLayout'] ?? [];
        foreach ($layout as $group => $fields) {
            $html .= "<div class='accordion-group'>";
            $html .= "<h4>$group</h4><div class='accordion-body'>";
            foreach ($fields as $field) {
                if (isset($presentationConfig['fields'][$field])) {
                    $html .= $this->renderFields([
                        'fields' => [$field => $presentationConfig['fields'][$field]]
                    ], $data);
                }
            }
            $html .= "</div></div>";
        }
        return $html;
    }
}
