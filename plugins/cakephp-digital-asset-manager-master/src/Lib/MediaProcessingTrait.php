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

use Imagine\Gd\Imagine;
use Imagine\Image\Box;
use Imagine\Image\Palette\RGB;
use Imagine\Gd\Font;
use Imagine\Image\Point;
/**/
/**
 * MediaProcessingTrait
 *
 * Use this trait for Storage Listeners  that should process and upload audio and video files.
 */
trait MediaProcessingTrait {

	protected $_mediaProcessorClass = 'FFMpeg\CakeFfmpegConnection';
	protected $_mediaProcessor = null;
	protected $_imageProcessor = null;
	protected $_ffmpeg_preview_videos = null;
	protected $ffmpeg_audio_params = null;
	protected $_mediaVersions = [];
	protected $_mediaVersionHashes = [];
	protected $_defaultOutput = [];
	protected $_entityinfo = null;
/**
	 * Convenience method to auto create ALL and auto remove ALL media versions for
	 * an entity.
	 *
	 * Call this in your listener after you stored or removed a file that has media
	 * versions. If you need more details in your logic around creating or removing
	 * media versions use the other methods from this trait to implement the checks
	 * and behavior you need.
	 *
	 * @param \Cake\Datasource\EntityInterface
	 * @param string $action `create` or `remove`
	 * @return array
	 */
	 
	 	public static function generateHashes($configPath = 'FileStorage') {
		if (is_array($configPath)) {
			$mediaVersions = $configPath;
		} else {
			$mediaVersions = Configure::read($configPath . '.mediaVersions');
		}
		if (is_null($mediaVersions)) {
			throw new \RuntimeException(sprintf(' media processing configuration in "%s" is missing!', $configPath . '.mediaVersions'));
		}
		self::ksortRecursive($mediaVersions);
		foreach ($mediaVersions as $model => $version) {
			foreach ($version as $name => $operations) {
				Configure::write($configPath . '.mediaHashes.' . $model . '.' . $name, self::hashOperations($operations));
			}
		}
		return Configure::read($configPath . '.mediaHashes');
	}
	
	public function autoProcessMediaVersions(EntityInterface $entity, $action) {
		$_entityinfo = $entity;
		if (!in_array($action, ['create', 'remove'])) {
			throw new \InvalidArgumentException();
		}
		$this->_loadMediaProcessingFromConfig();
		if (!isset($this->_mediaVersions[$entity->model])) {
			return false;
		}
		$method = $action . 'AllMediaVersions';
		return $this->{$method}($entity);
	}

	/**
	 * Loads the media processing configuration into the class.
	 *
	 * @return void$thumbnail = $image->thumbnail(new Imagine\Image\Box(100, 100));

	 */
	protected function _loadMediaProcessingFromConfig() {
		$this->_mediaVersions = (array)Configure::read('FileStorage.mediaVersions');
		$this->_ffmpeg_preview_videos = Configure::read('filesettings.ffmpeg_preview_videos');
		$this->ffmpeg_audio_params = (array)Configure::read('filesettings.ffmpeg_audio_params');
		$this->_ffmpeg_audio_params = Configure::read('filesettings.ffmpeg_audio_params');
		$this->_mediaVersionHashes = StorageUtils::generateMediaHashes();
		$this->_defaultOutput = (array)Configure::read('FileStorage.defaultOutput');
	}
	

	/**
	 * Gets the media processor instance.
	 *
	 * @param array $config
	 * @return mixed
	 */
	public function mediaProcessor(array $config = [], $renew = false) {
		if (!empty($this->_mediaProcessor) && $renew === false) {
			return $this->_mediaProcessor;
		}
		$this->_loadMediaProcessingFromConfig();
		$class = $this->_mediaProcessorClass;
		$this->_mediaProcessor = new $class($config);
		return $this->_mediaProcessor;
	}


	
	public function getMediaVersionHash($model, $version) {
		if (empty($this->_mediaVersionHashes[$model][$version])) {
			throw new \RuntimeException(sprintf('Version "%s" for identifier "%s" does not exist!', $version, $model));
		}
		return $this->_mediaVersionHashes[$model][$version];
	}
	
	

