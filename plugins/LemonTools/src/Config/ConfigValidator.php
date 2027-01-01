<?php
declare(strict_types=1);

namespace LemonTools\Config;

use Cake\Utility\Inflector;
use InvalidArgumentException;

final class ConfigValidator
{
    private TableDefaults $tableDefaults;

    private ColumnDefaults $columnDefaults;

    private FormatterRegistry $formatterRegistry;

    /** @var list<string> */
    private array $warnings = [];

    public function __construct(
        ?TableDefaults $tableDefaults = null,
        ?ColumnDefaults $columnDefaults = null,
        ?FormatterRegistry $formatterRegistry = null
    ) {
        $this->tableDefaults = $tableDefaults ?? new TableDefaults();
        $this->columnDefaults = $columnDefaults ?? new ColumnDefaults();
        $this->formatterRegistry = $formatterRegistry ?? new FormatterRegistry();
    }

    /**
     * @param array<string,mixed> $config
     * @return array<string,mixed>
     */
    public function validateAndNormalize(array $config): array
    {
        $this->warnings = [];

        if (array_key_exists('rdf', $config)) {
            $this->warnings[] = 'rdf is no longer supported in DataTablePresentationConfig and will be ignored.';
            unset($config['rdf']);
        }

        $model = $config['model'] ?? null;
        if (!is_string($model) || trim($model) === '') {
            throw new InvalidArgumentException('DataTablePresentationConfig requires a non-empty "model" string.');
        }

        if (!isset($config['columns']) || !is_array($config['columns']) || $config['columns'] === []) {
            throw new InvalidArgumentException('DataTablePresentationConfig requires a non-empty "columns" array.');
        }

        $normalized = array_replace($this->tableDefaults->getDefaults(), $config);
        $normalized['controller'] ??= Inflector::pluralize($model);
        $normalized['dataTableName'] ??= Inflector::underscore($model);

        foreach (array_keys($normalized) as $key) {
            if (array_key_exists($key, DataTablePresentationConfig::DEPRECATED_KEYS)) {
                throw new InvalidArgumentException(DataTablePresentationConfig::DEPRECATED_KEYS[$key]);
            }
            if (!in_array($key, DataTablePresentationConfig::ALLOWED_TOP_LEVEL_KEYS, true)) {
                throw new InvalidArgumentException(sprintf('Unknown top-level key "%s" in DataTablePresentationConfig.', $key));
            }
        }

        $normalized['columns'] = $this->normalizeColumns($normalized['columns']);

        $visibleColumns = array_filter(
            $normalized['columns'],
            static fn(array $column): bool => (bool)($column['visible'] ?? true)
        );

        if ($visibleColumns === []) {
            throw new InvalidArgumentException('At least one visible column is required in DataTablePresentationConfig.');
        }

        return $normalized;
    }

    /**
     * @param array<string,mixed> $columns
     * @return array<string,array<string,mixed>>
     */
    private function normalizeColumns(array $columns): array
    {
        $defaults = $this->columnDefaults->getDefaults();
        $normalized = [];

        foreach ($columns as $field => $column) {
            if (is_int($field) && is_string($column)) {
                $field = $column;
                $column = [];
            }

            if (!is_string($field) || $field === '') {
                throw new InvalidArgumentException('Column keys must be non-empty strings.');
            }

            if (!is_array($column)) {
                throw new InvalidArgumentException(sprintf('Column "%s" must be an array.', $field));
            }

            foreach (array_keys($column) as $columnKey) {
                if ((string)$columnKey === 'options') {
                    throw new InvalidArgumentException(sprintf('columns.%s.options is deprecated. Use columns.%s.formatterOptions.', $field, $field));
                }
                if ((string)$columnKey === 'type') {
                    continue;
                }
                if (!in_array((string)$columnKey, DataTablePresentationConfig::ALLOWED_COLUMN_KEYS, true)) {
                    throw new InvalidArgumentException(sprintf('Unknown column key "%s" on column "%s".', (string)$columnKey, $field));
                }
            }

            $merged = array_replace($defaults, $column);
            $merged['label'] ??= Inflector::humanize($field);

            $formatter = $merged['formatter'] ?? null;
            if (is_string($formatter) && !$this->formatterRegistry->has($formatter)) {
                throw new InvalidArgumentException(sprintf('Unknown formatter "%s" on column "%s".', $formatter, $field));
            }

            $normalized[$field] = $merged;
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
