<?php
namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;

use Cake\Validation\Validator;
use Cake\Utility\Hash;
use Cake\Utility\Text;
use Cake\Event\EventInterface;
// CakePHP5-TODO: Cake\Filesystem\Folder removed - use \RecursiveDirectoryIterator or \SplFileInfo instead
// use Cake\Filesystem\Folder;
// CakePHP5-TODO: Cake\Filesystem\File removed - use \SplFileInfo or \fopen instead
// use Cake\Filesystem\File;
use ArrayObject;
/**
 * Assets Model
 *
 * @property \Cake\ORM\Association\BelongsTo $ParentAssets
 * @property \Cake\ORM\Association\BelongsTo $Users
 * @property \Cake\ORM\Association\BelongsTo $AssetTypes
 * @property \Cake\ORM\Association\HasMany $ChildAssets
 * @property \Cake\ORM\Association\HasMany $AssetsCollectedAssets
 * @property \Cake\ORM\Association\HasMany $CollectedAssets
 * @property \Cake\ORM\Association\HasMany $DataBlobs
 * @property \Cake\ORM\Association\BelongsToMany $CollectedAssets
 * @property \Cake\ORM\Association\BelongsToMany $MetaInfos
 *
 * @method \DigitalAssetManager\Model\Entity\Asset get($primaryKey, $options = [])
 * @method \DigitalAssetManager\Model\Entity\Asset newEntity($data = null, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Asset[] newEntities(array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Asset|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \DigitalAssetManager\Model\Entity\Asset patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Asset[] patchEntities($entities, array $data, array $options = [])
 * @method \DigitalAssetManager\Model\Entity\Asset findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 * @mixin \Cake\ORM\Behavior\TreeBehavior
 */
class AssetsTable extends Table
{

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('assets');
        
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
    	 // CakePHP5-TODO: Slug behavior - install muffin/slug ^4.0
		 // CakePHP5-TODO: Tags behavior - install muffin/tags ^4.0
        $this->addBehavior('Timestamp');
		 $this->addBehavior('Tree');
    	// CakePHP5-TODO: Version behavior not yet migrated

        $this->belongsTo('ParentAssets', [
            'className' => 'DigitalAssetManager.Assets',
            'foreignKey' => 'parent_id'
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
            'className' => 'CakeDC/Users.Users'
        ]);
        $this->belongsTo('AssetTypes', [
            'foreignKey' => 'asset_type_id',
            'joinType' => 'INNER',
            'className' => 'DigitalAssetManager.AssetTypes'
        ]);
        $this->hasOne('ImageAssets', [
            'className' => 'DigitalAssetManager.ImageAssets',
            'foreignKey' => 'foreign_key',
            'conditions' => [
                'ImageAssets.model' => 'ImageAsset'
            ],
				 'dependent' => true
        ]);
        $this->hasOne('FileAssets', [
            'className' => 'DigitalAssetManager.FileAssets',
            'foreignKey' => 'foreign_key',
            'conditions' => [
                'FileAssets.model' => 'FileAsset'
            ],
				 'dependent' => true
        ]);
        $this->hasOne('RasterImgAssets', [
            'className' => 'DigitalAssetManager.RasterImgAssets',
            'foreignKey' => 'foreign_key',
            'conditions' => [
                'RasterImgAssets.model' => 'RasterImgAsset'
            ]
        ]);
        $this->hasOne('VectorImgAssets', [
            'className' => 'DigitalAssetManager.VectorImgAssets',
            'foreignKey' => 'foreign_key',
            'conditions' => [
                'VectorImgAssets.model' => 'VectorImgAsset'
            ]
        ]);
        $this->hasOne('MediaAssets', [
            'className' => 'DigitalAssetManager.MediaAssets',
            'foreignKey' => 'foreign_key',
            'conditions' => [
                'MediaAssets.model' => 'MediaAsset'
            ],
				 'dependent' => true,
        ]);
        $this->hasOne('DocumentAssets', [
            'className' => 'DigitalAssetManager.DocumentAssets',
            'foreignKey' => 'foreign_key',
            'conditions' => [
                'DocumentAssets.model' => 'DocumentAsset'
            ],
				 'dependent' => true,
        ]);
        $this->hasOne('DataBlobs', [
            'foreignKey' => 'asset_id',
            'className' => 'DigitalAssetManager.DataBlobs',
				 'dependent' => true,
        ]);
        $this->hasMany('AssetLink', [   
            'className' => 'DigitalAssetManager.Attachments',  
            'foreignKey' => 'foreign_key', 
            'conditions' => [
                'AssetLink.model' => 'AssetLink'
            ],
        ]);
        $this->hasMany('ChildAssets', [
            'className' => 'DigitalAssetManager.Assets',
            'foreignKey' => 'parent_id',
            'conditions' => [
                'ChildAssets.asset_type_id NOT IN' => [9,10]
            ],
        ]);
        $this->hasMany('CollectedAssets', [
            'joinType' => 'INNER',
            'className' => 'DigitalAssetManager.CollectedAssets'
        ]); 
        $this->belongsToMany('Assets', [
            'className' => 'DigitalAssetManager.Assets',
            'joinTable' => 'attachments',
            'foreignKey' => 'foreign_key',
        ]);
        $this->belongsToMany('LexicalEntries', [
            'className' => 'LanguageDictionary.LexicalEntries',
            'joinTable' => 'attachments',
            'foreignKey' => 'foreign_key',
        ]);
        $this->belongsToMany('Senses', [
            'className' => 'LanguageDictionary.Senses',
            'joinTable' => 'attachments',
            'foreignKey' => 'foreign_key',
        ]);
        $this->belongsToMany('LinguisticDescriptions', [
            'className' => 'LanguageDictionary.LinguisticDescriptions',
            'through' => 'attachments',
            'joinTable' => 'attachments',
            'foreignKey' => 'asset_id',
            'targetForeignKey' => 'foreign_key',
        ]);
		
