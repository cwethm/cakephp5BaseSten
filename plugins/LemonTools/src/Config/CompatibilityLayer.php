<?php
declare(strict_types=1);

namespace LemonTools\Config;

final class CompatibilityLayer
{
    /** @var list<string> */
    private array $warnings = [];

    /** @var array<string,string> */
    private array $deprecatedKeys = [
        'contains' => 'contains is deprecated in presentation config. Move query concerns to controller/table query logic.',
        'context_model' => 'context_model is deprecated. Supply presentation context through a provider or runtime overrides.',
        'context_domain' => 'context_domain is deprecated. Supply presentation context through a provider or runtime overrides.',
        'tableId' => 'tableId is deprecated and ignored by the v2 presentation contract.',
    ];

    /**
     * @param array<string,mixed> $config
     * @return array<string,mixed>
     */
    public function apply(array $config): array
    {
        $normalized = $config;
        $this->warnings = [];

        foreach ($this->deprecatedKeys as $key => $message) {
            if (array_key_exists($key, $normalized)) {
                $this->warnings[] = $message;
            }
        }

        unset(
            $normalized['contains'],
            $normalized['context_model'],
            $normalized['context_domain'],
            $normalized['tableId'],
            $normalized['rdf']
        );

        if (!isset($normalized['columns']) || !is_array($normalized['columns'])) {
            return $normalized;
        }

        foreach ($normalized['columns'] as $field => $column) {
            if (!is_array($column)) {
                continue;
            }

            if (array_key_exists('options', $column) && !array_key_exists('formatterOptions', $column)) {
                $normalized['columns'][$field]['formatterOptions'] = is_array($column['options']) ? $column['options'] : [];
                unset($normalized['columns'][$field]['options']);
                $this->warnings[] = sprintf('columns.%s.options is deprecated. Use columns.%s.formatterOptions.', (string)$field, (string)$field);
            }

            if (array_key_exists('type', $column) && is_string($column['type']) && !array_key_exists('form', $column)) {
                $normalized['columns'][$field]['form'] = ['type' => $column['type']];
            }
        }

        return $normalized;
    }

    /**
     * @return list<string>
     */
    public function getWarnings(): array
    {
        return $this->warnings;
    }
}
