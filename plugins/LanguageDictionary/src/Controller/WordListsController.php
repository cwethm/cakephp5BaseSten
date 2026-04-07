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
// CakePHP5-TODO: use \RecursiveDirectoryIterator instead
// use Cake\Filesystem\Folder;
// CakePHP5-TODO: use \SplFileInfo or fopen() instead
// use Cake\Filesystem\File;

/**
 * WordLists Controller
 *
 * @property \LanguageDictionary\Model\Table\WordListsTable $WordLists
 *
 * @method \LanguageDictionary\Model\Entity\WordList[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class WordListsController extends AppController
{

	public $dataEcclectors = [
    'entryList' => [
    	['select-all', ['class'=>'list-row-select-check-all', 'style'=>'width:15px']],
        ['media', ['class'=>"thumbsndtd col-1"]],
        ['LexicalEntries.name', ['sortable', 'class'=>'psorting col col-5'] ], 
        ['LexicalEntries.translated', ['sortable', 'class'=>'psorting col col-5'] ],
        ['⚙', ['class'=>'actions col-1']]
    ]
];

    public function beforeFilter(CakeventventInterface $event)
    {
        parent::beforeFilter($event);

       // // CakePHP5: SecurityComponent removed - $this->Security->setConfig('unlockedActions', ['index']);
        // CakePHP5: SecurityComponent removed - $this->Security->setConfig('validatePost', false);
    }

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Paginator');
   		// CakePHP5-TODO: LanguageTool component not yet available - ->loadComponent('LanguageTool');
   		// CakePHP5-TODO: StenUiComponents.MediaFetch not yet available
   		$dataEcclector = $this->dataEcclectors['entryList'];
		$this->set('dataEcclector', $dataEcclector);
		// Passed arguments
		$passedArgs = $this->request->getParam('pass');
		$this->set('passedArgs', $passedArgs);
	}
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Users']
        ];
        $wordLists = $this->paginate($this->WordLists);

        $this->set(compact('wordLists'));
    }

    /**
     * View method
     *
     * @param string|null $id Word List id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
    	$refererpage = $this->referer();
		$session = $this->getRequest()->getSession();
	
		$getquery = $this->request->getQueryParams();
        $this->set('getquery', $getquery);
		$formdata =  $this->request->getData();	
		$finderoptions = [];
		$finderoptions = array_merge($getquery, $formdata);
		if(!EMPTY($finderoptions['backUrl']))
		{
			$session->write('Nav.backUrl', $finderoptions['backUrl']);
		}
		elseif($session->check('Nav.backUrl'))
		{
			$finderoptions['backUrl'] = $session->read('Nav.backUrl');
		}
		$filterParams = $this->LanguageTool->arrayFlatten( $finderoptions, $out=[] );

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
        $wordList = $this->WordLists->get($id, [
            'contain' => ['Users', 'LexicalEntries', 'LexicalEntries.Creator', 'LexicalEntries.Modifier',]
        ]);

        $lexicalEntries = $this->WordLists->LexicalEntriesWordLists->find('all')->where(['LexicalEntriesWordLists.word_list_id'=>$id])->contain(['LexicalEntries', 'LexicalEntries.Creator', 'LexicalEntries.Modifier', 'LexicalEntries.Sense', 'LexicalEntries.Sense.CoverImg', 'LexicalEntries.Sense.CoverSound', 'LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm']);
        $totalLexixcalEntries = $lexicalEntries->count();
        $lexicalEntries = $this->paginate($lexicalEntries, ['scope'=>'lexical_entries_word_lists']);
        $this->set(compact('wordList', 'lexicalEntries', 'finderoptions', 'filterParams', 'totalLexixcalEntries'));
		
			$status = 403;
			$msg = null;
			$errors = false;
			  
		if($this->getRequest()->is('ajax')) {
			$this->viewBuilder()->setLayout('ajax'); 
			  $this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  ]);
			$this->render('LanguageDictionary.WordLists/ajax/view');
		}
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
			$status = 403;
			$msg = null;
			$errors = false;
			  
        $wordList = $this->WordLists->newEntity();
        if ($this->request->is('post')) {
            $wordList = $this->WordLists->patchEntity($wordList, $this->request->getData());
            if ($this->WordLists->save($wordList)) 
			{
				$status = 200;
				$msg = "word has been saved";
                $this->Flash->success(__('The word list has been saved.'));

                //return $this->redirect(['action' => 'index']);
            }
			else
			{
				$status = 500;
				$errors = true;
				$this->Flash->error(__('The word list could not be saved. Please, try again.'));
			}
        } 
        $users = $this->WordLists->Users->find('list', ['limit' => 200]);
        $lexicalEntries = $this->WordLists->LexicalEntries->find('list', ['limit' => 200]);
        $this->set(compact('wordList', 'users', 'lexicalEntries'));
		if($this->getRequest()->is('ajax')) {
			$this->viewBuilder()->setLayout('ajax'); 
			  $this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  ]);
			$this->render('LanguageDictionary.WordLists/ajax/add');
		}
    }

    /**
     * Edit method
     *
     * @param string|null $id Word List id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $wordList = $this->WordLists->get($id, [
            'contain' => ['LexicalEntries']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $wordList = $this->WordLists->patchEntity($wordList, $this->request->getData());
            if ($this->WordLists->save($wordList)) {
                $this->Flash->success(__('The word list has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The word list could not be saved. Please, try again.'));
        } 
        $users = $this->WordLists->Users->find('list', ['limit' => 200]);
        $lexicalEntries = $this->WordLists->LexicalEntries->find('list', ['limit' => 200]);
        $this->set(compact('wordList', 'users', 'lexicalEntries'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Word List id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $wordList = $this->WordLists->get($id);
        if ($this->WordLists->delete($wordList)) {
            $this->Flash->success(__('The word list has been deleted.'));
        } else {
            $this->Flash->error(__('The word list could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
	
	/** /
	/*
	/**/
	public function export($id=null)
	{
		$wordList = $this->WordLists->get($id, [
			'contain' => ['LexicalEntries', 'LexicalEntries.Sense', 'LexicalEntries.Sense.CoverImg', 'LexicalEntries.Sense.CoverSound', 'LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm']
		]);
		 
		/** /
		$entries = $this->WordLists->LexicalEntriesWordLists->find('all')->contain(['LexicalEntries', 'LexicalEntries.Sense', 'LexicalEntries.Sense.CoverImg', 'LexicalEntries.Sense.CoverSound', 'LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm'])->where(['WordLists.id'=>$id]);
		/**/
		$data = [];
		
		foreach($wordList->lexical_entries as $entry)
		{
			$data[] = [ $entry->id, $entry->name, $entry->translated, $entry->part_of_speech, $entry->coverimg, $entry->coversound];
		}
		

		$_serialize = 'data';
		$_header = ['ID', 'CanonicalForm', 'TranslateableAsForm', 'PartOfSpeech', 'coverimg', 'coversound'];
		$_delimiter = ','; // chr(9); //tab
		$_enclosure = '"';
		$_newline = '\r\n'; 
		$_bom = true;

		$this->viewBuilder()->setClassName('CsvView.Csv');
		$this->set(compact('data', '_serialize',  '_header', '_delimiter', '_enclosure', '_newline', '_bom', 'wordList'));
		$this->response = $this->response->withDownload(TEXT::slug($wordList->name).'.csv');
		return;
	}
	/** /
	/*
	/**/
	public function exportFv($id=null)
	{
		$wordList = $this->WordLists->get($id, [
			'contain' => ['LexicalEntries', 'LexicalEntries.Creator', 'LexicalEntries.Modifier','LexicalEntries.DefaultSentence',  'LexicalEntries.DefaultSentence.LdProperties', 'LexicalEntries.DefaultSentence.Sounds.MediaAssets', 'LexicalEntries.SampleSentences','LexicalEntries.SampleSentences.Sounds.MediaAssets', 'LexicalEntries.SampleSentences.Attachments', 'LexicalEntries.SampleSentences.Attachments.Assets', 'LexicalEntries.SampleSentences.Attachments.Assets.ImageAssets', 'LexicalEntries.Sense','LexicalEntries.Sense.ClassificationCategories', 'LexicalEntries.Sense.CoverImg', 'LexicalEntries.Sense.CoverImg.ImageAssets', 'LexicalEntries.Sense.CoverSound','LexicalEntries.Sense.CoverSound.MediaAssets', 'LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm']
		]);
		 
		/** /
		$entries = $this->WordLists->LexicalEntriesWordLists->find('all')->contain(['LexicalEntries', 'LexicalEntries.Sense', 'LexicalEntries.Sense.CoverImg', 'LexicalEntries.Sense.CoverSound', 'LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm'])->where(['WordLists.id'=>$id]);
		/**/
		$data = []; 
		foreach($wordList->lexical_entries as $entry)
		{
			$soundfile = ['path'=>'','name'=>'', 'description'=>'', 'filename'=>''];
			if(!EMPTY($entry->sense->cover_sound->media_asset->path))
			{
				if(file_exists(WWW_ROOT.'file_storage'.DS.$entry->sense->cover_sound->media_asset->path))
				{
					$soundfile['path'] = WWW_ROOT.'file_storage'.DS.$entry->sense->cover_sound->media_asset->path;
					$soundfile['name'] = TEXT::slug( $entry->name );
					$soundfile['description'] = "";
					if( !EMPTY($entry->sense->cover_sound->description) && $entry->sense->cover_sound->description != 'must add more details')
					{
						$soundfile['description'] = $entry->sense->cover_sound->description; 
					}
					$soundfile['filename'] = 'wordlist'.$id.DS.TEXT::slug( $entry->sense->cover_sound->media_asset->filename).'.'.$entry->sense->cover_sound->media_asset->extension; 
				} 
			}
			$imagefile = ['path'=>'','name'=>'', 'description'=>'', 'filename'=>''];
			if(!EMPTY($entry->sense->cover_img->image_asset->path))
			{
				if(file_exists(WWW_ROOT.'file_storage'.DS.$entry->sense->cover_img->image_asset->path))
				{
					$imagefile['path'] = WWW_ROOT.'file_storage'.DS.$entry->sense->cover_img->image_asset->path;
					$imagefile['name'] = TEXT::slug( $entry->name );
					$imagefile['description'] = "";
					if( !EMPTY($entry->sense->cover_img->description) && $entry->sense->cover_img->description != 'must add more details')
					{
						$imagefile['description'] = $entry->sense->cover_img->description; 
					}
					$imagefile['filename'] = 'wordlist'.$id.DS.TEXT::slug( $entry->sense->cover_img->image_asset->filename).'.'.$entry->sense->cover_img->image_asset->extension;
				} 
			}
			$users = [];
			if(!EMPTY($entry->creator->username))
			{
				$users[0] = $entry->creator->username;
			}
			else
			{
				$users[0] = "";
			}
			if(!EMPTY($entry->modifier->username))
			{
				$users[1] = $entry->modifier->username;
			}
			else
			{
				$users[1] = "";
			}
			
			$phrase = ['related_phrase'=>'','definition'=>'', 'audio_title'=>'', 'audio_description'=>'', 'audio_filename'=>''];
			
			if(!EMPTY($entry->default_sentence) OR !EMPTY($entry->sample_sentences))
			{
				if(!EMPTY($entry->default_sentence))
				{
					$thissentence = $entry->default_sentence;
				}
				elseif(!EMPTY($entry->sample_sentences)&&COUNT($entry->sample_sentences)>=1)
				{
					$sentences = [];
					$i = 0;
					foreach($entry->sample_sentences as $sampsent)
					{
						if(!EMPTY($sampsent->sounds))
						{
							$sentences[0] = $sampsent;
						}
						else
						{
							$sentences[$i] = $sampsent;
						}
						$i++;
					}
					$thissentence = $sentences[0];
				}
				else
				{
					$thissentence = $entry->sample_sentences;
				}
				$phrase['related_phrase']=$thissentence->value;
				if(!EMPTY($thissentence->sounds[0]->media_asset->path))
				{
					if(file_exists(WWW_ROOT.'file_storage'.DS.$thissentence->sounds[0]->media_asset->path))
					{
						$phrase['path'] = WWW_ROOT.'file_storage'.DS.$thissentence->sounds[0]->media_asset->path;
						$phrase['audio_title'] = TEXT::slug( $entry->name );
						$phrase['audio_description'] = "";
						if( !EMPTY($thissentence->sounds[0]->description) && $thissentence->sounds[0]->description != 'must add more details')
						{
							$phrase['audio_description'] = $thissentence->sounds[0]->description; 
						}
						$phrase['audio_filename'] = 'wordlist'.$id.DS.TEXT::slug( $thissentence->sounds[0]->media_asset->filename).'.'.$thissentence->sounds[0]->media_asset->extension; 
					}
				}
			}
			$data[] = [ $entry->name, strtolower($entry->part_of_speech), '', $entry->translated, '', $entry->translated,'', '','', '', '', 0, 1, $soundfile['name'], $soundfile['description'], $soundfile['filename'], '', '', '', '', $imagefile['name'], $imagefile['filename'], $imagefile['description'], '', '', '', '', '', '', '', '', '', '', '', $users[0],  $users[1], '', $phrase['related_phrase'],  $phrase['definition'], '',  $phrase['audio_title'],  $phrase['audio_description'],  $phrase['audio_filename'], '', '', '', ''  ];
			//$data[] = [ $entry->name, $entry->part_of_speech, '', $entry->translated, '', '','', '','', '', 0, 0, $entry->sense->cover_sound->name, $entry->sense->cover_sound->description, $entry->sense->cover_sound->name];
		}
		$_serialize = 'data';
		$_header = ['WORD', 'PART_OF_SPEECH', 'PRONUNCIATION', 'DEFINITION', 'DEFINITION_2', 'LITERAL_TRANSLATION', 'CATEGORIES', 'CULTURAL_NOTE', 'CULTURAL_NOTE_2', 'REFERENCE', 'ACKNOWLEDGEMENT', 'INCLUDE_IN_GAMES', 'CHILD_FRIENDLY', 'AUDIO_TITLE', 'AUDIO_DESCRIPTION', 'AUDIO_FILENAME', 'AUDIO_SHARED_WITH_OTHER_DIALECTS', 'AUDIO_CHILD_FOCUSED', 'AUDIO_SOURCE', 'AUDIO_RECORDER', 'IMG_TITLE', 'IMG_FILENAME', 'IMG_DESCRIPTION', 'IMG_SHARED_WITH_OTHER_DIALECTS', 'IMG_CHILD_FOCUSED', 'IMG_SOURCE', 'IMG_RECORDER', 'VIDEO_TITLE', 'VIDEO_FILENAME', 'VIDEO_DESCRIPTION', 'VIDEO_SHARED_WITH_OTHER_DIALECTS', 'VIDEO_CHILD_FOCUSED', 'VIDEO_SOURCE', 'VIDEO_RECORDER', 'USERNAME', 'USERNAME_2', 'CONTRIBUTOR', 'RELATED_PHRASE', 'RELATED_PHRASE_DEFINITION', 'RELATED_PHRASE_LITERAL_TRANSLATION', 'RELATED_PHRASE_AUDIO_TITLE', 'RELATED_PHRASE_AUDIO_DESCRIPTION', 'RELATED_PHRASE_AUDIO_FILENAME', 'RELATED_PHRASE_AUDIO_SHARED_WITH_OTHER_DIALECTS', 'RELATED_PHRASE_AUDIO_CHILD_FOCUSED', 'RELATED_PHRASE_AUDIO_SOURCE', 'RELATED_PHRASE_AUDIO_RECORDER'];
		$_delimiter = ','; // chr(9); //tab
		$_enclosure = '"';
		$_newline = '\r\n'; 
		$_bom = true;

		$this->viewBuilder()->setClassName('CsvView.Csv');
		$this->set(compact('data', '_serialize',  '_header', '_delimiter', '_enclosure', '_newline', '_bom', 'wordList'));
		$this->response = $this->response->withDownload(TEXT::slug($wordList->name).'-'.$id.'.csv');
		return;
	}
	/** /
	/* loop through word_list for media filesize
	/* to export for First Voices
	/**/
	public function exportFvZip($id=null)
	{
		$wordList = $this->WordLists->get($id, [
			'contain' => ['LexicalEntries', 'LexicalEntries.Sense', 'LexicalEntries.Sense.CoverImg', 'LexicalEntries.Sense.CoverImg.ImageAssets', 'LexicalEntries.Sense.CoverSound','LexicalEntries.Sense.CoverSound.MediaAssets' ]
		]); 
		$files_for_zip = [];
		foreach($wordList->lexical_entries as $entry)
		{
			$soundfile = ['path'=>'','name'=>'', 'description'=>'', 'filename'=>''];
			if(!EMPTY($entry->sense->cover_sound->media_asset->path))
			{
				if(file_exists(WWW_ROOT.'file_storage'.DS.$entry->sense->cover_sound->media_asset->path))
				{
					$soundfile['path'] = WWW_ROOT.'file_storage'.DS.$entry->sense->cover_sound->media_asset->path;
					$soundfile['name'] = $entry->sense->cover_sound->name;
					$soundfile['description'] = $entry->sense->cover_sound->description; 
					$soundfile['filename'] = 'wordlist'.$id.DS.TEXT::slug( $entry->sense->cover_sound->media_asset->filename).'.'.$entry->sense->cover_sound->media_asset->extension; 
				}
				$files_for_zip[] = $soundfile;
			}
			$imagefile = ['path'=>'','name'=>'', 'description'=>'', 'filename'=>''];
			if(!EMPTY($entry->sense->cover_img->image_asset->path))
			{
				if(file_exists(WWW_ROOT.'file_storage'.DS.$entry->sense->cover_img->image_asset->path))
				{
					$imagefile['path'] = WWW_ROOT.'file_storage'.DS.$entry->sense->cover_img->image_asset->path;
					$imagefile['name'] = $entry->sense->cover_img->name;
					$imagefile['description'] = $entry->sense->cover_img->description; 
					$imagefile['filename'] = 'wordlist'.$id.DS.TEXT::slug($entry->sense->cover_img->image_asset->filename).'.'.$entry->sense->cover_img->image_asset->extension;
				}
				$files_for_zip[] = $imagefile;
			} 
		}
		$zip = new \ZipArchive();
		$tmpfilename = TMP . Text::uuid();
		$zipfile = new File($tmpfilename, true, 777);
		$zipfile->close();
		$zip->open($tmpfilename);
		foreach ($files_for_zip as $file_to_zip) 
		{
			if(!EMPTY($file_to_zip['filename']) AND !EMPTY($file_to_zip['path'])  )
			{
				$zip->addFile($file_to_zip['path'], $file_to_zip['filename']);
			}
		}
		$zip->close();
		$zfile = new File($tmpfilename, true, 777);
		if ($zfile->exists()) {
			$dir = new Folder(TMP, true);
			$zfile->copy($dir->path . DS . $zfile->name.'.zip');
		}
		$zfile->close();
		$mvFile = new File($tmpfilename.'.zip', true, 777);
		$response = $this->response->withFile($mvFile->path,['download'=>true, 'name'=>TEXT::slug($wordList->name).'-'.$id.'media.zip']);
		$mvFile->close();
		ob_clean();
		return $response;
	}
}
