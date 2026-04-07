<?php
/**
 * @author Florian Krämer
 * @copyright 2012 - 2016 Florian Krämer
 * @license MIT
 */
namespace DigitalAssetManager\Lib;

// CakePHP5-TODO: use Flysystem utilities instead
use Cake\Core\Configure;
use Cake\Datasource\EntityInterface;
// CakePHP5-TODO: use \RecursiveDirectoryIterator instead
// use Cake\Filesystem\Folder;
// CakePHP5-TODO: use \SplFileInfo or fopen() instead
// use Cake\Filesystem\File;
 
/**/
/**
 * DocumentProcessingTrait
 *
 * Use this trait for Storage Listeners  that should process and upload audio and video files.
 */
trait DocumentProcessingTrait {

	protected string $_imageProcessorClass = ''; // CakePHP5-TODO: Use Intervention\Image or Imagine instead
	protected $_imageProcessor = null;
	
	protected $_unoconv_path = '/usr/bin';
	protected $_soffice_path = '/usr/bin'; 
	protected $_convert_fullpath = '/usr/bin/convert'; 
	protected $_documentVersions = [];
	protected $_documentVersionHashes = [];
	protected $_defaultOutput = [];
	protected $_entityinfo = null;
/**
	 * Convenience method to auto create ALL and auto remove ALL document versions for
	 * an entity.
	 *
	 * Call this in your listener after you stored or removed a file that has document
	 * versions. If you need more details in your logic around creating or removing
	 * document versions use the other methods from this trait to implement the checks
	 * and behavior you need.
	 *
	 * @param \Cake\Datasource\EntityInterface
	 * @param string $action `create` or `remove`
	 * @return array
	 */
	 
	public function imageProcessor(array $config = [], $renew = false) {
		if (!empty($this->_imageProcessor) && $renew === false) {
			return $this->_imageProcessor;
		} 
		$class = $this->_imageProcessorClass;
		$this->_imageProcessor = new $class($config);
		return $this->_imageProcessor;
	}
	
	
	public function autoProcessDocumentVersions(EntityInterface $entity, $action) {
		$_entityinfo = $entity;
		if (!in_array($action, ['create', 'remove'])) {
			throw new \InvalidArgumentException();
		}
		$this->_loadDocumentProcessingFromConfig();
		if (!isset($this->_documentVersions[$entity->model])) {
			return false;
		}
		$method = $action . 'AllDocumentVersions';
		return $this->{$method}($entity);
	}
	
		public function remove_extension($filebase)
		{
			$withoutExt = preg_replace('/\\.[^.\\s]{3,4}$/', '', $filebase);
			return $withoutExt;
		}

	 
	 	public static function generateHashes($configPath = 'FileStorage') {
		if (is_array($configPath)) {
			$documentVersions = $configPath;
		} else {
			$documentVersions = Configure::read($configPath . '.documentVersions');
		}
		if (is_null($documentVersions)) {
			throw new \RuntimeException(sprintf(' document processing configuration in "%s" is missing!', $configPath . '.documentVersions'));
		}
		self::ksortRecursive($documentVersions);
		foreach ($documentVersions as $model => $version) {
			foreach ($version as $name => $operations) {
				Configure::write($configPath . '.documentHashes.' . $model . '.' . $name, self::hashOperations($operations));
			}
		}
		return Configure::read($configPath . '.documentHashes');
	}
	

	/**
	 * Loads the document processing configuration into the class.
	 *
	 * @return void$thumbnail = $image->thumbnail(new Imagine\Image\Box(100, 100));

	 */
	protected function _loadDocumentProcessingFromConfig() {
		$this->_documentVersions = (array)Configure::read('FileStorage.documentVersions');
		$this->_documentVersionHashes = StorageUtils::generateDocumentHashes();
		$this->_defaultOutput = (array)Configure::read('FileStorage.defaultOutput');
	}
	

	/**
	 * Gets the document processor instance.
	 *
	 * @param array $config
	 * @return mixed
	 */
	public function documentProcessor(array $config = [], $renew = false) {
		if (!empty($this->_documentProcessor) && $renew === false) {
			return $this->_documentProcessor;
		}
		$this->_loadDocumentProcessingFromConfig();
		$class = $this->_documentProcessorClass;
		$this->_documentProcessor = new $class($config);
		return $this->_documentProcessor;
	}


	
	public function getDocumentVersionHash($model, $version) {
		if (empty($this->_documentVersionHashes[$model][$version])) {
			throw new \RuntimeException(sprintf('Version "%s" for identifier "%s" does not exist!', $version, $model));
		}
		return $this->_documentVersionHashes[$model][$version];
	}
	
	

