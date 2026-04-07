<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller;


use App\Controller\AppController as BaseAppController;

/**
 * Admin AppController
 *
 * All admin controllers should extend this one
 */
class AppController extends BaseAppController
{
    public function initialize(): void
    {
        parent::initialize();
	}
}
