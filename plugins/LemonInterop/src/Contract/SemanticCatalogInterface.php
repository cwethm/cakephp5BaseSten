<?php
declare(strict_types=1);

namespace LemonInterop\Contract;

use LemonInterop\Semantic\SemanticOption;
use LemonInterop\Semantic\SemanticProperty;

interface SemanticCatalogInterface
{
    public function supportsProperty(string $propertyUri): bool;

    public function getProperty(string $propertyUri): SemanticProperty;

    /**
     * @return list<SemanticOption>
     */
    public function getAllowedValues(string $propertyUri): array;
}
