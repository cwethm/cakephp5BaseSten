<?php
declare(strict_types=1);

namespace LemonTools\View\Helper\Traits;

use Cake\Core\Configure;

trait ConfigTrait
{
    public function loadConfig(?string $model, array $runtimeConfig = []): array
    {
        $config = [];

    if ($model) {
        $filePath = CONFIG . "TableDefinitions/" . str_replace('.', '/', $model) . ".php";
        if (file_exists($filePath)) {
            $fileConfig = include $filePath;
            if (is_array($fileConfig)) {
                $config = $fileConfig;
            }
        } else {
            \Cake\Log\Log::debug("No TableDefinition found for model: $model");
        }
    }

        return array_merge($config, $runtimeConfig);
    }
}
