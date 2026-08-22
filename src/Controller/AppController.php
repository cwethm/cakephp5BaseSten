<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Core\Configure;
use Cake\Datasource\Paging\PaginatedInterface;
use Cake\Datasource\QueryInterface;
use Cake\Datasource\RepositoryInterface;
use Cake\Http\Exception\BadRequestException;

class AppController extends Controller
{
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('FormProtection');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');

        /* if you do want to use CakePHP Authentication plugin, install CakePHP Authentication plugin and uncomment following line.*/
        //$this->loadComponent('Authentication.Authentication');

        $this->loadComponent('Usermgmt.UserAuth');
        $this->loadComponent('FormProtection');

        $this->FormProtection->setConfig('validationFailureCallback', function (BadRequestException $exception) {
            if (Configure::read('debug')) {
                throw $exception;
            } else {
                $currentUrl = $this->getRequest()->getRequestTarget();
                $this->Flash->error(__('The request has been black-holed'));

                return $this->redirect($currentUrl);
            }
        });
    }

    /**
     * Override paginate to persist page limit from session.
     *
     * @param \Cake\Datasource\RepositoryInterface|\Cake\Datasource\QueryInterface|string|null $object Table to paginate.
     * @param array<string, mixed> $settings The settings/configuration used for pagination.
     * @return \Cake\Datasource\Paging\PaginatedInterface
     */
    public function paginate(
        RepositoryInterface|QueryInterface|string|null $object = null,
        array $settings = []
    ): PaginatedInterface {
        $sessionKey = sprintf(
            'UserAuth.Search.%s.%s',
            $this->getRequest()->getParam('controller'),
            $this->getRequest()->getParam('action'),
        );

        if ($this->getRequest()->getSession()->check($sessionKey)) {
            $persistedData = $this->getRequest()->getSession()->read($sessionKey);

            if (!empty($persistedData['page_limit'])) {
                $this->paginate['limit'] = $persistedData['page_limit'];
            }
        }

        return parent::paginate($object, $settings);
    }
}
