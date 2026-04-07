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
    protected array $presentationConfig = [];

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

        $this->contextModel = $view->get('context_model')
            ?? $view->get('contextModel')
            ?? $request?->getQuery('context_model');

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
        ];
        return $knownUris[$model] ?? $model;
    }

    protected function resolveOptions(string $field, EntityInterface|array $entityData, array $options = []): array
    {
        $options['label'] ??= Inflector::humanize($field);

        if ($field === 'lemon_attribute_id') {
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

        $meta = $this->Schema->getAttributeByField($field);
        if ($meta && !empty($meta->description)) {
            $options['help'] = $meta->description;
        }

        $contextDomain = $options['context_domain'] ?? $this->contextDomain;

        if (!isset($options['options'])) {
            $options['options'] = $this->Schema->getAttributeOptions($field, $contextDomain);
        }

        if (empty($options['options'])) {
            // $rdfClass = $meta->rdfClassUri ?? $contextDomain;
            $rdfClass = 'CanonicalForm';

            if (!empty($rdfClass) && filter_var($rdfClass, FILTER_VALIDATE_URL)) {
                $rdfOptions = $this->Rdf->getPropertiesForClass($rdfClass);
                // $options['options'] = \Cake\Utility\Hash::combine($rdfOptions, '{n}.uri', '{n}.label');
                $options['options'] = array_map(function ($label) {
                        return is_array($label) ? json_encode($label) : $label;
                    }, \Cake\Utility\Hash::combine($rdfOptions, '{n}.uri', '{n}.label'));

            }
        }

        if (!empty($options['options'])) {
            $options['type'] = 'select';
            $options['empty'] = 'Choose...';
        }

        return $options;
    }

    public function control(string $field, EntityInterface|array $entityData, ?array $options = [], ?array $presentationConfig = []): string
    {
        $this->presentationConfig = $presentationConfig;
        $options = $this->resolveOptions($field, $entityData, $options ?? []);
        return $this->Form->control($field, $options);
    }

public function autoFields(array $presentationConfig, EntityInterface|array $entityData): string
{
    $this->presentationConfig = $presentationConfig;
    $config = $this->Schema->getPresentationConfig($presentationConfig['model'] ?? null, $presentationConfig);

    $config['columns'] ??= [];
    $config['tableClass'] ??= $this->_defaultConfig['tableClass'];

    $fieldsHtml = '';

    foreach ($config['columns'] as $field => $column) {
        if (!($column['visible'] ?? true)) {
            continue;
        }

        $value = $this->_extractValue($entityData, $field);
        $formatted = $this->_formatValue($value, $column, $entityData);

        $attrs = $this->_columnAttributes($field, $column);

        // Safeguard against invalid array-to-string
        if (is_array($formatted)) {
            if (($attrs['type'] ?? null) === 'select' && !empty($attrs['multiple'])) {
                $attrs['value'] = $formatted;
            } else {
                \Cake\Log\Log::warning("Skipping assignment of array value to `$field`. Column config: " . json_encode($column));
            }
        } else {
            $attrs['value'] = $formatted;
        }

        $attrs['label'] = h($column['label'] ?? ucfirst($field));

        $fieldsHtml .= $this->control($field, $entityData, $attrs, $this->presentationConfig);
    }

    return $fieldsHtml;
}


    protected function _columnAttributes(string $field, array $column): array
    {
        $attrs = [];
        if (!empty($column['class'])) {
            $attrs['class'] = h($column['class']);
        }
        if (($column['visible'] ?? true) === false) {
            $attrs['type'] = 'hidden';
        }
        return $attrs;
    }

    protected function _extractValue(array|EntityInterface $item, string $field)
    {
        return is_array($item) ? ($item[$field] ?? null) : ($item->{$field} ?? null);
    }

    protected function _formatValue($value, array $column, $item = null)
    {
        $formatter = $column['formatter'] ?? null;
        $raw = $this->formatValue($value, $column, $item);

        return match ($formatter) {
            'badge' => $this->Html->tag('span', h($raw), [
                'class' => $column['options']['class'] ?? 'badge bg-secondary'
            ]),
            'link' => $this->Html->link(
                $column['options']['text'] ?? $raw,
                $column['options']['url'] ?? '#',
                ['escape' => false]
            ),
            default => h($raw),
        };
    }
}
