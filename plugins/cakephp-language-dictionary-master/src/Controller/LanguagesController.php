<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;

/**
 * Languages Controller
 *
 * @property \LanguageDictionary\Model\Table\LanguagesTable $Languages
 *
 * @method \LanguageDictionary\Model\Entity\Language[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class LanguagesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $languages = $this->paginate($this->Languages);

        $this->set(compact('languages'));
    }

    /**
     * View method
     *
     * @param string|null $id Language id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $language = $this->Languages->get($id, [
            'contain' => ['Dictionaries', 'Forms']
        ]);

        $this->set('language', $language);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $language = $this->Languages->newEntity();
        if ($this->request->is('post')) {
			$status = 403;
			$msg = null;
			$errors = false;
            $language = $this->Languages->patchEntity($language, $this->request->getData());
            if ($this->Languages->save($language)) {
                $this->Flash->success(__('The language has been saved.'));
				$language = $this->Languages->find('all')->where(['Languages.id'=>$language->id])->first();
				$status = 200;
				$msg = 'successfully added'; 
                //return $this->redirect(['action' => 'index']);
            }
			else
			{
				$status = 500;
				$msg = 'failed to add';
				$errors = true;
				$this->Flash->error(__('The language could not be saved. Please, try again.'));
			}
        }
        $dictionaries = $this->Languages->Dictionaries->find('list', ['limit' => 200]);
        $this->set(compact('language', 'dictionaries'));
		if($this->getRequest()->is('ajax')) {
			$this->viewBuilder()->setLayout('ajax'); 
			  $this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  '_serialize' => ['status', 'message', 'errors']
			  ]);
			$this->render('LanguageDictionary.Languages/ajax/add');
		} 
    }

    /**
     * Edit method
     *
     * @param string|null $id Language id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $language = $this->Languages->get($id, [
            'contain' => ['Dictionaries']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $language = $this->Languages->patchEntity($language, $this->request->getData());
            if ($this->Languages->save($language)) {
                $this->Flash->success(__('The language has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The language could not be saved. Please, try again.'));
        }
        $dictionaries = $this->Languages->Dictionaries->find('list', ['limit' => 200]);
        $this->set(compact('language', 'dictionaries'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Language id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $language = $this->Languages->get($id);
        if ($this->Languages->delete($language)) {
            $this->Flash->success(__('The language has been deleted.'));
        } else {
            $this->Flash->error(__('The language could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
