<?php
declare(strict_types=1);

namespace Usermgmt\Controller;

use App\Controller\AppController;
use Cake\Event\EventInterface;
use Cake\Core\Configure;
use Cake\Http\Exception\BadRequestException;

class UsermgmtAppController extends AppController {
	/**
	 * Initialization hook method.
	 *
	 * Use this method to add common initialization code like loading components.
	 *
	 * @return void
	 */
	public function initialize(): void {
		parent::initialize();

		$this->loadComponent('Flash');
		$this->loadComponent('FormProtection');

		$this->FormProtection->setConfig('validationFailureCallback', function (BadRequestException $exception) {
			if(Configure::read('debug')) {
				throw $exception;
			} else {
				$currentUrl = $this->getRequest()->getRequestTarget();
				$this->Flash->error(__('The request has been black-holed'));

				return $this->redirect($currentUrl);
			}
		});
	}
}
