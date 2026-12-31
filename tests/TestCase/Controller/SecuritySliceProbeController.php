<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

class SecuritySliceProbeController extends AppController
{
    public static int $writes = 0;
    public static bool $guestAllowed = false;

    public function write(): Response
    {
        self::$writes++;

        return $this->response->withStringBody('Action executed');
    }

    public function title(): Response
    {
        $view = $this->createView();
        $view->assign('title', (string)$this->request->getQuery('title'));

        return $this->response->withStringBody($view->renderLayout(''));
    }
}
