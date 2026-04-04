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


/**
 * LexicalEntries Controller
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable $LexicalEntries
 *
 * @method \LanguageDictionary\Model\Entity\LexicalEntry[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class LexicalEntriesController extends AppController
{

public $dataEcclectors = [
    'index' => [
        ['media', ['class'=>"thumbsndtd col-1"]],
        ['LexicalEntries.result_order', ['sortable', 'class'=>'psorting col-1 col-lg-1'] ], 
        ['name', ['sortable', 'class'=>'psorting col-3 col-lg-3'] ], 
        ['translated', ['sortable', 'class'=>'psorting col-3 col-lg-3'] ],
        ['modified', ['sortable', 'class'=>'psorting d-none d-xl-table-cell col-xl-1']], 
        ['created', ['sortable', 'class'=>'psorting d-none d-xl-table-cell col-xl-1']], 
        ['⚙', ['class'=>'actions m-0-xs p-0-xs m-1-sm p-1-sm']]
    ],
    'trashed' => [
        ['media', ['class'=>"thumbsndtd col-1"]],
        ['LexicalEntries.result_order', ['sortable', 'class'=>'psorting col-1 col-lg-1'] ], 
        ['name', ['sortable', 'class'=>'psorting col-3 col-lg-3'] ], 
        ['translated', ['sortable', 'class'=>'psorting col-3 col-lg-3'] ],
        ['trashed', ['sortable', 'class'=>'psorting d-none d-xl-table-cell col-xl-1']], 
        ['created', ['sortable', 'class'=>'psorting d-none d-xl-table-cell col-xl-1']], 
        ['⚙', ['class'=>'actions m-0-xs p-0-xs m-1-sm p-1-sm']]
    ]
];
public $searchFields = [
		'edit'=>[
			'LanguageDictionary.LinguisticDescriptions'=>[
				'LinguisticDescriptions.lexical_entry_id'=>[
					'type'=>'hidden',
					//'label'=>'Lexical Entry ID',
					'value'=>0,
					'inputOptions'=>['readonly'=>'readonly', 'id'=>'linguistic-descriptions-lexical-entries-id', 'class'=>'linguistic-descriptions-input'],
					'model'=>'LanguageDictionary.LexicalEntries',
					//'selector'=>'getFormsSelections',
					//'selectorArguments'=>['sel'=>1,'lexicalEntry'=>null]
				],
				'LinguisticDescriptions.form_id'=>[
					'type'=>'hidden',
					//'label'=>'Form ID',
					'value'=>0,
					'inputOptions'=>['readonly'=>'readonly', 'id'=>'linguistic-descriptions-form-id', 'class'=>'linguistic-descriptions-input'],
					'model'=>'LanguageDictionary.LemonAttributes',
					//'selector'=>'getFormsSelections',
					//'selectorArguments'=>['sel'=>1,'lexicalEntry'=>null]
				],
				'LinguisticDescriptions.lemon_attribute_id'=>[
					//'type'=>'select',
					'type'=>'select',
					'label'=>'linguistic-descriptions-lemon-attribute-id',
					'model'=>'LanguageDictionary.LemonAttributes',
					'selector'=>'getLemonAttributes',
					'selectorArguments'=>['sel'=>1,'lemonclass'=>'Forms','entryPos'=>'all'],
					'inputOptions'=>['class'=>'pairedselect linguistic-descriptions-input', 'id'=>'linguistic-descriptions-lemon-attribute-id', 'data-slave-table'=>'.linguistic-descriptions-value']
				],
				'LinguisticDescriptions.value'=>[
					'type'=>'select',
					'condition'=>'=',
					'label'=>'linguistic-descriptions-value',
					'inputOptions'=>['class'=>'pairedselectslave linguistic-descriptions-input linguistic-descriptions-value', 'id'=>'linguistic-descriptions-value']
					//'model'=>'LanguageDictionary.LemonValueSets',
					//'selector'=>'getValueSets',
					//'selectorArguments'=>[true,'Forms']
				],
			],
			'LanguageDictionary.Forms'=>[
				'Forms.lexical_entry_id'=>[
					'type'=>'hidden',
					//'label'=>'Lexical Entry ID',
					'value'=>0,
					'inputOptions'=>['readonly'=>'readonly', 'class'=>'forms-input'],
					'model'=>'LanguageDictionary.Forms',
					//'selector'=>'getFormsSelections',
					//'selectorArguments'=>['sel'=>1,'lexicalEntry'=>null]
				],
				'Forms.language_id'=>[
					'type'=>'select',
					'label'=>'forms-language-id',
					'model'=>'LanguageDictionary.LemonValueSets',
					'selector'=>'getFormLanguages',
					'selectorArguments'=>[true, 27],
					'inputOptions'=>['style'=>'width:300px;', 'class'=>'forms-input', 'id'=>'forms-language-id']
				],
				'Forms.form_type'=>[
					'type'=>'select',
					'label'=>'forms-form-type',
					'model'=>'LanguageDictionary.LemonValueSets',
					'selector'=>'getFormTypes',
					'selectorArguments'=>[true, 14],
					'inputOptions'=>['style'=>'width:300px;', 'class'=>'forms-input', 'id'=>'forms-form-type']
				],
				'Forms.written_representation'=>[
					'type'=>'text',
//					'condition'=>'=',
					'label'=>'forms-written-representation', 
					'inputOptions'=>['class'=>'forms-input', 'id'=>'forms-written-representation']
				]
			],
		],
		'sindex'=>[
			'LanguageDictionary.LexicalEntries'=>[
				'LexicalEntries'=>[
					'type'=>'text',
					'label'=>'Search',
					'tagline'=>'Search by secwepemc, english',
					'condition'=>'multiple',
					'searchFields'=>['LexicalEntries.name', 'LexicalEntries.translated'],
					'searchFunc'=>['plugin'=>'LanguageDictionary', 'controller'=>'LexicalEntries', 'function'=>'addAutoComplete'],
					'inputOptions'=>['style'=>'width:200px;']
				],
				'LexicalEntries.name'=>[
					'type'=>'text',
					'condition'=>'like',
					'label'=>'Secwepemc'
				],
				'LexicalEntries.translated'=>[
					'type'=>'text',
					'condition'=>'like',
					'label'=>'English'
				]
			]
		]
	];

         public $paginate = [
         	'LexicalEntries' => [
         	'scope'=>'lexical_entries',
            'contain' => ['Users', 'Forms', 'LinguisticDescriptions', 'Sense', 'Sense.CoverImg', 'Sense.CoverSound', 'CanonicalForm','TranslateableAsForm','QueryStringForms'], 
            'sortWhitelist' => [
                    'id',
                    'name',
                    'translated',
                    'result_order',
                    'relevance',
                    'created',
                    'modified',
                    'search_q',
                    'language_id',
                    'search_type',
                    'media_option',
                    'search_part_of_speech',
                    'deleted_view',
                    'search_modified_by',
                    'search_modified_after',
                    'search_created_after',
                    'search_created_before',
                    'LexicalEntries.result_order',
                    ''
                ],
               ],
            'WordLists' => [
					'scope'=>'word_lists',
					// 'contain'=>'LexicalEntries'
               ]
            ]; 
    public function initialize()
    {
        parent::initialize();
        
		// Passed arguments
		$passedArgs = $this->request->getParam('pass');
		$this->set('passedArgs', $passedArgs);

		$valueSetTable = TableRegistry::getTableLocator()->get('LanguageDictionary.LemonValueSets');
        $valueSets = $valueSetTable->find('all')->where(['lemon_attribute_id'=>'3']);
        
        $this->loadComponent('Usermgmt.Search'); 
        $this->loadComponent('Paginator');
   		$this->loadComponent('LanguageTool');
        $this->loadComponent('StenUiComponents.MediaFetch'); 
        $dataEcclector = $this->dataEcclectors['trashed'];
		$this->set('dataEcclector', $dataEcclector);
        //$this->loadComponent('Security');
//        $this->loadComponent('PlumSearch.Filter', [
//            'parameters' => [
//                ['name' => 'wordq', 'className' => 'Input', 'fields'=>['LexicalEntries.name', 'LexicalEntries.translated'], 'finder'=>'searchWords' ],
//                [
//                     'name' => 'part_of_speech',
//                    'className' => 'Autocomplete',
//                    'autocompleteAction' => function($query) use ($valueSets) {
//                        return $valueSets
//                            ->find('all')
//                            ->where(['name like' => '%' . $query . '%'])
//                            ->formatResults(function($valueSets) {
//                                return $valueSets->map(function ($valueSet) {
//                                    return [
//                                        'id' => $valueSet['name'],
//                                        'value' => $valueSet['name']
//                                    ];
//                                });
//                            });
//                    }
//                ]                 
//            ]
//        ]);
    }
    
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
       // $search = new SearchForm();

		$session = $this->getRequest()->getSession();
		if($session->check('Nav.backUrl'))
		{
			 $session->delete('Nav.backUrl');
		}
    	$env = $this->request->getServerParams();
		$valueSetTable = TableRegistry::getTableLocator()->get('LanguageDictionary.LemonAttributes');
        $valueSets = $valueSetTable->find('all')->contain(['LemonValueSets'])->where(['LemonAttributes.id'=>'3'])->toList();
		$valueSetArray = [];
		foreach($valueSets as $attribute)
		{
			if(!EMPTY($attribute->lemon_value_sets))
			{
				$thisset = [];
				foreach($attribute->lemon_value_sets as $thisvalue)
				{
					$thisset[$thisvalue->label] = $thisvalue->name;
				}
				$valueSetArray[$attribute->name] = $thisset;
			}
		}
		$partsOfSpeechSet = $valueSetArray['part_of_speech'];
        $assets = $this->LexicalEntries->Assets->find()->where(['Assets.asset_type_id in'=>[4,6,17]])->limit(200)->order(['Assets.created'=>'desc'])->combine('id','name');
        $users = $this->LexicalEntries->Users->find('list', ['limit' => 200]);
		$getquery = $this->request->getQueryParams();
        $this->set('getquery', $getquery);
		$formdata =  $this->request->getData();	
		$finderoptions = [];
		$finderoptions = array_merge($getquery, $formdata);
        $pageplace = null;
		if(!EMPTY( $finderoptions['_Token']))
		{
			unset($finderoptions['_Token']);
		}
		if(!EMPTY( $finderoptions['page']))
		{
			$finderoptions['old_page'] = $finderoptions['page'];
			unset($finderoptions['page']);
		}
		elseif(!EMPTY( $getquery['page']))
		{
			$finderoptions['old_page'] = $getquery['page'];
			unset($finderoptions['page']);
		}
		if(!EMPTY( $finderoptions['return_page']))
		{
			$finderoptions['page'] = $finderoptions['return_page'];
			$finderoptions['old_page'] = $finderoptions['return_page'];
			unset($finderoptions['return_page']);
		}
		$filterParams = $this->LanguageTool->arrayFlatten($finderoptions, []);
        $lexical_entries_table = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries');
        $lexical_entry = $lexical_entries_table->newEntity();
		if(EMPTY($finderoptions['search_ai']) && !EMPTY($finderoptions['search_q']))
		{
    		// $finderoptions['search_ai'] = $lexical_entry->removeAccents($finderoptions['search_q']);
    		$finderoptions['search_ai'] = $finderoptions['search_q'];
		}
		$entryEnt = $this->LexicalEntries->newEntity(null, ['associated'=>['Assets','Sense', 'Forms']]);
        $entriesList = $this->LexicalEntries->find()->limit(10)->combine('id','name');
		$wordListsTable = TableRegistry::getTableLocator()->get('LanguageDictionary.WordLists');
        $wordLists = $wordListsTable->find()->limit(10);
        $wordLists = $wordLists->select(['total_lexical_entries' => $wordLists->func()->count('LexicalEntries.id')])
		    ->leftJoinWith('LexicalEntries')
		    ->group(['WordLists.id'])
		    ->enableAutoFields(true); // Prior to 3.4.0 use autoFields(true);

        $wordListsList = $wordListsTable->find('all')->limit(100)->combine('id','name');
        $wordLists = $this->paginate($wordLists, ['scope'=>'word_lists']);
		$distinctFirstLetters = $this->LexicalEntries->find('firstLetters');
        /**/
            if(!EMPTY($pageplace) && $pageplace>=1)
            {
            	$settings[] = ['page' => $pageplace];
            }
         $results = $this->LexicalEntries->find('searchWords', $finderoptions);
         // $collectedRes = new Collection($results);
         // $sortedresults = $collectedRes->sortBy( 'result_order', SORT_DESC, SORT_NUMERIC);
        $lexicalEntries = $this->Paginator->paginate($results);
        
      	$classificationCategoriesTree = $this->LexicalEntries->Sense->ClassificationCategories->find('threaded', [ 'keyField' => 'id', 'parentField' => 'parent_id'])->where([ 'ClassificationCategories.name !=' => '' ])
      				->contain(
						['ParentClassificationCategories', 'ChildClassificationCategories', 
							'Senses'
						])
					->toArray();
  		$printedtreetry = $this->LexicalEntries->Sense->ClassificationCategories->printTree($classificationCategoriesTree, '', ['lexical_entry_id'=>0]);
        /**/
		$classificationCategories = $this->LexicalEntries->Sense->ClassificationCategories->find('all')
		->map(function ($value, $key) {
			return [
				'value' => $value->id,
				'text' => $value->name,
				'data-parent-id' => $value->parent_id
			];
		})->toArray();
        $this->set(compact('lexicalEntries', 'valueSetArray', 'assets', 'finderoptions', 'distinctFirstLetters', 'partsOfSpeechSet', 'users', 'filterParams', 'wordLists', 'wordListsList', 'entryEnt', 'entriesList', 'classificationCategories', 'classificationCategoriesTree', 'printedtreetry', 'env'));
		if($this->getRequest()->is('ajax')) {
			$this->viewBuilder()->setLayout('ajax');
			if(!EMPTY($finderoptions['renderview']))
			{
				$this->render('Element/'.$finderoptions['renderview']);
			}
			else
			{
				$this->render('LanguageDictionary.LexicalEntries/ajax/index');
			}
		}
    }
	/**
	** 
	/**/
	
    public function trashed($id=null)
    {
		$this->request->allowMethod(['post', 'delete', 'ajax']);
       // $search = new SearchForm();
//        $dataEcclector = $dataEcclectors['trashed'];
//		$this->set('dataEcclector', $dataEcclector);
		$valueSetTable = TableRegistry::getTableLocator()->get('LanguageDictionary.LemonAttributes');

        $valueSets = $valueSetTable->find('all')->contain(['LemonValueSets'])->where(['LemonAttributes.id'=>'3'])->toList();
        
		$valueSetArray = [];
		foreach($valueSets as $attribute)
		{
			if(!EMPTY($attribute->lemon_value_sets))
			{
				$thisset = [];
				foreach($attribute->lemon_value_sets as $thisvalue)
				{
					$thisset[$thisvalue->label] = $thisvalue->name;
				}
				$valueSetArray[$attribute->name] = $thisset;
			}
		}
		$partsOfSpeechSet = $valueSetArray['part_of_speech'];
		
        $assets = $this->LexicalEntries->Assets->find()->where(['Assets.asset_type_id in'=>[4,6,17]])->limit(200)->order(['Assets.created'=>'desc'])->combine('id','name');
        $users = $this->LexicalEntries->Users->find('list', ['limit' => 200]);
        
		$getquery = $this->request->getQueryParams();
        $this->set('getquery', $getquery);
		$formdata =  $this->request->getData();	
		$finderoptions = [];
		$finderoptions = array_merge($getquery, $formdata);
		$filterParams = $this->LanguageTool->filterParams($finderoptions);
		//$collection = new Collection($finderoptions);
		//$result = $collection->toArray();
		
        $lexical_entries_table = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries');
        $lexical_entry = $lexical_entries_table->newEntity();
		if(EMPTY($finderoptions['search_ai']) && !EMPTY($finderoptions['search_q']))
		{
    		// $finderoptions['search_ai'] = $lexical_entry->removeAccents($finderoptions['search_q']);
    		$finderoptions['search_ai'] = $finderoptions['search_q'];
		}
		$entryEnt = $this->LexicalEntries->newEntity(null, ['associated'=>['Assets','Sense', 'Forms']]);
        $entriesList = $this->LexicalEntries->find()->limit(10)->combine('id','name');
		$wordListsTable = TableRegistry::getTableLocator()->get('LanguageDictionary.WordLists');
        $wordLists = $wordListsTable->find('all')->limit(10);
        $wordListsList = $wordListsTable->find('all')->limit(100)->combine('id','name');
        $wordLists = $this->paginate($wordLists, ['scope'=>'word_lists']);
		if(!EMPTY( $finderoptions['page']))
		{
			$finderoptions['old_page'] = $finderoptions['page'];
			unset($finderoptions['page']);
		}
		elseif(!EMPTY( $getquery['page']))
		{
			$finderoptions['old_page'] = $getquery['page'];
			unset($finderoptions['page']);
		}
		if(!EMPTY( $finderoptions['return_page']))
		{
			$finderoptions['page'] = $finderoptions['return_page'];
			$finderoptions['old_page'] = $finderoptions['return_page'];
			unset($finderoptions['return_page']);
		}
		$distinctFirstLetters = $this->LexicalEntries->find('firstLetters');
        /**/
         $settings = [
        	'finder' => [
        		'searchWords' => $finderoptions,
            	],
            'contain' => ['Users', 'Forms', 'LinguisticDescriptions', 'Sense', 'Sense.CoverImg', 'Sense.CoverSound', 'CanonicalForm','TranslateableAsForm'], 
            'sortWhitelist' => [
                    'id',
                    'name',
                    'translated',
                    'result_order',
                    'created',
                    'modified'
                ]
            ]; 
        $lexicalEntries = $this->Paginator->paginate($this->LexicalEntries, $settings);

      	$classificationCategoriesTree = $this->LexicalEntries->Sense->ClassificationCategories->find('threaded', [ 'keyField' => 'id', 'parentField' => 'parent_id'])->where([ 'ClassificationCategories.name !=' => '' ])
      				->contain(
						['ParentClassificationCategories', 'ChildClassificationCategories', 
							'Senses'
						])
					->toArray();
					
  		$printedtreetry = $this->LexicalEntries->Sense->ClassificationCategories->printTree($classificationCategoriesTree, '', ['lexical_entry_id'=>0]);
		
        /**/
		$classificationCategories = $this->LexicalEntries->Sense->ClassificationCategories->find('all')
		->map(function ($value, $key) {
			return [
				'value' => $value->id,
				'text' => $value->name,
				'data-parent-id' => $value->parent_id
			];
		})->toArray();
		
		$finderoptions['deleted_view'] = 'onlyTrashed';
		$finderoptions['actionname']='trashed';
		$distinctFirstLetters = $this->LexicalEntries->find('firstLetters');
        /**/
        $settings = [
            'LexicalEntries' =>[
            	'scope' => 'lexical_entries',
            	'finder' => [
        		'searchWords' => $finderoptions,
            	],
                'contain' => ['Users', 'Forms', 'LinguisticDescriptions', 'Sense', 'Sense.CoverImg', 'Sense.CoverSound', 'CanonicalForm','TranslateableAsForm'], 
                'sortWhitelist' => [
                        'id',
                        'name',
                        'translated',
                        'result_order',
                        'created',
                        'modified'
                    ]
            ]
         ]; 
        $lexicalEntries = $this->Paginator->paginate($this->LexicalEntries, $settings);

		$entries = $this->LexicalEntries->find('searchWords', $finderoptions)->contain(['Sense', 'Sense.CoverImg', 'Sense.CoverSound', 'CanonicalForm','TranslateableAsForm']);
		
		$lexicalEntries = $this->paginate($entries, ['scope'=>'lexical_entries']);
		
		$valueSetTable = TableRegistry::getTableLocator()->get('LanguageDictionary.LemonAttributes');

        $valueSets = $valueSetTable->find('all')->contain(['LemonValueSets'])->where(['LemonAttributes.model_class'=>'LexicalEntries']);
		$valueSetArray = [];
		foreach($valueSets as $attribute)
		{
			if(!EMPTY($attribute->lemon_value_sets))
			{
				$thisset = [];
				foreach($attribute->lemon_value_sets as $thisvalue)
				{
					$thisset[$thisvalue->label] = $thisvalue->name;
				}
				$valueSetArray[$attribute->name] = $thisset;
			}
		}
        $users = $this->LexicalEntries->Users->find()->combine('id','username');
        $dictionaries = $this->LexicalEntries->Dictionaries->find()->combine('id','name');
        $this->set(compact('lexicalEntries', 'valueSetArray', 'finderoptions', 'users', 'filterParams', 'dictionaries')); 
        $this->set('_serialize', ['lexicalEntries', 'valueSetArray', 'finderoptions']);
		$urltok = strtok($this->request->getRequestTarget(), '?');
		$here = $this->request->getRequestTarget();
		$here = explode('?', $here);
		$here = $here[0];
		//$response = $this->response->withHeader('Location', $urltok[0]);
		$this->set('here', $here);
		if($this->getRequest()->is('ajax')) {
			$this->viewBuilder()->setLayout('ajax'); 
			$this->render('LanguageDictionary.LexicalEntries/ajax/trashed');
		} 
    }

    /**
     * View method
     *
     * @param string|null $id Lexical Entry id.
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
		$filterParams = $this->LanguageTool->filterParams($finderoptions);
		//$collection = new Collection($finderoptions);
		//$result = $collection->toArray();
		  
        $lexicalEntry = $this->LexicalEntries->get($id, [
            'contain' => ['Dictionaries','LegacyWord','Sense','Sense.ClassificationCategories', 'LinguisticDescriptions', 'LinguisticDescriptions.LemonAttributes', 'Sense.LinguisticDescriptions', 'Sense.LinguisticDescriptions.LemonAttributes', 'CanonicalForm', 'CanonicalForm.LinguisticDescriptions', 'CanonicalForm.LinguisticDescriptions.LemonAttributes','TranslateableAsForm.LinguisticDescriptions', 'TranslateableAsForm.LinguisticDescriptions.LemonAttributes', 
		'Forms', 
		'Forms.Languages', 'Forms.LinguisticDescriptions', 'Forms.LinguisticDescriptions.LemonAttributes','Sense.CoverImg','Sense.CoverImg.ImageAssets','Sense.CoverSound','Sense.CoverSound.MediaAssets','Assets','Assets.Attributions','Assets.Attributions.Contributors','Assets.MediaAssets','Assets.ImageAssets','Images','Images.ImageAssets','Sounds','Sounds.MediaAssets', 'DefaultSentence', 'DefaultSentence.LdProperties', 'DefaultSentence.Sounds', 'SampleSentences', 'SampleSentences.LdProperties', 'SampleSentences.Sounds','Tags'],
        ]);

		$delimiter = ','; // same as delimiter at TagBehavior
		$tags = []; 
		$alltags = $lexicalEntry->tags;
		if($alltags != '')
		{
			foreach ($alltags as $tag):
			$tags[] = $tag->label;
			endforeach;
			$lexicalEntry->tags = implode($delimiter, $tags);
		} 
		$logs = $this->LexicalEntries->find('activity', ['scope' => [
						'LanguageDictionary.LexicalEntries',
						'LanguageDictionary.Forms',
						'LanguageDictionary.Senses',
						'Usermgmt.Users', 
						'LanguageDictionary.LinguisticDescriptions',
						'DigitalAssetManager.Assets',
						'TeamTasks.TeamTaskItemsWords',
					]
				])->where(['scope_id'=>$id])->limit(64);

		$connected = $this->Auth->user('id'); 
        $this->set(compact('lexicalEntry', 'finderoptions', 'logs', 'connected', 'tags', 'filterParams', 'refererpage'));
    }


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
    	$this->request->allowMethod(['post', 'delete', 'put', 'ajax']);
        $lexicalEntry = $this->LexicalEntries->newEntity();
        $deleted_view = 0;
        if ($this->request->is('post')) {
            $formdata =  $this->request->getData();
            if(!EMPTY($formdata['showtrashed']))
            {
	            $deleted_view = $formdata['showtrashed'];
	            unset($formdata['showtrashed']);
            }
            $this->set(compact('deleted_view'));
            $lexicalEntry = $this->LexicalEntries->patchEntity($lexicalEntry, $formdata, ['validate' => false, 'associated'=>['Sense'=>['validate' => false], 'Forms'=>['validate' => false]]]);
			$status = 403;
			$msg = null;    
			$errors = false;
//			$sensestuff = $formdata['sense'];
//			unset($formdata['sense']);
//            $lexicalEntry = $this->LexicalEntries->patchEntity($lexicalEntry, $formdata, ['associated'=>['Forms','Sense']]);
            if ($this->LexicalEntries->save($lexicalEntry, ['associated'=>['Sense', 'Forms']])) {
                $this->Flash->success(__('The lexical entry has been saved.'));
				$status = 200;
				$msg = 'added';
				$lexicalEntry = $this->LexicalEntries->find('all')->where(['LexicalEntries.id'=>$lexicalEntry->id])->contain(['Assets', 'Forms','Sense','Sense.ClassificationCategories'])->first();
				$this->set(compact('lexicalEntry'));
                return $this->redirect(['action' => 'edit', $lexicalEntry->id]);
            }
			else
			{
				$status = 500;
				$msg = 'did not add';
				$errors = true;;
				$this->Flash->error(__('The lexical entry could not be saved. Please, try again.'));
			}
        }
		$valueSetTable = TableRegistry::getTableLocator()->get('LanguageDictionary.LemonAttributes');
        $valueSets = $valueSetTable->find('all')->contain(['LemonValueSets'])->where(['LemonAttributes.model_class'=>'LexicalEntries']);
		$valueSetArray = [];
		foreach($valueSets as $attribute)
		{
			if(!EMPTY($attribute->lemon_value_sets))
			{
				$thisset = [];
				foreach($attribute->lemon_value_sets as $thisvalue)
				{
					$thisset[$thisvalue->label] = $thisvalue->name;
				}
				$valueSetArray[$attribute->name] = $thisset;
			}
		}
        $this->set(compact('lexicalEntry', 'languages', 'dictionaries', 'valueSetArray', 'formdata'));
        $languages = $this->LexicalEntries->Languages->find('list', ['limit' => 200]);
        $dictionaries = $this->LexicalEntries->Dictionaries->find('list', ['limit' => 200]);
		if($this->getRequest()->is('ajax')) {
			$this->viewBuilder()->setLayout('ajax'); 
			  $this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  '_serialize' => ['status', 'message', 'errors']
			  ]);
			$this->render('LanguageDictionary.LexicalEntries/ajax/add_row');
		}
    }
    /**
     * Edit method
     *
     * @param string|null $id Lexical Entry id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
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
		$filterParams = $this->LanguageTool->filterParams($finderoptions);
		//$collection = new Collection($finderoptions);
		//$result = $collection->toArray();
		
		if(!EMPTY( $finderoptions['page']))
		{
			$finderoptions['old_page'] = $finderoptions['page'];
			unset($finderoptions['page']);
		}
		elseif(!EMPTY( $getquery['page']))
		{
			$finderoptions['old_page'] = $getquery['page'];
			unset($finderoptions['page']);
		}
		if(!EMPTY( $finderoptions['return_page']))
		{
			$finderoptions['page'] = $finderoptions['return_page'];
			$finderoptions['old_page'] = $finderoptions['return_page'];
			unset($finderoptions['return_page']);
		}

            $lexicalEntry = $this->LexicalEntries->find('comments')->find('withTrashed')->where(['LexicalEntries.id'=>$id])->contain(['Dictionaries','LegacyWord','Sense','Sense.ClassificationCategories', 'LinguisticDescriptions', 'LinguisticDescriptions.LemonAttributes', 'Sense.LinguisticDescriptions', 'Sense.LinguisticDescriptions.LemonAttributes', 'CanonicalForm', 'CanonicalForm.LinguisticDescriptions', 'CanonicalForm.LinguisticDescriptions.LemonAttributes','TranslateableAsForm.LinguisticDescriptions', 'TranslateableAsForm.LinguisticDescriptions.LemonAttributes', 'QueryStringForms',
		    'Forms', 
		    'Forms.Languages', 'Forms.LinguisticDescriptions', 'Forms.LinguisticDescriptions.LemonAttributes',
		    'LemonForms', 
		    'LemonForms.Languages', 'LemonForms.LinguisticDescriptions', 'LemonForms.LinguisticDescriptions.LemonAttributes','Sense.CoverImg','Sense.CoverImg.ImageAssets','Sense.CoverSound','Sense.CoverSound.MediaAssets','Assets','Assets.Attributions','Assets.Attributions.Contributors','Assets.MediaAssets','Assets.ImageAssets','Images','Images.ImageAssets','Sounds','Sounds.MediaAssets', 'DefaultSentence', 'DefaultSentence.LdProperties', 'DefaultSentence.Sounds', 'SampleSentences', 'SampleSentences.LdProperties', 'SampleSentences.Sounds','Tags'])->first();
		
		$versions = $lexicalEntry->versions();
		/**/
		
	    // is this needed still?
	    if(EMPTY($lexicalEntry->sense))
	    {
		$senseTable = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');
		$sense = $senseTable->find()
				->where([
				'Senses.lexical_entry_id' => $id
			])
		->first();
		if(EMPTY($sense))
		{
			 $newsense = $senseTable->newEntity();
			 $newsense->lexical_entry_id = $id;
			 $newsense->slug = $lexicalEntry->name.'-'.$lexicalEntry->id.'-'.$lexicalEntry->translated;
			 $newsense->entry_name = $lexicalEntry->name.'-'.$lexicalEntry->translated;
			 $newsense->definition = $lexicalEntry->translated;
			 $newsense->created= Time::now();
			 $newsense->modified= Time::now();
			 
			 if($senseTable->save($newsense))
			 {
				$lexicalEntry->sense = $senseTable->find()
						->where([
						'Senses.lexical_entry_id' => $id
					])
				->first();
			 }
		}

            $lexicalEntry = $this->LexicalEntries->find('comments')->find('withTrashed')->where(['LexicalEntries.id'=>$id])->contain(['Dictionaries','LegacyWord','Sense','Sense.ClassificationCategories', 'LinguisticDescriptions', 'LinguisticDescriptions.LemonAttributes', 'Sense.LinguisticDescriptions', 'Sense.LinguisticDescriptions.LemonAttributes', 'CanonicalForm', 'CanonicalForm.LinguisticDescriptions', 'CanonicalForm.LinguisticDescriptions.LemonAttributes','TranslateableAsForm.LinguisticDescriptions', 'TranslateableAsForm.LinguisticDescriptions.LemonAttributes', 'QueryStringForms',
		    'Forms', 
		    'Forms.Languages', 'Forms.LinguisticDescriptions', 'Forms.LinguisticDescriptions.LemonAttributes',
		    'LemonForms', 
		    'LemonForms.Languages', 'LemonForms.LinguisticDescriptions', 'LemonForms.LinguisticDescriptions.LemonAttributes','Sense.CoverImg','Sense.CoverImg.ImageAssets','Sense.CoverSound','Sense.CoverSound.MediaAssets','Assets','Assets.Attributions','Assets.Attributions.Contributors','Assets.MediaAssets','Assets.ImageAssets','Images','Images.ImageAssets','Sounds','Sounds.MediaAssets', 'DefaultSentence', 'DefaultSentence.LdProperties', 'DefaultSentence.Sounds', 'SampleSentences', 'SampleSentences.LdProperties', 'SampleSentences.Sounds','Tags'])->first();
		
			$versions = $lexicalEntry->versions();
	    }
	    
	    // is this needed still?
	    if(EMPTY($lexicalEntry->canonical_form))
	    {
		$formsTable = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms');
		$canonicalForm = $formsTable->find()
				->where([
				'Forms.lexical_entry_id' => $id,
				'Forms.form_type' => 'canonical'
			])
		->first();
		if(EMPTY($canonicalForm))
		{
			 $newform = $formsTable->newEntity();
			 $newform->lexical_entry_id = $id;
			 $newform->language_id = 1;
			 $newform->form_type = 'canonical';
			 $newform->written_representation = $lexicalEntry->name;
			 $newform->slug = $lexicalEntry->name.'-'.$lexicalEntry->id;
			 $newform->created= Time::now();
			 $newform->modified= Time::now();
			 
			 if($formsTable->save($newform))
			 {
				$lexicalEntry->canonical_form = $formsTable->find()
					->where([
					'Forms.lexical_entry_id' => $id,
					'Forms.form_type' => 'canonical'
				  ])
				->first();
			 }
		}

            $lexicalEntry = $this->LexicalEntries->find('comments')->find('withTrashed')->where(['LexicalEntries.id'=>$id])->contain(['Dictionaries','LegacyWord','Sense','Sense.ClassificationCategories', 'LinguisticDescriptions', 'LinguisticDescriptions.LemonAttributes', 'Sense.LinguisticDescriptions', 'Sense.LinguisticDescriptions.LemonAttributes', 'CanonicalForm', 'CanonicalForm.LinguisticDescriptions', 'CanonicalForm.LinguisticDescriptions.LemonAttributes','TranslateableAsForm.LinguisticDescriptions', 'TranslateableAsForm.LinguisticDescriptions.LemonAttributes', 'QueryStringForms','Forms', 
		    'Forms.Languages', 'Forms.LinguisticDescriptions', 'Forms.LinguisticDescriptions.LemonAttributes',
		    'LemonForms', 
		    'LemonForms.Languages', 'LemonForms.LinguisticDescriptions', 'LemonForms.LinguisticDescriptions.LemonAttributes','Sense.CoverImg','Sense.CoverImg.ImageAssets','Sense.CoverSound','Sense.CoverSound.MediaAssets','Assets','Assets.Attributions','Assets.Attributions.Contributors','Assets.MediaAssets','Assets.ImageAssets','Images','Images.ImageAssets','Sounds','Sounds.MediaAssets', 'DefaultSentence', 'DefaultSentence.LdProperties', 'DefaultSentence.Sounds', 'SampleSentences', 'SampleSentences.LdProperties', 'SampleSentences.Sounds','Tags'])->first();
		
			$versions = $lexicalEntry->versions();
	    }
	    // is this needed still?
	    if(EMPTY($lexicalEntry->translateable_as_form))
	    {
		$formsTable = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms');
		$translateableForm = $formsTable->find()
				->where([
				'Forms.lexical_entry_id' => $id,
				'Forms.form_type' => 'translateable_as'
			])
		->first();
		if(EMPTY($translateableForm))
		{
			 $newform = $formsTable->newEntity();
			 $newform->lexical_entry_id = $id;
			 $newform->language_id = 2;
			 $newform->form_type = 'translateable_as';
			 $newform->written_representation = $lexicalEntry->translated;
			 $newform->slug = $lexicalEntry->translated.'-'.$lexicalEntry->id;
			 $newform->created= Time::now();
			 $newform->modified= Time::now();
			 
			 if($formsTable->save($newform))
			 {
				$lexicalEntry->translateable_as_form = $formsTable->find()
					->where([
					'Forms.lexical_entry_id' => $id,
					'Forms.form_type' => 'translateable_as'
				  ])
				->first();
			 }
		}

            $lexicalEntry = $this->LexicalEntries->find('comments')->find('withTrashed')->where(['LexicalEntries.id'=>$id])->contain(['Dictionaries','LegacyWord','Sense','Sense.ClassificationCategories', 'LinguisticDescriptions', 'LinguisticDescriptions.LemonAttributes', 'Sense.LinguisticDescriptions', 'Sense.LinguisticDescriptions.LemonAttributes', 'CanonicalForm', 'CanonicalForm.LinguisticDescriptions', 'CanonicalForm.LinguisticDescriptions.LemonAttributes','TranslateableAsForm.LinguisticDescriptions', 'TranslateableAsForm.LinguisticDescriptions.LemonAttributes', 'QueryStringForms', 
		    'Forms', 
		    'Forms.Languages', 'Forms.LinguisticDescriptions', 'Forms.LinguisticDescriptions.LemonAttributes',
		    'LemonForms', 
		    'LemonForms.Languages', 'LemonForms.LinguisticDescriptions', 'LemonForms.LinguisticDescriptions.LemonAttributes','Sense.CoverImg','Sense.CoverImg.ImageAssets','Sense.CoverSound','Sense.CoverSound.MediaAssets','Assets','Assets.Attributions','Assets.Attributions.Contributors','Assets.MediaAssets','Assets.ImageAssets','Images','Images.ImageAssets','Sounds','Sounds.MediaAssets', 'DefaultSentence', 'DefaultSentence.LdProperties', 'DefaultSentence.Sounds', 'SampleSentences', 'SampleSentences.LdProperties', 'SampleSentences.Sounds','Tags'])->first();
		
			$versions = $lexicalEntry->versions();
	    }
      	$classificationCategoriesTree = $this->LexicalEntries->Sense->ClassificationCategories->find('threaded', [ 'keyField' => 'id', 'parentField' => 'parent_id'])->where([ 'ClassificationCategories.name !=' => '' ])
      				->contain(
						['ParentClassificationCategories', 'ChildClassificationCategories', 
							'Senses'
						])
					->toArray();
					
  		$printedtreetry = $this->LexicalEntries->Sense->ClassificationCategories->printTree($classificationCategoriesTree, '', ['lexical_entry_id'=>$lexicalEntry->id]);
		/**/
        /**/
		$classificationCategories = $this->LexicalEntries->Sense->ClassificationCategories->find('all', ['limit' => 200])
		->map(function ($value, $key) {
			return [
				'value' => $value->id,
				'text' => $value->name,
				'data-parent-id' => $value->parent_id
			];
		})->toArray();
        /**/
       /** / if ($this->request->is(['patch', 'post', 'put'])) {
            $lexicalEntry = $this->LexicalEntries->patchEntity($lexicalEntry, $this->request->getData());
            if ($this->LexicalEntries->save($lexicalEntry)) {
                $this->Flash->success(__('The lexical entry has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The lexical entry could not be saved. Please, try again.'));
        }/**/
        
        /**/
		$status = 403;
		$msg = null;
		$errors = false;
		if ($this->request->is(['patch', 'post', 'put']) && !EMPTY($this->request->getData('name'))) {
			$status = 403;
			$msg = null;
			$errors = false;
			$this->LexicalEntries->validator()->remove('tags');
			$reqData = $this->request->getData();// Deleting tags
            if(isset($reqData['tags']) && trim($reqData['tags']) == '') {
                $lexicalEntry->tags = [];
				unset($reqData['tags']);
            }
            $lexicalEntry = $this->LexicalEntries->patchEntity($lexicalEntry, $reqData, ['validate' => false, 'associated'=>['Sense'=>['validate' => false], 'Forms'=>['validate' => false], 'Tags'] ]);
            if ($this->LexicalEntries->save($lexicalEntry,  ['associated'=>['Sense', 'Forms', 'Tags']] )) 
			{
                $this->Flash->success(__('The lexical entry has been saved.'));
				$status=200;
				$msg = 'entry saved';
            }
			else
			{
				$this->Flash->error(__('The lexical entry could not be saved. Please, try again.'));
				$status = 500;
				$msg = 'failed to save properly';
				$errors = true;
			}
			
        }
        // $languages = $this->LexicalEntries->Languages->find('list', ['limit' => 200]);
        $languages = $this->LexicalEntries->Languages->find('list', [
		        'keyField' => 'id',
		        'valueField' => 'name' // Assuming you have a 'name' field for languages
		    ])->toArray(); // Convert the result to an array
        $users = $this->LexicalEntries->Users->find()->combine('id','username');

        $dictionaries = $this->LexicalEntries->Dictionaries->find('list', ['limit' => 200]);
        $wordLists = $this->LexicalEntries->WordLists->find('list', ['limit' => 200]);
        
		$valueSetTable = TableRegistry::getTableLocator()->get('LanguageDictionary.LemonAttributes');
            $valueSets = $valueSetTable->find('all')->contain(['LemonValueSets'])->where(['LemonAttributes.model_class IN'=>['LexicalEntries','Forms']]);
		$valueSetArray = [];
		foreach($valueSets as $attribute)
		{
			if(!EMPTY($attribute->lemon_value_sets))
			{
				$thisset = [];
				foreach($attribute->lemon_value_sets as $thisvalue)
				{
                    if(!EMPTY($lexicalEntry->canonical_form->id) && $thisvalue->label=='canonical')
                    {
                        continue;
                    }
                    else
                    {
					    $thisset[$thisvalue->label] = $thisvalue->name;
				    }
				}
				$valueSetArray[$attribute->name] = $thisset;
			}
		}
		$soundlist = [];
		if(!EMPTY($lexicalEntry->sounds))
		{
			foreach($lexicalEntry->sounds as $thissound)
			{
				$soundlist[] = ['value'=>$thissound->id,'text'=>$thissound->name];
			}
		}
		$delimiter = ','; // same as delimiter at TagBehavior
		$tags = []; 
		$alltags = $lexicalEntry->tags;
		if($alltags != '')
		{
			foreach ($alltags as $tag):
			$tags[] = $tag->label;
			endforeach;
			$lexicalEntry->tags = implode($delimiter, $tags);
		} 
		$logs = $this->LexicalEntries->find('activity', ['scope' => [
						'LanguageDictionary.LexicalEntries',
						'LanguageDictionary.Forms',
						'LanguageDictionary.Senses',
						'Usermgmt.Users', 
						'LanguageDictionary.LinguisticDescriptions',
						'DigitalAssetManager.Assets',
						'TeamTasks.TeamTaskItemsWords',
					]
				])->where(['scope_id'=>$id])->limit(64);

        // Paginate the QueryStringForms
        $this->paginate = [
            'limit' => 10,  // Adjust limit as needed
            'order' => ['QueryStringForms.written_representation' => 'ASC'],  // Adjust order if needed
        ];
        $queryStringForms = $this->paginate($this->LexicalEntries->QueryStringForms->find()->contain(['Languages'])->where([
            'lexical_entry_id' => $id
        ]));
		$connected = $this->Auth->user('id'); 
		if ($this->request->is('ajax')) 
		{
		  $this->set([
			  'status' => $status,
			  'message' => $msg,
			  'errors' => $errors,
			  '_serialize' => ['status', 'message', 'errors', 'lexicalEntry']
		  ]);
		}
        $this->set(compact('lexicalEntry', 'queryStringForms', 'classificationCategories', 'classificationCategoriesTree', 'printedtreetry', 'dictionaries', 'languages', 'valueSetArray', 'finderoptions', 'soundlist', 'logs', 'connected', 'tags', 'versions', 'users', 'wordLists', 'filterParams', 'refererpage'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Lexical Entry id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $lexicalEntry = $this->LexicalEntries->get($id);
        if ($this->LexicalEntries->delete($lexicalEntry)) {
            $this->Flash->success(__('The lexical entry has been deleted.'));
        } else {
            $this->Flash->error(__('The lexical entry could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
	public function getCommentList($id=null)
	{
		if(!EMPTY($id))
		{
	        $lexicalEntry = $this->LexicalEntries->find('comments', ['modelClass'=>'LexicalEntries'])->where(['LexicalEntries.id' => $id])->first();
		} 
 		$connected = $this->Auth->user('id');
		 
		if ($this->request->is('ajax')) 
		{
			$this->viewBuilder()->layout('ajax');
		}
        $this->set(compact('lexicalEntry', 'connected'));
        $this->set('_serialize', $lexicalEntry);
	}
    
    /**
     * View in a popup dialog
     *
     * @param string|null $id Synonym id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
	public function wordPopup($id = null)
	{
		//if ($this->request->is('ajax')) {
    		$connected = $this->Auth->user('id');
			if($id == null){$id = $page = $this->request->getQuery('id'); } 
			 $container = ['Dictionaries','Sense','Sense.ClassificationCategories', 'LinguisticDescriptions', 'LinguisticDescriptions.LemonAttributes', 'Sense.LinguisticDescriptions', 'Sense.LinguisticDescriptions.LemonAttributes', 'CanonicalForm', 'CanonicalForm.LinguisticDescriptions', 'CanonicalForm.LinguisticDescriptions.LemonAttributes','TranslateableAsForm.LinguisticDescriptions', 'TranslateableAsForm.LinguisticDescriptions.LemonAttributes', 'Forms', 'Forms.LinguisticDescriptions', 'Forms.LinguisticDescriptions.LemonAttributes', 'LemonForms', 'LemonForms.LinguisticDescriptions', 'LemonForms.LinguisticDescriptions.LemonAttributes','Sense.CoverImg','Sense.CoverImg.ImageAssets','Sense.CoverSound','Sense.CoverSound.MediaAssets','Assets','Assets.MediaAssets','Assets.ImageAssets','Images','Images.ImageAssets','Sounds','Sounds.MediaAssets', 'DefaultSentence',  'DefaultSentence.LdProperties', 'DefaultSentence.Sounds.MediaAssets', 'SampleSentences',  'SampleSentences.LdProperties', 'SampleSentences.Sounds','SampleSentences.Sounds.MediaAssets', 'Tags' ];
   	 	$word = $this->LexicalEntries->find()->where(['LexicalEntries.id' => $id])->find('comments', ['modelClass'=>'LanguageDictionary.LexicalEntries'])->contain($container)->first();  
   	 	 
  
   	 	 
		$delimiter = ','; // same as delimiter at TagBehavior
		$tags = [];
		if(!EMPTY($word->tags))
		{
			$alltags = $word->tags;
			if($alltags != '')
			{
				foreach ($alltags as $tag):
				$tags[] = $tag->label;
				endforeach;
				$word->tags = implode($delimiter, $tags);
			}
		}
		$cats = [];
		if(!EMPTY($word->sense->classification_categories))
		{
			$allcats = $word->sense->classification_categories;
			if($allcats != '')
			{
				foreach ($allcats as $cat):
				$cats[] = $cat->name;
				endforeach;
				$word->sense->classification_categories = implode($delimiter, $cats);
			}
		}
		$other_forms = [];
		if(!EMPTY($word->lemon_forms))
		{
			$allforms = $word->lemon_forms;
			foreach($allforms as $forms)
			{ 
				if($forms->id != $word->canonical_form->id && $forms->id != $word->translateable_as_form->id)
				{
					$other_forms[] = $forms;
				}
			}
			$word->other_forms = $other_forms;
		}
			$this->set(compact('word', 'connected'));
			$this->set('_serialize', ['word', 'connected']);
		/** }
		else
		{
			return false;
		} /**/
	}
	
    
    public function commentTab($id = null)
    {
		$this->Flash->success(__('The comment has been changed.'));
    }
    
    public function trash($id = null)
    {
        $this->request->allowMethod(['post', 'delete', 'ajax']);
			$status = 403;
			$msg = null;
			$errors = false;
        $lexicalEntry = $this->LexicalEntries->find('withTrashed')->where(['LexicalEntries.id'=>$id])->first();
        if ($this->LexicalEntries->emptyTrash(['id'=>$id, 'trashed IS NOT'=>NULL])) {
             $doubletrashtest = $this->LexicalEntries->find('withTrashed')->where(['LexicalEntries.id'=>$id])->first();
             if(EMPTY($doubletrashtest)){
            $this->Flash->success(__('The lexicalEntry has been permanently deleted.'));
				$msg = "fully ";
				$status = 200;
			}
			else
			{
			    $msg = "trash falsely reported true";
				$status = 500;
				$errors = true;
			}
        } else {
            $this->Flash->error(__('The lexicalEntry could not be permanently deleted. Please, try again.'));
				$msg = "failed";
				$status = 500;
				$errors = true;
        }
        $this->set(compact('doubletrashtest', 'lexicalEntry'));
		$this->set([
		  'status' => $status,
		  'message' => $msg,
		  'errors' => $errors,
		  '_serialize' => ['status', 'message', 'errors']
		]); 
    }
    public function restore($id = null)
    {
        $this->request->allowMethod(['post', 'ajax']);
		$getquery = $this->request->getQueryParams(); 
		$formdata =  $this->request->getData();	 
		$finderoptions = array_merge($getquery, $formdata); 
			$status = 403;
			$msg = null;
			$errors = false;
		$finderoptions['actionname']='restore';
			 
        $lexicalEntry = $this->LexicalEntries->find('withTrashed')->where(['LexicalEntries.id'=>$id])->contain(['Forms', 'Sense', 'Sense.CoverImg', 'Sense.CoverSound', 'CanonicalForm','TranslateableAsForm'])->first();
		if ($this->LexicalEntries->restoreTrash($lexicalEntry)) {
            $this->Flash->success(__('The word has been restored.'));
				$msg = "restored";
				$status = 200;
        } else {
            $this->Flash->error(__('The word could not be restored. Please, try again.'));
				$msg = "failed";
				$status = 500;
				$errors = true;
        }
		$this->set(compact('lexicalEntry','finderoptions'));
		  $this->set([
			  'status' => $status,
			  'message' => $msg,
			  'errors' => $errors,
			  '_serialize' => ['status', 'message', 'errors']
		  ]); 
    }
     
    public function emptyTrash( )
    {
        $this->request->allowMethod(['post', 'delete']);
		/**/
        if ($this->LexicalEntries->emptyTrash()) {
            $this->Flash->success(__('trash contents have been permanently deleted.'));
        } else {
            $this->Flash->error(__('The trash could not be permanently deleted. Please, try again.'));
        }
		return $this->redirect($this->referer());
    }
	
   public function deleteTrash($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

			$status = 403;
			$msg = '';
			$errors = false;
			  
		/**/
        $lexicalEntry = $this->LexicalEntries->find('withTrashed')->where(['LexicalEntries.id'=>$id])->contain(['Forms', 'Sense', 'LinguisticDescription', 'LdProperties'])->first();
        if ($this->LexicalEntries->trash($lexicalEntry)) {
			$msg .= 'word: '.$lexicalEntry->name.' - delete permanently';
			$status = 200;
            $this->Flash->success(__('The lexicalEntry has been permanently deleted.'));
        } else {
			$status = 500;
			$errors = true;
			$msg .= 'couldnt delete permanently';
            $this->Flash->error(__('The lexicalEntry could not be permanently deleted. Please, try again.'));
        }
		$this->set([
		  'status' => $status,
		  'message' => $msg,
		  'errors' => $errors,
		  '_serialize' => ['status', 'message', 'errors']
		]); 
    }
    
    
	/**
	* add new asset attachment
	/**/
	public function addAsset($id = null, $assetid = null)
	{
		$container = ['Assets', 'Assets.ImageAssets', 'Assets.MediaAssets', 'Assets.DocumentAssets', 'Assets.FileAssets', 'Assets.Attributions', 'Assets.Attributions.Contributors', 'LexicalEntries']; 
        $this->request->allowMethod(['post', 'ajax']);
		$attachTable = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments');
        $attachment = $attachTable->newEntity(); 
        if ($this->request->is(['post' ]))
		{
			$status = 403;
			$msg = null;
			$errors = false;
			 
            $attachment = $attachTable->patchEntity($attachment, $this->request->getData());
            if ($attachTable->save($attachment)) {
				$attached = $attachTable->find('all')->where(['Attachments.id'=>$attachment->id])->contain($container)->first();
                $this->Flash->success(__('The attachment has been saved.'));
				$msg = "saved";
				$status = 200;
                //return $this->redirect($this->referer());
			$this->set(compact('attached'));
            }
            else
			{
				$attached = $attachment;
				$msg = "failed";
				$status = 500;
				$errors = true;
				$this->Flash->error(__('The attachment could not be saved. Please, try again.'));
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
        }
		$this->set(compact('attached'));
	}

	/**
	 * It displays search suggestions on all lexical_entries by both languages
	 *
	 * @access public
	 * @return void
	 */
	public function addAutoComplete()
	{
		$resultToPrint = [];


		if($this->getRequest()->is('ajax')) {

			$status = 403;
			$msg = null;
			$errors = false;

		$getquery = $this->request->getQueryParams();
		$formdata =  $this->request->getData();	
		$finderoptions = [];
		$finderoptions = array_merge($getquery, $formdata);
			
		$query = "";
		$fields = "";
		if(!EMPTY($finderoptions['term']))
		{
			$query =  $finderoptions['term'];
		}
		elseif(!EMPTY($getquery['term']))
		{
			$query =  $getquery['term'];
		}		
		// $query = strrev($query);
//		$query = $this->LexicalEntries->makeAccentInsensitive($query);
		// if(!EMPTY($finderoptions['language']) && $finderoptions['language']== 1 || !EMPTY($getquery['language']) && $getquery['language']==1)
		// {
		// 	$query = $this->LanguageTool->mbStrrev($query);
		// 	$fields = 'LexicalEntries.name';
		// 	$language_id = 1;
		// }
		if(!EMPTY($finderoptions['language']) && $finderoptions['language'] == 1 || !EMPTY($getquery['language']) && $getquery['language']==1)
		{
			$fields = 'LexicalEntries.name';
			$language_id = 1;
			// $query = strrev($query);
		}
		elseif(!EMPTY($finderoptions['language']) && $finderoptions['language'] == 2 || !EMPTY($getquery['language']) && $getquery['language']==2)
		{
			$fields = 'LexicalEntries.translated';
			$language_id = 2;
			// $query = strrev($query);
		}
		else
		{
			$fields = 'LexicalEntries.name,LexicalEntries.translated';
			$language_id = 3;
		}
			$results = [];
			if(!EMPTY($query)) {
				$results = $this->LexicalEntries->find('autoSuggest', ['limit' => 25, 'qstr' =>$query, 'lang' => $fields, 'language_id'=>$language_id])->sortBy('result_order',SORT_DESC)->toArray();
			}

			$reses= [];
			foreach($results as $res) {
				if(stripos($res->full_word, $query) !== false ) {
					$resultToPrint[] = ['id'=>$res->id,'value'=>$res->name,'name'=>$res->full_word,'sortorder'=>$res->result_order];
				}
			}
		echo json_encode($resultToPrint);exit;
			  $this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  '_serialize' => ['status', 'message', 'errors']
			  ]);
			$this->set(compact('resultToPrint'));
		}
		// echo json_encode($results);exit;
	}
	

    /**
     * GET LIST OF VALUES method
     *
     * @param string|null $Lid Lexical Entry id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function getValueSet($lid = null, $sel=null, $hascanonical=0, $hastranslatable=0)
    {
		$this->request->allowMethod(['get', 'ajax']); 
		$valuesetTable = TableRegistry::getTableLocator()->get('LemonValueSets'); 
        if($hastranslatable==1&&$hascanonical==1)
        {
            if($hastranslatable==1&&$sel=='translateable_as')
            {
                $lemonValueSets = $valuesetTable->find('all')->where(['LemonValueSets.lemon_attribute_id'=>$lid, 'LemonValueSets.name'=>'translateable_as']);
            }
            elseif($hascanonical==1&&$sel=='canonical')
            {
                $lemonValueSets = $valuesetTable->find('all')->where(['LemonValueSets.lemon_attribute_id'=>$lid, 'LemonValueSets.name'=>'canonical']);
            }
            elseif($lid==26)
            {
                $lemonValueSets = $valuesetTable->find('all')->where(['LemonValueSets.lemon_attribute_id'=>13]);
            }
            else
            {
                $lemonValueSets = $valuesetTable->find('all')->where(['LemonValueSets.lemon_attribute_id'=>$lid]);
            }
        }
		elseif($hastranslatable==0||$hascanonical==0)
		{
		    if($hascanonical==1&&$sel!=='canonical')
		    {
                $lemonValueSets = $valuesetTable->find('all')->where(['LemonValueSets.lemon_attribute_id'=>$lid, 'LemonValueSets.name !='=>'canonical']); 
            }
            if($hastranslatable==1&&$sel!=='translateable_as')
            {
                $lemonValueSets = $valuesetTable->find('all')->where(['LemonValueSets.lemon_attribute_id'=>$lid, 'LemonValueSets.name !='=>'translateable_as']); 
            }
            else
            {
                $lemonValueSets = $valuesetTable->find('all')->where(['LemonValueSets.lemon_attribute_id'=>$lid]);
            }
		}
        if ($this->request->is(['get' ]))
		{
			$status = 403;
			$msg = null;
			$errors = false;
			  
			if ($this->request->is('ajax')) 
			{
			  $this->set([
				  'status' => $status,
				  'message' => $msg,
				  'errors' => $errors,
				  '_serialize' => ['status', 'message', 'errors']
			  ]);
			}
			$this->set(compact('lemonValueSets','sel', 'hascanonical'));
        } 
		$this->set(compact('lemonValueSets','sel', 'hascanonical'));
    }
    	/**
	* add new asset attachment
	/**/
	public function addRecAsset($id = null, $assetid = null)
	{
		$container = ['Assets', 'Assets.ImageAssets', 'Assets.MediaAssets', 'Assets.DocumentAssets', 'Assets.FileAssets', 'Assets.Attributions', 'Assets.Attributions.Contributors']; 
        $this->request->allowMethod(['post', 'ajax']);
		$attachTable = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments');
		$data = $this->request->getData();
		if(!EMPTY($id))
		{
			$attachment = $attachTable->find('all')->where(['Attachments.id'=>$id])->contain($container)->first();
			$attachment->asset_id = $data['asset_id'];
		}
		if(EMPTY($attachment))
		{
			$attachment = $attachTable->newEntity(); 
            $attachment = $attachTable->patchEntity($attachment, $this->request->getData());
		}
        if ($this->request->is(['post' ]))
		{
			$status = 403;
			$msg = null;
			$errors = false;
			 
            if ($attachTable->save($attachment)) {
				$attached = $attachTable->find('all')->where(['Attachments.id'=>$attachment->id])->contain($container)->first();
                $this->Flash->success(__('The attachment has been saved.'));
				$msg = "saved";
				$status = 200;
                //return $this->redirect($this->referer());
            }
            else
			{
				$attached = $attachment;
				$msg = "failed";
				$status = 500;
				$errors = true;
				$this->Flash->error(__('The attachment could not be saved. Please, try again.'));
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
			$this->set(compact('attached'));
        }
		$this->set(compact('attached'));
	}
	
	/**/
public function export($id=null)
{
	$getquery = $this->request->getQueryParams();
    $this->set('getquery', $getquery);
	$formdata =  $this->request->getData();	
	$finderoptions = [];
	$finderoptions = array_merge($getquery, $formdata);
	$filterParams = $this->LanguageTool->filterParams($finderoptions);

     $settings = [
    	'finder' => [
    		'searchWords' => $finderoptions,
        	],
        'contain' => ['Users', 'Forms', 'LinguisticDescriptions', 'Sense', 'Sense.CoverImg', 'Sense.CoverSound']
        ]; 
    $entries = $this->LexicalEntries->find('searchWords', $finderoptions);
	
	$data = [];
	
	foreach($entries as $entry)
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
    $this->set(compact('data', '_serialize',  '_header', '_delimiter', '_enclosure', '_newline', '_bom'));
	$this->response = $this->response->withDownload('my-file.csv');
	return;
}  
    public function ajaxDelete($id = null)
    {
        $this->request->allowMethod(['post', 'delete', 'put', 'ajax', 'get']);

			$status = 403;
			$msg = '';
			$errors = false;

        $lexicalEntry = $this->LexicalEntries->get($id);
        if ($this->LexicalEntries->delete($lexicalEntry)) {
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
	}
/** /
	/* function that connects with generic javascript delete function
	/**/
    // public function ajaxDelete($id = null)
    // {
    //     $this->request->allowMethod(['post', 'delete']);
	// 		$status = 403;
	// 		$msg = null;
	// 		$errors = false;
			  
    //     $lexicalEntry = $this->lexicalEntry->get($id);
    //     if ($this->LexicalEntries->delete($lexicalEntry)) {
	// 			$response = 1;
	// 			$msg = "deleted";
	// 			$status = 200;
    //         $this->Flash->success(__('The attachment has been deleted.'));
    //     } else {
    //     	$response = 0;
	// 			$msg = "failed to delete";
	// 			$status = 500;
	// 			$errors = true;
    //         $this->Flash->error(__('The attachment could not be deleted. Please, try again.'));
    //     }
        
	// 	if ($this->request->is('ajax')) 
	// 	{
	// 		  $this->set([
	// 			  'status' => $status,
	// 			  'message' => $msg,
	// 			  'errors' => $errors,
	// 			  '_serialize' => ['status', 'message', 'errors', 'response']
	// 		  ]); 
	// 	}
	// 	else
	// 	{
	// 		return $this->redirect(  $this->referer() );
	// 	}
    // }
/** /
/* ajax
/**/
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
				$delent = $this->LexicalEntries->get($delid, [
					'contain' => ['Sense', 'Forms']
				]);        
				if ($this->LexicalEntries->delete($delent)) {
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
	
	/**/
	// get parts of speech list
	/**/
	public function getPatOfSpeechSet()
	{
		$valueSetTable = TableRegistry::getTableLocator()->get('LanguageDictionary.LemonAttributes');

        $valueSets = $valueSetTable->find('all')->contain(['LemonValueSets'])->where(['LemonAttributes.id'=>'3'])->toList();
        
		$valueSetArray = [];
		foreach($valueSets as $attribute)
		{
			if(!EMPTY($attribute->lemon_value_sets))
			{
				$thisset = [];
				foreach($attribute->lemon_value_sets as $thisvalue)
				{
					$thisset[$thisvalue->label] = $thisvalue->name;
				}
				$valueSetArray[$attribute->name] = $thisset;
			}
		}
		$partsOfSpeechSet = $valueSetArray['part_of_speech'];
		return $partsOfSpeechSet;
	}
}
