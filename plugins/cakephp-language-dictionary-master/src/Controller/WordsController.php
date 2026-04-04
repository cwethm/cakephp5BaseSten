<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;

/**
 * Words Controller
 *
 * @property \LanguageDictionary\Model\Table\WordsTable $Words
 *
 * @method \LanguageDictionary\Model\Entity\Word[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class WordsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [  
			'limit' => 253, 
        ];
        $words =  $this->Words->find('all')->where(['Words.canonical_form !='=>'', 'Words.modified >' => '2020-01-01 00:00:00'])->contain(['Attachments', 'Attachments.Assets', 'Attachments.Assets.AssetTypes', 'Attachments.Assets.MediaAssets', 'Attachments.Assets.ImageAssets', 'FlexFields', 'FlexTraFields', 'ExampleSentences', 'FlexForms', 'TertiarySynonyms', 'CanonicalSynonym', 'TranslateableAsSynonym','LexicalEntries', 'LexicalEntries.SampleSentences','LexicalEntries.SampleSentences.LemonAttributes', 'LexicalEntries.Sense','LexicalEntries.Sense.LinguisticDescriptions', 'LexicalEntries.Attachments.Assets', 'LexicalEntries.Attachments.Assets.AssetTypes', 'LexicalEntries.Attachments.Assets.MediaAssets', 'LexicalEntries.Attachments.Assets.ImageAssets', 'LexicalEntries.LinguisticDescriptions','LexicalEntries.LinguisticDescriptions.LemonAttributes', 'LexicalEntries.Forms', 'LexicalEntries.Forms.LinguisticDescriptions'])->distinct('Words.id'); 
        $words = $this->paginate($words); 
        $this->set(compact('words'));
    }
    /**
     * import words to lexical_entries method
     *
     * @return \Cake\Http\Response|null
     */
    public function importEntries()
    {
		$entryTable = TableRegistry::getTableLocator()->get('LexicalEntries');
        $entries = $entryTable->find('all')->select(['LexicalEntries.id']);
        $words = $this->Words->find('all')->where(['Words.id NOT IN'=>$entries])->contain(['FlexFields', 'Synonyms', 'Attachments', 'Attachments.Assets'])->limit(1500);
		$entriesMsg = [];
		foreach($words as $word)
		{
			if( !EMPTY($word->canonical_form))
			{
				$entriesMsg[] = $this->Words->importEntries($word);
			}
		}
        $this->set(compact('entriesMsg'));
    }

    /**
     * View method
     *
     * @param string|null $id Word id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $word = $this->Words->get($id, [
            'contain' => ['Dictionaries', 'Users', 'FlexFields', 'ExampleSentences', 'FlexForms', 'Synonyms', 'CanonicalSynonym', 'TranslateableAsSynonym']
        ]);

        $this->set('word', $word);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $word = $this->Words->newEntity();
        if ($this->request->is('post')) {
            $word = $this->Words->patchEntity($word, $this->request->getData());
            if ($this->Words->save($word)) {
                $this->Flash->success(__('The word has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The word could not be saved. Please, try again.'));
        }
        $dictionaries = $this->Words->Dictionaries->find('list', ['limit' => 200]);
        $users = $this->Words->Users->find('list', ['limit' => 200]);
        $teamTaskItems = $this->Words->TeamTaskItems->find('list', ['limit' => 200]);
        $this->set(compact('word', 'dictionaries', 'users', 'teamTaskItems'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Word id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $word = $this->Words->get($id, [
            'contain' => ['TeamTaskItems']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $word = $this->Words->patchEntity($word, $this->request->getData());
            if ($this->Words->save($word)) {
                $this->Flash->success(__('The word has been saved.'));

                //return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The word could not be saved. Please, try again.'));
        }
        $dictionaries = $this->Words->Dictionaries->find('list', ['limit' => 200]);
        $users = $this->Words->Users->find('list', ['limit' => 200]);
        $teamTaskItems = $this->Words->TeamTaskItems->find('list', ['limit' => 200]);
        $this->set(compact('word', 'dictionaries', 'users', 'teamTaskItems'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Word id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $word = $this->Words->get($id);
        if ($this->Words->delete($word)) {
            $this->Flash->success(__('The word has been deleted.'));
        } else {
            $this->Flash->error(__('The word could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
