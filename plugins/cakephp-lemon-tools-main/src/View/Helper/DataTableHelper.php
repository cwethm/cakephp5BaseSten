<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;
use LemonTools\View\Helper\Traits\ConfigTrait;
use Cake\View\Helper\HtmlHelper;
use LemonTools\View\Helper\Trait\DataFormatterTrait;
use Cake\Utility\Inflector;

class DataTableHelper extends Helper
{
    use ConfigTrait;
    use DataFormatterTrait;

    public array $helpers = ['Html', 'Form', 'Url', 'DigitalAsset','Image', 'ModalLauncher'];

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
    protected array $searchOptions = [];

    protected function defaultConfig(): array
    {
        return [
            'columns' => [
                'id' => ['label' => 'ID', 'visible' => false],
                'created' => ['label' => 'Created', 'formatter' => 'date']
            ],
            'bulkActions' => ['delete'], // Default bulk actions
            'rowActions' => ['view', 'edit', 'delete'],
            'tableClass' => 'table table-striped'
        ];
    }

    // public function create(iterable $data, array $presentationConfig = [], array $searchOptions=[] ): string
    // {
    //     $this->presentationConfig = $presentationConfig;
    //     $this->searchOptions = $searchOptions;
    //     // Merge config from disk or runtime
    //     $config = $this->presentationConfig ?? $this->loadConfig($presentationConfig['model'] ?? null, $presentationConfig);

    //     // 🛡️ Ensure config keys are set
    //     $config['columns'] ??= [];
    //     $config['tableClass'] ??= $this->_defaultConfig['tableClass'];

    //     return $this->_renderTable($data, $config);
    // }
    public function create(iterable $data, array $presentationConfig = [], array $searchOptions=[] ): string
    {
        // View-passed config takes priority over file/config
        $defaultConfig = $this->loadConfig($presentationConfig['model'] ?? null);
        
        // Merge carefully: view > override > disk
        $config = array_replace_recursive($defaultConfig, $presentationConfig);

        $this->presentationConfig = $config;
        $this->searchOptions = $searchOptions;

        // Ensure required keys
        $config['columns'] ??= [];
        $config['tableClass'] ??= $this->_defaultConfig['tableClass'];

        return $this->_renderTable($data, $config);
    }

    protected function _renderTable(iterable $data, array $config): string
    {
        $table = sprintf(
            '<div class="table-container"> <table class="%s" data-datatable="true" data-data-table-name="%s">%s%s</table>',
            h($config['tableClass']),
            h($config['dataTableName']),
            $this->_renderHeader($config),
            $this->_renderBody($data, $config)
        );
        
        if (!empty($config['bulkActions'])) {
            $table .= $this->_renderBulkActions($config).'</div>';
        }
        
        return $table;
    }

protected function _renderBulkActions(array $config): string
{
    if (empty($config['bulkActions'])) {
        return ''; // Early return if empty
    }
    
    $buttons = '';
    foreach ((array)$config['bulkActions'] as $action => $actionConfig) {
        
        // ... rest of your button generation code ...
        
            if (is_numeric($action)) {
                $action = $actionConfig;
                $actionConfig = [];
            }
            
            $buttons .= $this->Form->button(
                $actionConfig['label'] ?? ucfirst($action),
                [
                    'type' => 'button',
                    'class' => 'btn btn-sm ' . ($actionConfig['class'] ?? 'btn-secondary'),
                    'data-bulk-action' => $action,
                    'data-url' => $this->Url->build($actionConfig['url'] ?? ['action' => $action])
                ]
            );
    }
    
    return $this->Html->div('bulk-actions-panel mt-3', $buttons, [
        'style' => 'display:none;',
        'class' => 'debug-bulk-panel' // Add debug class
    ]);
}   

    protected function _renderHeader(array $config): string
    {
        $cells = '';
        
        // Add bulk select checkbox
        if (!empty($config['bulkActions'])) {
            $cells .= $this->Html->tag('th', 
                $this->Form->checkbox('select_all', [
                    'class' => 'select-all',
                    'hiddenField' => false,
                    'data-bulk-action' => 'select-all'
                ]), 
                ['width' => '40px']
            );
        }

        foreach ($config['columns'] as $field => $column) {
            if (!($column['visible'] ?? true)) continue;
            
            $attrs = $this->_columnAttributes($field, $column);
            $content = h($column['label'] ?? ucfirst($field));
            $cells .= $this->Html->tag('th', $content, $attrs);
        }

        if (!empty($config['rowActions'])) {
            $cells .= $this->Html->tag('th', __('Actions'));
        }

        return '<thead><tr>' . $cells . '</tr></thead>';
    }

