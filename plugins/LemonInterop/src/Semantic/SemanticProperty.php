<?php
declare(strict_types=1);

namespace LemonInterop\Semantic;

use InvalidArgumentException;

readonly class SemanticProperty
{
    /**
     * @param list<string> $domainClassUris
     * @param list<SemanticOption> $options
     */
    public function __construct(
        public string $uri,
        public string $label,
        public ?string $description,
        public SemanticPropertyKind $kind,
        public array $domainClassUris,
        public array $options,
        public SemanticValueKind $valueKind,
        public bool $required,
        public bool $repeatable,
        public bool $deprecated,
    ) {
        if (trim($this->uri) === '') {
            throw new InvalidArgumentException('Semantic property URI must not be empty.');
        }
        if (trim($this->label) === '') {
            throw new InvalidArgumentException('Semantic property label must not be empty.');
        }
        if ($this->domainClassUris === []) {
            throw new InvalidArgumentException('Semantic property domains must not be empty.');
        }

        $seenDomains = [];
        foreach ($this->domainClassUris as $domainUri) {
            if (!is_string($domainUri) || trim($domainUri) === '') {
                throw new InvalidArgumentException('Semantic property domain URI must not be empty.');
            }
            if (isset($seenDomains[$domainUri])) {
                throw new InvalidArgumentException(sprintf('Duplicate semantic property domain "%s".', $domainUri));
            }
            $seenDomains[$domainUri] = true;
        }

        $seenOptionUris = [];
        foreach ($this->options as $option) {
            if (!$option instanceof SemanticOption) {
                throw new InvalidArgumentException('Semantic property options must contain SemanticOption instances.');
            }
            if (isset($seenOptionUris[$option->uri])) {
                throw new InvalidArgumentException(sprintf('Duplicate semantic option URI "%s".', $option->uri));
            }
            $seenOptionUris[$option->uri] = true;
        }
    }

    public function supportsDomain(string $rdfClassUri): bool
    {
        return in_array($rdfClassUri, $this->domainClassUris, true);
    }

    public function findOption(string $optionUri): ?SemanticOption
    {
        foreach ($this->options as $option) {
            if ($option->uri === $optionUri) {
                return $option;
            }
        }

        return null;
    }

    public function allowsOption(string $optionUri): bool
    {
        return $this->findOption($optionUri) !== null;
    }
}
