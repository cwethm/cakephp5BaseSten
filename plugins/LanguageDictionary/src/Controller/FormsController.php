<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;
use Cake\Event\Event;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Collection\Collection;
use Cake\Event\EventInterface;
use Cake\Http\Exception\BadRequestException;

use App\Form\SearchForm;
/**
 * Forms Controller
 *
 * @property \LanguageDictionary\Model\Table\FormsTable $Forms
 *
 * @method \LanguageDictionary\Model\Entity\Form[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class FormsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        // CakePHP5: loadModel() removed - use $this->fetchTable() instead
        // $this->Languages = $this->fetchTable('LanguageDictionary.Languages');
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
        
        if ($this->request->is('ajax')) {
            $this->getRequest()->getSession()->delete('_csrfToken'); // Disable CSRF for this AJAX request
        }
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['LexicalEntries', 'Languages'],
        ];
        $forms = $this->paginate($this->Forms);

        $this->set(compact('forms'));
    }

    /**
     * View method
     *
     * @param string|null $id Form id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $form = $this->Forms->get($id, [
            'contain' => ['LexicalEntries', 'Languages', 'LinguisticDescriptions'],
        ]);

        $this->set('form', $form);
    }

 /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add($id= null, $canonical=null, $appendtable = null)
    {
		if(!EMPTY($appendtable))
		{
			$appendtable = urldecode($appendtable); 
		}
		$getFormData = $this->request->getData();
		if(!EMPTY($getFormData['id']))
		{
            $getFormData['lexical_entry_id'] = $getFormData['id'];
			unset($getFormData['id']);
		}
        $form = $this->Forms->newEntity($getFormData, ['contain' => ['Languages', 'LexicalEntries'], 'associated' => ['Languages', 'LexicalEntries']]);
        if ($this->request->is('post')) {
			$status = 403;
			$msg = null;
			$errors = false;
//            $form = $this->Forms->patchEntity($form, $getFormData);
            if ($result = $this->Forms->save($form)) {
				 $form = $this->Forms->get($form->id, ['contain' => ['Languages', 'LexicalEntries'], 'associated' => ['Languages', 'LexicalEntries']]);
				
			    //$ld_row = $this->LinguisticDescriptions->get($result->id, ['contain' =>['Forms','LemonAttributes','Sounds','LexicalEntries'] ]); 
                $this->Flash->success(__('The form has been saved.'));
				$status = 200;
				$msg = "saved";
				//$this->set(compact('ld_row'));
                //return $this->redirect($this->referer());
            }
			else
			{
				$this->Flash->error(__('The form could not be added. Please, try again.'));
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
//        $linguisticDescriptions = $this->Forms->LinguisticDescriptions->find('list', ['limit' => 200]);
//        $lemonAttributes = $this->LinguisticDescriptions->LemonAttributes->find('list', ['limit' => 200]);
//        $new_attribute = $this->LinguisticDescriptions->LemonAttributes->find('all')->where(['id'=>$linguisticDescription->lemon_attribute_id])->first();
        $this->set(compact('form', 'appendtable'));
			if ($this->request->is('ajax')) 
			{
			$this->viewBuilder()->disableAutoLayout();
			$this->viewBuilder()->setClassName('Ajax'); 
//			$this->render($template_name);
			}
    }

    /**
     * Edit method
     *
     * @param string|null $id Form id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $form = $this->Forms->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $form = $this->Forms->patchEntity($form, $this->request->getData());
            if ($this->Forms->save($form)) {
                $this->Flash->success(__('The form has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The form could not be saved. Please, try again.'));
        }
        $lexicalEntries = $this->Forms->LexicalEntries->find('list', ['limit' => 200]);
        $languages = $this->Forms->Languages->find('list', ['limit' => 200]);
        $this->set(compact('form', 'lexicalEntries', 'languages'));
    }
    /**
     * ajaxSave method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function ajaxSave($id = null)
    {
		if ($this->request->is('ajax')) 
		{
	            $status = 403;
	            $msg = null;
	            $errors = false;
            $form = $this->Forms->get($id, [
                'contain' => ['LinguisticDescriptions','LinguisticDescriptions.LemonAttributes', 'lexicalEntries', 'languages']
            ]);

            $this->set([
              'status' => $status,
              'message' => $msg,
              'errors' => $errors,
              ]); 
			$this->viewBuilder()->disableAutoLayout();
			$this->viewBuilder()->setClassName('Ajax'); 
            if ($this->request->is('post')) {
                $form = $this->Forms->patchEntity($form, $this->request->getData());
                if ($form = $this->Forms->save($form)) {
		            $form = $this->Forms->find('all')->where(['id'=>$form->id])->contain(['LinguisticDescriptions','LinguisticDescriptions.LemonAttributes'])->first();
                    $this->Flash->success(__('The form has been saved.'));

		            $status = 200;
		            $msg = "saved";
                }
	            else
	            {
		            $status = 500;
		            $msg = "faied";
		            $errors = true;
		            $this->Flash->error(__('The form could not be saved. Please, try again.'));
	            }
            }
            $this->set(compact('form'));
		}
    }
    /**
     * Delete method
     *
     * @param string|null $id Form id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $form = $this->Forms->get($id);
        if ($this->Forms->delete($form)) {
            $this->Flash->success(__('The form has been deleted.'));
        } else {
            $this->Flash->error(__('The form could not be deleted. Please, try again.'));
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
			  
        $form = $this->Forms->get($id);
        if ($this->Forms->delete($form)) {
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
     public function addQueryStringForm()
    {
        $this->request->allowMethod(['post']);
        $form = $this->Forms->newEntity($this->request->getData(),['associated'=>['Languages']]);

        if ($this->request->is('ajax')) {  // Ensure it's an AJAX request
            // $form = $this->Forms->patchEntity($form, $this->request->getData(), ['associated'=>['Languages']]);

            if ($savedform = $this->Forms->save($form)) {    
                $updatedForm = $this->Forms->get($savedform->id, ['contain' => ['Languages']]);
                // Return JSON response with the new form data
                return $this->response->withType('application/json')
                                      ->withStringBody(json_encode([
                                          'success' => true,
                                          'form' => [
                                              'id' => $updatedForm->id,
                                              'written_representation' => $updatedForm->written_representation,
                                              'language_id' => $updatedForm->language_id,
                                              'language_name' => $updatedForm->language->name,
                                              'form_type' => $updatedForm->form_type,
                                              'lexical_entry_id' => $updatedForm->lexical_entry_id,
                                              'created' => $updatedForm->created->format('Y-m-d')
                                          ]
                                      ]));
            } else {
                // Return failure response
                return $this->response->withType('application/json')
                                      ->withStringBody(json_encode(['success' => false]));
            }
        } else {
            throw new BadRequestException('Invalid request');
        }
    }
    // In FormsController.php
    public function deleteQueryStringForm($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);  // Allow only POST and DELETE methods

        $form = $this->Forms->get($id);

        if ($this->Forms->delete($form)) {
            $response = ['success' => true];
        } else {
            $response = ['success' => false];
        }

        return $this->response->withType('application/json')
                              ->withStringBody(json_encode($response));
    }
/*
 * editQueryStringForm AJAX save and return saved row data
 */
