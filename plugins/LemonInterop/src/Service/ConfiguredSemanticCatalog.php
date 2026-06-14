<?php
declare(strict_types=1);

namespace LemonInterop\Service;

use Cake\Core\Plugin;
use LemonInterop\Contract\SemanticCatalogInterface;
use LemonInterop\Exception\InvalidSemanticCatalogException;
use LemonInterop\Exception\UnsupportedSemanticPropertyException;
use LemonInterop\Semantic\SemanticOption;
use LemonInterop\Semantic\SemanticProperty;
use LemonInterop\Semantic\SemanticPropertyKind;
use LemonInterop\Semantic\SemanticValueKind;

class ConfiguredSemanticCatalog implements SemanticCatalogInterface
{
    /** @var array<string, SemanticProperty> */
    private array $propertiesByUri = [];

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config)
    {
        $properties = $config['properties'] ?? null;
        if (!is_array($properties)) {
            throw new InvalidSemanticCatalogException('Semantic catalog must contain a "properties" list.');
        }

        foreach ($properties as $index => $propertyConfig) {
            $property = $this->normalizeProperty($propertyConfig, $index);
            if (isset($this->propertiesByUri[$property->uri])) {
                throw new InvalidSemanticCatalogException(
                    sprintf('Duplicate semantic property URI "%s".', $property->uri),
                );
            }

            $this->propertiesByUri[$property->uri] = $property;
        }
    }

    public static function fromPluginConfig(): self
    {
        $path = Plugin::path('LemonInterop') . 'config/semantic_catalog.php';
        $config = require $path;

        if (!is_array($config)) {
            throw new InvalidSemanticCatalogException('Semantic catalog config must return an array.');
        }

        return new self($config);
    }

    public function supportsProperty(string $propertyUri): bool
    {
        return isset($this->propertiesByUri[$propertyUri]);
    }

    public function getProperty(string $propertyUri): SemanticProperty
    {
        $property = $this->propertiesByUri[$propertyUri] ?? null;
        if ($property === null) {
            throw UnsupportedSemanticPropertyException::forProperty($propertyUri);
        }

        return $property;
    }

    public function getAllowedValues(string $propertyUri): array
    {
        return $this->getProperty($propertyUri)->options;
    }

    /**
     * @param mixed $propertyConfig
     */
    private function normalizeProperty(mixed $propertyConfig, int $index): SemanticProperty
    {
        if (!is_array($propertyConfig)) {
            throw new InvalidSemanticCatalogException(sprintf('Property at index %d must be an array.', $index));
        }

        $uri = $this->requiredString($propertyConfig, 'uri', 'property');
        $label = $this->requiredString($propertyConfig, 'label', $uri);
        $description = $this->nullableString($propertyConfig, 'description', $uri);
        $kindRaw = $this->requiredString($propertyConfig, 'kind', $uri);
        $valueKindRaw = $this->requiredString($propertyConfig, 'value_kind', $uri);
        $required = $this->requiredBool($propertyConfig, 'required', $uri);
        $repeatable = $this->requiredBool($propertyConfig, 'repeatable', $uri);
        $deprecated = $this->requiredBool($propertyConfig, 'deprecated', $uri);

        $kind = SemanticPropertyKind::tryFrom($kindRaw);
        if ($kind === null) {
            throw new InvalidSemanticCatalogException(sprintf(
                'Property "%s" has unsupported kind "%s".',
                $uri,
                $kindRaw,
            ));
        }

        $valueKind = SemanticValueKind::tryFrom($valueKindRaw);
        if ($valueKind === null) {
            throw new InvalidSemanticCatalogException(sprintf(
                'Property "%s" has unsupported value_kind "%s".',
                $uri,
                $valueKindRaw,
            ));
        }

        if ($kind === SemanticPropertyKind::OBJECT_PROPERTY && $valueKind !== SemanticValueKind::ONTOLOGY_TERM) {
            throw new InvalidSemanticCatalogException(sprintf(
                'Property "%s" object_property must use ontology_term value_kind.',
                $uri,
            ));
        }

        $domainsRaw = $propertyConfig['domains'] ?? null;
        if (!is_array($domainsRaw) || $domainsRaw === []) {
            throw new InvalidSemanticCatalogException(sprintf('Property "%s" must define at least one domain.', $uri));
        }

        $domains = [];
        foreach ($domainsRaw as $domainIndex => $domainUriRaw) {
            if (!is_string($domainUriRaw) || trim($domainUriRaw) === '') {
                throw new InvalidSemanticCatalogException(sprintf(
                    'Property "%s" domain at index %d must be a non-empty string.',
                    $uri,
                    $domainIndex,
                ));
            }
            $domains[] = $domainUriRaw;
        }

        $optionsRaw = $propertyConfig['options'] ?? null;
        if (!is_array($optionsRaw)) {
            throw new InvalidSemanticCatalogException(sprintf('Property "%s" options must be an array.', $uri));
        }

        $options = [];
        $seenOptionUris = [];
        foreach ($optionsRaw as $optionIndex => $optionConfig) {
            if (!is_array($optionConfig)) {
                throw new InvalidSemanticCatalogException(sprintf(
                    'Property "%s" option at index %d must be an array.',
                    $uri,
                    $optionIndex,
                ));
            }

            $optionUri = $this->requiredString($optionConfig, 'uri', sprintf('%s option[%d]', $uri, $optionIndex));
            $optionLabel = $this->requiredString($optionConfig, 'label', sprintf('%s option[%d]', $uri, $optionIndex));
            $optionDescription = $this->nullableString($optionConfig, 'description', sprintf('%s option[%d]', $uri, $optionIndex));
            $optionDeprecated = $this->requiredBool($optionConfig, 'deprecated', sprintf('%s option[%d]', $uri, $optionIndex));

            if (isset($seenOptionUris[$optionUri])) {
                throw new InvalidSemanticCatalogException(sprintf(
                    'Property "%s" contains duplicate option URI "%s".',
                    $uri,
                    $optionUri,
                ));
            }
            $seenOptionUris[$optionUri] = true;

            $options[] = new SemanticOption(
                uri: $optionUri,
                label: $optionLabel,
                description: $optionDescription,
                deprecated: $optionDeprecated,
            );
        }

        return new SemanticProperty(
            uri: $uri,
            label: $label,
            description: $description,
            kind: $kind,
            domainClassUris: $domains,
            options: $options,
            valueKind: $valueKind,
            required: $required,
            repeatable: $repeatable,
            deprecated: $deprecated,
        );
    }

    /**
     * @param array<string, mixed> $data
     */
    private function requiredString(array $data, string $key, string $subject): string
    {
        $value = $data[$key] ?? null;
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidSemanticCatalogException(sprintf('%s requires non-empty string field "%s".', $subject, $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function nullableString(array $data, string $key, string $subject): ?string
    {
        $value = $data[$key] ?? null;
        if ($value === null) {
            return null;
        }
        if (!is_string($value)) {
            throw new InvalidSemanticCatalogException(sprintf('%s field "%s" must be string or null.', $subject, $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function requiredBool(array $data, string $key, string $subject): bool
    {
        $value = $data[$key] ?? null;
        if (!is_bool($value)) {
            throw new InvalidSemanticCatalogException(sprintf('%s field "%s" must be bool.', $subject, $key));
        }

        return $value;
    }
}
