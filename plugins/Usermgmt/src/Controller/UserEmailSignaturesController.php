<?php
declare(strict_types=1);

namespace Usermgmt\Controller;

use Usermgmt\Controller\UsermgmtAppController;
use Cake\Event\EventInterface;

class UserEmailSignaturesController extends UsermgmtAppController {
	/**
	 * This controller uses following default pagination values
	 *
	 * @var array
	 */
	public array $paginate = [
		'limit'=>25
	];

	/**
	 * This controller uses search filters in following functions for ex index, online function
	 * For all possible option see Search Component getDefaultSearchOptions function
	 *
	 * @var array
	 */
	public $searchFields = [
		'index'=>[
			'Usermgmt.UserEmailSignatures'=>[
				'UserEmailSignatures'=>[
					'type'=>'text',
					'label'=>'Search',
					'tagline'=>'Search by signature',
					'condition'=>'multiple',
					'searchFields'=>['UserEmailSignatures.signature_name', 'UserEmailSignatures.signature'],
					'inputOptions'=>['style'=>'width:300px;']
				]
			]
		]
	];

	/**
	 * Initialization hook method.
	 *
	 * Use this method to add common initialization code like loading components.
	 *
	 * @return void
	 */
	public function initialize(): void {
		parent::initialize();

		$this->loadComponent('Usermgmt.Search');

		$this->UserEmailSignatures = $this->fetchTable('Usermgmt.UserEmailSignatures');
	}

	/**
	 * Called before the controller action. You can use this method to configure and customize components
	 * or perform logic that needs to happen before each controller action.
	 *
	 * @return void
	 */
	public function beforeFilter(EventInterface $event) {
		parent::beforeFilter($event);

		$action = $this->getRequest()->getParam('action');

		if($this->components()->has('FormProtection') && $this->getRequest()->is('ajax')) {
			$this->FormProtection->setConfig('unlockedActions', [$action]);
		}
	}

	/**
	 * It displays all email signatures
	 *
	 * @access public
	 * @return void
	 */
	public function index() {
		$cond = [];
		$cond['UserEmailSignatures.user_id'] = $this->UserAuth->getUserId();

		$cond = $this->Search->applySearch($cond);

		$this->paginate = ['limit'=>10, 'order'=>['UserEmailSignatures.id'=>'DESC']];
		$paginated = $this->paginate($this->UserEmailSignatures->find()->where($cond));

		$userEmailSignatures = $paginated->toArray();

		$this->set(compact('paginated', 'userEmailSignatures'));

		if($this->getRequest()->is('ajax')) {
			$this->viewBuilder()->setLayout('ajax');
			$this->render('/UserEmailSignatures/all_user_email_signatures');
		}
	}

	/**
	 * It is used to add a new email signature
	 *
	 * @access public
	 * @return void
	 */
	public function add() {
		$userEmailSignatureEntity = $this->UserEmailSignatures->newEmptyEntity();

		if($this->getRequest()->is('post')) {
			$formdata = $this->getRequest()->getData();

			$formdata['UserEmailSignatures']['user_id'] = $this->UserAuth->getUserId();

			$userEmailSignatureEntity = $this->UserEmailSignatures->patchEntity($userEmailSignatureEntity, $formdata, ['validate'=>'forAdd']);

			$errors = $userEmailSignatureEntity->getErrors();

			if($this->getRequest()->is('ajax')) {
				if(empty($errors)) {
					$response = ['error'=>0, 'message'=>'success'];
				} else {
					$response = ['error'=>1, 'message'=>'failure'];
					$response['data']['UserEmailSignatures'] = $errors;
				}
				echo json_encode($response);exit;
			} else {
				if(empty($errors)) {
					$userEmailSignatureEntity['user_id'] = $this->UserAuth->getUserId();

					if($this->UserEmailSignatures->save($userEmailSignatureEntity, ['validate'=>false])) {
						$this->Flash->success(__('The email signature has been added successfully'));

						$this->redirect(['action'=>'index']);
					} else {
						$this->Flash->error(__('Unable to save email signature, please try again'));
					}
				}
			}
		}

		$this->set(compact('userEmailSignatureEntity'));
	}

	/**
	 * It is used to edit user email signature
	 *
	 * @access public
	 * @param integer $emailSignatureId email signature id
	 * @return void
	 */
	public function edit($emailSignatureId=null) {
		if($emailSignatureId) {
			$userId = $this->UserAuth->getUserId();

			$userEmailSignatureEntity = $this->UserEmailSignatures->find()->where(['UserEmailSignatures.id'=>$emailSignatureId, 'UserEmailSignatures.user_id'=>$userId])->first();

			if(!empty($userEmailSignatureEntity)) {
				if($this->getRequest()->is(['put', 'post'])) {
					$formdata = $this->getRequest()->getData();

					$formdata['UserEmailSignatures']['user_id'] = $userEmailSignatureEntity['user_id'];

					$userEmailSignatureEntity = $this->UserEmailSignatures->patchEntity($userEmailSignatureEntity, $formdata, ['validate'=>'forAdd']);

					$errors = $userEmailSignatureEntity->getErrors();

					if($this->getRequest()->is('ajax')) {
						if(empty($errors)) {
							$response = ['error'=>0, 'message'=>'success'];
						} else {
							$response = ['error'=>1, 'message'=>'failure'];
							$response['data']['UserEmailSignatures'] = $errors;
						}
						echo json_encode($response);exit;
					} else {
						if(empty($errors)) {
							if($this->UserEmailSignatures->save($userEmailSignatureEntity, ['validate'=>false])) {
								$this->Flash->success(__('The email signature has been updated successfully'));

								$this->redirect(['action'=>'index', '?'=>['page'=>$this->UserAuth->getPageNumber()]]);
							} else {
								$this->Flash->error(__('Unable to save email signature, please try again'));
							}
						}
					}
				}

				$this->set(compact('userEmailSignatureEntity'));
			} else {
				$this->Flash->error(__('Invalid email signature id'));
				$this->redirect(['action'=>'index']);
			}
		} else {
			$this->Flash->error(__('Missing email signature id'));
			$this->redirect(['action'=>'index']);
		}
	}

	/**
	 * It is used to delete the email signature
	 *
	 * @access public
	 * @param integer $emailSignatureId email signature id
	 * @return void
	 */
	public function delete($emailSignatureId=null) {
		if($emailSignatureId) {
			if($this->getRequest()->is('post')) {
				$userId = $this->UserAuth->getUserId();

				$userEmailSignatureEntity = $this->UserEmailSignatures->find()->where(['UserEmailSignatures.id'=>$emailSignatureId, 'UserEmailSignatures.user_id'=>$userId])->first();

				if(!empty($userEmailSignatureEntity)) {
					if($this->UserEmailSignatures->delete($userEmailSignatureEntity)) {
						$this->Flash->success(__('Selected email signature has been deleted successfully'));
					} else {
						$this->Flash->error(__('Unable to delete selected email signature, please try again'));
					}
				} else {
					$this->Flash->error(__('Invalid email signature id'));
				}
			}
		} else {
			$this->Flash->error(__('Missing email signature id'));
		}

		$this->redirect(['action'=>'index', '?'=>['page'=>$this->UserAuth->getPageNumber()]]);
	}
}
