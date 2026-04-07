<?php
declare(strict_types=1);

namespace LemonInterop\Service;

use Cake\ORM\TableRegistry;
use LemonInterop\Model\Table\LexinfoValuesTable;
use Cake\Cache\Cache;

class LexinfoOptionsService
{
    protected LexinfoValuesTable $LexinfoValues;

    public function __construct(LexinfoValuesTable $LexinfoValues)
    {
        $this->LexinfoValues = $LexinfoValues;
    }

    /**
     * Get all lexinfo options by category.
     *
     * @param string $category
     * @return array
     */
    public function getOptionsByCategory(string $category): array
    {
        return Cache::remember("lexinfo_options_{$category}", function () use ($category) {
            return $this->LexinfoValues
                ->find()
                ->where(['category' => $category])
                ->select(['label', 'code', 'uri'])
                ->orderAsc('label')
                ->toArray();
        });
    }

    /**
     * Get all available option categories.
     *
     * @return string[]
     */
    public function listCategories(): array
    {
        return $this->LexinfoValues
            ->find()
            ->distinct(['category'])
            ->orderAsc('category')
            ->all()
            ->extract('category')
            ->toList();
    }
}