	/**
	 * Check that the media versions exist before doing something with them.
	 *
	 * @throws \RuntimeException
	 * @param string $identifier
	 * @param array $versions
	 * @return void
	 */
	protected function _checkMediaVersions($identifier, array $versions) {
		if (!isset($this->_mediaVersions[$identifier])) {
			throw new \RuntimeException(sprintf('No media version config found for identifier "%s"!', $identifier));
		}
		foreach ($versions as $version) {
			if (!isset($this->_mediaVersions[$identifier][$version])) {
				throw new \RuntimeException(sprintf('Invalid version "%s" for identifier "%s"!', $identifier, $version));
			}
		}
	}

	/**
	 * Gets all media version config keys for a specific identifier.
	 *
	 * @param string $identifier
	 * @throws \RuntimeException
	 * @return array
	 */
	public function getAllVersionsKeysForModel($identifier) {
		if (!isset($this->_mediaVersions[$identifier])) {
			throw new \RuntimeException(sprintf('No media config present for identifier "%s"!', $identifier));
		}
		return array_keys($this->_mediaVersions[$identifier]);
	}

	/**
	 * Convenience method to create ALL versions for an entity.
	 *
	 * @param \Cake\Datasource\EntityInterface
	 * @return array
	 */
	public function createAllMediaVersions(EntityInterface $entity, array $options = []) {
		return $this->createMediaVersions(
			$entity,
			$this->getAllVersionsKeysForModel($entity->model),
			$options
		);
	}