    protected function _renderBody(iterable $data, array $config): string
    {
        if (empty($config['columns'])) {
            return '';
        }
        if (empty($data)) {
            $colspan = count(array_filter($config['columns'], fn($c) => $c['visible'] ?? true));
            return '<tbody><tr><td colspan="' . $colspan . '" class="text-center text-muted">No records found.</td></tr></tbody>';
        }

        $rows = '';
        foreach ($data as $item) {
            $rows .= $this->_renderRow($item, $config);
        }

        return '<tbody>' . $rows . '</tbody>';
    }

    protected function _renderRow($item, array $config): string
    {
        $cells = '';
        
        // Bulk action checkbox
        if (!empty($config['bulkActions'])) {
            $cells .= $this->Html->tag('td',
                $this->Form->checkbox('selected[]', [
                    'value' => $item->id,
                    'hiddenField' => false,
                    'class' => 'row-selector'
                ])
            );
        }
        foreach ($config['columns'] as $field => $column) {
            if (!($column['visible'] ?? true)) continue;

            // If callable formatter, pass entity directly
            if (isset($column['formatter']) && is_callable($column['formatter'])) {
                $formatted = $this->_formatValue(null, $column, $item);
            } else {
                $value = $this->_extractValue($item, $field);
                $formatted = $this->_formatValue($value, $column, $item);
            }

            $classAttr = isset($column['class']) ? ' class="' . h($column['class']) . '"' : '';

            $cells .= "<td{$classAttr}>{$formatted}</td>";

        }


        if (!empty($config['rowActions'])) {
            $cells .= $this->Html->tag('td', $this->_renderActions($item, $config['rowActions']));
        }

        return $this->Html->tag('tr', $cells, [
            'data-row-id' => h($item->id ?? '')
        ]);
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
            $class = $column['options']['class'] ?? 'badge bg-secondary';
            return $this->Html->tag('span', h($raw), ['class' => $class]);

        case 'link':
            $url = $column['options']['url'] ?? '#';
            $text = $column['options']['text'] ?? $raw;
            return $this->Html->link($text, $url, ['escape' => false]);

        default:
            return h($raw);
    }
}


    protected function _columnAttributes(string $field, array $column): array
    {
        return [
            'data-field' => $field,
            'data-sortable' => $column['sortable'] ?? 'false',
        ];
    }


        protected function _renderActions($item, array $actions): string
        {
            $html = '<div class="btn-group btn-group-sm data-table-row-actions" role="group">';

            $id = $item instanceof \Cake\Datasource\EntityInterface ? $item->get('id') : null;

            // Defaults
            $modelDefault       = $this->presentationConfig['model']  ?? null;
            $controllerDefault  = $this->presentationConfig['controller']
                                ?? ($modelDefault ? Inflector::pluralize($modelDefault) : 'Items');
            $pluginDefault      = $this->presentationConfig['plugin']
                                ?? $this->_View->getRequest()->getParam('plugin')
                                ?? 'App'; // ★ ensure a non-empty fallback
            $contextRdfClass    = $this->presentationConfig['rdf_class']
                                ?? $this->presentationConfig['context_domain']
                                ?? null; // ★ prefer context_domain if rdf_class missing
            $contextModel       = $this->presentationConfig['context_model']
                                ?? $modelDefault
                                ?? $controllerDefault; // ★ use configured context_model

            foreach ($actions as $key => $action) {
                if (is_string($action)) {
                    $key    = $action;
                    $action = [];
                }

                $label = $action['label'] ?? ucfirst($key);
                $icon  = $action['icon']  ?? null;
                $class = 'btn btn-sm ' . ($action['class'] ?? 'btn-outline-secondary');

                // Modal intent
                $useModal = !empty($action['useModal'])
                         || (!empty($action['useModalEdit']) && $key === 'edit')
                         || $key === 'viewModal';

                // Target
                $controller = $action['controller'] ?? $controllerDefault;
                $plugin     = $action['plugin']     ?? $pluginDefault;

                // Build URL (only used for non-modal links or delete data-url)
                $url = $action['url'] ?? [
                    'plugin'     => $plugin,
                    'controller' => $controller,
                    'action'     => ($key === 'viewModal' ? 'view' : $key),
                    $id,
                ];
                if (is_array($url)) {
                    $url['plugin']     = $url['plugin']     ?? $plugin;
                    $url['controller'] = $url['controller'] ?? $controller;
                    $url['action']     = $url['action']     ?? ($key === 'viewModal' ? 'view' : $key);

                    foreach ($url as $k => $v) {
                        if ($v === ':id' && $id !== null) {
                            $url[$k] = $id;
                        }
                    }
                    $hasId = false;
                    foreach ($url as $v) {
                        if ((string)$v === (string)$id) { $hasId = true; break; }
                    }
                    if ($id !== null && !$hasId) {
                        $url[] = $id;
                    }
                }

                // data-* flags (deps, fallback, context, model)
                $data = (array)($action['data'] ?? []);
                if (!isset($data['model']))   { $data['model'] = $contextModel; } // ★ use context_model
                if ($contextRdfClass && !isset($data['context'])) {
                    $data['context'] = $contextRdfClass;
                }
                if (!isset($data['context_domain']) && $contextRdfClass) {
                    $data['context_domain'] = $contextRdfClass;
                }
                $dataAttrs = $this->_dataAttrs($data);

                // Icon + text
                $linkText = $icon
                    ? $this->Html->tag('i', '', ['class' => $icon]) . ' ' . h($label)
                    : h($label);

                // DELETE (JS handles fetch + toast)
                if ($key === 'delete') {
                    $html .= $this->Form->button(
                        $linkText,
                        [
                            'type'        => 'button',
                            'class'       => $class,
                            'data-action' => 'delete',
                            'data-url'    => $this->Url->build($url),
                            'escapeTitle' => false,
                            'escape'      => false,
                            'confirm'     => $action['confirm'] ?? __('Are you sure you want to delete this item?'),
                        ] + $dataAttrs
                    );
                    continue;
                }

                // MODALIZED edit/view
                if ($useModal) {
                    // Canonical LemonTools modal route with owning plugin + mode in query
                    $mode = ($key === 'view' || $key === 'viewModal') ? 'view' : 'form';
                    $modalUrl = [
                        'plugin'     => 'LemonTools',
                        'controller' => 'Modal',
                        'action'     => 'form',
                        $controller,       // path: :model (controller name)
                        $id,               // path: :id
                        $contextRdfClass,  // path: :context (CURIE/URI, may be null)
                        '?' => [
                            'plugin' => $plugin,     // ★ tell Modal which plugin owns the model
                            'mode'   => $mode,       // ★ view/form hint for template,
                            'context'        => $contextRdfClass,         // ← add this explicitly
                            'context_domain'        => $contextRdfClass,         // ← add this explicitly
                            'context_model'  => $contextRdfClass ?? CanonicalForm,     // ← optional, safe
                        ],
                    ];

                    $html .= $this->ModalLauncher->launchButton(
                        $label,
                        [
                            'url'   => $modalUrl,
                            'icon'  => $icon,
                            'class' => trim($class . ' modal-trigger'),
                            'mode'  => $mode,
                        ] + $dataAttrs
                    );
                    continue;
                }

                // NORMAL link
                $linkUrl = $url;
                if ($key === 'edit' && !empty($this->searchOptions)) {
                    $linkUrl['?'] = $this->searchOptions;
                }

                $html .= $this->Html->link($linkText, $linkUrl, [
                    'escape'   => false,
                    'class'    => $class,
                    'data-url' => $this->Url->build($linkUrl),
                ] + $dataAttrs);
            }

            $html .= '</div>';
            return $html;
        }

    // protected function _renderActions($item, array $actions): string
    // {
    //     $html = '<div class="btn-group btn-group-sm data-table-row-actions" role="group">';

    //     $id = $item instanceof \Cake\Datasource\EntityInterface ? $item->get('id') : null;

    //     // Defaults
    //     $modelDefault      = $this->presentationConfig['model']  ?? null;
    //     $controllerDefault = $this->presentationConfig['controller'] ?? ($modelDefault ? Inflector::pluralize($modelDefault) : 'Items');
    //     $pluginDefault     = $this->presentationConfig['plugin'] ?? $this->_View->getRequest()->getParam('plugin');
    //     $contextRdfClass   = $this->presentationConfig['rdf_class'] ?? null;

    //     foreach ($actions as $key => $action) {
    //         if (is_string($action)) {
    //             $key    = $action;
    //             $action = [];
    //         }

    //         $label = $action['label'] ?? ucfirst($key);
    //         $icon  = $action['icon']  ?? null;
    //         $class = 'btn btn-sm ' . ($action['class'] ?? 'btn-outline-secondary');

    //         // Modal intent
    //         $useModal = !empty($action['useModal'])
    //                  || (!empty($action['useModalEdit']) && $key === 'edit')
    //                  || $key === 'viewModal';

    //         // Target
    //         $controller = $action['controller'] ?? $controllerDefault;
    //         $plugin     = $action['plugin']     ?? $pluginDefault;

    //         // Build URL, replace :id, append $id if missing
    //         $url = $action['url'] ?? [
    //             'plugin'     => $plugin,
    //             'controller' => $controller,
    //             'action'     => ($key === 'viewModal' ? 'view' : $key),
    //             $id,
    //         ];
    //         if (is_array($url)) {
    //             $url['plugin']     = $url['plugin']     ?? $plugin;
    //             $url['controller'] = $url['controller'] ?? $controller;
    //             $url['action']     = $url['action']     ?? ($key === 'viewModal' ? 'view' : $key);

    //             foreach ($url as $k => $v) {
    //                 if ($v === ':id' && $id !== null) {
    //                     $url[$k] = $id;
    //                 }
    //             }
    //             $hasId = false;
    //             foreach ($url as $v) {
    //                 if ((string)$v === (string)$id) { $hasId = true; break; }
    //             }
    //             if ($id !== null && !$hasId) {
    //                 $url[] = $id;
    //             }
    //         }

    //         // data-* flags (deps, fallback, context, model)
    //         $data = (array)($action['data'] ?? []);
    //         if (!isset($data['model']))   { $data['model'] = $controller; }
    //         if ($contextRdfClass && !isset($data['context'])) {
    //             $data['context'] = $contextRdfClass;
    //         }
    //         $dataAttrs = $this->_dataAttrs($data);

    //         // Icon + text
    //         $linkText = $icon
    //             ? $this->Html->tag('i', '', ['class' => $icon]) . ' ' . h($label)
    //             : h($label);

    //         // DELETE (JS handles fetch + toast)
    //         if ($key === 'delete') {
    //             $html .= $this->Form->button(
    //                 $linkText,
    //                 [
    //                     'type'        => 'button',
    //                     'class'       => $class,
    //                     'data-action' => 'delete',
    //                     'data-url'    => $this->Url->build($url),
    //                     'escapeTitle' => false,
    //                     'escape'      => false,
    //                     'confirm'     => $action['confirm'] ?? __('Are you sure you want to delete this item?'),
    //                 ] + $dataAttrs
    //             );
    //             continue;
    //         }

    //         // MODALIZED edit/view
    //         if ($useModal) {
    //             // canonical LemonTools modal route
    //             $modalUrl = [
    //                 'plugin'     => 'LemonTools',
    //                 'controller' => 'Modal',
    //                 'action'     => 'form',
    //                 $controller,       // context model
    //                 $id,               // row id
    //                 $contextRdfClass,  // rdf class (nullable)
    //             ];

    //             $html .= $this->ModalLauncher->launchButton(
    //                 $label,
    //                 [
    //                     'url'   => $modalUrl,
    //                     'icon'  => $icon,
    //                     'class' => trim($class . ' modal-trigger'),
    //                     'mode'  => ($key === 'view' || $key === 'viewModal') ? 'view' : 'form',
    //                 ] + $dataAttrs // pass-through data-* into the helper
    //             );
    //             continue;
    //         }

    //         // NORMAL link
    //         $linkUrl = $url;
    //         if ($key === 'edit' && !empty($this->searchOptions)) {
    //             $linkUrl['?'] = $this->searchOptions;
    //         }

    //         $html .= $this->Html->link($linkText, $linkUrl, [
    //             'escape'   => false,
    //             'class'    => $class,
    //             'data-url' => $this->Url->build($linkUrl), // gives JS a resolved URL too
    //         ] + $dataAttrs);
    //     }

    //     $html .= '</div>';
    //     return $html;
    // }

    protected function _dataAttrs(array $data): array
    {
        $attrs = [];
        foreach ($data as $k => $v) {
            $attrs["data-$k"] = is_bool($v) ? ($v ? 'true' : 'false') : (string)$v;
        }
        return $attrs;
    }
    // protected function _renderActions($item, array $actions): string
    // {
    //     $html = '<div class="btn-group btn-group-sm data-table-row-actions" role="group">';

    //     foreach ($actions as $key => $action) {
    //         if (is_string($action)) {
    //             $key = $action;
    //             $action = [];
    //         }
    //         $action = $action ?? [];
    //         $useModal = !empty($action['useModalEdit']);
    //         $model = $this->presentationConfig['model'] ?? null;
    //         $controller = $action['controller'] ?? ($model ? Inflector::pluralize($model) : 'Items');
    //         $id = $item instanceof \Cake\Datasource\EntityInterface ? $item->get('id') : null;

    //         $label = $action['label'] ?? ucfirst($key);
    //         $icon = $action['icon'] ?? null;
    //         $class = $action['class'] ?? 'btn btn-outline-secondary btn-sm';

    //         $url = $action['url'] ?? [
    //             'controller' =>  $controller,
    //             'action' => $key,
    //             $item->id
    //         ];

    //         if (is_array($url) && is_numeric($item->id)) {
    //             // append ID only if it's not already specified
    //             if (!in_array($item->id, $url)) {
    //                 $url[] = $item->id;
    //             }
    //         }

    //         $linkText = $icon ? "<i class=\"{$icon}\"></i> {$label}" : $label;
    //         if($key=='delete'){
    //         $html .= $this->Form->button(
    //             $linkText ?? ucfirst($key),
    //             [
    //                 'type' => 'button',
    //                 'class' => 'btn btn-sm ' . ($action['class'] ?? 'btn-secondary'),
    //                 'data-action' => $key,
    //                 'data-url' => $this->Url->build( $url ?? ['action' => $key]),
    //                 'escapeTitle' => false,
    //                 'escape' => false,
    //                 'confirm' => 'are you sure you want to delete lexical entry id#:'.$item->id.'?',
    //             ]);
    //         }
    //         elseif( $key=='edit' && $useModal  ) {
    //                 $url = [
    //                     'plugin' => 'LemonTools',
    //                     'controller' => 'Modal',
    //                     'action' => 'form',
    //                     $controller,
    //                     $id,
    //                     $this->presentationConfig['rdf_class']
    //                 ];
    //             $html .= $this->ModalLauncher->launchButton(
    //                 'edit',
    //                 [
    //                     'type' => 'button',
    //                     'icon' => $icon,
    //                     'class' => $action['class'],
    //                     'rdf_class' => $this->presentationConfig['rdf_class'],
    //                     // 'data-action' => $key,   
    //                     'url' => $url,
    //                     'mode' => "form"
    //                 ]);
    //         }
    //         elseif ($key === 'viewModal') {
    //         $html .= $this->ModalLauncher->launchButton(
    //             'view',
    //             [
    //                 'type' => 'button',
    //                 'icon' => $icon,
    //                 'class' => $action['class'],
    //                 'url' => $url,
    //                 'mode' => 'view',
    //             ]
    //         );
    //     }
    //         else
    //         {
    //             if( $key=='edit' ) {
    //                 // $request = $this->_View->getRequest();
    //                 $thisurl['plugin'] = $action['url']['plugin'];
    //                 $thisurl['controller'] = $action['url']['controller'];
    //                 $thisurl['action'] = $action['url']['action'];
    //                 $thisurl[] = $item->id;
    //                 $thisurl['?'] = $this->searchOptions;                
    //             }
    //              $html .= $this->Html->link($linkText, 
    //                     $thisurl, [
    //                         'escape' => false, 
    //                         'class' => $class,
    //                         'data-url' => $this->Url->build($thisurl )
    //                     ]);
    //          }
    //     }

    //     $html .= '</div>';
    //     return $html;
    // }