public function editQueryStringForm($id)
{
    // Ensure the request is AJAX
    if (!$this->request->is('ajax')) {
        throw new BadRequestException(__('Invalid request type.'));
    }

    // Load the QueryStringForms table if not already done
    $queryStringForm = $this->Forms->get($id, [
        'contain' => ['Languages']  // Include associated Languages for editing
    ]);

    if ($this->request->is(['post', 'put'])) {
        // Patch entity with request data, including associated Language
        $queryStringForm = $this->Forms->patchEntity($queryStringForm, $this->request->getData(), [
            'associated' => ['Languages']
        ]);

        // Attempt to save the record with associated language
        if ($this->Forms->save($queryStringForm)) {
            // Reload the saved form entity with updated associated data
            $updatedForm = $this->Forms->get($id, ['contain' => ['Languages']]);

            // Prepare the response data with updated form and language details
            return $this->response->withType('application/json')
                          ->withStringBody(json_encode([
                              'success' => true,
                              'form' => [
                                  'id' => $updatedForm->id,
                                  'written_representation' => $updatedForm->written_representation,
                                  'language_id' => $updatedForm->language_id,
                                  'language_name' => $updatedForm->language->name ?? '',  // Updated associated language name
                                  'form_type' => $updatedForm->form_type,
                                  'lexical_entry_id' => $updatedForm->lexical_entry_id,
                                  'created' => $updatedForm->created->format('Y-m-d')
                              ]
                          ]));
        } else {
            // Return failure response with validation errors
            return $this->response->withType('application/json')
                                  ->withStringBody(json_encode([
                                      'success' => false,
                                      'errors' => $queryStringForm->getErrors()
                                  ]));
        }
    } else {
        throw new BadRequestException(__('Invalid request method.'));
    }
}

public function bulkDeleteQueryStringForms()
{
    $this->request->allowMethod(['post']);

    $ids = $this->request->getData('ids');
    if (empty($ids)) {
        return $this->response->withType('application/json')
                              ->withStringBody(json_encode(['success' => false, 'message' => 'No IDs provided.']));
    }

    $query = $this->Forms->deleteAll(['id IN' => $ids]);

    return $this->response->withType('application/json')
                          ->withStringBody(json_encode(['success' => true]));
}


}
