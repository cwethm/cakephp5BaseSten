<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;

class DynamicFormHelper extends Helper
{
    public function isAvailable(): bool
    {
        return true;
    }
}
