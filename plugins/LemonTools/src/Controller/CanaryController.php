<?php
declare(strict_types=1);

namespace LemonTools\Controller;

use App\Controller\AppController;

class CanaryController extends AppController
{
    public function dynamicForm(): void
    {
        // Intentional static example field for first live-helper canary rendering.
        $this->set('canaryValue', 'Sample value');
    }
}
