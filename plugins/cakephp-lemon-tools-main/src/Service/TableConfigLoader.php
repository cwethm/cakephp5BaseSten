<?php
declare(strict_types=1);

namespace LemonTools\Service;

use Cake\Core\Configure;
use Cake\Datasource\FactoryLocator;
use Cake\Utility\Hash;
use LemonTools\Config\CompatibilityLayer;
use LemonTools\Config\ConfigValidator;

class TableConfigLoader
{
    protected array $config = [];

    /** @var list<string> */
    protected array $warnings = [];

    public function load(string $model, array $runtimeConfig = []): array
    {
        $this->config = [];
        $this->warnings = [];

        $this->fromFile($model)
             ->fromModel($model);

        $merged = Hash::merge($this->config, $runtimeConfig);

        $compatibilityLayer = new CompatibilityLayer();
        $compatibleConfig = $compatibilityLayer->apply($merged);

        $validator = new ConfigValidator();
        $normalizedConfig = $validator->validateAndNormalize($compatibleConfig);

        $this->warnings = array_merge(
            $compatibilityLayer->getWarnings(),
            $validator->getWarnings()
        );

        return $normalizedConfig;
    }

    public function fromFile(string $model): static
    {
        $fileConfig = Configure::read("TableDefinitions.{$model}");
        if (is_array($fileConfig)) {
            $this->config = Hash::merge($this->config, $fileConfig);
            return $this;
        }

        $filePath = CONFIG . 'TableDefinitions/' . str_replace('.', '/', $model) . '.php';
        if (file_exists($filePath)) {
            $fromDisk = include $filePath;
            if (is_array($fromDisk)) {
                $this->config = Hash::merge($this->config, $fromDisk);
            }
        }

        return $this;
    }

    public function fromModel(string $model): static
    {
        if (!class_exists($model)) {
            return $this;
        }

        // Use modern CakePHP 5 TableLocator
        $table = FactoryLocator::get('Table')->get($model);

        // Load from getPresentationConfig if method is defined
        if (method_exists($table, 'getPresentationConfig')) {
            $this->config = Hash::merge($this->config, $table->getPresentationConfig());
        }

        return $this;
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    /**
     * @return list<string>
     */
    public function getWarnings(): array
    {
        return $this->warnings;
    }
}
