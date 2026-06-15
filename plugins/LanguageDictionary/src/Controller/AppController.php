<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use App\Controller\AppController as BaseController;

/**
 * LanguageDictionary plugin base controller.
 *
 * All controllers in this plugin extend this class so plugin-wide
 * configuration (auth, layout, helpers) can be set in one place.
 */
class AppController extends BaseController
{
    /**
     * initialize method.
     */
    public function initialize(): void
    {
        parent::initialize();
    }
}
