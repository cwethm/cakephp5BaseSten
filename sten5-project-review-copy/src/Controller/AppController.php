<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;

/**
 * Application Controller
 *
 * Common functionality for all your controllers.
 *
 * @link https://book.cakephp.org/5/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    /**
     * Initialization hook method.
     *
     * Load components and perform common setup.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        // Flash messages
        $this->loadComponent('Flash');

        // User Management plugin
        if (class_exists('Usermgmt\Controller\Component\UserAuthComponent')) {
            $this->loadComponent('Usermgmt.UserAuth');
        }

        // Authentication plugin
        if (class_exists('Authentication\Controller\Component\AuthenticationComponent')) {
            $this->loadComponent('Authentication.Authentication');
        }
        // Form Protection (recommended)
        //$this->loadComponent('FormProtection');

        // $this->viewBuilder()->addHelper('Ajax.Ajax');
    }
    public function beforeRender(\Cake\Event\EventInterface $event): void
    {
        parent::beforeRender($event);

        $req = $this->request;
        $vb  = $this->viewBuilder();

        $wantsJson =
            $req->getParam('_ext') === 'json'
            || $req->is('json')
            || $req->getQuery('_format') === 'json'
            || ($req->accepts('application/json') && !$req->accepts('text/html'));

        if ($wantsJson) {
            if ($vb->getClassName() !== 'Json') {
                $vb->setClassName('Json');
            }
            return;
        }

        // don't force ajax layout on error pages
        $isError = str_contains((string)$vb->getTemplatePath(), 'Error') || $this->name === 'Error';

        if ($req->is('ajax') && !$isError && $vb->getClassName() !== 'Json') {
            if ($vb->getLayout() !== 'ajax') {
                $vb->setLayout('ajax');
            }
        }
    }
}
