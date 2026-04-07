<?php
declare(strict_types=1);

namespace LemonTools\Service;

use Cake\Core\Configure;
use Cake\Datasource\FactoryLocator;
use Cake\ORM\TableRegistry;
use Cake\Utility\Hash;

class TableConfigLoader
{
    protected array $config = [];

    public function load(string $model, array $runtimeConfig = []): array
    {
        $this->fromFile($model)
             ->fromModel($model);

        return Hash::merge($this->config, $runtimeConfig);
    }

    public function fromFile(string $model): static
    {
        if ($fileConfig = Configure::read("TableDefinitions.{$model}")) {
            $this->config = Hash::merge($this->config, $fileConfig);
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

        // Load from behavior if present (only once, avoid re-calling same method)
        if (
            $table->hasBehavior('DataPresentation') &&
            !method_exists($table, 'getPresentationConfig')
        ) {
            $this->config = Hash::merge($this->config, $table->getPresentationConfig());
        }

        return $this;
    }

    public function getConfig(): array
    {
        return $this->config;
    }
}
