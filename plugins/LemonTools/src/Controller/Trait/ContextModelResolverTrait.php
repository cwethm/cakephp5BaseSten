<?php
declare(strict_types=1);

namespace LemonTools\Controller\Trait;

use Cake\Http\ServerRequest;

trait ContextModelResolverTrait
{
    protected ?string $contextModel = null;
    protected ?string $contextDomain = null;

    /**
     * Resolve context model and domain from request or view variables
     */
    protected function resolveContext(ServerRequest $request): void
    {
        $this->contextModel = $request->getQuery('context_model') 
            ?? $request->getData('context_model') 
            ?? $this->viewBuilder()->getVar('context_model');

        $this->contextDomain = $request->getQuery('context_domain') 
            ?? $request->getData('context_domain') 
            ?? $this->viewBuilder()->getVar('context_domain') 
            ?? $this->normalizeContextDomain($this->contextModel);
    }

    /**
     * Normalize class name to RDF URI if known
     */
    protected function normalizeContextDomain(?string $model): ?string
    {
        $knownUris = [
            'LexicalForm' => 'http://www.w3.org/ns/lemon/ontolex#LexicalForm',
            'Form' => 'http://www.w3.org/ns/lemon/ontolex#Form',
            'CanonicalForm' => 'http://www.w3.org/ns/lemon/ontolex#CanonicalForm',
            // Extend as needed
        ];
        return $knownUris[$model] ?? $model;
    }

    /**
     * Accessor for resolved context model
     */
    public function getContextModel(): ?string
    {
        return $this->contextModel;
    }

    /**
     * Accessor for resolved context domain (URI)
     */
    public function getContextDomain(): ?string
    {
        return $this->contextDomain;
    }
}
