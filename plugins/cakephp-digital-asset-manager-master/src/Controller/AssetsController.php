<?php
namespace DigitalAssetManager\Controller;

use DigitalAssetManager\Controller\AppController;

use Cake\View\CellTrait;
use Cake\Event\Event;
// CakePHP5-TODO: Cake\Filesystem\Folder removed - use \RecursiveDirectoryIterator or \SplFileInfo instead
// use Cake\Filesystem\Folder;
// CakePHP5-TODO: Cake\Filesystem\File removed - use \SplFileInfo or \fopen instead
// use Cake\Filesystem\File;
// CakePHP5-TODO: Install imagine/imagine ^1.x - use Imagine\Gd\Imagine;
// use Imagine\Gd\Imagine;
// use Imagine\Image\Metadata\ExifMetadataReader;
use Cake\I18n\Time;
use Cake\Mailer\Mailer; // CakePHP5: Email renamed to Mailer

/**
 * Assets Controller
 *
 * @property \DigitalAssetManager\Model\Table\AssetsTable $Assets
 */
class AssetsController extends AppController
{

    protected $_viewtype = 'icon';
	use CellTrait;
    public $helpers = ['Url'];  // CakePHP5-TODO: Re-add compatible helpers
   
 	public function initialize(): void
    {
        parent::initialize();   
        
         
        $this->loadComponent('Paginator'); 

        
    	if(!EMPTY($this->request->getCookie('viewtype') ))
    	{
    		$this->_viewtype = $this->request->getCookie('viewtype');
    	} 
	    else
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype','icon');
    		$this->_viewtype = $this->request->getCookie('viewtype');
	    }
	    if(!EMPTY($this->_viewtype))
	    {
	    	$this->set('viewtype', $this->_viewtype);
	    }
	     
