<?php
declare(strict_types=1);

namespace LemonTools\Controller\Component;

trait PluginComponentLoaderTrait
{
    protected function loadPluginComponent(string $componentName, array $config = []): void
    {
        if (!$this->components()->has($componentName)) {
            $this->loadComponent("LemonTools.$componentName", $config);
        }
    }
}
