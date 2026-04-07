<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller;

use App\Controller\AppController as BaseController;

class AppController extends BaseController
{
    public function initialize(): void
    {
        parent::initialize();
        // CakePHP5: Authentication/Authorization handled via middleware in Application.php
        // CakePHP5: CSRF protection via CsrfProtectionMiddleware
    }
}
