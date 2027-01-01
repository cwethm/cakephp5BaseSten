<?php
declare(strict_types=1);

use Cake\Routing\RouteBuilder;

/** @var \Cake\Routing\RouteBuilder $routes */
$routes->plugin(
    'DigitalAssetManager',
    ['path' => '/digital-asset-manager'],
    function (RouteBuilder $builder): void {
        // Private download endpoint (permission-gated, controller-served)
        $builder->connect('/assets/{id}/download', [
            'controller' => 'Assets',
            'action' => 'download',
        ], [
            'methods' => ['GET'],
            'id' => '\d+',
            'pass' => ['id'],
        ]);
        $builder->connect('/assets/{id}/preview', [
            'controller' => 'Assets',
            'action' => 'preview',
        ], [
            'methods' => ['GET'],
            'id' => '\d+',
            'pass' => ['id'],
        ]);
        $builder->connect('/assets/{id}/share-link', [
            'controller' => 'Assets',
            'action' => 'shareLink',
        ], [
            'methods' => ['POST'],
            'id' => '\d+',
            'pass' => ['id'],
        ]);
        $builder->connect('/assets/{id}/usage', [
            'controller' => 'Assets',
            'action' => 'usage',
        ], [
            'methods' => ['GET'],
            'id' => '\d+',
            'pass' => ['id'],
        ]);
        $builder->connect('/assets/upload-validate', [
            'controller' => 'Assets',
            'action' => 'uploadValidate',
        ], [
            'methods' => ['POST'],
        ]);
        $builder->connect('/assets/picker-search', [
            'controller' => 'Assets',
            'action' => 'pickerSearch',
        ], [
            'methods' => ['GET'],
        ]);
        $builder->connect('/assets/picker-window', [
            'controller' => 'Assets',
            'action' => 'pickerWindow',
        ], [
            'methods' => ['GET'],
        ]);
        $builder->connect('/assets/explorer', [
            'controller' => 'Assets',
            'action' => 'explorer',
        ], [
            'methods' => ['GET'],
        ]);
        $builder->connect('/assets/explorer-search', [
            'controller' => 'Assets',
            'action' => 'explorerSearch',
        ], [
            'methods' => ['GET'],
        ]);
        $builder->connect('/attachments/attach', [
            'controller' => 'Attachments',
            'action' => 'attach',
        ], [
            'methods' => ['POST'],
        ]);
        $builder->connect('/metadata/free-form/upsert', [
            'controller' => 'Metadata',
            'action' => 'freeFormUpsert',
        ], [
            'methods' => ['POST'],
        ]);
        $builder->connect('/metadata/free-form/search', [
            'controller' => 'Metadata',
            'action' => 'freeFormSearch',
        ], [
            'methods' => ['GET'],
        ]);
        $builder->connect('/metadata/free-form/field-names', [
            'controller' => 'Metadata',
            'action' => 'freeFormFieldNames',
        ], [
            'methods' => ['GET'],
        ]);
        $builder->connect('/metadata/recordings-by-speaker-date', [
            'controller' => 'Metadata',
            'action' => 'recordingsBySpeakerDate',
        ], [
            'methods' => ['GET'],
        ]);
        $builder->connect('/metadata/templates', [
            'controller' => 'Metadata',
            'action' => 'templates',
        ], [
            'methods' => ['GET'],
        ]);
        $builder->connect('/metadata/template-builder', [
            'controller' => 'Metadata',
            'action' => 'templateBuilder',
        ], [
            'methods' => ['GET'],
        ]);
        $builder->connect('/metadata/templates/upsert', [
            'controller' => 'Metadata',
            'action' => 'templateUpsert',
        ], [
            'methods' => ['POST'],
        ]);
        $builder->connect('/metadata/template-assignments/upsert', [
            'controller' => 'Metadata',
            'action' => 'templateAssignmentUpsert',
        ], [
            'methods' => ['POST'],
        ]);
        $builder->connect('/metadata/template-assignments', [
            'controller' => 'Metadata',
            'action' => 'templateAssignments',
        ], [
            'methods' => ['GET'],
        ]);

        // Phase 1/2: read-only asset browsing
        $builder->resources('Assets', [
            'only' => ['index', 'view'],
        ]);
        $builder->resources('AssetTypes', ['only' => ['index', 'view']]);

        $builder->fallbacks();
    }
);
