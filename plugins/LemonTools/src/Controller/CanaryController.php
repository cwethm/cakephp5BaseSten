<?php
declare(strict_types=1);

namespace LemonTools\Controller;

use Cake\Controller\Controller;

class CanaryController extends Controller
{
    public function dynamicForm(): void
    {
        // Intentional static example field for first live-helper canary rendering.
        $this->set('canaryValue', 'Sample value');
    }
}
