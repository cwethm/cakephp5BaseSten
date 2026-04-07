<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

trait PluginHelperLoaderTrait
{
    protected function loadPluginHelper(string $helperName, array $config = []): void
    {
        if (!$this->hasHelper($helperName)) {
            $this->loadHelper("LemonTools.$helperName", $config);
        }
    }

    protected function hasHelper(string $helperName): bool
    {
        return $this->getView()->getHelpers()->has($helperName);
    }
}
