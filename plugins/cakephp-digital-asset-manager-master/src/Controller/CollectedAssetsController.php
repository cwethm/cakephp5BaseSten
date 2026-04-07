<?php
namespace DigitalAssetManager\Controller;

use DigitalAssetManager\Controller\AppController;

/**
 * CollectedAssets Controller
 *
 * @property \DigitalAssetManager\Model\Table\CollectedAssetsTable $CollectedAssets
 *
 * @method \DigitalAssetManager\Model\Entity\CollectedAsset[] paginate($object = null, array $settings = [])
 */
class CollectedAssetsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Assets', 'CollectedAsset', 'Users']
        ];
        $collectedAssets = $this->paginate($this->CollectedAssets);

        $this->set(compact('collectedAssets'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'collectedAssets' already set
    }

    /**
     * View method
     *
     * @param string|null $id Collected Asset id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $collectedAsset = $this->CollectedAssets->get($id, [
            'contain' => ['Assets', 'CollectedAsset', 'Users']
        ]);

        $this->set('collectedAsset', $collectedAsset);
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'collectedAsset' already set
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
    
		$homefolder = $this->CollectedAssets->Assets->find()
				->where([
				'Assets.user_id' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null,
				'AND' => [
					['Assets.asset_type_id' => 9]
							]
			])
		->first();
		if(EMPTY($homefolder))
		{
			 $newhome = $this->CollectedAssets->Assets->newEntity();
			 $newhome->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
			 $newhome->asset_type_id = 9;
			 $newhome->name = 'Home';
			 $newhome->description = 'Home';
			 if($this->CollectedAssets->Assets->save($newhome))
			 {
				$homefolder = $this->CollectedAssets->Assets->find()
						->where([
						'Assets.user_id' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null,
						'AND' => [
							['Assets.asset_type_id' => 9]
									]
					])
				->first();
			 }
		} 
		
        $collectedAsset = $this->CollectedAssets->newEntity();
        $collectedAsset->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
        if ($this->request->is('post')) {
            $collectedAsset = $this->CollectedAssets->patchEntity($collectedAsset, $this->request->getData());
            $collectedAsset->asset_id = $homefolder->id;
            if ($this->CollectedAssets->save($collectedAsset)) {
                $this->Flash->success(__('The collected asset has been saved.'));
            }
            else
            {
	            $this->Flash->error(__('The collected asset could not be saved. Please, try again.'));
	         }
        }
        $assets = $this->CollectedAssets->Assets->find('list', ['limit' => 200]);
        $childAssets = $this->CollectedAssets->Assets->find('list', ['limit' => 200]);
        $users = $this->CollectedAssets->Users->find('list', ['limit' => 200]);
        $this->set(compact('collectedAsset', 'assets', 'childAssets', 'users'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'collectedAsset' already set
    }
    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function addMulti($homefolder = null, $collectiontype = "bookmark")
    {
 		 $entitiesinfo = [];
 		 $data = $this->request->getData()['childid'];
 		 $asset=$this->request->getData()['asset'];
 		 $userid = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
 		 foreach ($data as $anid)
 		 {
 		 	if(!EMPTY($anid))
 		 	{
	 		 	$entitiesinfo[] = ['asset_id' => $asset, 'child_asset_id' => $anid, 'collection_type' => $collectiontype, 'user_id' => $userid ];
	 		 }
 		 }
        $collectedAssets = $this->CollectedAssets->newEntities($entitiesinfo);
        if ($this->request->is('post')) {
            //$collectedAssets = $this->CollectedAssets->patchEntity($collectedAsset, $entitiesinfo);
            
            foreach ($collectedAssets as $entity)
             {
					if ($this->CollectedAssets->save($entity)) 
		         {
		             $this->Flash->success(__('The collected asset has been saved.'));
		         }
		         else
		         {
			         $this->Flash->error(__('The collected asset could not be saved. Please, try again.'));
			      }
				}
        }
        $assets = $this->CollectedAssets->Assets->find('list', ['limit' => 200]);
        $childAssets = $this->CollectedAssets->Assets->find('list', ['limit' => 200]);
        $users = $this->CollectedAssets->Users->find('list', ['limit' => 200]);
        $this->set(compact('collectedAssets', 'assets', 'childAssets', 'users'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'collectedAssets' already set
    }

    /**
     * Edit method
     *
     * @param string|null $id Collected Asset id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Http\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $collectedAsset = $this->CollectedAssets->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $collectedAsset = $this->CollectedAssets->patchEntity($collectedAsset, $this->request->getData());
            if ($this->CollectedAssets->save($collectedAsset)) {
                $this->Flash->success(__('The collected asset has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The collected asset could not be saved. Please, try again.'));
        }
        $assets = $this->CollectedAssets->Assets->find('list', ['limit' => 200]);
        $childAssets = $this->CollectedAssets->ChildAssets->find('list', ['limit' => 200]);
        $users = $this->CollectedAssets->Users->find('list', ['limit' => 200]);
        $this->set(compact('collectedAsset', 'assets', 'childAssets', 'users'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'collectedAsset' already set
    }

    /**
     * Delete method
     *
     * @param string|null $id Collected Asset id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $collectedAsset = $this->CollectedAssets->get($id);
        if ($this->CollectedAssets->delete($collectedAsset)) {
            $this->Flash->success(__('The collected asset has been deleted.'));
        } else {
            $this->Flash->error(__('The collected asset could not be deleted. Please, try again.'));
        }
    }
    /**
     * Delete by the child_asset_id and user_id
     *
     * @param string|null $id Collected Asset id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function remove($id = null, $user_id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
     	  if(EMPTY($user_id))
     	  {
     	  	$user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
     	  }
     	  $collectedAsset = $this->CollectedAssets->newEntity();
        $collectedAsset = $this->CollectedAssets->find()
        									->where(['child_asset_id' => $id])
        									->andWhere(['user_id' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null])->first();
        if ($this->CollectedAssets->delete($collectedAsset)) {
            $this->Flash->success(__('The collected asset has been deleted.'));
        } else {
            $this->Flash->error(__('The collected asset could not be deleted. Please, try again.'));
        }
       $this->set(compact('collectedAsset'));
       // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'collectedAsset' already set
    }
}
