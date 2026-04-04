<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;
use Cake\Event\Event;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Collection\Collection;
use Cake\Utility\Hash;
use Cake\Utility\Text;
use Cake\I18n\Time;
use App\Form\SearchForm;
use Cake\Filesystem\Folder;
use Cake\Filesystem\File;
/**
 * LexicalEntriesWordLists Controller
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesWordListsTable $LexicalEntriesWordLists
 *
 * @method \LanguageDictionary\Model\Entity\LexicalEntriesWordList[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class LexicalEntriesWordListsController extends AppController
{
    public function beforeFilter(Event $event)
    {
        parent::beforeFilter($event);

       // $this->Security->setConfig('unlockedActions', ['index']);
        $this->Security->setConfig('validatePost', false);
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['LexicalEntries', 'WordLists']
        ];
        $lexicalEntriesWordLists = $this->paginate($this->LexicalEntriesWordLists);

        $this->set(compact('lexicalEntriesWordLists'));
    }

    /**
     * View method
     *
     * @param string|null $id Lexical Entries Word List id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $lexicalEntriesWordList = $this->LexicalEntriesWordLists->get($id, [
            'contain' => ['LexicalEntries', 'WordLists']
        ]);

        $this->set('lexicalEntriesWordList', $lexicalEntriesWordList);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add($lid=null)
    {
        $lexicalEntriesWordList = $this->LexicalEntriesWordLists->newEntity();
		$formdata = $this->request->getData(); 
        if ($this->request->is('post')) {
            $lexicalEntriesWordList = $this->LexicalEntriesWordLists->patchEntity($lexicalEntriesWordList, $formdata);
            if ($this->LexicalEntriesWordLists->save($lexicalEntriesWordList)) {
                $this->Flash->success(__('The lexical entries word list has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The lexical entries word list could not be saved. Please, try again.'));
		}
        $lexicalEntries = $this->LexicalEntriesWordLists->LexicalEntries->find('list', ['limit' => 200]);
		if(!EMPTY($lid))
		{
			$listid = ['WordLists.id'=>$lid];
		}
		else
		{
			$listid = [1];
		}
        $wordLists = $this->LexicalEntriesWordLists->WordLists->find('list', ['limit' => 200])->where($listid);
        $this->set(compact('lexicalEntriesWordList', 'lexicalEntries', 'wordLists'));
		$this->set(['_serialize' => ['lexicalEntriesWordList', 'lexicalEntries', 'wordLists']]);
		if($this->getRequest()->is('ajax')) {
			$this->viewBuilder()->setLayout('ajax');
			$this->render('LanguageDictionary.LexicalEntriesWordLists/ajax/add_auto_complete'); 
		}
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function addAutoComplete()
    {
		$LexicalEntryTable = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries'); 
		$formdata = $this->request->getData(); 
		$qstr = "";
		if(!EMPTY($formdata['search']))
		{
			$qstr = $formdata['search'];
		}
		elseif(!EMPTY($this->request->getQuery('search')))
		{
			$qstr = $this->request->getQuery('search');
		}
			$fields = "LexicalEntries.name,LexicalEntries.translated";
			//$fields = 'LexicalEntries.name';
		/** /
		$lexicalEntries = $this->LexicalEntriesWordLists->LexicalEntries->find('all', ['limit' => 200])->where(['LexicalEntries.name LIKE'=>'%'.$qstr.'%'])->combine('id','name');
		/**/
		//$lexicalEntries = $this->LexicalEntriesWordLists->LexicalEntries->find('autoSuggest', ['limit' => 25, 'qstr' => $qstr])->combine('id','full_word');
		$lexicalEntries = $LexicalEntryTable->find('autoSuggest', ['limit' => 25, 'qstr' => rawurldecode($qstr), 'lang' => $fields])->combine('id','full_word');
		$suggestArr = [];
		foreach($lexicalEntries as $reskey => $resval)
		{
			$suggestArr[] = ['value'=>$reskey, 'text'=>$resval];
		}
        $this->set(compact('suggestArr','lexicalEntries'));
		$this->set(['_serialize' => ['suggestArr']]);
		if($this->getRequest()->is('ajax')) {
			$this->viewBuilder()->setLayout('ajax');
			$this->render('LanguageDictionary.LexicalEntriesWordLists/ajax/add_auto_complete'); 
		}
    }

	/**
	* add new entry to word list
	/**/
	public function addEntriesTo($wlid=null)
	{
		$this->paginate = [
			'LexicalEntries' => [
				'scope' => 'lexical_entries',
				'limit' => 25
			],
			'LexicalEntriesWordLists' => [
				'scope' => 'lexical_entries_word_lists',
				'limit' => 25
			],
		];
        $this->request->allowMethod(['post', 'delete']);

			$status = 403;
			$msg = null;
			$errors = false;
			  
		/**/
		$formdata =  $this->request->getData();	 
		//var_dump($formdata);
		$word_list_tagit_field = $formdata['word_list_id_tagit'];
		unset($formdata['word_list_id_tagit']);
		$addids = $formdata['LexicalEntriesWordLists.lexical_entries_word_lists_ids'];
		if(!is_array($addids))
		{
			$addids = explode(",", $addids);
		}
		$savedids = [];
		foreach($addids as $addid)
		{
			if(!EMPTY($addid))
			{
				$addToEnt = ['word_list_id'=>$formdata['word_list_id'],'lexical_entry_id'=>$addid];
				$lexentwordlist = $this->LexicalEntriesWordLists->newEntity($addToEnt);     
				if ($this->LexicalEntriesWordLists->find('all')->where($addToEnt)->count()>0) 
				{
					$this->Flash->success(__('The word already added.'));
						//$msg .= $lexentwordlist->id.",";
						$status = 200;
				} 
				elseif ($this->LexicalEntriesWordLists->save($lexentwordlist)) {
					$this->Flash->success(__('The word has been added.'));
						$msg .= $addid.",";
						$savedids[] = $addid;
						$status = 200;
				} else {
					$this->Flash->error(__('The word could not be added. Please, try again.'));
						$msg .= "failed->".$lexentwordlist->id;
						$errors = true;
				}
			}
		} 
		$lexicalEntries = $this->LexicalEntriesWordLists->find('all')->where(['LexicalEntriesWordLists.lexical_entry_id IN' => $savedids, 'LexicalEntriesWordLists.word_list_id NOT' => [$wlid]])->contain(['LexicalEntries', 'LexicalEntries.Creator', 'LexicalEntries.Modifier', 'LexicalEntries.Sense', 'LexicalEntries.Sense.CoverImg', 'LexicalEntries.Sense.CoverSound', 'LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm']);
		$lexicalEntries = $this->paginate($lexicalEntries, ['scope'=>'lexical_entries_word_lists']);
	$this->set(compact('lexicalEntries'));
	
if($this->getRequest()->is('ajax')) {
			$this->viewBuilder()->setLayout('ajax'); 
			$this->render('LanguageDictionary.LexicalEntriesWordLists/ajax/add_entries_to');
		}
		else
		{
			return null;
		}


	}
    /**
     * Edit method
     *
     * @param string|null $id Lexical Entries Word List id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $lexicalEntriesWordList = $this->LexicalEntriesWordLists->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $lexicalEntriesWordList = $this->LexicalEntriesWordLists->patchEntity($lexicalEntriesWordList, $this->request->getData());
            if ($this->LexicalEntriesWordLists->save($lexicalEntriesWordList)) {
                $this->Flash->success(__('The lexical entries word list has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The lexical entries word list could not be saved. Please, try again.'));
        }
        $lexicalEntries = $this->LexicalEntriesWordLists->LexicalEntries->find('list', ['limit' => 200]);
        $wordLists = $this->LexicalEntriesWordLists->WordLists->find('list', ['limit' => 200]);
        $this->set(compact('lexicalEntriesWordList', 'lexicalEntries', 'wordLists'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Lexical Entries Word List id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $lexicalEntriesWordList = $this->LexicalEntriesWordLists->get($id);
        if ($this->LexicalEntriesWordLists->delete($lexicalEntriesWordList)) {
            $this->Flash->success(__('The lexical entries word list has been deleted.'));
        } else {
            $this->Flash->error(__('The lexical entries word list could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
	/** /
	/* alternate delete with ajax support
	/**/
    public function ajaxDelete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
			$status = 403;
			$msg = null;
			$errors = false;
        $lexicalEntriesWordList = $this->LexicalEntriesWordLists->get($id);
        if ($this->LexicalEntriesWordLists->delete($lexicalEntriesWordList)) {
            $this->Flash->success(__('The word has been deleted.'));
				$msg = "deleted";
				$status = 200;
        } else {
            $this->Flash->error(__('The word could not be deleted. Please, try again.'));
				$msg = "failed";
				$status = 500;
				$errors = true;
        }

		if ($this->request->is('ajax')) 
		{
		  $this->set([
			  'status' => $status,
			  'message' => $msg,
			  'errors' => $errors,
			  '_serialize' => ['status', 'message', 'errors']
		  ]);
		}
		else
		{
			return $this->redirect(  $this->referer() );
		}
    }
    public function ajaxDeleteAll()
    {
        $this->request->allowMethod(['post', 'delete']);

			$status = 403;
			$msg = ',';
			$errors = false;
			 
        /**
		$lexicalEntry = $this->LexicalEntries->get($id, [
            'contain' => ['Languages', 'Dictionaries', 'Forms', 'LinguisticLinks', 'Sense']
        ]);
		/**/
		$formdata =  $this->request->getData();	 
		$delids = explode(',', $formdata['ids']);
		//$delentities = $this->LexicalEntries->get(['id IN'=>$delids]);
		foreach($delids as $delid)
		{
			if(!EMPTY($delid))
			{
				$delent = $this->LexicalEntriesWordLists->get($delid, [
					'contain' => ['WordLists', 'LexicalEntries']
				]);        
				if ($this->LexicalEntriesWordLists->delete($delent)) {
					$this->Flash->success(__('The word has been deleted.'));
						$msg .= $delent->id.",";
						$status = 200;
				} else {
					$this->Flash->error(__('The word could not be deleted. Please, try again.'));
						$msg .= "failed->".$delent->id;
						$errors = true;
				}
			}
		}
		if ($this->request->is('ajax')) 
		{
		  $this->set([
			  'status' => $status,
			  'message' => $msg,
			  'errors' => $errors,
			  '_serialize' => ['status', 'message', 'errors']
		  ]);
		}
		else
		{
			return null;
		}
	}
}