	/**
	 * Check that the document versions exist before doing something with them.
	 *
	 * @throws \RuntimeException
	 * @param string $identifier
	 * @param array $versions
	 * @return void
	 */
	protected function _checkDocumentVersions($identifier, array $versions) {
		if (!isset($this->_documentVersions[$identifier])) {
			throw new \RuntimeException(sprintf('No document version config found for identifier "%s"!', $identifier));
		}
		foreach ($versions as $version) {
			if (!isset($this->_documentVersions[$identifier][$version])) {
				throw new \RuntimeException(sprintf('Invalid version "%s" for identifier "%s"!', $identifier, $version));
			}
		}
	}

	/**
	 * Gets all document version config keys for a specific identifier.
	 *
	 * @param string $identifier
	 * @throws \RuntimeException
	 * @return array
	 */
	public function getAllVersionsKeysForModel($identifier) {
		if (!isset($this->_documentVersions[$identifier])) {
			throw new \RuntimeException(sprintf('No document config present for identifier "%s"!', $identifier));
		}
		return array_keys($this->_documentVersions[$identifier]);
	}

	/**
	 * Convenience method to create ALL versions for an entity.
	 *
	 * @param \Cake\Datasource\EntityInterface
	 * @return array
	 */
	public function createAllDocumentVersions(EntityInterface $entity, array $options = []) {
		return $this->createDocumentVersions(
			$entity,
			$this->getAllVersionsKeysForModel($entity->model),
			$options
		);
	}

	/**
	 * Creates the document versions of an entity.
	 *
	 * @param \Cake\Datasource\EntityInterface $entity
	 * @param array $versions Versions array.
	 * @param array $options Imagine save options.
	 * @return array
	 */
	public function createDocumentVersions(EntityInterface $entity, array $versions, array $options = []) 
	{
		$this->_checkDocumentVersions($entity->model, $versions);

		$options += $this->_defaultOutput + [
			'overwrite' => true
		];

		$result = [];
		$storage = $this->storageAdapter($entity->adapter);
		foreach ($this->_documentVersions[$entity->model] as $version => $operations) {
			if (!in_array($version, $versions)) {
				continue;
			}
			  
			$saveOptions['format'] = $entity->extension;
			
			if (isset($operations['extension'])) {
				$saveOptions['extension'] = $operations['extension']['outext'];
				unset($operations['extension']);
			}
			else
			{
				$saveOptions['extension'] = $entity->extension;
			}

			$path = $this->documentVersionPath($entity, $version, 'fullPath', $saveOptions);
			try {
				if ($options['overwrite'] || !$storage->has($path)) {
				unset($saveOptions['overwrite']);
				$saveOptions['entname'] = $entity->filename;
				$saveOptions['extension'] = $entity->extension;
				$output = $this->createTmpFile();
				$tmpFile = $this->_tmpFile($storage, $this->pathBuilder()->fullPath($entity));
				$this->batchProcess($tmpFile, $output, $operations, $saveOptions);
				$storage->write($path, file_get_contents($output), true);
				 
					unlink($tmpFile);
					unlink($output);
				}
				$result[$version] = [
					'status' => 'success ',
					'path' => $path,
					'hash' => $this->getDocumentVersionHash($entity->model, $version)
				];
			} catch (\Exception $e) {
				$result[$version] = [
					'status' => 'error',
					'error' => $e->getMessage(),
					'line' => $e->getLine(),
					'file' => $e->getFile()
				];
			}
		}
		return $result;
	}
	/**
	 * Removes document versions of an entity.
	 *
	 * @param \Cake\Datasource\EntityInterface $entity
	 * @param array List of document version to remove for that entity.
	 * @param array $versions
	 * @param array $options
	 * @return array
	 */
	public function removeDocumentVersions(EntityInterface $entity, array $versions, array $options = []) 
	{
		$result = [];
		
		$hash = $this->getDocumentVersionHash($entity->model, 'documentthumb');
		$path = $this->pathBuilder()->fullPath($entity, ['fileSuffix' => '.' . $hash]);
		$result['documentthumb'] = [
			'status' => 'success',
			'hash' => $hash,
			'path' => $path
		];
		try {
			$this->storageAdapter($entity->adapter)->delete($path);
		} catch (\Exception $e) {
			$result['documentthumb']['status'] = 'error';
			$result['documentthumb']['error'] = $e->getMessage();
		}
		
		$hash = $this->getDocumentVersionHash($entity->model, 'documentprev');
		$path = $this->pathBuilder()->fullPath($entity, ['fileSuffix' => '.' . $hash]);
		$result['documentprev'] = [
			'status' => 'success',
			'hash' => $hash,
			'path' => $path
		];
		try {
			$this->storageAdapter($entity->adapter)->delete($path);
		} catch (\Exception $e) {
			$result['documentprev']['status'] = 'error';
			$result['documentprev']['error'] = $e->getMessage();
		}
		
		return $result;
	}
	

