<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;

/**
 * ClassificationCategories Controller
 *
 * @property \LanguageDictionary\Model\Table\ClassificationCategoriesTable $ClassificationCategories
 *
 * @method \LanguageDictionary\Model\Entity\ClassificationCategory[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ClassificationCategoriesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['ParentClassificationCategories']
        ];
		//$this->ClassificationCategories->recover();
        $classificationCategories = $this->paginate($this->ClassificationCategories);

        $this->set(compact('classificationCategories'));
    }

    /**
     * View method
     *
     * @param string|null $id Classification Category id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $classificationCategory = $this->ClassificationCategories->get($id, [
            'contain' => ['ParentClassificationCategories', 'Senses', 'ChildClassificationCategories']
        ]);

        $this->set('classificationCategory', $classificationCategory);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $classificationCategory = $this->ClassificationCategories->newEntity();
        if ($this->request->is('post')) {
            $classificationCategory = $this->ClassificationCategories->patchEntity($classificationCategory, $this->request->getData());
            if ($this->ClassificationCategories->save($classificationCategory)) {
                $this->Flash->success(__('The classification category has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The classification category could not be saved. Please, try again.'));
        }
        $parentClassificationCategories = $this->ClassificationCategories->ParentClassificationCategories->find('list', ['limit' => 200]);
        $senses = $this->ClassificationCategories->Senses->find('list', ['limit' => 200]);
        $this->set(compact('classificationCategory', 'parentClassificationCategories', 'senses'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Classification Category id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $classificationCategory = $this->ClassificationCategories->get($id, [
            'contain' => ['Senses']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $classificationCategory = $this->ClassificationCategories->patchEntity($classificationCategory, $this->request->getData());
            if ($this->ClassificationCategories->save($classificationCategory)) {
                $this->Flash->success(__('The classification category has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The classification category could not be saved. Please, try again.'));
        }
        $parentClassificationCategories = $this->ClassificationCategories->ParentClassificationCategories->find('list', ['limit' => 200]);
        $senses = $this->ClassificationCategories->Senses->find('list', ['limit' => 200]);
        $this->set(compact('classificationCategory', 'parentClassificationCategories', 'senses'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Classification Category id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $classificationCategory = $this->ClassificationCategories->get($id);
        if ($this->ClassificationCategories->delete($classificationCategory)) {
            $this->Flash->success(__('The classification category has been deleted.'));
        } else {
            $this->Flash->error(__('The classification category could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
