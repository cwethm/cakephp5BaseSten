<?php
declare(strict_types=1);

namespace LemonTools\View\Helper\Traits;

use Cake\Core\Configure;

trait ConfigTrait
{
    public function loadConfig(?string $model, array $runtimeConfig = []): array
    {
        $config = [];

        // Load from Cake config if declared in config/TableDefinitions.php
        if ($model && ($fileConfig = Configure::read("TableDefinitions.{$model}"))) {
            $config = array_merge($config, $fileConfig);
        }

        return array_merge($config, $runtimeConfig);
    }
}