	     if(!EMPTY($this->request->getCookie('selectFuncNum') ))
    	{
    		$this->_selectFuncNum = $this->request->getCookie('selectFuncNum');
    	} 
	    else
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('selectFuncNum','none');
    		$this->_selectFuncNum = $this->request->getCookie('selectFuncNum');
	    }
	    if(!EMPTY($this->_selectFuncNum))
	    {
	    	$this->set('selectFuncNum', $this->_selectFuncNum);
	    }
		
	     if(!EMPTY($this->request->getCookie('selectfield') ))
    	{
    		$this->_selectfield = $this->request->getCookie('selectfield');
    	} 
	    else
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('selectfield','none');
    		$this->_selectfield = $this->request->getCookie('selectfield');
	    }
	    if(!EMPTY($this->_selectfield))
	    {
	    	$this->set('selectfield', $this->_selectfield);
	    }
	    
    	if(!EMPTY($this->request->getCookie('browsetype') ))
    	{
    		$this->_browsetype = $this->request->getCookie('browsetype');
    	} 
	    else
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('browsetype',null);
    		$this->_browsetype = $this->request->getCookie('browsetype');
	    }
	    if(!EMPTY($this->_browsetype))
	    {
	    	$this->set('browsetype', $this->_browsetype);
	    }
	    
         
	    
    } 
    public function beforeFilter(CakeventventInterface $event)
    {
        parent::beforeFilter($event);

       // // CakePHP5: SecurityComponent removed - $this->Security->setConfig('unlockedActions', ['index']);
        
    }
    
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['ParentAssets', 'Users', 'AssetTypes']
        ];
        $assets = $this->paginate($this->Assets);
        
			$homefolder = $this->Assets->find()
				->where (
						[
						'Assets.user_id' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null, 
						'AND' => [
								['Assets.asset_type_id' => '9']
							]
						]
					)
				->first();
	
        if(!EMPTY( $thisguyhasahome))
			{
				$homefolder = $this->Assets->newEntity($thisguyhasahome);
			}
			
        $this->set(compact('assets', 'homefolder'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'assets' already set
    }

    /**
     * View method
     *
     * @param string|null $id Asset id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $asset = $this->Assets->get($id, [
            'contain' => ['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'DataBlobs', 'Tags']
        ]);

        $this->set('asset', $asset);
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add($parentid = null)
    {
        $asset = $this->Assets->newEntity();
        if ($this->request->is('post')) {
        		$asset->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
            $asset = $this->Assets->patchEntity($asset, $this->request->getData());
            if(!EMPTY($parentid) AND EMPTY($asset->parent_id))
            {
             	$asset->parent_id = $parentid;
            }
            if ($this->Assets->save($asset)) {
                $this->Flash->success(__('The asset has been saved.'));
                //return $this->redirect(['action' => 'index']);
            }elseif($asset->errors()){
                $error_msg = [];
                foreach( $asset->errors() as $errors){
                    if(is_array($errors)){
                        foreach($errors as $error){
                            $error_msg[]    =   $error;
                        } 
                    }else{
                        $error_msg[]    =   $errors;
                    }
                }

                if(!empty($error_msg)){
                    $this->Flash->error(
                        __("Please fix the following error(s):".implode("\n \r", $error_msg))
                    );
                }
                $asset->errors = $asset->errors();
            }
        }
        $parentAssets = $this->Assets->ParentAssets->find('list', ['limit' => 200]);
        $users = $this->Assets->Users->find('list', ['limit' => 200]);
        $assetTypes = $this->Assets->AssetTypes->find('list', ['limit' => 200]);
        $collectedAssets = $this->Assets->CollectedAssets->find('list', ['limit' => 200]);
        $metaInfos = $this->Assets->MetaInfos->find('list', ['limit' => 200]);
        $this->set(compact('asset', 'parentAssets', 'users', 'assetTypes', 'collectedAssets', 'metaInfos'));
            }

    /**
     * Edit method
     *
     * @param string|null $id Asset id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Http\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $asset = $this->Assets->get($id, [
            'contain' => ['CollectedAssets', 'MetaInfos', 'Tags', 'AssetTypes']
        ]);
			$status = 403;
			$msg = '';
			$errors = false;
			  
        if ($this->request->is(['patch', 'post', 'put'])) {
			
		   $this->Assets->validator()->remove('tags');
		   
            $asset = $this->Assets->patchEntity($asset, $this->request->getData());
            if ($this->Assets->save($asset, [
            		'associated' => ['Tags']	
           	 ])) {
                $this->Flash->success(__('The asset has been saved.'));
				$msg .= 'ASSET: '.$asset->name.' - saved';
				$status = 200;
                //return $this->redirect(['action' => 'browse']);
            }
			else
			{
				$msg .= 'ASSET: '.$asset->name.' - NOT saved';
				$status = 500;
				$errors = true;
				$this->Flash->error(__('The asset could not be saved. Please, try again.'));
			}
        }
        // Manage Tags
        $delimiter = ','; // same as delimiter at TagBehavior
        $tags = [];
        $alltags = $asset->tags;
        foreach ($alltags as $tag):
          $tags[] = $tag->label;
        endforeach;
        $asset->tags = implode($delimiter, $tags);
        
        $parentAssets = $this->Assets->ParentAssets->find('list', ['limit' => 200]);
        $users = $this->Assets->Users->find('list', ['limit' => 200]);
        $assetTypes = $this->Assets->AssetTypes->find('list', ['limit' => 200]);
        $collectedAssets = $this->Assets->CollectedAssets->find('list', ['limit' => 200]);
        $metaInfos = $this->Assets->MetaInfos->find('list', ['limit' => 200]);
        $this->set(compact('asset', 'parentAssets', 'users', 'assetTypes', 'collectedAssets', 'metaInfos', 'tags'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
		if($this->getRequest()->is('ajax')) {
			$this->set([
			  'status' => $status,
			  'message' => $msg,
			  'errors' => $errors,
			  ]); 
		}
    }

    /**
     * Delete method
     *
     * @param string|null $id Asset id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $asset = $this->Assets->get($id);
        if ($this->Assets->delete($asset)) {
            $this->Flash->success(__('The asset has been deleted.'));
        } else {
            $this->Flash->error(__('The asset could not be deleted. Please, try again.'));
        }
    }
    
    
    
    
    public function deleteall()
    {
		 $data=$this->request->getData()['id'];
	
       $condition = array('Asset.id in' => $data, 'Asset.asset_type_id not in' => [9,10,11,12,14]);
    
		 if($this->Assets->deleteall($condition))
		 {
		  	$this->Flash->success(__('The dams are bursting!.'));
		 }
		 else
		 {
		 	 $this->Flash->error(__('The bad news is that we could delete the dam thing'));
		 }
		  
	}
    
    
    	// Upload an image
    	/*
	public function upload($containerid = null, $type = 'image') {
	
      $asset = $this->Assets->newEntity();
      $asset->parent_id = $containerid;
      $asset->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
		$entity = $this->Assets->ImageAssets->newEntity();
					
		if ($this->request->is(['post', 'put'])) {
		
      	$asset = $this->Assets->patchEntity(
				$asset,
				$this->request->getData()
			);         
			
			if ($asset = $this->Assets->save($asset)) 
			{
				$newid = $asset->id;
			
				$entity->foreign_key = $newid;
				$entity = $this->Assets->ImageAssets->patchEntity(
					$entity,
					$this->request->getData()
				);
				if ($this->Assets->ImageAssets->uploadImage($newid, $entity)) {
					$this->Flash->success(__('Upload successful!'));
				}
		    }
	   }
		$this->set('ImageAssets', $entity);
			}
	/**/
	
	public function upload($containerid = null, $type = 'image') 
	{
      $asset = $this->Assets->newEntity();
      $asset->parent_id = $containerid;
      $asset->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
      if($type=='file')
      {
      $entity = $this->Assets->FileAssets->newEntity();
      }
      elseif($type=='image')
      {
      	$entity = $this->Assets->ImageAssets->newEntity();
      }
		
					
		if ($this->request->is(['post', 'put'])) {
		
      	$asset = $this->Assets->patchEntity(
				$asset,
				$this->request->getData()
			);         
			
			if ($asset = $this->Assets->save($asset)) 
			{
				$newid = $asset->id;
			
				$entity->foreign_key = $newid;
				
				
      if($type=='file')
      {
			$entity = $this->Assets->FileAssets->patchEntity(
				$entity,
				$this->request->getData()
			);
			if ($this->Assets->FileAssets->uploadFile($newid, $entity)) {
				$this->Flash->success(__('Upload successful!'));
			}
      }
      elseif($type=='image')
      {
			$entity = $this->Assets->ImageAssets->patchEntity(
				$entity,
				$this->request->getData()
			);
			if ($this->Assets->ImageAssets->uploadImage($newid, $entity)) {
				$this->Flash->success(__('Upload successful!'));
			}
      }
		
				
		    }
	   }
		$this->set('FileAssets', $entity);
			}
	public function addFolderForm($containerid = null)
	{
        $assetTypes = $this->Assets->AssetTypes->find('list', ['limit' => 200])
        		->where(
        		[
        			'category' =>  'collections',
				'AND' => [
  					['AssetTypes.id !=' => '9'],
  					['AssetTypes.id !=' => '12'],
  					['AssetTypes.id !=' => '13']
  				 ]
		     	]);
        $this->set(compact('containerid', 'assetTypes'));
			// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'content' already set
	}
	public function uploadImageForm($containerid = null)
	{
		$imageAsset = $this->Assets->newEntity();
		$imageAsset->parent_id = $containerid;					
		$imageAsset = $this->Assets->imageAssets->patchEntity(
							$imageAsset,
							['associated' => ['ImageAssets']	]			
						);
        $this->set(compact('containerid', 'imageAsset'));
			// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'containerid' already set
	}
	public function uploadFileForm($containerid = null)
	{
		$fileAsset = $this->Assets->newEntity();
		$fileAsset->parent_id = $containerid;					
		$fileAsset = $this->Assets->FileAssets->patchEntity(
							$fileAsset,
							['associated' => ['FileAssets']	]			
						);
        $this->set(compact('containerid', 'fileAsset'));
			// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'containerid' already set
	}
	
	public function getPreviewPane($id = null, $assettype = null)
	{
        $asset = $this->Assets->get($id, [
            'contain' => ['CollectedAssets', 'MetaInfos', 'Tags', 'AssetTypes', 'AssetLink.Assets.ImageAssets', 'ImageAssets', 'FileAssets', 'MediaAssets', 'DocumentAssets', 'DataBlobs']
        ]);		
 
 
        // Manage Tags
        $delimiter = ','; // same as delimiter at TagBehavior
        $tags = [];
		if(!EMPTY($asset->tags))
		{
			$alltags = $asset->tags;
			foreach ($alltags as $tag):
			  $tags[] = $tag->label;
			endforeach;
			$asset->tags = implode($delimiter, $tags);
		}
        $fileinfo = [];
         /*
         if(!EMPTY($asset['image_asset']))
         {
         	$filepath = $asset['image_asset']['path'];
         }
         if(!EMPTY($filepath))
         {
         	$imagine = new Imagine();
				$image = $imagine
					 ->setMetadataReader(new ExifMetadataReader())
					 ->open(WWW_ROOT.'file_storage'.DS.$filepath);
				$metadata = $image->metadata();
				$fileinfo = $metadata->toArray();
			}
			else
			{
				$fileinfo = [];
			}/**/
               
        $this->set(compact('asset', 'assettype', 'fileinfo'));
			// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
	}
	
	public function getDetailsPane($id = null, $assettype = null)
	{
        $asset = $this->Assets->get($id, [
            'contain' => ['CollectedAssets','Attributions','Attributions.Contributors', 'Performers.Contributors', 'Authors.Contributors', 'Speakers.Contributors', 'Appearances.Contributors',  'Creators.Contributors', 'MetaInfos', 'Tags', 'AssetTypes', 'ImageAssets', 'FileAssets', 'MediaAssets', 'DocumentAssets', 'DataBlobs', 'Users']
        ]);		
 
 
        // Manage Tags
        $delimiter = ','; // same as delimiter at TagBehavior
        $tags = [];
        $alltags = $asset->tags;
        foreach ($alltags as $tag):
          $tags[] = $tag->label;
        endforeach;
        $asset->tags = implode($delimiter, $tags);
        $assetTypes = $this->Assets->AssetTypes->find('list', ['limit' => 200]);
        $users = $this->Assets->Users->find('list', ['limit' => 200])->where(['Users.id !=' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null])->toArray();
         
        $fileinfo = [];
         /*
         if(!EMPTY($asset['image_asset']))
         {
         	$filepath = $asset['image_asset']['path'];
         }
         if(!EMPTY($filepath))
         {
         	$imagine = new Imagine();
				$image = $imagine
					 ->setMetadataReader(new ExifMetadataReader())
					 ->open(WWW_ROOT.'file_storage'.DS.$filepath);
				$metadata = $image->metadata();
				$fileinfo = $metadata->toArray();
			}
			else
			{
				$fileinfo = [];
			}/**/
        $contributors = $this->Assets->Attributions->Contributors->find('list', ['limit' => 200]);
        $this->set(compact('asset', 'assettype', 'assetTypes', 'fileinfo', 'users', 'contributors'));
			// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
	}
	

	public function getPreviewPaneBm($id = null, $assettype = null)
	{
        $asset = $this->Assets->get($id, [
            'contain' => ['CollectedAssets', 'MetaInfos', 'Tags', 'AssetTypes', 'ImageAssets', 'FileAssets', 'MediaAssets', 'DocumentAssets', 'DataBlobs']
        ]);		
 
 
        // Manage Tags
        $delimiter = ','; // same as delimiter at TagBehavior
        $tags = [];
        $alltags = $asset->tags;
        foreach ($alltags as $tag):
          $tags[] = $tag->label;
        endforeach;
        $asset->tags = implode($delimiter, $tags);
        $fileinfo = [];
         /*
         if(!EMPTY($asset['image_asset']))
         {
         	$filepath = $asset['image_asset']['path'];
         }
         if(!EMPTY($filepath))
         {
         	$imagine = new Imagine();
				$image = $imagine
					 ->setMetadataReader(new ExifMetadataReader())
					 ->open(WWW_ROOT.'file_storage'.DS.$filepath);
				$metadata = $image->metadata();
				$fileinfo = $metadata->toArray();
			}
			else
			{
				$fileinfo = [];
			}/**/
               
        $this->set(compact('asset', 'assettype', 'fileinfo'));
			// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
	}
	
	public function getDetailsPaneBm($id = null, $assettype = null)
	{
        $asset = $this->Assets->get($id, [
            'contain' => ['CollectedAssets', 'MetaInfos', 'Tags', 'AssetTypes', 'ImageAssets', 'FileAssets', 'MediaAssets', 'DocumentAssets', 'DataBlobs', 'Users']
        ]);		
 
 
        // Manage Tags
        $delimiter = ','; // same as delimiter at TagBehavior
        $tags = [];
        $alltags = $asset->tags;
        foreach ($alltags as $tag):
          $tags[] = $tag->label;
        endforeach;
        $asset->tags = implode($delimiter, $tags);
        $assetTypes = $this->Assets->AssetTypes->find('list', ['limit' => 200]);
        $users = $this->Assets->Users->find('list', ['limit' => 200])->where(['Users.id !=' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null])->toArray();
         
        $fileinfo = [];
         /*
         if(!EMPTY($asset['image_asset']))
         {
         	$filepath = $asset['image_asset']['path'];
         }
         if(!EMPTY($filepath))
         {
         	$imagine = new Imagine();
				$image = $imagine
					 ->setMetadataReader(new ExifMetadataReader())
					 ->open(WWW_ROOT.'file_storage'.DS.$filepath);
				$metadata = $image->metadata();
				$fileinfo = $metadata->toArray();
			}
			else
			{
				$fileinfo = [];
			}/**/
        $this->set(compact('asset', 'assettype', 'assetTypes', 'fileinfo', 'users'));
			// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
	}
    public function addScratch()
    {
       $asset = $this->Assets->newEntity();
     	 $asset->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
        $asset = $this->Assets->patchEntity($asset, $this->request->getData(), ['associated' => ['DataBlobs', 'Tags']]);
        $assblob = $this->Assets->DataBlobs->newEntity();
        if ($this->request->is('post')) {
            if ($this->Assets->save($asset, ['associated' => ['DataBlobs', 'Tags']]) ) {
            	$assblob->asset_id = $asset->id;
            	$assblob->blob_contents = $this->request->getData()['DataBlobs']['blob_contents'];
		        $assblob = $this->Assets->DataBlobs->patchEntity($assblob, $this->request->getData(), ['associated' => ['Assets']]);
            if ($this->Assets->DataBlobs->save($assblob, ['associated' => ['Assets']]) ) {
                $this->Flash->success(__('The data asset has been saved.'));
                return $this->redirect(['action' => 'browse']);
               }
               else
               {
               	$this->Assets->delete($asset);
                $this->Flash->error(__('no can do.'));
               }
            }
            $this->Flash->error(__('The data asset could not be saved. Please, try again.'));
        }
        $this->set(compact('asset'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
    }
    
		 
	public function multiUpload($uploadfolder = null)
	{
		$asset = $this->Assets->newEntity();
		$asset->parent_id = $uploadfolder;
		$asset->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
		$asset->name =  $this->request->getData()['file']['name'];
		$asset->description =  'must add more details';
		if(preg_match('/image\//', $this->request->getData()['file']['type'] ))
		{
			$asset->asset_type_id =  6;
		}
		elseif(preg_match('/odt/', $this->request->getData()['file']['type'] ) OR preg_match('/pdf/', $this->request->getData()['file']['type'])OR preg_match('/docx/', $this->request->getData()['file']['type'])  OR preg_match('/doc/', $this->request->getData()['file']['type'] ))
		{
			$asset->asset_type_id =  2;
		}
		elseif(preg_match('/audio\//', $this->request->getData()['file']['type'] ))
		{
			$asset->asset_type_id = 4;
		}
		else
        // Manage Tags
        $delimiter = ','; // same as delimiter at TagBehavior
        $tags = [];
        $alltags = $asset->tags;
        foreach ($alltags as $tag):
          $tags[] = $tag->label;
        endforeach;
        $asset->tags = implode($delimiter, $tags);
		{
			$asset->asset_type_id =  8;
		}
		if ($this->request->is('post')) 
		{

			if ($this->Assets->save($asset, ['associated' => ['FileAssets', 'ImageAssets']]) ) 
			{
				$newid = $asset->id;
				if(preg_match('/image\//', $this->request->getData()['file']['type'] ))
				{
					$imass = $this->Assets->ImageAssets->newEntity();
					$imass = $this->Assets->ImageAssets->patchEntity(
						$imass,
						$this->request->getData()
					 );
					if ($this->Assets->ImageAssets->uploadAsset($newid, $imass)) 
					{
						$this->Flash->success(__('Upload Img successful!'));
					}else
					{
						$this->Assets->delete($asset);
						$this->Flash->error(__('no can do... we could not uploadee the image thingee.'));
					}
				}
				else
				{
					$filass = $this->Assets->FileAssets->newEntity();
					$filass = $this->Assets->FileAssets->patchEntity(
						$filass,
						$this->request->getData()
					 );

					if ($this->Assets->FileAssets->uploadAsset($newid, $filass))
					{
						$this->Flash->success(__('Upload File successful!'));
					}
					else
					{
						$this->Assets->delete($asset);
						$this->Flash->error(__('no can do... we could not uploadee the file thingee'));
					}
				}
			}
		}
	}
	
	
	public function uploadTest($AssId = null, $model = 'ImageAssets')
	{
	   $assent = $this->Assets->newEntity();
		$entity = $this->Assets->$model->newEntity();
		if ($this->request->is(['post', 'put'])) {
			$assent = $this->Assets->patchEntity(
				$assent,
				$this->request->getData()
			);
		$assent->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
			if($this->Assets->save($assent))
			{
				$newid = $assent->id;
				$entity = $this->Assets->$model->patchEntity(
					$entity,
					$this->request->getData()
				);
				if ($this->Assets->$model->uploadAsset($newid, $entity)) {
					$this->Flash->set(__('Upload successful!'));
				}
			}
		}
		$this->set('Asset', $assenmulti_uploadt);
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
	}

	public function uploadDirector($AssId = null, $model = 'FileAssets') 
	{
	   $assent = $this->Assets->newEntity();
		if ($this->request->is(['post', 'put'])) 
		{
			$assent = $this->Assets->patchEntity(
				$assent,
				$this->request->getData()
			);
			switch($assent->asset_type_id)
			{
				case 2;
						$model = 'DocumentAssets'; // trigger media listener?
						break;
				case 4;
						$model = 'MediaAssets'; // trigger media listener?
						break;
				case 5;
						$model = 'MediaAssets'; // trigger media listener?
						break;
				case 6;
				case 17;
						$model = 'ImageAssets'; // trigger media listener?
						break;
				case 18;
						$model = 'CollectedAssets'; // trigger media listener?
						break;
				default;
						$model = 'FileAssets'; // trigger media listener?
						break;
			}
			//$model = 'FileAssets';
			if(EMPTY($assent->parent_id))
			{
				$assent->parent_id = $AssId;
			}
			if(EMPTY($assent->user_id))
			{
				$assent->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
			}
			if(EMPTY($assent->name))
			{
				$assent->name =  $this->request->getData()['file']['name'];
			}
			if(EMPTY($assent->description))
			{
				$assent->description =  'must add more details';
			}
			
			if($model == 'CollectedAssets')
			{ 
				$collected = $this->Assets->CollectedAssets->newEntity(); 
				if(EMPTY($assent->parent_id))
				{
					$collected->asset_id = $AssId;
				}
				else
				{
					$collected->asset_id = $assent->parent_id;
				}
				if(EMPTY($assent->user_id))
				{
					$collected->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
				}
				else
				{
					$collected->user_id = $assent->user_id;
				} 
				
				$collected = $this->Assets->CollectedAssets->patchEntity(
					$collected,
					$assent->CollectedAsset
				);
				
				if($this->Assets->CollectedAssets->save($collected))
				{
					$this->Flash->success(__('The link was successful.'));
				}
				$asset = $collected;
			}
			elseif($this->Assets->save($assent))
			{
				$entity = $this->Assets->$model->newEntity();
				$newid = $assent->id;
				$entity = $this->Assets->$model->patchEntity(
					$entity,
					$this->request->getData()
				);
				if ( $this->Assets->$model->uploadAsset($newid, $entity) ) 
				{
					$this->Flash->success(__('The upload was successful.'));
					
					// make guessed attachments to words
					if($this->Assets->guessAttach($entity))
					{
					$this->Flash->success(__('Similar word detected and attached.'));
					}
				}
			}
			$asset = $assent;
		}
		
		$this->set('Asset', $asset);
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
	}
	
	public function browse($id = null, $viewtype = 'icon')
	{
			$ismobile = $this->request->isMobile();
		if($viewtype == 'sm') { $asslimit = 50;}else{$asslimit = 10;}
		$homefolder = $this->Assets->find()
				->where([
				'Assets.user_id' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null,
				'AND' => [
					['Assets.asset_type_id' => 9]
							]
			])
		->first();
		if(EMPTY($homefolder))
		{
			 $newhome = $this->Assets->newEntity();
			 $newhome->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
			 $newhome->asset_type_id = 9;
			 $newhome->name = 'Home';
			 $newhome->description = 'Home';
			 if($this->Assets->save($newhome))
			 {
				$homefolder = $this->Assets->find()
						->where([
						'Assets.user_id' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null,
						'AND' => [
							['Assets.asset_type_id' => 9]
									]
					])
				->first();
			 }
		}
		if(EMPTY($id))
		{
			$id = $homefolder->id;
		}
		if (!$this->request->is('ajax')) 
		{
			$this->viewBuilder()->layout('browserlayout');
			$assetid = $homefolder->id;
		}
		else
		{
			$assetid = $id;
		}

		$asset = $this->Assets->find()
		->where([
			'Assets.id' => $assetid
					])
		->contain(
			['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'DataBlobs', 'ImageAssets', 'FileAssets', 'MediaAssets', 'Tags']
			  		)
		->first();
		// Manage Tags
		$delimiter = ','; // same as delimiter at TagBehavior
		$tags = [];
		$alltags = $asset->tags;
		foreach ($alltags as $tag):
		 $tags[] = $tag->label;
		endforeach;
		$asset->tags = implode($delimiter, $tags);

		$assets = $this->Assets->find()->where(['Assets.parent_id' =>  $asset['id'],
				'AND' => [
						['AssetTypes.category !=' => 'collections']
							]
															])
		->contain(
			['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'DataBlobs', 'ImageAssets', 'FileAssets', 'MediaAssets', 'Tags']
			);

		$this->paginate = [
		'contain' => ['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'DataBlobs', 'ImageAssets', 'FileAssets', 'MediaAssets', 'Tags'],
		'limit' => $asslimit
						 ];
		$folders = [];
		foreach($asset->child_assets as $dam)
		{
			if($dam->asset_type_id == 10 OR $dam->asset_type_id == 11)
			{
				$folders[] = $dam;
			}
		}
		
					
		$assets = $this->paginate($assets);
		$browsercell = $this->cell('DigitalAssetManager.BrowserList', [$asset['id'], $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null] );
		$commontags = $this->Assets->Tags->find('list', [ 'fields' => 'label'])
			->order(['Tags.counter' => 'DESC'])
			->limit(144);

		$atypes = $this->Assets->AssetTypes->find()
			->select(['id', 'name'])
			->where(['AssetTypes.id !=' => 9])
		    ->hydrate(false)
			->indexBy('id')    
			->map(
				  function ($row) {
						unset($row['id']);
						return $row;
				  }
			 )
			->toArray();

    		/**/
		$asstypes = [];
		$asstypes['0'] = 'checkAll';
		foreach($atypes as $typekey => $type)
		{
			$asstypes[$typekey] = $type;
		}/**/
		$crumbs = $this->Assets->find('path', ['for' =>  $asset['id']]);
		$this->set(compact('homefolder', 'asset', 'assets', 'viewtype', 'crumbs', 'data', 'browsercell', 'asstypes', 'ismobile', 'commontags'));
		// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
	}

 
	/* this generates the list of assets for display 
	// on the browsing area. large icons, small icons, and list are the options.
	// /**/
    public function quickSearch($viewtype = null, $folderid = null, $selectFuncNum=null)
    {
    	if(!EMPTY($this->request->getCookie('viewtype') AND EMPTY($viewtype) ))
    	{
    		$this->_viewtype = $this->request->getCookie('viewtype');
    	}
    	elseif( !EMPTY($viewtype) )
    	{
    		$this->_viewtype = $viewtype;
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype',$this->_viewtype);
	    }
	    else
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype','icon');
    		$this->_viewtype = $this->request->getCookie('viewtype');
	    }
	    $this->set('viewtype', $this->_viewtype);
		$this->viewBuilder()->layout('ajax');
		 $thisuserid = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
		$home = $this->Assets->find()
				->where([
				'Assets.user_id' => $thisuserid,
				'AND' => [
					['Assets.asset_type_id' => 9]
							]
			])->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'AssetLink.Assets.ImageAssets', 'FileAssets', 'ImageAssets', 'MediaAssets', 'DocumentAssets', 'CollectedAssets']
			  		)
		->first();
		if(EMPTY($home))
		{
			 $newhome = $this->Assets->newEntity();
			 $newhome->user_id = $thisuserid;
			 $newhome->asset_type_id = 9;
			 $newhome->name = 'Home';
			 $newhome->description = 'Home';
			 if($this->Assets->save($newhome))
			 {
				$home = $this->Assets->find()
						->where([
						'Assets.user_id' => $thisuserid,
						'AND' => [
							['Assets.asset_type_id' => 9]
									]
					])->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'AssetLink.Assets.ImageAssets', 'FileAssets', 'ImageAssets', 'MediaAssets', 'CollectedAssets']
			  		)
				->first();
			 }
		}
		if(EMPTY($folderid))
		{
			$folderid = $home['id'];
		}

        $asset = $this->Assets->find()->where([ 'Assets.id' => $folderid])
        		->contain( ['ParentAssets','ChildAssets', 'AssetTypes', 'Users', 'AssetLink.Assets.ImageAssets', 'FileAssets', 'ImageAssets', 'MediaAssets', 'DocumentAssets', 'CollectedAssets'])->first();
        
		$collected_ids = [];
		foreach($asset->collected_assets as $thiscollected)
		{
			if($thiscollected->collection_type == 'sylink')
			{
				$collected_ids[] = $thiscollected->child_asset_id;
			}
		} 
		foreach($asset->child_assets as $thiscollected)
		{ 
			if($thiscollected->asset_type_id !== 9 && $thiscollected->asset_type_id !== 10 )
			{
				$collected_ids[] = $thiscollected->id; 
			}
		}
		
  		if(!EMPTY($this->request->getQuery('tags')))
		{
			$tags =  explode(',',$this->request->getQuery('tags'));
		}
		else
		{
			$tags = null;
		}	
		if(!EMPTY($this->request->getQuery('searchbox')))
		{
			$searchstr = $this->request->getQuery('searchbox');
		}
		else
		{
			$searchstr = false;
		}
		if(!EMPTY($this->request->getQuery('asset_type_id')))
		{
			$typeids = $this->request->getQuery('asset_type_id');
		}
		else
		{
			$typeids = [ 0, 1, 2, 3, 4, 5, 6, 7, 8, 10, 11, 12, 13, 
		14, 15, 16, 17];
		}

		$assets = $this->Assets->find('searched', [
			'tags' => $tags, 'searchstr' => $searchstr,  'typeids' => $typeids
			])
			->contain( ['ParentAssets', 'AssetTypes', 'Users', 'AssetLink.Assets.FileAssets', 'AssetLink.Assets.ImageAssets', 'AssetLink.Assets.MediaAssets', 'AssetLink.Assets.DocumentAssets', 'FileAssets', 'ImageAssets', 'MediaAssets', 'DocumentAssets', 'CollectedAssets']);
	
        
        $assets = $this->paginate($assets);		
        $this->set(compact('assets', 'folderid'));
    }

	 public function pubLinkToggle($id = null)
	 {
	   $asset =  $this->Assets->get($id); 
     if ($this->request->is(['post', 'put'])) 
		{
			if(!EMPTY($this->request->getData()['privacylevel']))
			{
				$asset->privacylevel = $this->request->getData()['privacylevel'];
			}
			elseif(!EMPTY($this->request->getData()['publicklink']) || $this->request->getData()['publicklink'] == 0 )
			{
				$asset->publicklink = $this->request->getData()['publicklink'];
			}
			  $shared = "on";
			if($this->Assets->save($asset))
			{
				$asset->message = 'public share is now '.$shared;
			}
			else
			{
				$this->error = 'couldnt change public share status. Item is still '.$shared ;
			}
		}
		// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set

	}
	
	 public function pubLinkEmail($id = null)
	 {
	   $asset =  $this->Assets->get($id); 
     if ($this->request->is(['post', 'put'])) 
		{
			$mailurl = $this->request->getData()['link'];

			$fromaddy = $this->getRequest()->getAttribute('identity')?->email ?? '';
			$toaddy = $this->request->getData()['sendto'];
			$subject = $this->getRequest()->getAttribute('identity')?->first_name ?? 'Someone'.' sharing a file named: '.$asset->name ;
			$message = "<a href='".$mailurl."'>link to shared asset</a>";
			$email = new Email('default');
			if(
			$email->emailFormat('html')
				->from([$fromaddy => 'STEN Asset Management'])
				 ->to($toaddy)
				 ->subject($subject)
				 ->send($message)
				 )
				 {
					 	$this->set('message', 'message sent');
					 	$asset->toaddy = $toaddy;
				 }
				 else
				 {
					$this->set('errors', $asset->errors());
				 }
		}
			$this->set(compact('asset'));
			// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
	 }
	 
	 
    /**
     * View method
     *
     * @param string|null $id Asset id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function publicView($id = null)
    {
        $asset = $this->Assets->find()
				->where([
				'Assets.id' => $id,
				'AND' => [
					['Assets.publicklink' => 1]
							]
			])
			->contain(
					['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'DataBlobs', 'ImageAssets', 'FileAssets', 'MediaAssets', 'Tags']
					)
			->first();
			if(EMPTY($asset))
			{
				return $this->redirect(['action' => 'index']);
			}
        // Manage Tags
        $delimiter = ','; // same as delimiter at TagBehavior
        $tags = [];
        $alltags = $asset->tags;
        foreach ($alltags as $tag):
          $tags[] = $tag->label;
        endforeach;
        $asset->tags = implode($delimiter, $tags);
			$this->set(compact('asset', 'viewtype', 'homefolder'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
    }
	 
    /**
     * View method
     *
     * @param string|null $id Asset id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function getwestfolders($id = null)
    {
    		$homefolder = $this->Assets->find()
				->where([
				'Assets.user_id' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null,
				'AND' => [
					['Assets.asset_type_id' => 9]
							]
			])
			->first();
			if(EMPTY($homefolder))
			{
				 $newhome = $this->Assets->newEntity();
				 $newhome->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
				 $newhome->asset_type_id = 9;
				 $newhome->name = 'Home';
				 $newhome->description = 'Home';
				 if($this->Assets->save($newhome))
				 {
					$homefolder = $this->Assets->find()
							->where([
							'Assets.user_id' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null,
							'AND' => [
								['Assets.asset_type_id' => 9]
										]
						])
					->first();
				 }
			}
			$folders = $this->Assets->find()->where(['Assets.parent_id' =>  $id,
					'OR' => [
						['AssetTypes.id' => 9],
						['AssetTypes.id' => 10],
						['AssetTypes.id' => 11], 
						['AssetTypes.id' => 12]
								]
				])
				->contain(
					['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'Tags']
					)->toArray();
					
			$this->set(compact('folders', 'homefolder'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'folders' already set
    }
    
   public function bookmarks($id = null, $viewtype = 'icon')
	{
      $this->request->allowMethod(['get', 'post']);
		if (!$this->request->is('ajax'))
		{
			$this->viewBuilder()->layout('browserlayout');
		}
		$homefolder = $this->Assets->find()
				->where([
				'Assets.user_id' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null,
				'AND' => [
					['Assets.asset_type_id' => 9]
							]
			])
		->first();
		if(EMPTY($homefolder))
		{
			 $newhome = $this->Assets->newEntity();
			 $newhome->user_id = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
			 $newhome->asset_type_id = 9;
			 $newhome->name = 'Home';
			 $newhome->description = 'Home';
			 if($this->Assets->save($newhome))
			 {
				$homefolder = $this->Assets->find()
						->where([
						'Assets.user_id' => $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null,
						'AND' => [
							['Assets.asset_type_id' => 9]
									]
					])
				->first();
			 }
		}
		if(EMPTY($id))
		{
			$id = $homefolder->id;
		}
		if (!$this->request->is('ajax')) 
		{
			$this->viewBuilder()->layout('browserlayout');
			$assetid = $homefolder->id;
		}
		else
		{
			$assetid = $id;
		}

		$asset = $this->Assets->find()
		->where([
			'Assets.id' => $assetid
					])
		->contain(
			['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'DataBlobs', 'ImageAssets', 'FileAssets', 'MediaAssets', 'Tags']
			  		)
		->first();
		
        // Manage Tags
        $delimiter = ','; // same as delimiter at TagBehavior
        $tags = [];
        $alltags = $asset->tags;
        foreach ($alltags as $tag):
          $tags[] = $tag->label;
        endforeach;
        $asset->tags = implode($delimiter, $tags);
        
        
			$viewtype = $viewtype;

			$this->paginate = [
				'contain' => ['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'ImageAssets', 'FileAssets', 'MediaAssets', 'Tags'],
				'limit' => 10
							 ];
			$collected_ids = [];
			foreach($asset->collected_assets as $thiscollected)
			{
				if($thiscollected->collection_type == 'bookmark')
				{
					$collected_ids[] = $thiscollected->child_asset_id;
				}
			}
			$assets = $this->Assets->find('collected', [
						'collected_ids' => $collected_ids
					]);
					
				$assets->contain(
					['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'DataBlobs', 'ImageAssets', 'FileAssets', 'MediaAssets', 'Tags']
					);
			$crumbs[] = $homefolder;
			
			$assets = $this->paginate($assets);
			
			$this->set(compact('asset', 'assets', 'crumbs',  'viewtype', 'homefolder'));

			// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'assets' already set
	}
	
	/* ********************************************
	// actions from the clean browse view from the second browser project
	// trying to bring the strengths of each attempt into one tool
	/ *********************************************************/
	   /** /
     * home folder testing
     *
     * @param string|null $id Asset id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     // /**/
    public function home($id = null,  $browsetype = null, $selectfield =null, $selectFuncNum=null )
    {
    	if(!EMPTY($this->request->getCookie('viewtype') AND EMPTY($viewtype) ))
    	{
    		$this->_viewtype = $this->request->getCookie('viewtype');
    	}
    	elseif( !EMPTY($viewtype) )
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype',$viewtype);
	    }
	    else
    	{
    		$this->_viewtype = $this->request->getCookie('viewtype');
	    }/**/
	    if( !EMPTY($this->request->getCookie('selectfield')) AND EMPTY($selectfield) )
    	{
	    	$this->Cookie->delete('selectfield');
    		$this->_selectfield = null;
    	}
    	elseif(!EMPTY($selectfield))
    	{ 
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('selectfield',$selectfield);
    		$this->_selectfield = $selectfield;
	    }
		if(!EMPTY($this->request->getQuery('CKEditorFuncNum')))
		{
			$selectFuncNum = $this->request->getQuery('CKEditorFuncNum');
		}
	    if( !EMPTY($this->request->getCookie('selectFuncNum')) AND EMPTY($selectFuncNum) )
    	{
	    	$this->Cookie->delete('selectFuncNum');
    		$this->_selectFuncNum = null;
    	}
    	if(!EMPTY($selectFuncNum))
    	{ 
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('selectFuncNum',$selectFuncNum);
    		$this->_selectFuncNum = $selectFuncNum;
	    }
	    $this->set('selectFuncNum', $this->_selectFuncNum);
	    if( !EMPTY($this->request->getCookie('browsetype') ) AND EMPTY($browsetype) )
    	{
    		$this->_browsetype = $this->request->getCookie('browsetype');
    	}
	    elseif( !EMPTY($browsetype) )
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('browsetype',$browsetype);
	    }
	    $this->set('viewtype', $this->_viewtype);
	    $this->set('selectfield', $this->_selectfield);
	    $this->set('browsetype', $this->_browsetype);
		$this->viewBuilder()->layout('cleanbrowse');
  		$thisuserid = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null; 
		$homefolder = $this->Assets->find()
				->where([
				'Assets.user_id' => $thisuserid,
				'AND' => [
					['Assets.asset_type_id' => 9]
							]
			])
		->first();
		if(EMPTY($homefolder))
		{
			 $newhome = $this->Assets->newEntity();
			 $newhome->user_id = $thisuserid;
			 $newhome->asset_type_id = 9;
			 $newhome->name = $this->getRequest()->getAttribute('identity')?->username ?? 'user'.'\'s Home';
			 $newhome->description = 'Home';
			 if($this->Assets->save($newhome))
			 {
				$homefolder = $this->Assets->find()
						->where([
						'Assets.user_id' => $thisuserid,
						'AND' => [
							['Assets.asset_type_id' => 9]
									]
					])
				->first();
			 }
		}
		if(EMPTY($id))
		{
			$id = $homefolder->id;
		}
		if (!$this->request->is('ajax')) 
		{ 
			$assetid = $homefolder->id;
		}
		else
		{
			$assetid = $id;
		}
		$crumbs = $this->Assets->find('path', ['for' => $assetid]);
        $this->set('crumbs', $crumbs );

		$asset = $this->Assets->find()
		->where([
			'Assets.id' => $assetid
					])
		->contain(
			['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'FileAssets', 'DocumentAssets', 'MetaInfos']
			  		)
		->first();
        $this->set('asset', $homefolder );
    }
    
    /** / populates the west layout div of the browser
    // for now that is limited to the folder-tree dropdown accordion menu
    // when I add editing scripts, like image editing to create versions of an asset
    // and possibly video tools to create custom previews, or versions
    // i guess there are a lot of editing tools that we could add /**/
	public function westDiv($divtype = 'icon', $folderid = null)
	{
    	if(!EMPTY($this->request->getCookie('viewtype') AND EMPTY($viewtype) ))
    	{
    		$this->_viewtype = $this->request->getCookie('viewtype');
    	}
    	elseif( !EMPTY($viewtype) )
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype',$viewtype);
	    }
	    else
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype','icon');
    		$this->_viewtype = $this->request->getCookie('viewtype');
	    }
	    $this->set('viewtype', $this->_viewtype);
		$this->viewBuilder()->layout('ajax');
 		$thisuserid =$this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
		$home = $this->Assets->find()
				->where([
				'Assets.user_id' => $thisuserid,
				'AND' => [
					['Assets.asset_type_id' => 9]
							]
			])->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'FileAssets', 'DocumentAssets']
			  		)
		->first();
		if(EMPTY($home))
		{
			 $newhome = $this->Assets->newEntity();
			 $newhome->user_id = $thisuserid;
			 $newhome->asset_type_id = 9;
			 $newhome->name = 'Home';
			 $newhome->description = 'Home';
			 if($this->Assets->save($newhome))
			 {
				$home = $this->Assets->find()
						->where([
						'Assets.user_id' => $thisuserid,
						'AND' => [
							['Assets.asset_type_id' => 9]
									]
					])->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'FileAssets', 'DocumentAssets']
			  		)
				->first();
			 }
		}
		if(EMPTY($folderid))
		{
			$folderid = $home['id'];
		}
      	$folders = $this->Assets->find('threaded', [ 'keyField' => 'id', 'parentField' => 'parent_id'])->where([ 'Assets.user_id' => $thisuserid ,'Assets.asset_type_id IN' => [9,10] ])
      				->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'FileAssets', 'DocumentAssets']
			  		)->toArray();
      	$others = $this->Assets->find('threaded', [ 'keyField' => 'id', 'parentField' => 'parent_id'])->where([ 'Assets.user_id !=' => $thisuserid ,'Assets.asset_type_id IN' => [9,10] ])
      				->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'FileAssets', 'DocumentAssets']
			  		)->toArray();
  		$printedtreetry = $this->Assets->printTree($folders, '');
  		$printedtreeothers = $this->Assets->printTree($others, '');
		$this->set(compact('folders', 'printedtreetry', 'printedtreeothers', 'home', 'divtype'));
			}
	
	/* when an asset is selected, action options are displayed 
	//	here. when no asset is selected, it provides actions
	// that can be performed on the current directory being displayed
	// editing actions like save/undo/cancel 
	// /**/
	public function northButtons($fileid = null, $buttontype = null)
	{
    	if(!EMPTY($this->request->getCookie('viewtype') AND EMPTY($viewtype) ))
    	{
    		$this->_viewtype = $this->request->getCookie('viewtype');
    	}
    	elseif( !EMPTY($viewtype) )
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype',$viewtype);
	    }
	    else
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype','icon');
    		$this->_viewtype = $this->request->getCookie('viewtype');
	    }
	    $this->set('viewtype', $this->_viewtype);
		$thisuserid = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
		if(EMPTY($fileid))
		{ 
			$homefolder = $this->Assets->find()
					->where([
					'Assets.user_id' => $thisuserid,
					'AND' => [
						['Assets.asset_type_id' => 9]
								]
				])
			->first();
			if(EMPTY($homefolder))
			{
				 $newhome = $this->Assets->newEntity();
				 $newhome->user_id = $thisuserid;
				 $newhome->asset_type_id = 9;
				 $newhome->name = 'Home';
				 $newhome->description = 'Home';
				 if($this->Assets->save($newhome))
				 {
					$homefolder = $this->Assets->find()
							->where([
							'Assets.user_id' => $thisuserid,
							'AND' => [
								['Assets.asset_type_id' => 9]
										]
						])
					->first();
				 }
			}
			if(EMPTY($id))
			{
				$fileid = $homefolder->id;
			}
		}
		$parent = $this->Assets->find()
				->where( [
					['Assets.id' => $fileid]
				])->contain(
						['ParentAssets', 'AssetTypes']
			  		)
		->first();
		$pid = $parent->parent_id;
 
		$this->viewBuilder()->layout('ajax');
		$this->set(compact('buttontype','fileid', 'pid', 'parent'));
			}
	
	/* this generates the list of assets for display 
	// on the browsing area. large icons, small icons, and list are the options.
	// /**/
    public function assetList($viewtype = null, $folderid = null, $selectFuncNum=null)
    {
    	if(!EMPTY($this->request->getCookie('viewtype') AND EMPTY($viewtype) ))
    	{
    		$this->_viewtype = $this->request->getCookie('viewtype');
    	}
    	elseif( !EMPTY($viewtype) )
    	{
    		$this->_viewtype = $viewtype;
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype',$this->_viewtype);
	    }
	    else
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype','icon');
    		$this->_viewtype = $this->request->getCookie('viewtype');
	    }
	    $this->set('viewtype', $this->_viewtype);
		$this->viewBuilder()->layout('ajax');
		 $thisuserid = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
		$home = $this->Assets->find()
				->where([
				'Assets.user_id' => $thisuserid,
				'AND' => [
					['Assets.asset_type_id' => 9]
							]
			])->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'AssetLink.Assets.ImageAssets', 'FileAssets', 'ImageAssets', 'MediaAssets', 'DocumentAssets', 'CollectedAssets']
			  		)
		->first();
		if(EMPTY($home))
		{
			 $newhome = $this->Assets->newEntity();
			 $newhome->user_id = $thisuserid;
			 $newhome->asset_type_id = 9;
			 $newhome->name = 'Home';
			 $newhome->description = 'Home';
			 if($this->Assets->save($newhome))
			 {
				$home = $this->Assets->find()
						->where([
						'Assets.user_id' => $thisuserid,
						'AND' => [
							['Assets.asset_type_id' => 9]
									]
					])->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'AssetLink.Assets.ImageAssets', 'FileAssets', 'ImageAssets', 'MediaAssets', 'CollectedAssets']
			  		)
				->first();
			 }
		}
		if(EMPTY($folderid))
		{
			$folderid = $home['id'];
		}

        $asset = $this->Assets->find()->where([ 'Assets.id' => $folderid])
        		->contain( ['ParentAssets','ChildAssets', 'AssetTypes', 'Users', 'AssetLink.Assets.ImageAssets', 'FileAssets', 'ImageAssets', 'MediaAssets', 'DocumentAssets', 'CollectedAssets'])->first();
        
		$collected_ids = [];
		foreach($asset->collected_assets as $thiscollected)
		{
			if($thiscollected->collection_type == 'sylink')
			{
				$collected_ids[] = $thiscollected->child_asset_id;
			}
		}  
		foreach($asset->child_assets as $thiscollected)
		{ 
			if($thiscollected->asset_type_id !== 9 && $thiscollected->asset_type_id !== 10 )
			{
				$collected_ids[] = $thiscollected->id; 
			}
		}
        $assets = $this->Assets->find('collected', [
					'collected_ids' => $collected_ids
			])
        		->contain( ['ParentAssets', 'AssetTypes', 'Users', 'AssetLink.Assets.FileAssets', 'AssetLink.Assets.ImageAssets', 'AssetLink.Assets.MediaAssets', 'AssetLink.Assets.DocumentAssets', 'FileAssets', 'ImageAssets', 'MediaAssets', 'DocumentAssets', 'CollectedAssets']);
        
		$crumbs = $this->Assets->find('path', ['for' => $folderid]);
        $this->set('crumbs', $crumbs );

        $assets = $this->paginate($assets);		
        $this->set(compact('assets', 'folderid'));
		    }
    
    // /* 
    //	search form
    // /**/
    public function eastSearch($viewtype = null)
    {
    	if(!EMPTY($this->request->getCookie('viewtype') AND EMPTY($viewtype) ))
    	{
    		$this->_viewtype = $this->request->getCookie('viewtype');
    	}
    	elseif( !EMPTY($viewtype) )
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype',$viewtype);
	    }
	    else
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype','icon');
    		$this->_viewtype = $this->request->getCookie('viewtype');
	    }
	    $this->set('viewtype', $this->_viewtype);
		$this->viewBuilder()->layout('ajax');
        $asstypes = $this->Assets->AssetTypes->find('list');
        $this->set(compact('asstypes', 'viewtype'));
		    }
    
    /** // uploading tools
    //	drag and drop box
    //	add button, 
    // after selecting all the files, press the start upload button
    // /**/
    public function dropDiv($id = null)
    {
    	if(!EMPTY($this->request->getCookie('viewtype') AND EMPTY($viewtype) ))
    	{
    		$this->_viewtype = $this->request->getCookie('viewtype');
    	}
    	elseif( !EMPTY($viewtype) )
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype',$viewtype);
	    }
	    else
    	{
	    	// CakePHP5-TODO: use response->withCookie() instead: Cookie.write('viewtype','icon');
    		$this->_viewtype = $this->request->getCookie('viewtype');
	    }
	    $this->set('viewtype', $this->_viewtype);
  		$thisuserid = $this->getRequest()->getAttribute('identity')?->getIdentifier() ?? null;
		$homefolder = $this->Assets->find()
				->where([
				'Assets.user_id' => $thisuserid,
				'AND' => [
					['Assets.asset_type_id' => 9]
							]
			])
		->first();
		if(EMPTY($homefolder))
		{
			 $newhome = $this->Assets->newEntity();
			 $newhome->user_id = $thisuserid;
			 $newhome->asset_type_id = 9;
			 $newhome->name = 'Home';
			 $newhome->description = 'Home';
			 if($this->Assets->save($newhome))
			 {
				$homefolder = $this->Assets->find()
						->where([
						'Assets.user_id' => $thisuserid,
						'AND' => [
							['Assets.asset_type_id' => 9]
									]
					])
				->first();
			 }
		}
		if(EMPTY($id))
		{
			$id = $homefolder->id;
		}
		if (!$this->request->is('ajax')) 
		{ 
			$assetid = $homefolder->id;
		}
		else
		{
			$assetid = $id;
		}

		$asset = $this->Assets->find()
		->where([
			'Assets.id' => $assetid
					])
		->contain(
			['ParentAssets', 'Users', 'AssetTypes', 'ChildAssets', 'FileAssets', 'DocumentAssets']
			  		)
		->first();
        $this->set('asset', $homefolder );
                 
    }
	
	
	public function flexsave()
	{
		$this->autoRender = false; 
		if(!EMPTY($this->request->getData()['id']))
		{
			$id = $this->request->getData()['id'];
	        $asset = $this->Assets->get($id);
		}
		else
		{
	        $asset = $this->Assets->newEntity();
	    }
	    $asset = $this->Assets->patchEntity($asset, $this->request->getData());
		 if ($this->Assets->save($asset))
		 {
			$response = $asset;
		 }
		 else
		 {
			$response = 0;
		 }
		 
		if ($this->request->is('ajax')) 
		{
			$this->viewBuilder()->layout('ajax');
		}
        	}
    // /* 
    //	Just the name of the Asset
    // /**/
    public function assName($id = null)
    {
        $asset = $this->Assets->get($id, [
            'fields' => ['Assets.name']
        ]);

        $this->set('asset', $asset);
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
    }
	public function getDamThumbs($id = null, $assettype = null)
	{
        if(!EMPTY($this->request->getQuery('id')) && EMPTY($id) )
        {
        	$id = $this->request->getQuery('id');
        }
        if(!EMPTY($this->request->getQuery('assettype')) && EMPTY($assettype) )
        {
        	$assettype = $this->request->getQuery('assettype');
        }
        $asset = $this->Assets->get($id, [
            'contain' => ['CollectedAssets', 'AssetTypes', 'ImageAssets', 'FileAssets', 'MediaAssets', 'DocumentAssets', 'DataBlobs']
        ]);		
	 	/** /
 		if(!EMPTY($passet->image_assets)){ $asset = $passet->image_assets; }
 		elseif(!EMPTY($passet->media_assets)){ $asset = $passet->media_assets; }
 		else{ $asset = []; }
 		/**/
        $this->set(compact('asset', 'assettype'));
		// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
	}

	public function getDamUrls($id = null, $assettype = null)
	{
        if(!EMPTY($this->request->getQuery('id')) && EMPTY($id) )
        {
        	$id = $this->request->getQuery('id');
        }
        if(!EMPTY($this->request->getQuery('assettype')) && EMPTY($assettype) )
        {
        	$assettype = $this->request->getQuery('assettype');
        }
        $asset = $this->Assets->get($id, [
            'contain' => ['CollectedAssets', 'AssetTypes', 'ImageAssets', 'FileAssets', 'MediaAssets', 'DocumentAssets', 'DataBlobs']
        ]);		
	 	/** /
 		if(!EMPTY($passet->image_assets)){ $asset = $passet->image_assets; }
 		elseif(!EMPTY($passet->media_assets)){ $asset = $passet->media_assets; }
 		else{ $asset = []; }
 		/**/
        $this->set(compact('asset', 'assettype'));
		// CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'asset' already set
	}

}
