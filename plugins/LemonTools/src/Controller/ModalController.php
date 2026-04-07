<?php
declare(strict_types=1);

namespace LemonTools\Controller;

use Cake\Datasource\FactoryLocator;
use Cake\Routing\Router;
use Cake\Utility\Inflector;
use Cake\Datasource\RepositoryInterface;
use Cake\ORM\Table;
use Cake\Log\Log;
use LemonInterop\Service\LemonSchemaAdapterService;
// use Cake\ORM\Locator\LocatorAwareTrait;

class ModalController extends AppController
{
    protected LemonSchemaAdapterService $schemaAdapter;
    // use LocatorAwareTrait;

    public function initialize(): void
    {
        parent::initialize();

        $this->schemaAdapter = new LemonSchemaAdapterService();
    }

    /**
     * Generic modal endpoint
     * Route: /lemon-tools/modal/form/:model/:id/:context?
     * Query: ?plugin=LanguageDictionary&mode=form|view
     */
    public function form(string $modelClass, ?int $id = null)
    {
        $this->viewBuilder()
            ->disableAutoLayout()
            ->setLayout('ajax');
        $rdfClass = $this->request->getQuery('context') ?? null;


        // ---- 1) Resolve plugin + model alias --------------------------------
        // Accept "lexical-entries", "LexicalEntries", or "LanguageDictionary.LexicalEntries" via query param.
        $rawModel   = trim($modelClass);
        $modelAlias = Inflector::camelize(Inflector::underscore(
            strpos($rawModel, '.') !== false ? substr($rawModel, strrpos($rawModel, '.') + 1) : $rawModel
        ));

        // plugin: ?plugin=FooBar → otherwise current request plugin → 'App'
        $pluginParam   = (string)$this->request->getQuery('plugin', '');
        $requestPlugin = (string)$this->request->getParam('plugin', '');
        $targetPlugin  = $pluginParam !== '' ? $pluginParam : ($requestPlugin !== '' ? $requestPlugin : 'App');

        // Table locator key: "Plugin.Model" or "Model" for App
        $tableKey = ($targetPlugin && $targetPlugin !== 'App')
            ? $targetPlugin . '.' . $modelAlias
            : $modelAlias;

        // ---- 2) Fetch table (clear error → 404) ------------------------------
        try {
            $table = FactoryLocator::get('Table')->get($tableKey);
        } catch (\Throwable $e) {
            throw new \Cake\Http\Exception\NotFoundException(sprintf(
                'Table "%s" not found for modal form.', h($tableKey)
            )); 
        }

        // ---- 3) Load presentation config (plugin-aware) ----------------------
        $schemaService = new \LemonTools\Service\LemonSchemaService();

        // Prefer plugin-aware API if your service supports it
        if (method_exists($schemaService, 'getPresentationConfigFor')) {
            $presentationConfig = $schemaService->getPresentationConfigFor($modelAlias, $targetPlugin);
        } else {
            $presentationConfig = $schemaService->getPresentationConfig($modelAlias); // fallback
        }

        // Normalize a few handy defaults
        $presentationConfig['plugin']         = $presentationConfig['plugin'] ?? $targetPlugin;
        $presentationConfig['model']          = $presentationConfig['model']  ?? $modelAlias;
        $presentationConfig['context_model']  = $presentationConfig['context_model'] ?? $modelAlias;

        // prefer explicit route param rdfClass, else config’s context_domain, else service-mapped class
        // $contextFromRoute = $rdfClass ? urldecode($rdfClass) : null;
        // $presentationConfig['context_domain'] ??= $schemaService->classUriForModel($presentationConfig['context_model']) ?? null;
        // $presentationConfig['rdf_class']      ??= $contextFromRoute ?? $presentationConfig['context_domain'];
        $contextFromRoute = $rdfClass ? urldecode($rdfClass) : null;

        $presentationConfig['context_domain'] ??=
            $schemaService->classUriForModel($presentationConfig['context_model']) ?? null;

        $presentationConfig['rdf_class'] ??=
            $contextFromRoute ?? $presentationConfig['context_domain'];

        $rdfClassUri = $presentationConfig['context_domain']; // ✅ now safe to assign

        // ---- 4) Load entity (with contains) ----------------------------------
        if ($id) {
            $query = $table->find()->where([$table->getAlias() . '.id' => $id]);
            if (!empty($presentationConfig['contains'])) {  
                $safeContains = $this->sanitizeContain($table, (array)$presentationConfig['contains']);
                 if (!empty($safeContains)) {
                    $query->contain($safeContains);
                }
            }
            $entity = $query->firstOrFail();
        } else {
            $entity = $table->newEmptyEntity();
        }

        $schema = $this->schemaAdapter->resolve($rdfClassUri ?? '');
        $fields = $schema['properties'] ?? [];

        if (empty($fields)) {
            Log::warning("No properties found for RDF class URI: {$rdfClassUri}");
        }

        // Optionally honor ?mode=view to let the template toggle read-only behavior
        $mode = (string)$this->request->getQuery('mode', 'form');

        $this->set(compact('entity', 'modelAlias', 'presentationConfig', 'mode', 'targetPlugin', 'rdfClassUri', 'fields'));

        // ---- 5) Render a plugin element or template --------------------------
        // If you keep an element: plugins/LemonTools/templates/element/modal_form.php
        // Otherwise, a full template: plugins/LemonTools/templates/Modal/form.php
        // Choose one and stick with it. Example below uses element:
        return $this->render('/element/LemonTools/modal_form');
    }

    private function sanitizeContain(Table $table, array $contains): array
    {
        $safe = [];

        foreach ($contains as $alias => $nested) {
            // support both ['Assoc' => [...]] and ['Assoc'] styles
            if (is_int($alias)) {
                $alias  = $nested;
                $nested = [];
            }

            if (!$table->hasAssociation($alias)) {
                Log::warning(sprintf(
                    '[Modal] Skipping unknown association "%s" on table "%s".',
                    $alias,
                    $table->getAlias()
                ));
                continue;
            }

            if (is_array($nested) && !empty($nested)) {
                // Recurse into target table for nested contains
                $assoc      = $table->getAssociation($alias);
                $targetTable = $assoc->getTarget();
                $safe[$alias] = $this->sanitizeContain($targetTable, $nested);
            } else {
                $safe[$alias] = [];
            }
        }

        return $safe;
    }
}
