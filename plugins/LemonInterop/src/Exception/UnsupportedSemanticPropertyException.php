<?php
declare(strict_types=1);

namespace LemonInterop\Exception;

class UnsupportedSemanticPropertyException extends SemanticCatalogException
{
    public static function forProperty(string $propertyUri): self
    {
        return new self(sprintf('Unsupported semantic property "%s".', $propertyUri));
    }
}