	/**
	 * Creates the media versions of an entity.
	 *
	 * @param \Cake\Datasource\EntityInterface $entity
	 * @param array $versions Versions array.
	 * @param array $options Imagine save options.
	 * @return array
	 */
	public function createMediaVersions(EntityInterface $entity, array $versions, array $options = []) {
		$this->_checkMediaVersions($entity->model, $versions);

		$options += $this->_defaultOutput + [
			'overwrite' => true
		];

		$result = [];
		$storage = $this->storageAdapter($entity->adapter);
		foreach ($this->_mediaVersions[$entity->model] as $version => $operations) {
			if (!in_array($version, $versions)) {
				continue;
			}
			
			$saveOptions = $options + ['format' => $entity->extension];
			
			if(in_array($entity->extension, ['aif', 'iff', 'm3u', 'm4a', 'mid', 'mp3', 'mpa', 'wav', 'wma', 'flac']))
			{
				$media_type = 'audio';
			}
			elseif(in_array($entity->extension, ['mp4', 'avi', 'mov', 'MOV', 'mpg', 'ogg', 'swf', 'mkv', 'webm', '3gp', 'wmv']))
			{
				$media_type = 'video';
			}
			if (isset($operations['extension'])) {
				$saveOptions['extension'] = $operations['extension'][$media_type];
				unset($operations['extension']);
			}
			$saveOptions['media_type'] = $media_type;

			$path = $this->mediaVersionPath($entity, $version, 'fullPath', $saveOptions);
			try {
				if ($options['overwrite'] || !$storage->has($path)) {
				unset($saveOptions['overwrite']);
				$saveOptions['entname'] = $entity->filename;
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
					'hash' => $this->getMediaVersionHash($entity->model, $version)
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
	 * Removes media versions of an entity.
	 *
	 * @param \Cake\Datasource\EntityInterface $entity
	 * @param array List of media version to remove for that entity.
	 * @param array $versions
	 * @param array $options
	 * @return array
	 */
	public function removeMediaVersions(EntityInterface $entity, array $versions, array $options = []) 
	{
		$result = [];
		
		$hash = $this->getMediaVersionHash($entity->model, 'mediathumb');
		$path = $this->pathBuilder()->fullPath($entity, ['fileSuffix' => '.' . $hash]);
		$result['mediathumb'] = [
			'status' => 'success',
			'hash' => $hash,
			'path' => $path
		];
		try {
			$this->storageAdapter($entity->adapter)->delete($path);
		} catch (\Exception $e) {
			$result['mediathumb']['status'] = 'error';
			$result['mediathumb']['error'] = $e->getMessage();
		}
		
		$hash = $this->getMediaVersionHash($entity->model, 'mediaprev');
		$path = $this->pathBuilder()->fullPath($entity, ['fileSuffix' => '.' . $hash]);
		$result['mediaprev'] = [
			'status' => 'success',
			'hash' => $hash,
			'path' => $path
		];
		try {
			$this->storageAdapter($entity->adapter)->delete($path);
		} catch (\Exception $e) {
			$result['mediaprev']['status'] = 'error';
			$result['mediaprev']['error'] = $e->getMessage();
		}
		
		return $result;
	}
	

	public function mediaVersionPath(EntityInterface $entity, $version, $type = 'fullPath', $options = []) {
		if (empty($version)) {
			// Temporary fix for GH #116, this should be fixed in the helper and by
			// introducing getting an URL by event as well in the long run.
			return $this->pathBuilder()->url($entity, $options);
		} else {
			$hash = $this->getMediaVersionHash($entity->model, $version);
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
	
		public function batchProcess($tmpFile, $output = null, $operations, $mediaOptions = []) {
		foreach ($operations as $operation => $params) {
			if (method_exists($this, $operation)) {
				$this->{$operation}($params, $tmpFile, $output, $mediaOptions);
			} else {
				throw new \BadMethodCallException(sprintf('Unsupported media operation %s!', $operation));
			}
		}

	}
	
	
	public function preview($options = [], $tmpFile, $output, $mediaOptions )
	{
		/** /$probeduration = "ffprobe -v error -show_entries format=duration \
  -of default=noprint_wrappers=1:nokey=1 ".$tmpFile; 
		if($probeduration <  $options['clipduration'] )
		{
			//$options['clipduration'] = $probeduration;
		} /**/
			$clipped =  " -ss ".$options['timelocation']." -t ".$options['clipduration'];
		if($mediaOptions['media_type'] == 'video')
		{
			$vf = "scale=iw*min(".$options['width']."/iw\,".$options['height']."/ih):ih*min(3".$options['width']."/iw\,".$options['height']."/ih),pad=".$options['width'].":".$options['height'].":(".$options['width']."-iw)/2:(".$options['height']."-ih)/2";
			
			$vcodec = "libvpx";
			$acodec = "libvorbis";
			$ffCommand = "ffmpeg -i " . escapeshellarg($tmpFile) . " -vf '" . $vf . "' " . $clipped . " " . $this->_ffmpeg_preview_videos . " " . escapeshellarg($output) . ";";

		}
		elseif($mediaOptions['media_type'] == 'audio')
		{
			$ffCommand = "ffmpeg -i " . escapeshellarg($tmpFile) . " " . $this->_ffmpeg_audio_params . " -f mp3 " . escapeshellarg($output) . ";";
		}
			$done = [];
			exec($ffCommand, $out, $done);
			return file_get_contents($output);
	}
	
	
	public function thumbnail($options = [], $tmpFile, $output, $mediaOptions ) // $starttime = '00:00:0.0', $duration = 20)
	{
		$done = []; 
	if($mediaOptions['media_type'] == 'video')
		{
			$ffCommand = "ffmpeg -ss " . escapeshellarg($options['timelocation']) . " -i " . escapeshellarg($tmpFile) . " -t 1 -s 300x380 -f image2 " . escapeshellarg($output) . ";";
			exec($ffCommand, $out, $done);
		}
		elseif($mediaOptions['media_type'] == 'audio')
		{
			/**/
			 $tmpout = $output.'.png';
			$ffCommand = "ffmpeg -i " . escapeshellarg($tmpFile) . " -r 25 -filter_complex 'compand=points=-70/-70|-60/-20|1/0,showwavespic=s=300x380' -ar 56k -frames:v 1 " . escapeshellarg($tmpout) . ";";
			exec($ffCommand, $out, $done);
			$file = new File($output);
			$file->write(file_get_contents($tmpout), 'w', true);
			$file->close();
			/*
			$mediaOptions = array(
				'title' => $mediaOptions['entname']
			);
			$imagine = new Imagine();
			$image = $imagine->open(WWW_ROOT.'img'.DS.'maticons'.DS.'musicbg.png');
			$palette = new RGB();
			$image->effects()
				->negative()
				->colorize($palette->color('f1f1f1', 42));
			
			$font = new Font(WWW_ROOT.'font'.DS.'CANDY.TTF', 18, $palette->color('131313'));
			$textstr = substr($mediaOptions['title'],0, 7);
			$textstr .= ' '.substr($mediaOptions['title'],7, 7);
			$textstr .= ' '.substr($mediaOptions['title'],13, 7);
			$image->draw()
				->text($textstr, $font, new Point(10, 15), 0, 80);
			$thumbnail = $image->thumbnail(new Box(100, 100));
			$thumbnail->save($output); /**/

		}
			return file_get_contents($output);
	}
	
	
}
	
