<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;
use Cake\Event\Event;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Collection\Collection;

use App\Form\SearchForm;

/**
 * LinguisticDescriptions Controller
 *
 * @property \LanguageDictionary\Model\Table\LinguisticDescriptionsTable $LinguisticDescriptions
 *
 * @method \LanguageDictionary\Model\Entity\LinguisticDescription[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class LinguisticDescriptionsController extends AppController
{

    public function initialize(): void
    {
        parent::initialize();
        // CakePHP5-TODO: Usermgmt.Search not yet available - ->loadComponent('Usermgmt.Search'); 
        $this->loadComponent('Paginator');
   		// CakePHP5-TODO: LanguageTool component not yet available - ->loadComponent('LanguageTool');
        //
    }
    public function beforeFilter(CakeventventInterface $event)
    {
        parent::beforeFilter($event);
       // // CakePHP5: SecurityComponent removed - $this->Security->setConfig('unlockedActions', ['index']);
        // CakePHP5: SecurityComponent removed - $this->Security->setConfig('validatePost', false);
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Forms', 'LemonAttributes']
        ];
        $linguisticDescriptions = $this->paginate($this->LinguisticDescriptions);

        $this->set(compact('linguisticDescriptions'));
    }

    /**
     * View method
     *
     * @param string|null $id Linguistic Description id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $linguisticDescription = $this->LinguisticDescriptions->get($id, [
            'contain' => ['Forms', 'LemonAttributes']
        ]);

        $this->set('linguisticDescription', $linguisticDescription);
    }


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add($id= null, $appendtable = null)
    {
		if(!EMPTY($appendtable))
		{
			$appendtable = urldecode($appendtable); 
		}
		$getFormData = $this->request->getData();
		if(!EMPTY($getFormData['sentence-usage']))
		{
			$template_name = "add_sentence";
			unset($getFormData['sentence-usage']);
		}
		else
		{
			$template_name = "add_row";
		}
		if(!EMPTY($getFormData['id']))
		{
            $getFormData['lexical_entry_id'] = $getFormData['id'];
			unset($getFormData['id']);
		}
        $linguisticDescription = $this->LinguisticDescriptions->newEntity([
            'contain' => ['Forms','LemonAttributes','Sounds','LexicalEntries','LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm','LexicalEntries.Sounds','LexicalEntries.Sounds.MediaAssets'],
            'associated' => ['Forms','LemonAttributes','Sounds','LexicalEntries','LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm','LexicalEntries.Sounds','LexicalEntries.Sounds.MediaAssets']
        ]);
        if ($this->request->is('post')) {
			$status = 403;
			$msg = null;
			$errors = false;
            $linguisticDescription = $this->LinguisticDescriptions->patchEntity($linguisticDescription, $getFormData);
            if ($linguisticDescription = $this->LinguisticDescriptions->save($linguisticDescription)) {
				 $ld_result = $this->LinguisticDescriptions->find('all')->where(['LinguisticDescriptions.id'=>$linguisticDescription->id])->contain(['Forms','LemonAttributes','Sounds','LexicalEntries','LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm','LexicalEntries.Sounds','LexicalEntries.Sounds.MediaAssets'])->first();
				//$linguisticDescription = $ld_result; 
			//$ld_row = $this->LinguisticDescriptions->get($result->id, ['contain' =>['Forms','LemonAttributes','Sounds','LexicalEntries'] ]); 
                $this->Flash->success(__('The linguistic description has been saved.'));
				$status = 200;
				$msg = "saved";
				//$this->set(compact('ld_row'));
                //return $this->redirect($this->referer());
            }
			else
			{
				$this->Flash->error(__('The linguistic description could not be saved. Please, try again.'));
				$status = 500;
				$msg = "failed";
				$errors = true;
			}
			  $this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  ]); 
		}
		$soundlist = [];
		if(!EMPTY($linguisticDescription->lexical_entry->sounds))
		{
			foreach($linguisticDescription->lexical_entry->sounds as $thissound)
			{
				$soundlist[] = ['value'=>$thissound->id,'text'=>$thissound->name];
			}
		}
        $forms = $this->LinguisticDescriptions->Forms->find('list', ['limit' => 200]);
        $lemonAttributes = $this->LinguisticDescriptions->LemonAttributes->find('list', ['limit' => 200]);
        $new_attribute = $this->LinguisticDescriptions->LemonAttributes->find('all')->where(['LemonAttributes.id'=> $linguisticDescription->lemon_attribute_id ])->first();
        $this->set(compact('linguisticDescription', 'forms', 'lemonAttributes', 'new_attribute','soundlist','appendtable'));
			if ($this->request->is('ajax')) 
			{
			$this->viewBuilder()->disableAutoLayout();
			$this->viewBuilder()->setClassName('Ajax'); 
			$this->render($template_name);
			}
    }

    /**
     * Edit method
     *
     * @param string|null $id Linguistic Description id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null, $appendtable = null)
    {
		if(!EMPTY($appendtable))
		{
			$appendtable = urldecode($appendtable); 
		}
		$getFormData = $this->request->getData();
		if(!EMPTY($getFormData['sentence-usage']))
		{
			$template_name = "edit_sentence";
			unset($getFormData['sentence-usage']);
		}
		if(!EMPTY($getFormData['pk']))
		{
			$id = $getFormData['pk'];
		}
		/** /
        $linguisticDescription = $this->LinguisticDescriptions->get($id, [
            'contain' => ['LemonAttributes','Sounds','LexicalEntries','LexicalEntries.Sounds','LexicalEntries.Sounds.MediaAssets']
        ]);
		/**/ 
