<?php
class DataPresentationBehavior extends Behavior
{
    protected $_defaultConfig = [
        'defaultFormatters' => [
            'datetime' => ['format' => 'Y-m-d H:i'],
            'boolean' => ['icons' => [true => '✓', false => '✗']]
        ]
    ];
    public function getPresentationConfig(): array
    {
        $config = ['columns' => []];

        foreach ($this->_table->getSchema()->columns() as $column) {
            $config['columns'][$column] = $this->_inferColumnConfig($column);
        }

        // Merge defaultConfig
        return Hash::merge($this->_config, $config);
    }

    protected function _inferColumnConfig(string $column): array
    {
        $type = $this->_table->getSchema()->getColumnType($column);

        return match ($type) {
            'datetime', 'timestamp' => ['formatter' => 'datetime', 'format' => 'Y-m-d H:i'],
            'boolean' => ['formatter' => 'boolean'],
            'text' => ['formatter' => 'excerpt'],
            default => ['formatter' => 'default']
        };
    }

}