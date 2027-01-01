<?php
declare(strict_types=1);

namespace LemonTools\View\Helper\Traits;

use Cake\Log\Log;
use LemonTools\Service\TableConfigLoader;

trait ConfigTrait
{
    public function loadConfig(?string $model, array $runtimeConfig = []): array
    {
        $resolvedModel = $model ?? ($runtimeConfig['model'] ?? null);
        if (!is_string($resolvedModel) || trim($resolvedModel) === '') {
            return $runtimeConfig;
        }

        $loader = new TableConfigLoader();
        $config = $loader->load($resolvedModel, $runtimeConfig);

        foreach ($loader->getWarnings() as $warning) {
            Log::warning('[DataTablePresentationConfig] ' . $warning);
        }

        return $config;
    }
}