$linguisticDescription = $this->LinguisticDescriptions->get($id, [
    'contain' => ['LemonAttributes','Sounds']
]);
        if ($this->request->is(['patch', 'post', 'put'])) {
			$status = 403;
			$msg = null;
			$errors = false;
            $linguisticDescription = $this->LinguisticDescriptions->patchEntity($linguisticDescription, $getFormData);
            if ($this->LinguisticDescriptions->save($linguisticDescription)) {
                $this->Flash->success(__('The linguistic description has been saved.'));
				/** /
				$linguisticDescription = $this->LinguisticDescriptions->find('all')->where(['LinguisticDescriptions.id'=>$id])->contain(['LemonAttributes','Sounds','LexicalEntries','LexicalEntries.Sounds','LexicalEntries.Sounds.MediaAssets'])->first();
				/**/
				$status = 200;
				$msg = "saved";
				$errors = false;

               // return $this->redirect(['action' => 'index']);
            }
			else
			{
				$this->Flash->error(__('The linguistic description could not be saved. Please, try again.'));
				$status = 500;
				$msg = "failed";
				$errors = true;
			}
			  $this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  ]);
        }
		$soundlist = [];
		if(!EMPTY($linguisticDescription->lexical_entry->sounds))
		{
			foreach($linguisticDescription->lexical_entry->sounds as $thissound)
			{
				$soundlist[] = ['value'=>$thissound->id,'text'=>$thissound->name];
			}
		}
        $forms = $this->LinguisticDescriptions->Forms->find('list', ['limit' => 200]);
        $lemonAttributes = $this->LinguisticDescriptions->LemonAttributes->find('list', ['limit' => 200]);
		$this->set(compact('linguisticDescription', 'forms', 'lemonAttributes','soundlist','appendtable'));
		if ($this->request->is('ajax')) 
		{
			$this->viewBuilder()->disableAutoLayout();
			$this->viewBuilder()->setClassName('Ajax'); 
			if(!EMPTY($template_name))
			{
				$this->render($template_name);
			}
		}
    }

    /**
     * Delete method
     *
     * @param string|null $id Linguistic Description id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $linguisticDescription = $this->LinguisticDescriptions->get($id);
        if ($this->LinguisticDescriptions->delete($linguisticDescription)) {
            $this->Flash->success(__('The linguistic description has been deleted.'));
        } else {
            $this->Flash->error(__('The linguistic description could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
	/** /
	/* function that connects with generic javascript delete function
	/**/
    public function ajaxDelete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
			$status = 403;
			$msg = null;
			$errors = false;
			  
        $linguisticDescription = $this->LinguisticDescriptions->get($id);
        if ($this->LinguisticDescriptions->delete($linguisticDescription)) {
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
				  ]); 
		}
		else
		{
			return $this->redirect(  $this->referer() );
		}
    }
}