public function coverPreview($entity): string
{
    $coverFilename = '(missing)';
    $sense = null;
    $imgHtml = '';
    $soundHtml = '';

    if (isset($entity->senses) && is_array($entity->senses) && !empty($entity->senses)) {
        $imgUrl = '';
        $sense = $entity->senses[0] ?? null;

        if ($sense?->cover_image_asset) {
            $coverFilename = $sense->cover_image_asset->name ?? '(no file)';
            $imgUrl = $this->DigitalAsset->coverImageUrl($sense);
            if ($imgUrl) {
                $imgHtml = $this->Html->image($imgUrl, [
                    'style' => 'max-width: 100%; height: auto;',
                    'alt' => h($coverFilename),
                ]);
                // $imgHtml = $this->Image->display($sense->cover_image_asset['media_asset']);
            }
        }

        if ($sense?->cover_sound_asset) {
            $soundUrl = $this->DigitalAsset->coverSoundUrl($sense);
            if ($soundUrl) {
                $soundHtml = '<button class="btn btn-sm btn-secondary position-absolute top-0 end-0 play-sound" data-sound-url="' . h($soundUrl) . '">▶</button>';
            }
        }
        \Cake\Log\Log::debug('[coverPreview] ID ' . $entity->id . ', File: ' . $imgUrl);
    }

    $html = '<div class="thumbsnd osition-relative d-inline-block">' . $imgHtml . $soundHtml . '</div>';
    return $html ?: '<!-- no preview available -->';
}



} // <-- This was the missing closing brace for the class