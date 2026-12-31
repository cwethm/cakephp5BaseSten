<?php
	declare(strict_types=1);

	namespace App\Controller;

	use Cake\Controller\Controller;
	use Cake\Datasource\Paging\PaginatedInterface;
	use Cake\Datasource\QueryInterface;
	use Cake\Datasource\RepositoryInterface;
	use Cake\Event\EventInterface;
	use Cake\Http\Exception\BadRequestException;
	use Cake\Http\Response;

	class AppController extends Controller {
	    /**
	     * Initialization hook method.
	     *
	     * Use this method to add common initialization code like loading components.
	     *
	     * e.g. `$this->loadComponent('FormProtection');`
	     *
	     * @return void
	     */
	    public function initialize(): void {
	        parent::initialize();

			$this->loadComponent('Flash');

			/* if you do want to use CakePHP Authentication plugin, install CakePHP Authentication plugin and uncomment following line.*/
			//$this->loadComponent('Authentication.Authentication');

			$this->loadComponent('Usermgmt.UserAuth');
			$this->loadComponent('FormProtection');

			$this->FormProtection
                ->setConfig('validationFailureCallback', function (BadRequestException $exception): Response {
				$this->viewBuilder()->setPlugin(null)->setTemplatePath('Error')->setTemplate('form_integrity');
				$this->set([
					'message' => __('This form has expired or was changed. Reload it and try again.'),
					'reloadUrl' => $this->getRequest()->getPath(),
				]);

				return $this->render()->withStatus(400);
                });
	    }

		/* Override functions */
		public function paginate(RepositoryInterface|QueryInterface|string|null $object = null, array $settings = []): PaginatedInterface {
			$sessionKey = sprintf('UserAuth.Search.%s.%s', $this->getRequest()->getParam('controller'), $this->getRequest()->getParam('action'));

			if($this->getRequest()->getSession()->check($sessionKey)) {
				$persistedData = $this->getRequest()->getSession()->read($sessionKey);

				if(!empty($persistedData['page_limit'])) {
					$this->paginate['limit'] = $persistedData['page_limit'];
				}
			}

			return parent::paginate($object, $settings);
		}
	}
