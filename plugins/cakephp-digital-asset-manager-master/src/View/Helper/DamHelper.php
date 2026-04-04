<?php
namespace DigitalAssetManager\View\Helper;

use Cake\Event\Event;
use Cake\Event\EventManager;
use Cake\Core\Configure;
use Cake\View\Helper;
use Burzum\FileStorage\View\Helper\StorageHelper;
/**
 * DamHelper
 *
 * @author Florian Krämer
 * @copyright 2012 - 2017 Florian Krämer
 * @license MIT
 *
 * @property \Cake\View\Helper\HtmlHelper $Html
 */
class DamHelper extends StorageHelper {

	/**
	 * Helpers
	 *
	 * @var array
	 */
	public $helpers = array(
		'Html'
	);

	/**
	 * Generates an dam url based on the dam record data and the used Gaufrette adapter to store it
	 *
	 * @param array $dam FileStorage array record or whatever else table that matches this helpers needs without the model, we just want the record fields
	 * @param string $version Dam version string
	 * @param array $options HtmlHelper::dam(), 2nd arg options array
	 * @return string
	 */
	public function display($dam, $version = null, $options = array()) {
		$url = $this->damUrl($dam, $version, $options);
		if ($url !== false) {
			return $this->Html->image($url, $options);
		}
		return $this->fallbackDam($options, $dam, $version);
	}

	/**
	 * Gets a hash.
	 *
	 * @param string $version
	 * @param array $dam
	 * @return string|null
	 */
	protected function _getHash($version, $dam, $verconfig = 'documentVersions') {
		if (!empty($version)) {
			$hash = Configure::read('FileStorage.'.$verconfig.'.' . $dam['model'] . '.' . $version);
			if (empty($hash)) {
				throw new \InvalidArgumentException(sprintf('No valid version key (Identifier: `%s` Key: `%s`) passed!', @$dam['model'], $version));
			}
			return $hash;
		}
		return null;
	}

	/**
	 * URL
	 *
	 * @param array $dam FileStorage array record or whatever else table that matches this helpers needs without the model, we just want the record fields
	 * @param string $version Dam version string
	 * @param array $options HtmlHelper::dam(), 2nd arg options array
	 * @throws InvalidArgumentException
	 * @return string
	 */
	public function damUrl($dam, $version = null, $options = []) {
		if (empty($dam) || empty($dam['id'])) {
			return false;
		}
		if($version == "thumbnail")
		{
			$options = ['extension' => 'png', 'format' => 'png']; 
		}
		if($version == "preview")
		{
			$options = ['extension' => 'pdf', 'format' => 'pdf']; 
		}
		$eventOptions = [
			'hash' => $this->_getHash($version, $dam, "documentVersions"),
			'document' => $dam,
			'version' => $version,
			'options' => $options,
			'pathType' => 'url'
		];


		$event1 = new Event('DocumentVersion.getVersions', $this, $eventOptions);
		$event2 = new Event('FileStorage.DamHelper.damPath', $this, $eventOptions);

		EventManager::instance()->dispatch($event1);
		EventManager::instance()->dispatch($event2);

		if ($event1->isStopped()) {
			return addslashes($this->normalizePath($event1->getData('path')));
		} elseif ($event2->isStopped()) {
			return $this->normalizePath($event2->getData('path'));
		}
		return false;
	}

	public function vidUrl($dam, $version = null, $options = []) {
		if (empty($dam) || empty($dam['id'])) {
			return false;
		}
		if($version == "mediathumb")
		{
			$options = ['extension' => 'png', 'format' => 'png']; 
		}
		if($version == "mediaprev")
		{
			$options = ['extension' => $options['extension'], 'format' => $options['extension']]; 
		}
		$eventOptions = [
			'hash' => $this->_getHash($version, $dam['media_asset'], 'mediaVersions'),
			'document' => $dam,
			'version' => $version,
			'options' => $options,
			'pathType' => 'url'
		];


		$event1 = new Event('MediaVersion.getVersions', $this, $eventOptions);
		$event2 = new Event('FileStorage.DamHelper.damPath', $this, $eventOptions);

		EventManager::instance()->dispatch($event1);
		EventManager::instance()->dispatch($event2);

		if ($event1->isStopped()) {
			return $this->normalizePath($event1->getData('path'));
		} elseif ($event2->isStopped()) {
			return $this->normalizePath($event2->getData('path'));
		}
		return false;
	}
	/**
	 * Provides a fallback dam if the dam record is empty
	 *
	 * @param array $options
	 * @param array $dam
	 * @param string $version
	 * @return string
	 */
	public function fallbackDam($options = [], $dam = [], $version = null) {
		if (isset($options['fallback'])) {
			if ($options['fallback'] === true) {
				$damFile = 'placeholder/' . $version . '.jpg';
			} else {
				$damFile = $options['fallback'];
			}
			unset($options['fallback']);
			return $this->Html->dam($damFile, $options);
		}
		return '';
	}

	/**
	 * Turns the windows \ into / so that the path can be used in an url
	 *
	 * @param string $path
	 * @return string
	 */
	public function normalizePath($path) {
		return str_replace('\\', '/', $path);
	}
}