        $this->hasMany('Attachments', [
            'foreignKey' => 'asset_id',
            'className' => 'DigitalAssetManager.Attachments'
        ]);		 
        $this->hasMany('FlexFields', [
            'foreignKey' => 'second_value',
            'className' => 'LanguageDictionary.FlexFields'
        ]);
        $this->hasMany('MetaInfos', [ 
            'className' => 'DigitalAssetManager.MetaInfos'
        ]);
        $this->hasMany('Attributions', [ 
            'className' => 'DigitalAssetManager.Attributions'
        ]);
        $this->hasMany('Speakers', [ 
            'className' => 'DigitalAssetManager.Attributions',
            'conditions' => [
                'Speakers.type' => 'speaker'
            ],
        ]);
        $this->hasMany('Performers', [ 
            'className' => 'DigitalAssetManager.Attributions',
            'conditions' => [
                'Performers.type' => 'performer'
            ],
        ]);
        $this->hasMany('Authors', [ 
            'className' => 'DigitalAssetManager.Attributions',
            'conditions' => [
                'Authors.type' => 'author'
            ],
        ]);
        $this->hasMany('Creators', [ 
            'className' => 'DigitalAssetManager.Attributions',
            'conditions' => [
                'Creators.type' => 'creator'
            ],
        ]);
        $this->hasMany('Appearances', [ 
            'className' => 'DigitalAssetManager.Attributions',
            'conditions' => [
                'Appearances.type' => 'appearing'
            ],
        ]);
    }
    /* Trying to assign asset type by mimetype ... and maybe use extension as backup check s/**/
