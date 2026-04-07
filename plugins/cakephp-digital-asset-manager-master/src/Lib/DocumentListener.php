<?php
namespace DigitalAssetManager\Lib;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use InvalidArgumentException;
// CakePHP5-TODO: use DigitalAssetManager\Lib\AbstractStorageListener; // needs implementation
/**
 * Base FileStorage Event Listener for the CakePHP FileStorage plugin
 *
 * @author Florian Krämer
 * @license MIT
 */
class DocumentListener extends AbstractListener {
	use DocumentProcessingTrait;
	/**
	 * Default settings
	 *
	 * @var array
	 */
	protected $_defaultConfig = [
		'pathBuilder' => 'Base',
		'pathBuilderOptions' => [
			'modelFolder' => true,
        'preserveFilename' => true,
        'preserveExtension' => false,
		],
		'fileHash' => false, 
	];
	/**
	 * List of adapter classes the event listener can work with.
	 *
	 * It is used in FileStorageEventListenerBase::getAdapterClassName to get
	 * the class, to detect if an event passed to this listener should be
	 * processed or not.
	 *
	 * By default the base listener will NOT check if the listener and it's
	 * path builder configuration is compatible with any provided storage
	 * backend!
	 *
	 * @var array
	 */
	public $_adapterClasses = [];
	/**
	 * Implemented Events
	 *
	 * @return array
	 */
	public function implementedEvents(): array {
		return array_merge(parent::implementedEvents(), [
			'FileStorage.afterSave' => 'afterSave',
			'FileStorage.afterDelete' => 'afterDelete',
			'DocumentAsset.afterSave' => 'afterSave',
			'DocumentAsset.afterDelete' => 'afterDelete',
			'DocumentVersion.removeVersion' => 'removeDocumentVersion',
			'DocumentVersion.createVersion' => 'createDocumentVersion',
			'DocumentVersion.getVersions' => 'documentPath'
		]);
	}
	/**
	 * File removal is handled AFTER the database record was deleted.
	 *
	 * No need to use an adapter here, just delete the whole folder using cakes Folder class
	 *
	 * @param \Cake\Event\Event $event
	 * @param \Cake\Datasource\EntityInterface $entity
	 * @return void
	 */
	public function afterDelete(Event $event, EntityInterface $entity) {
		if ($this->_checkEvent($event)) {
			$event->result = $this->_deleteFile($event);;
			$event->stopPropagation();
		}
	}
	/**
	 * Save the file to the storage backend after the record was created.
	 *
	 * @param \Cake\Event\Event $event
	 * @param \Cake\Datasource\EntityInterface $entity
	 * @return void
	 */
	public function afterSave(Event $event, EntityInterface $entity) {
		if ($this->_checkEvent($event) && $entity->isNew()) {
			$fileField = $this->config('fileField');
			$entity['hash'] = $this->getFileHash($entity, $fileField);
			$entity['path'] = $this->pathBuilder()->fullPath($entity);
			if (!$this->_storeFile($event)) {
				return;
			}
			$this->autoProcessDocumentVersions($entity, 'create');
			
			$event->result = true;
			$event->stopPropagation();
		}
	}
	
	
		/**
	 * Generates the path the document url / path for viewing it in a browser depending on the storage adapter
	 *
	 * @param \Cake\Event\Event $event
	 * @throws \InvalidArgumentException
	 * @return void
	 */
	public function documentPath(Event $event) {
		$data = $event->getData();
		$data = $data + [
			'document' => null,
			'version' => null,
			'options' => [],
			'pathType' => 'fullPath'
		];
		if ($event->subject() instanceof EntityInterface) {
			$data['document'] = $event->getSubject();
		}
		$entity = $data['document'];
		$version = $data['version'];
		$options = $data['options'];
		$type = $data['pathType'];
		if (!$entity) {
			throw new InvalidArgumentException('No document entity provided.');
		}
		$this->_loadDocumentProcessingFromConfig();
		$data['path'] = $this->documentVersionPath($entity, $version, $type, $options);
		$event->setData($data);
		$event->setResult($data['path']);
		$event->stopPropagation();
	}
	
	
	protected function _processDocument(Event $event, $method) {
		$options = $event->getData('options');
		$options = !empty($options) ? $options : [];
		$event->setResult($this->{$method} (
			$event->getData('record'),
			$options
		));
	}
}
