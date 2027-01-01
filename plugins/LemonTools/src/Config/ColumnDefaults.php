<?php
declare(strict_types=1);

namespace LemonTools\Config;

final class ColumnDefaults
{
    /**
     * @return array<string,mixed>
     */
    public function getDefaults(): array
    {
        return [
            'visible' => true,
            'sortable' => false,
            'formatter' => null,
            'formatterOptions' => [],
            'form.type' => null,
            'class' => null,
            'headerClass' => null,
            'cellClass' => null,
            'width' => null,
        ];
    }
}
