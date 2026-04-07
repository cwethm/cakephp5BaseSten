<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use Workbench\Support\Paths;

// Ensure generated dirs exist
@mkdir(Paths::generated('structurizr'), 0775, true);
@mkdir(Paths::generated('postman'), 0775, true);
@mkdir(Paths::generated('cypress/e2e/generated'), 0775, true);
@mkdir(Paths::generated('reports'), 0775, true);