	public function documentVersionPath(EntityInterface $entity, $version, $type = 'fullPath', $options = []) {
		if (empty($version)) {
			// Temporary fix for GH #116, this should be fixed in the helper and by
			// introducing getting an URL by event as well in the long run.
			return $this->pathBuilder()->url($entity, $options);
		} else {
			$hash = $this->getDocumentVersionHash($entity->model, $version);
		}


		$output = $this->_defaultOutput + ['format' => $entity->extension];
		if(!EMPTY($options['extension']))
		{
			$output['format'] = $options['extension'];
			$options += [
				'preserveExtension' => false
			];
		}
		$options += [
			'fileSuffix' => '.' . $hash . '.' . $output['format']
		];

		return $this->pathBuilder()->{$type}($entity, $options);
	}
	
		public function batchProcess($tmpFile, $output = null, $operations, $documentOptions = []) {
		foreach ($operations as $operation => $params) {
			if (method_exists($this, $operation)) {
				$this->{$operation}($params, $tmpFile, $output, $documentOptions);
			} else {
				throw new \BadMethodCallException(sprintf('Unsupported document operation %s!', $operation));
			}
		}

	}
	 

public function doc_preview( $options = [], $tmpFile, $output, $documentOptions )
{
	  $unoconv_extensions = array(
		"ods","csv","xls","doc","docx","odt","odp","html","rtf","txt","ppt","pptx","sxw","sdw","html","psw","rtf","sdw","pdb","bib","txt","ltx","sdd","sda","odg","sdc","potx","key"
		);
	
		$done = []; 
		$out = "";
	if (in_array($documentOptions['extension'], $unoconv_extensions)  )
		{
			$cmd = "unoconv -f pdf -o " . escapeshellarg($output . ".pdf") . " " . escapeshellarg($tmpFile);
			exec($cmd, $out, $done);  
			$file = new File($output);
			$file->write(file_get_contents($output.'.pdf'), 'w', true);
			$file->close();
		}

		/** try making odt files out of txt ? /**/
		if ( $documentOptions['extension']=="txt" )
		{
			$cmd = "soffice --headless --convert-to odt " . escapeshellarg($tmpFile) . " --outdir " . escapeshellarg(TMP);
			exec($cmd, $out, $done); 
			$txtOdtPdf = $tmpFile.'.odt';
			
			if(filesize($txtOdtPdf) > 0)
			{
			$cmd = "unoconv -f pdf -o " . escapeshellarg($output . ".pdf") . " " . escapeshellarg($txtOdtPdf);
			exec($cmd, $out, $done);  
			$file = new File($output);
			$file->write(file_get_contents($output.".pdf"), 'w', true);
			$file->close();
			}
		} 
		/** try making odt files out of txt ? /**/
		if ($documentOptions['extension']=="pdf"  )
		{
			$file = new File($output);
			$file->write(file_get_contents($tmpFile), 'w', true);
			$file->close();
		}
		
		return file_get_contents($output);	
 }
 
