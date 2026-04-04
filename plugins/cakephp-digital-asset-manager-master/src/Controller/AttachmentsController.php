<?php
namespace DigitalAssetManager\Controller;

use DigitalAssetManager\Controller\AppController;
use Cake\Event\Event;

/**
 * Attachments Controller
 *
 * @property \AssetManager\Model\Table\AttachmentsTable $Attachments
 *
 * @method \AssetManager\Model\Entity\Attachment[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class AttachmentsController extends AppController
{
	public $helpers = [  'DigitalAssetManager.Dam', 'Burzum/FileStorage.Image'];
	
    public function beforeFilter(Event $event)
    {
        parent::beforeFilter($event);

       // $this->Security->setConfig('unlockedActions', ['index']);
        $this->Security->setConfig('validatePost', false);
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Assets']
        ];
        $attachments = $this->paginate($this->Attachments);

        $this->set(compact('attachments'));
    }

    /**
     * View method
     *
     * @param string|null $id Attachment id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $attachment = $this->Attachments->get($id, [
            'contain' => ['Assets']
        ]);

        $this->set('attachment', $attachment);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {

        $attachment = $this->Attachments->newEntity();
        if ($this->request->is('post')) {
            $attachment = $this->Attachments->patchEntity($attachment, $this->request->getData());
			if($attachment->model == 'Words')
			{
				$word = $this->Attachments->Words->get($attachment->foreign_key);
				$this->Attachments->setLogScope($word); // Set scope
			}
            if ($this->Attachments->save($attachment)) {
                $this->Flash->success(__('The attachment has been saved.'));
            }
            $this->Flash->error(__('The attachment could not be saved. Please, try again.'));
          $attachment = $this->Attachments->get($attachment->id, [
            'contain' => ['Assets.FileAssets', 'Assets.ImageAssets', 'Assets.MediaAssets', 'Assets.DocumentAssets']
        ]);
        }
        $assets = $this->Attachments->Assets->find('list', ['limit' => 200]);
        $this->set(compact('attachment', 'assets'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Attachment id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
		$this->Attachments->setLogScope(['Users', 'Words', 'Assets']); // Set scope
        $attachment = $this->Attachments->get($id, [
            'contain' => []
        ]);
			if($attachment->model == 'Words')
			{
				$word = $this->Attachments->Words->get($attachment->foreign_key);
				$this->Attachments->setLogScope($word); // Set scope
			}
        if ($this->request->is(['patch', 'post', 'put'])) {
            $attachment = $this->Attachments->patchEntity($attachment, $this->request->getData());
            if ($this->Attachments->save($attachment)) {
                $this->Flash->success(__('The attachment has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The attachment could not be saved. Please, try again.'));
        }
        $assets = $this->Attachments->Assets->find('list', ['limit' => 200]);
        $this->set(compact('attachment', 'assets'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Attachment id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
		$this->Attachments->setLogScope(['Users', 'Words', 'Assets']); // Set scope
        $this->request->allowMethod(['post', 'delete']);
			$status = 403;
			$msg = null;
			$errors = false;
			 
        $attachment = $this->Attachments->get($id);
        
			if($attachment->model == 'Words')
			{
				$word = $this->Attachments->Words->get($attachment->foreign_key);
				$this->Attachments->setLogScope($word); // Set scope
			}
        if ($this->Attachments->save($attachment)) { 
            $this->Flash->success(__('an undelete version has been saved.'));
        }
        if ($this->Attachments->delete($attachment)) {
				$response = 1;
				$msg = "deleted";
				$status = 200;
            $this->Flash->success(__('The attachment has been deleted.'));
        } else {
        	$response = 0;
				$msg = "failed to delete";
				$status = 500;
				$errors = true;
            $this->Flash->error(__('The attachment could not be deleted. Please, try again.'));
        }
        
		if ($this->request->is('ajax')) 
		{
			  $this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  '_serialize' => ['status', 'message', 'errors', 'response']
			  ]);
			$this->viewBuilder()->layout('ajax');
		}
		else
		{
			return $this->redirect(  $this->referer() );
		}
    }
    
    public function ajaxDelete($id = null)
    {
		$this->Attachments->setLogScope(['Users', 'Words', 'Assets']); // Set scope
        $this->request->allowMethod(['post', 'delete']);
			$status = 403;
			$msg = null;
			$errors = false;
			 
        $attachment = $this->Attachments->get($id);
         
        if ($this->Attachments->delete($attachment)) {
				$response = 1;
				$msg = "deleted";
				$status = 200;
            $this->Flash->success(__('The attachment has been deleted.'));
        } else {
        	$response = 0;
				$msg = "failed to delete";
				$status = 500;
				$errors = true;
            $this->Flash->error(__('The attachment could not be deleted. Please, try again.'));
        }
        
		if ($this->request->is('ajax')) 
		{
			  $this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  '_serialize' => ['status', 'message', 'errors', 'response']
			  ]); 
		}
		else
		{
			return $this->redirect(  $this->referer() );
		}
    }
    
	public function flexsave()
	{
		$this->autoRender = false; 
		if(!EMPTY($this->request->data['id']))
		{
			$id = $this->request->data['id'];
	        $asset = $this->Attachments->get($id);
		}
		else
		{
	        $asset = $this->Attachments->newEntity();
	    }
	    $asset = $this->Attachments->patchEntity($asset, $this->request->data);
		 if ($this->Attachments->save($asset))
		 {
			$response = $asset->id;
		 }
		 else
		 {
			$response = 0;
		 }
		echo $response;
		 
		if ($this->request->is('ajax')) 
		{
			$this->viewBuilder()->layout('ajax');
		}
        $this->set('_serialize', $response);
	}
	
}
