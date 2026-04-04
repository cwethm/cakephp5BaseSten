<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;
use Cake\Event\Event;

/**
 * Senses Controller
 *
 * @property \LanguageDictionary\Model\Table\SensesTable $Senses
 *
 * @method \LanguageDictionary\Model\Entity\Sense[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class SensesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['LexicalEntries'],
        ];
        $senses = $this->paginate($this->Senses);

        $this->set(compact('senses'));
    }

    /**
     * View method
     *
     * @param string|null $id Sense id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $sense = $this->Senses->get($id, [
            'contain' => ['LexicalEntries', 'ClassificationCategories', 'LinguisticDescriptions'],
        ]);

        $this->set('sense', $sense);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $sense = $this->Senses->newEntity();
        if ($this->request->is('post')) {
            $sense = $this->Senses->patchEntity($sense, $this->request->getData());
            if ($this->Senses->save($sense)) {
                $this->Flash->success(__('The sense has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The sense could not be saved. Please, try again.'));
        }
        $lexicalEntries = $this->Senses->LexicalEntries->find('list', ['limit' => 200]);
        $classificationCategories = $this->Senses->ClassificationCategories->find('list', ['limit' => 200]);
        $this->set(compact('sense', 'lexicalEntries', 'classificationCategories'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Sense id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null, $renderview = "")
    {
        $sense = $this->Senses->get($id, [
            'contain' => ['ClassificationCategories']
        ]);
		$formdata =  $this->request->getData();	
		unset($formdata['slug']);
		unset($formdata['definition']);
		unset($formdata['classification_categories']);
        if ($this->request->is(['patch', 'post', 'put'])) {
			$status = 403;
			$msg = null;
			$errors = false;
            $sense = $this->Senses->patchEntity($sense, $this->request->getData());
            if ($this->Senses->save($sense, ['checkRules' => false])) {
				$status = 200;
                $this->Flash->success(__('The sense has been saved.'));

				$sensed = $this->Senses->get($id, [
					'contain' => ['ClassificationCategories']
				]);
				$sense = $sensed;
                //return $this->redirect(['action' => 'index']);
            }
			else
			{
				$sense = $sense;
				$msg = "failed";
				$status = 500;
				$errors = true;
				$this->Flash->error(__('The sense could not be saved. Please, try again.'));
			}
			$classificationCategoriesTree = $this->Senses->ClassificationCategories->find('threaded', [ 'keyField' => 'id', 'parentField' => 'parent_id'])->where([ 'ClassificationCategories.name !=' => '' ])
						->contain(
							['ParentClassificationCategories', 'ChildClassificationCategories', 
								'Senses'
							])
						->toArray();
			$printedtreetry = $this->Senses->ClassificationCategories->printTree($classificationCategoriesTree, '', ['lexical_entry_id'=>$sense->lexical_entry_id]);
			/**/
			$classificationCategories = $this->Senses->ClassificationCategories->find('all')
			->map(function ($value, $key) {
				return [
					'value' => $value->id,
					'text' => $value->name,
					'data-parent-id' => $value->parent_id
				];
			})->toArray();
			/**/
			$lexicalEntries = $this->Senses->LexicalEntries->find('list', ['limit' => 200]);
			$this->set(compact('sense', 'lexicalEntries', 'classificationCategories', 'printedtreetry', 'formdata'));
			if ($this->request->is('ajax')) 
			{
				if(!EMPTY($renderview))
				{
					$this->render('Element/words/'.$renderview);
				}
				else
				{
					$this->render('LanguageDictionary.Senses/ajax/edit');
				}
				$this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  '_serialize' => ['status', 'message', 'errors']
				]);
			}
        }
        $this->set(compact('sense'));
    }


    /**
     * Delete method
     *
     * @param string|null $id Sense id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $sense = $this->Senses->get($id);
        if ($this->Senses->delete($sense)) {
            $this->Flash->success(__('The sense has been deleted.'));
        } else {
            $this->Flash->error(__('The sense could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
