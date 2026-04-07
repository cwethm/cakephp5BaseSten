<?php
declare(strict_types=1);

namespace Usermgmt\Controller\Component;

use Cake\Controller\Component;
use Cake\Event\EventInterface;
use Cake\Controller\ComponentRegistry;
use Cake\Routing\Router;

class SslComponent extends Component {

	public $registry;
	public $controller;
	public $request;

	public function __construct(ComponentRegistry $registry, array $config = []) {
		$this->registry = $registry;

		$this->controller = $registry->getController();
		$this->request = $registry->getController()->getRequest();

		parent::__construct($registry, $config);
	}

	public function beforeFilter(EventInterface $event) {
		$this->controller = $this->getController();
		$this->request = $this->getController()->getRequest();
	}

	public function force() {
		if(!$this->request->is('https')) {
			$this->convertAndRedirect(true);
		}
	}

	public function unforce() {
		if($this->request->is('https')) {
			$this->convertAndRedirect(false);
		}
	}

	private function convertAndRedirect($https) {
		$fullurl = Router::url($this->request->getRequestTarget(), true);

		if($https) {
			$fullurl = str_replace('http://', 'https://', $fullurl);
		} else {
			$fullurl = str_replace('https://', 'http://', $fullurl);
		}

		$this->controller->redirect($fullurl);
	}
}
