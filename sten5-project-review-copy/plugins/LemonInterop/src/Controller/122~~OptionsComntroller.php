<?php
// plugins/LemonInterop/src/Controller/OptionsController.php

declare(strict_types=1);

namespace LemonInterop\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;
use LemonInterop\Service\OptionResolverService;

class OptionsController extends AppController
{
    protected OptionResolverService $OptionResolver;

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('RequestHandler');
        $this->OptionResolver = new OptionResolverService(); // Ideally inject via DI
    }

    public function category(string $type, string $field)
    {
        $this->request->allowMethod(['get']);

        $schema = (new \LemonInterop\Service\LemonSchemaAdapterService())->getSchemaMap();

        if (!isset($schema[$type]['properties'][$field])) {
            throw new NotFoundException("Unknown schema: $type.$field");
        }

        $property = $schema[$type]['properties'][$field];
        $options = $this->OptionResolver->resolve($property);

        $this->set([
            'success' => true,
            'data' => $options,
            '_serialize' => ['success', 'data'],
        ]);
    }
}
