<?php
declare(strict_types=1);

namespace LemonInterop\Service;

use LemonInterop\Contract\SemanticCatalogInterface;
use LemonInterop\Contract\SemanticFieldDefinitionProviderInterface;
use LemonInterop\Exception\SemanticCatalogException;
use LemonInterop\Semantic\SemanticFieldContext;
use LemonInterop\Semantic\SemanticFieldDefinition;

readonly class SemanticFieldDefinitionProvider implements SemanticFieldDefinitionProviderInterface
{
    public function __construct(private SemanticCatalogInterface $catalog)
    {
    }

    public function getDefinition(SemanticFieldContext $context): SemanticFieldDefinition
    {
        $property = $this->catalog->getProperty($context->propertyUri);

        if (!$property->supportsDomain($context->rdfClassUri)) {
            throw new SemanticCatalogException(sprintf(
                'Property "%s" does not support target class "%s".',
                $context->propertyUri,
                $context->rdfClassUri,
            ));
        }

        $options = [];
        foreach ($property->options as $option) {
            $isExisting = $context->existingValueUri !== null && $option->uri === $context->existingValueUri;
            if ($option->deprecated && !$isExisting) {
                continue;
            }
            $options[] = $option;
        }

        return new SemanticFieldDefinition(
            propertyUri: $property->uri,
            label: $property->label,
            description: $property->description,
            valueKind: $property->valueKind,
            required: $property->required,
            repeatable: $property->repeatable,
            options: $options,
        );
    }
}