public function beforeMarshal(Event $event, ArrayObject $data, ArrayObject $options)
{
	// include getID3() library (can be in a different directory if full path is specified)
	//require_once('/var/www/html/cake36/getID3/getid3/getid3.php');
	
	if(!EMPTY($data['file']))
	{
		$data['checksum'] = md5_file($data['file']['tmp_name']);
		$upfilesize = $data['file']['size'];
		$duplicate_search = $this->find('duplicate', ['upfilesize' => $upfilesize,'checksum'=>$data['checksum']]);
		if(!EMPTY($duplicate_search->id))
		{
			//unset($data['file']);
			$data['asset_type_id'] =  18; 
			$data['CollectedAsset'] =  [
				'child_asset_id' => $duplicate_search->id,
				'collection_type' => 'sylink'
			]; 
		}
		elseif(!EMPTY($data['file']['type']))
		{
			$metainfoarr = []; 
			switch($data['file']['type'])
			{
				case 'image/jpeg':
				case 'image/jpg':
				case 'image/png':
				case 'image/gif':
				case 'image/svg+xml':
				case 'image/x-canon-cr2': 
						$data['asset_type_id'] =  6; 
						break;
				case 'image/bmp':
				case 'image/tiff':
				case 'image/x-xcf': 
				/*
				add :
					dds
					psd
					psimage
					tga
					thm
					yuv
					application/postscript
				/**/
						$data['asset_type_id'] =  17; 
						break;
				/*
					VectorImgAssets 
					ai
				/**/
				case 'application/vnd.adobe.illustrator':
				case 'image/x-eps':
				case 'application/postscript':
						$data['asset_type_id'] =  17; 
						break;
				case 'video/x-msvideo':
				case 'video/mp4':
				case 'video/webm':
				case 'video/quicktime':
				case 'video/x-matroska':
				case 'video/x-flv':
				case 'video/mpeg':
				case 'video/x-ms-asf':
				case 'video/3gpp':
						$data['asset_type_id'] =  5; 
						$tmpFile =   TMP.Text::uuid();  
						$cmd = "ffmpeg -i ".escapeshellarg($data['file']['tmp_name'])." -c copy -map_metadata 0 -map_metadata:s:v 0:s:v -map_metadata:s:a 0:s:a -f ffmetadata ".escapeshellarg($tmpFile);			
						exec($cmd, $out, $done);
						  $fn = fopen($tmpFile,"r");
						   
						  while(! feof($fn))  {
							$fline = fgets($fn);
							//split at "="
							$splitline = explode('=', $fline, 2);
							// make meta_infos array with column keys
							if(!EMPTY($splitline[1]))
							{
								$metainfoarr[] = ['section'=>'-', 'name'=>$splitline[0], 'value'=>$splitline[1]];
							}
						  }
						  $data['meta_infos'] = $metainfoarr;
						  fclose($fn);
						/**/
						break;
				/* AudioAssets
					Audio
					aif
					iff
					m3u
					m4a
					mid
					mp3 audio/mpeg
					mpa
					wav audio/x-wav
					wma audio/x-ms-wma
					audio/flac
				/**/
				case 'audio/x-wav':
				case 'audio/wav':
				case 'audio/mpeg':
				case 'audio/x-ms-wma':
				case 'audio/flac'; // case '':
				case 'audio/ogg':
				case 'audio/mp3':
						$data['asset_type_id'] =  4;
						/**/
						$tmpFile =   TMP.Text::uuid();  
						$cmd = "ffmpeg -i ".escapeshellarg($data['file']['tmp_name'])." -c copy -map_metadata 0 -map_metadata:s:a 0:s:a -f ffmetadata ".escapeshellarg($tmpFile);			
						exec($cmd, $out, $done);
						  $fn = fopen($tmpFile,"r");
						   
						  while(! feof($fn))  {
							$fline = fgets($fn);
							//split at "="
							$splitline = explode('=', $fline, 2);
							// make meta_infos array with column keys
							if(!EMPTY($splitline[1]))
							{
								$metainfoarr[] = ['section'=>'-', 'name'=>$splitline[0], 'value'=>$splitline[1]];
							}
						  }
						  $data['meta_infos'] = $metainfoarr;
						  fclose($fn);
						/**/
						break;
				case 'application/vnd.openxmlformats-officedocument.wordprocessingml.document':
				case 'application/octet-stream':
				case 'application/vnd.oasis.opendocument.text':
				case 'application/pdf':
				case 'application/msword':
				case 'application/vnd.oasis.opendocument.spreadsheet':
				case 'application/vnd.oasis.opendocument.presentation':
				case 'text/plain':
				case 'text/csv': 
						if(preg_match('/(.ai)$/', $data['file']['name']))
						{
							$data['asset_type_id'] =  17;
						}
						else
						{
							$data['asset_type_id'] =  2; 
						}
							break;
				case 'application/zlib':
				case '':
				default:
						$data['asset_type_id'] =  8;
						break;
			}
		}
		if($data['asset_type_id']==4 || $data['asset_type_id']==5 )
		{
			$tmpFile =   TMP.Text::uuid();  
			$cmd = "ffmpeg -i ".escapeshellarg($data['file']['tmp_name'])." -c copy -map_metadata 0 -map_metadata:s:v 0:s:v -map_metadata:s:a 0:s:a -f ffmetadata ".escapeshellarg($tmpFile);			
			exec($cmd, $out, $done);
			  $fn = fopen($tmpFile,"r");
			   
			  while(! feof($fn))  {
				$fline = fgets($fn);
				//split at "="
				$splitline = explode('=', $fline, 2);
				// make meta_infos array with column keys
				if(!EMPTY($splitline[1]))
				{
					$metainfoarr[] = ['section'=>'-', 'name'=>$splitline[0], 'value'=>$splitline[1]];
				}
			  }
			  $data['meta_infos'] = $metainfoarr;
			  fclose($fn);
		}
		
		if( $data['asset_type_id']==17 || $data['asset_type_id']==6 || $data['asset_type_id']==2 && $data['file']['type'] !== 'text/plain')
		{
			$tmpFile =   TMP.Text::uuid();  
			$cmd = "exiftool -G -a ".escapeshellarg($data['file']['tmp_name'])." > ".escapeshellarg($tmpFile); // TODO: use proc_open for safe redirect			
			exec($cmd, $out, $done);
			  $fn = fopen($tmpFile,"r");
			   
			  while(! feof($fn))  {
				$fline = fgets($fn);
				//split at "="
				$splitline = explode(': ', $fline, 2);
				// make meta_infos array with column keys
				if(!EMPTY($splitline[1]))
				{
					$pattern = '/\[([A-Z])\w+\]/';
					preg_match($pattern, $splitline[0], $matches);
					if(!EMPTY($matches[0]))
					{
						$metasection = $matches[0];
						$metaname = preg_replace($pattern, '', $splitline[0]);
					}
					else
					{
						$metasection = '-';
						$metaname = $splitline[0];
					}
					$metainfoarr[] = ['section'=>$metasection, 'name'=>trim($metaname), 'value'=>$splitline[1]];
				}
			  }
			  $data['meta_infos'] = $metainfoarr;
			  fclose($fn);
			   
		}
	} 
	/** /
	//if mimetype is blank, extract and check extension.
	// especially for ms word files coming up blank for some reason	
	if(!EMPTY($data['file']['name']))
	{
		$ext = substr($data['file']['name'],strrpos($data['file']['name'],'.',-1),strlen($data['file']['name']));
		if($ext=='docx' )
		{
			$data['asset_type_id'] =  2; 
		}
	} /**/
	/**/
} 
	
    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->requirePresence('name', 'create')
            ->notEmpty('name');

        $validator
            ->requirePresence('description', 'create')
            ->notEmpty('description');
 
            		
        return $validator;
    }


    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'));
        $rules->add($rules->existsIn(['asset_type_id'], 'AssetTypes'));
        return $rules;
    }
    
		 
	// The $query argument is a query builder instance.User
	// The $options array will contain the 'tags' option we passed
	// to find('tagged') in our controller action.
	public function findTagged(SelectQuery $query, array $options)
	{
		 $columns = [
		     'Assets.id', 'Assets.user_id', 'Assets.name',
		     'Assets.description', 'Assets.slug', 'Assets.created',
		 ];

		 $query = $query
					->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'DataBlobs', 'ImageAssets', 'FileAssets', 'MediaAssets', 'Tags']
						)
		     		->distinct($columns);

		 if (!empty($options['tags'])) {
		     // Find articles that have one or more of the provided tags.
		     $query->innerJoinWith('Tags')
		         ->where(['Tags.label IN' => $options['tags']]);
		 }		   
		 return $query->group(['Assets.id']);
	}

		 
	// The $query argument is a query builder instance.User
	// The $options array will contain the 'tags' option we passed
	// to find('tagged') in our controller action.
	public function findSearched(SelectQuery $query, array $options)
	{
		 $columns = [
		     'Assets.id', 'Assets.user_id', 'Assets.name',
		     'Assets.description', 'Assets.slug', 'Assets.created',
		 ];

		 $query = $query
					->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'DataBlobs', 'ImageAssets', 'FileAssets', 'MediaAssets', 'Tags']
						)
		     		->distinct($columns);

	
		 if (!empty($options['tags'])) {
		     // Find articles that have one or more of the provided tags.
		     $query = $this->findTagged($query, $options);
		 }		   
		 
  		if (!empty($options['searchstr'])) {
		     // Find articles that have one or more of the provided tags.
		    $query =  $query 
		    					->orWhere(['Assets.name LIKE' => '%'.$options['searchstr'].'%'])
		     					->orWhere(['Assets.description LIKE' => '%'.$options['searchstr'].'%']);
		 }
		 $query = $query->where(['Assets.asset_type_id IN' => $options['typeids'] 
		 						]);      
		 return $query->group(['Assets.id']);
	}
	
	public function findCollected(SelectQuery $query, array $options)
	{
		 $columns = [
		     'Assets.id', 'Assets.user_id', 'Assets.name',
		     'Assets.description', 'Assets.slug', 'Assets.created',
		 ];

		 $query = $query
					->contain(
						['ParentAssets', 'Users', 'AssetTypes', 'CollectedAssets', 'MetaInfos', 'ChildAssets', 'DataBlobs', 'ImageAssets', 'FileAssets', 'MediaAssets', 'Tags']
						)
		     		->distinct($columns);
		if(!EMPTY($options['collected_ids']))
		{
			 $query->where([ 'Assets.id IN' => $options['collected_ids'] ]);
		}
		else
		{
			 $query->where([ 'Assets.id' => null ]);
		}
		 return $query->group(['Assets.id']);
	}
	
	public function tmpAssetFileLink(Entity $entity, $folder = null, $checkAndCreatePath = true) 
	{
		if (is_null($folder)) {
			$folder = TMP;
		}
		if ($checkAndCreatePath === true && !is_dir($folder)) {
			new Folder($folder, true);
		}
		if (!EMPTY($entity))
		{
		   $tmplink = $folder . Text::uiid;
			
			if(!EMPTY($entity->data_blob))
			{
				/* ***************************** 
				/* check download filetype
				/* create appropriate file headers
				/* write data_blob to new file after headers
				/* $retfile = /file/Assets/newfilename
				/* ************************** */
				$retfile = "#";
			}
			elseif(!EMPTY($entity->file_asset))
			{
				$assfile = $entity->file_asset['path'];
			}
			elseif(!EMPTY($entity->image_asset))
			{
				$assfile = $entity->image_asset['path'];
			}
			elseif(!EMPTY($entity->media_asset))
			{
				$assfile = $entity->media_asset['path'];
			}
			if(EMPTY($retfile))
			{
				$retfile = symlink($assfile, $tmplink);
			}
			return $retfile;
		}
	}
	
	
	
	public function guessAttach($entity)
	{
		if (preg_match( '/[a-z\d]+_[a-z\d]+_[a-z\d]+\.svg/', $entity->filename) || preg_match( '/[a-z\d]+_[a-z\d]+_[a-z\d]+\.mp3/' , $entity->filename)|| preg_match( '/[a-z\d]+_[a-z\d]+_[a-z\d]+\.wav/' , $entity->filename) )
		{
			$dataarr = [];
			$soft_parent_array = explode('_', $entity->filename);
			$dataarr['canonical_form'] = $soft_parent_array[0] ;
			$dataarr['translateable_as'] = $soft_parent_array[1] ;
			$serial_number = preg_replace('/\.svg/', '', $soft_parent_array[2]);
			$serial_number = preg_replace('/\.mp3/', '', $soft_parent_array[2]);
			$serial_number = preg_replace('/\.wav/', '', $soft_parent_array[2]);
			$dataarr['serial_number'] = $serial_number;
		}
		elseif( preg_match('/[a-z\d]+_[a-z\d]+\.svg/', $entity->filename) || preg_match('/[a-z\d]+_[a-z\d]+\.mp3/', $entity->filename) || preg_match('/[a-z\d]+_[a-z\d]+\.wav/', $entity->filename) 		)
		{
			$dataarr = [];
			$soft_parent_array = explode('_', $entity->filename);
			$dataarr['canonical_form'] = $soft_parent_array[0] ;
			$transnoext =	preg_replace('/\.svg/', '', $soft_parent_array[1]);
			$transnoext =	preg_replace('/\.mp3/', '', $soft_parent_array[1]);
			$transnoext =	preg_replace('/\.wav/', '', $soft_parent_array[1]);
			$dataarr['translateable_as'] = $transnoext;
			$dataarr['serial_number'] = -1;
		}

		if(!EMPTY($dataarr))
		{
			$words = $this->getTableLocator()->get('Words');
			$query = $words->find()
				->where([
					1,
					'OR' => [ ['serial_number' => $dataarr['serial_number'] ], ['canonical_form LIKE' => $dataarr['canonical_form'] ], ['translateable_as LIKE' => $dataarr['translateable_as'] ]  ],
						]);
			$maybewords = $query->first();
			if(EMPTY($maybewords->coverimg) AND $entity->model == "ImageAsset")
			{
				$maybewords->coverimg = $entity->foreign_key;
				$words->save($maybewords);
				$attachme['active'] = 1;
			}
			
			if(EMPTY($maybewords->coversound) AND $entity->model == "MediaAsset" AND $entity->extension == "mp3" OR $entity->extension == "wav")
			{
				$maybewords->coversound = $entity->foreign_key;
				$words->save($maybewords);
				$attachme['active'] = 1;
			}
			
			$attachme['asset_id'] = $entity->foreign_key;
			$attachme['model'] = 'Words';
			$attachme['foreign_key'] = $maybewords->id;
			
			$attachmentTable = $this->getTableLocator()->get('Attachments');
			$attachment = $attachmentTable->newEntity();
	        $attachment = $attachmentTable->patchEntity($attachment, $attachme);			
			$attachmentTable->save($attachment);
		}
	}

	public function printTree(Array $data, $returnTree = '')
	{
		foreach($data as $elm)
		{
			if(EMPTY($returnTree))
			{
				$hiddencheckshowsibs = 1;
				$extraclass = "show-children";
			} 
		    $returnTree .= '<li data-folderid="'.$elm['id'].'"';
		      if(isset($elm['children'])) { $returnTree .=  ' class="has-children"'; }
		      $returnTree .= '>';
		    
		    if(isset($elm['children']))
		    {
            	$returnTree .=  '<input type="checkbox" name ="group-'.$elm['id'].'" id="group-'.$elm['id'].'">';
            	$returnTree .=  '<label for="group-'.$elm['id'].'">';
     			$returnTree .=  '<a href="#" data-folderid="'.$elm['id'].'">'.$elm['name'].'</a></label>';
	    		$returnTree .=  '<ul';
		    	if(EMPTY($hiddencheckshowsibs))
		    	{
		    		$returnTree .=  ' class="'.$extraclass.'"';
		    	}
	    		$returnTree .=  '>';
	            
		        $returnTree .=  $this->printTree($elm['children'],'');
		        $returnTree .=  '</ul>';
		    }
		    else
		    {
			    $returnTree .= '<a href="#" class="folders" data-folderid="'.$elm['id'].'">'.$elm['name'].'</a>';
		    }
		    $returnTree .= '</li>';
		}
		return $returnTree;
	}
	
	
	function NiceDisplayFiletypeFormat(&$fileinfo) 
	{

		if (empty($fileinfo['fileformat'])) {
			return '-';
		}

		$output  = $fileinfo['fileformat'];
		if (empty($fileinfo['video']['dataformat']) && empty($fileinfo['audio']['dataformat'])) {
			return $output;  // 'gif'
		}
		if (empty($fileinfo['video']['dataformat']) && !empty($fileinfo['audio']['dataformat'])) {
			if ($fileinfo['fileformat'] == $fileinfo['audio']['dataformat']) {
				return $output; // 'mp3'
			}
			$output .= '.'.$fileinfo['audio']['dataformat']; // 'ogg.flac'
			return $output;
		}
		if (!empty($fileinfo['video']['dataformat']) && empty($fileinfo['audio']['dataformat'])) {
			if ($fileinfo['fileformat'] == $fileinfo['video']['dataformat']) {
				return $output; // 'mpeg'
			}
			$output .= '.'.$fileinfo['video']['dataformat']; // 'riff.avi'
			return $output;
		}
		if ($fileinfo['video']['dataformat'] == $fileinfo['audio']['dataformat']) {
			if ($fileinfo['fileformat'] == $fileinfo['video']['dataformat']) {
				return $output; // 'real'
			}
			$output .= '.'.$fileinfo['video']['dataformat']; // any examples?
			return $output;
		}
		$output .= '.'.$fileinfo['video']['dataformat'];
		$output .= '.'.$fileinfo['audio']['dataformat']; // asf.wmv.wma
		return $output;

	}
	
	/*
	** Check to see if file is already stored
	**
	/**/
	public function findDuplicate(SelectQuery $query, array $options)
	{
		 $query = $query
					->contain(
						['ImageAssets', 'FileAssets', 'MediaAssets']
						);
		 $query->where([ 'Assets.checksum' => $options['checksum'] ,
						'OR' =>
							[
							'FileAssets.filesize' => $options['upfilesize'], 'ImageAssets.filesize' => $options['upfilesize'], 'MediaAssets.filesize' => $options['upfilesize']
							]
						]);
		  
		 return $query->first();
	}
}