 public function doc_thumb(  $options = [], $tmpFile, $output, $documentOptions )
 {
		$done = []; 
		$out = "";	  $unoconv_extensions = array(
		"ods","xls","doc","docx","odt","odp","html","rtf","txt","ppt","pptx","sxw","sdw","html","psw","rtf","sdw","pdb","bib","txt","ltx","sdd","sda","odg","sdc","potx","key"
		);
	
	/* ----------------------------------------
		Try OpenDocument Format
	   ----------------------------------------
	*/
	if ((($documentOptions['format']=="odt") || ($documentOptions['format']=="ott") || ($documentOptions['format']=="odg") || ($documentOptions['format']=="otg") || ($documentOptions['format']=="odp") || ($documentOptions['format']=="otp") || ($documentOptions['format']=="ods") || ($documentOptions['format']=="ots") || ($documentOptions['format']=="odf") || ($documentOptions['format']=="otf") || ($documentOptions['format']=="odm") || ($documentOptions['format']=="oth"))    ) 
		{
		$cmd = "unzip -p " . escapeshellarg($tmpFile) . " 'Thumbnails/thumbnail.png' > " . escapeshellarg(TMP . "target");

			exec($cmd, $out, $done); 
		$cmd = "convert -format PNG " . escapeshellarg(TMP . "target[0]") . " " . escapeshellarg($output); 
		exec($cmd);

		if(file_exists($output)){ return file_get_contents($output);}
		}


	/* ----------------------------------------
		Try Microsoft OfficeOpenXML Format
		Also try Micrsoft XPS... the sample document I've seen uses the same path for the preview, 
		so it will likely work in most cases, but I think the specs allow it to go anywhere.
	   ----------------------------------------
	*/
	if ((($documentOptions['format']=="docx") || ($documentOptions['format']=="xlsx") || ($documentOptions['format']=="pptx") || ($documentOptions['format']=="xps")) && in_array($documentOptions['format'], $unoconv_extensions) )
		{
		$tmpout = $output.'.jpg';
		$tmpout2 = $output.'.png';
		$cmd = 'unzip -p ' . escapeshellarg($tmpFile) . ' "docProps/thumbnail.jpeg" > ' . escapeshellarg($tmpout);
			exec($cmd, $out, $done);  
			if(filesize($tmpout) > 0)
			{
				$odcommand = 'convert -thumbnail "100x80+256" -format PNG8 ' . escapeshellarg($tmpout) . ' ' . escapeshellarg($tmpout2);
				exec($odcommand, $out, $done);  
				if(file_exists($tmpout2))
				{
				$file = new File($output);
				$file->write(file_get_contents($tmpout2), 'w', true);
				$file->close();
				}
			}
			else
			{
				$odcommand = 'convert -thumbnail "100x80+256" -format PNG8 ' . escapeshellarg(WWW_ROOT . 'img' . DS . 'blankfile.png') . ' ' . escapeshellarg($output);
				exec($odcommand, $out, $done);  
			}
		if(file_exists($output)){ return file_get_contents($output);} 
		}

	if ( $documentOptions['format']=="pdf" )
		{
		$tmppdfpng = $output.'.png';
		$cmd = 'convert -thumbnail "100x80+256" -format PNG8 -background white -alpha remove ' . escapeshellarg($tmpFile . '[0]') . ' ' . escapeshellarg($tmppdfpng);

			exec($cmd, $out, $done); 
 
			if(file_exists($tmppdfpng))
			{
			$file = new File($output);
			$file->write(file_get_contents($tmppdfpng), 'w', true);
			$file->close();
			}
			
		if(file_exists($output)){ return file_get_contents($output);}
		else{
			$file = new File($output);
			$file->write(file_get_contents(WWW_ROOT."img".DS."blankfile.png"), 'w', true);
			$file->close();
			return file_get_contents($output);
			}
		}

	/* ----------------------------------------
		Try text file to JPG conversion
	   ----------------------------------------
	*/
	# Support text files simply by rendering them on a JPEG.
	if ($documentOptions['format']=="txt"  || $documentOptions['format']=="csv" )
		{
			/** / 
			$imagine = new Imagine();
			$text= substr(wordwrap(file_get_contents($tmpFile),90), 0, 150);
			$image = $imagine->open(WWW_ROOT.'img'.DS.'blankfile.png');
			$palette = new RGB();
			$image->effects()
				->negative()
				->colorize($palette->color('f1f1f1', 42));
			
			$font = new Font(WWW_ROOT.'css'.DS.'aboriginal_sans'.DS.'Aboriginal_Sans_REGULAR_939.ttf', 8, $palette->color('131313')); 
			$image->draw()
				->text($text, $font, new Point(3, 5), 0, 80);
			$thumbnail = $image->thumbnail(new Box(100, 100));
			$thumbnail->save($output); 
			if(file_exists($output)){ return file_get_contents($output);}
			/**/
			$txttext = substr(wordwrap(file_get_contents($tmpFile), 90), 0, 150);
			$font = WWW_ROOT . "css/aboriginal_sans/Aboriginal_Sans_REGULAR_939.ttf";
			// CakePHP5-SECURITY: $txttext is user content - do NOT pass via shell, use Intervention/Image instead
			// TODO: Replace exec(magick) with PHP-native image generation (intervention/image or Imagick extension)
			$cmd = 'magick convert -size 100x100 canvas:none -font ' . escapeshellarg($font) . ' -pointsize 8 '
				. '-draw ' . escapeshellarg('text 3,5 \'' . str_replace("'", "\\'", $txttext) . '\'')
				. ' -channel RGBA -fill black -stroke black ' . escapeshellarg($output);
  			exec($cmd, $out, $done); 
 
			if(file_exists($output)){ return file_get_contents($output);}
			else{ 
				$file = new File($output);
				$file->write(file_get_contents(WWW_ROOT."img".DS."blankfile.png"), 'w', true);
				$file->close();
				return file_get_contents($output);
				}
			/** /
			$text=wordwrap(file_get_contents($tmpFile),90);
			$width=650;$height=850;

			$im=imagecreatetruecolor($width,$height);
			$col=imagecolorallocate($im,255,255,255);
			imagefilledrectangle($im,0,0,$width,$height,$col);
			$col=imagecolorallocate($im,0,0,0);
			//imagettftext($im,9,0,10,25,$col,$font,$text);
			imagejpeg($im,$output);
			if(file_exists($output)){ return file_get_contents($output);}
			/**/
		}
	return false;
}
	
	
}
	
