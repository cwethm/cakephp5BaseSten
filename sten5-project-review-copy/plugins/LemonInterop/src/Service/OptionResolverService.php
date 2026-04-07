<?php
// plugins/LemonInterop/src/Service/OptionResolverService.php

declare(strict_types=1);

namespace LemonInterop\Service;

use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\Core\Plugin;

class OptionResolverService
{
    use LocatorAwareTrait;

    /**
     * Resolve options for a given schema property.
     *
     * @param array $property Schema field config
     * @return array List of [value, label, ...]
     */
    public function resolve(array $property): array
    {
        // 1. Use direct 'values' array if defined
        if (!empty($property['values'])) {
            return array_map(fn($v) => [
                'value' => $v,
                'label' => ucfirst($v),
            ], $property['values']);
        }

        // 2. Use mock JSON if source is missing
        if (empty($property['source'])) {
            return $this->fromMockFallback($property['predicate'] ?? '');
        }

        $source = $property['source'];
        if (!isset($source['table']) || $source['table'] === 'LexinfoValues') {
            $category = $source['category'] ?? null;
            return $this->fromLexinfoValues($category, $property['constraints'] ?? []);
        }

        return $this->fromGenericTable($source, $property['constraints'] ?? []);
    }

    protected function fromLexinfoValues(?string $category, array $constraints = []): array
    {
        $Table = $this->getTableLocator()->get('LemonInterop.LexinfoValues');
        $query = $Table->find()
            ->where(['category' => $category])
            ->orderAsc('label')
            ->select(['code', 'label', 'uri']);

        if (!empty($constraints['only'])) {
            $query->where(['code IN' => $constraints['only']]);
        }

        return $query
            ->all() // returns a Collection
            ->map(fn($row) => [
                'value' => $row->code,
                'label' => $row->label,
                'uri' => $row->uri,
            ])
            ->toList(); // returns array

    }
    
    protected function fromGenericTable(array $source, array $constraints = []): array
    {
        $table = $this->getTableLocator()->get($source['table']);
        $label = $source['labelField'] ?? 'label';
        $value = $source['valueField'] ?? 'id';
        $order = $source['order'] ?? [$label => 'ASC'];

        $query  = $table->find()->select([$value, $label]);

        // ✅ only keep columns that actually exist
        if ($constraints) {
            $cols = array_flip($table->getSchema()->columns());
            $safe = array_intersect_key($constraints, $cols);   // drop unknown keys
            if ($safe) {
                $query->where($safe);
            }
        }

        if ($order) {
            is_array($order) ? $query->order($order) : $query->order($order);
        }

        return $query->all()->map(fn($row) => [
            'value' => $row->{$value},
            'label' => $row->{$label},
        ])->toList();
    }


    protected function fromMockFallback(string $key): array
    {
        $basename = strtolower(trim(str_replace([':', '#'], '_', $key)) ?: 'fallback');
        $mockPath = Plugin::path('LemonInterop') . 'config/lemon/mocks/' . $basename . '.json';

        if (file_exists($mockPath)) {
            return json_decode((string)file_get_contents($mockPath), true) ?? [];
        }

        return [
            ['value' => 'dev-fallback', 'label' => '(Missing Mock: ' . $basename . ')']
        ];
    }
}
