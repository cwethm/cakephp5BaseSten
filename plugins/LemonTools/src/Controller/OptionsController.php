<?php
declare(strict_types=1);

namespace LemonTools\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Exception\BadRequestException;
use LemonTools\Controller\AppController;
use LemonTools\Service\LemonSchemaService;

class OptionsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        // Always render JSON for this controller
        $this->viewBuilder()->setClassName('Json');
    }

    public function beforeRender(EventInterface $event): void
    {
        // Force JSON content type (avoids HTML falling through)
        $this->response = $this->response->withType('application/json');
    }
    /** Return the first non-empty param found across query then data. */
    private function readParam(string ...$names): ?string
    {
        foreach ($names as $n) {
            $v = $this->request->getQuery($n);
            if ($v === null) { $v = $this->request->getData($n); }
            if ($v !== null && $v !== '') {
                return is_array($v) ? null : (string)$v;
            }
        }
        return null;
    }

    /**
     * GET /lemon-tools/options/object-properties?model=Forms
     *  or /lemon-tools/options/object-properties?class_uri=...#LexicalEntry
     * Optional: &key=id|uri  (default: id)  &label=label|local_name (default: label)
     *
     * Returns:
     * { success: true, data: { type:'select', options:{ "<key>":"<label>", ... }, empty:'Choose…' } }
     */
    public function objectProperties()
    {
        $model      = $this->request->getQuery('model')      ?? $this->request->getData('model');
        $classUri   = $this->request->getQuery('class_uri')  ?? $this->request->getData('class_uri');
        $keyField   = $this->request->getQuery('key')        ?? $this->request->getData('key')        ?? 'id';
        $valueField = $this->request->getQuery('label')      ?? $this->request->getData('label')      ?? 'label';

        if (!$model && !$classUri) {
            throw new BadRequestException('Missing model or class_uri');
        }

        $schema = new LemonSchemaService();
        $rows = $classUri
            ? $schema->listObjectPropertiesForClass($classUri)
            : $schema->listObjectPropertiesForModel($model);

        // Build key/value options—defaults to id→label; can be switched to uri/local_name via params
        $options = [];
        foreach ((array)$rows as $r) {
            $k = (string)($r[$keyField] ?? $r['id'] ?? $r['uri'] ?? '');
            $v = (string)($r[$valueField] ?? $r['label'] ?? $r['local_name'] ?? $k);
            if ($k !== '') {
                $options[$k] = $v;
            }
        }

        $this->set([
            'success'    => true,
            'data'       => [
                'type'    => 'select',
                'options' => $options,
                'empty'   => 'Choose…',
            ],
            '_serialize' => ['success','data']
        ]);
    }

    // /**
    //  * GET /lemon-tools/options/value?attr_id=123
    //  *  or /lemon-tools/options/value?attr_uri=http...#formNumberVariant
    //  * Optional: &model=Forms&lang=en
    //  *
    //  * Returns:
    //  * { success: true, data: { type: 'select'|'text'|'checkbox', options?: {...}, value?: any, empty?: 'Choose…' } }
    //  */
    // public function value()
    // {
    //     $attrId  = $this->request->getQuery('attr_id') ?? $this->request->getData('attr_id');
    //     $attrUri = $this->request->getQuery('attr_uri') ?? $this->request->getData('attr_uri');
    //     $model   = $this->request->getQuery('model')    ?? $this->request->getData('model');
    //     $lang    = $this->request->getQuery('lang')     ?? $this->request->getData('lang');

    //     if (!$attrId && !$attrUri) {
    //         throw new BadRequestException('attr_id or attr_uri required');
    //     }

    //     $schema  = new LemonSchemaService();
    //     $payload = $schema->getValueWidgetForAttribute(attrId: $attrId, attrUri: $attrUri, lang: $lang, model: $model);

    //     $this->set([
    //         'success'    => true,
    //         'data'       => $payload,
    //         '_serialize' => ['success','data']
    //     ]);
    // }
    public function value()
    {
        $attrId  = $this->request->getQuery('attr_id') ?? $this->request->getData('attr_id');
        $attrUri = $this->request->getQuery('attr_uri') ?? $this->request->getData('attr_uri');
        $model   = $this->request->getQuery('model')    ?? $this->request->getData('model');
        $lang    = $this->request->getQuery('lang')     ?? $this->request->getData('lang');

        if (!$attrId && !$attrUri) {
            throw new BadRequestException('attr_id or attr_uri required');
        }

        // Step 1: Resolve LemonAttribute entity
        if ($attrId && !$attrUri) {
            /** @var \LemonTools\Model\Table\LemonAttributesTable $Attributes */
            $Attributes = $this->fetchTable('LemonAttributes');
            $attribute = $Attributes->get($attrId);
            $attrUri = $attribute->rdf_uri ?? null;

            if (!$attrUri) {
                throw new BadRequestException("Attribute has no rdf_uri");
            }
        }

        // Step 2: Resolve RDF property config
        /** @var \LemonTools\Service\LemonSchemaAdapterService $SchemaAdapter */
        $SchemaAdapter = $this->getService('LemonTools.SchemaAdapter');

        $fieldDef = $SchemaAdapter->resolve($attrUri); // returns array of field metadata

        if (!$fieldDef) {
            throw new NotFoundException("Schema definition not found for $attrUri");
        }

        // Step 3: Resolve options and UI type
        /** @var \LemonTools\Service\OptionsResolverService $OptionsResolver */
        $OptionsResolver = $this->getService('LemonTools.OptionsResolver');

        $uiPayload = $OptionsResolver->resolve($attrUri, [
            'fieldDef' => $fieldDef,
            'model' => $model,
            'lang' => $lang,
        ]);

        // Standardize payload
        $result = [
            'type' => $uiPayload['type'] ?? 'text', // default to text
            'options' => $uiPayload['options'] ?? null,
            'value' => $uiPayload['value'] ?? null,
            'constraints' => $uiPayload['constraints'] ?? [],
            'empty' => $uiPayload['empty'] ?? 'Choose…'
        ];

        $this->set([
            'success'    => true,
            'data'       => $result,
            '_serialize' => ['success','data']
        ]);
    }

    /**
     * GET /lemon-tools/options/attributes?subOf=http://lemon-model.net/lemon#lexicalForm
     * Optional filters: &model=Forms&domain=http://www.w3.org/ns/lemon/ontolex#LexicalForm&key=uri&label=local_name
     *
     * Returns:
     * { success: true, data: { type: 'select', options: {key:label}, empty: 'Choose…' } }
     */
    public function attributes()
    {
        $subOf      = $this->request->getQuery('subOf')      ?? $this->request->getData('subOf');
        $model      = $this->request->getQuery('model')      ?? $this->request->getData('model');
        $domain     = $this->request->getQuery('domain')     ?? $this->request->getData('domain');
        $keyField   = $this->request->getQuery('key')        ?? $this->request->getData('key')        ?? 'uri';
        $valueField = $this->request->getQuery('label')      ?? $this->request->getData('label')      ?? 'local_name';
        $lang       = $this->request->getQuery('lang')       ?? $this->request->getData('lang'); // optional

        if (!$subOf) {
            throw new BadRequestException('subOf query param is required');
        }

        $filters = array_filter([
            'model_class'  => $model,
            'domain_class' => $domain,
            'language'     => $lang,
        ]);

        $schema  = new LemonSchemaService();
        $options = $schema->getAttributesForSubProperty($subOf, $keyField, $valueField, $filters);

        $this->set([
            'success'    => true,
            'data'       => [
                'type'    => 'select',
                'options' => $options,
                'empty'   => 'Choose…',
            ],
            '_serialize' => ['success','data']
        ]);
    }

    /**
     * GET /lemon-tools/options/lexinfo?category=number
     * e.g. for lexinfo:number -> { singular, plural, … }
     *
     * Returns:
     * { success: true, data: { type: 'select', options: {key:label}, empty: 'Choose…' } }
     */
    public function lexinfo()
    {
        $category = $this->request->getQuery('category') ?? $this->request->getData('category');
        if (!$category) {
            throw new BadRequestException('category query param is required');
        }

        $schema  = new LemonSchemaService();
        $options = $schema->getLexinfoOptions($category);

        $this->set([
            'success'    => true,
            'data'       => [
                'type'    => 'select',
                'options' => $options,
                'empty'   => 'Choose…',
            ],
            '_serialize' => ['success','data']
        ]);
    }

    /**
     * Simple health check: GET /lemon-tools/options/ping
     */
    public function ping()
    {
        $this->set([
            'ok'         => true,
            '_serialize' => ['ok']
        ]);
    }
}
