<?php
declare(strict_types=1);

namespace DigitalAssetManager\Lib;

/**
 * MediaVersionsTrait - CakePHP5 Migration stub
 *
 * CakePHP5-TODO: This trait previously used Burzum\FileStorage (abandoned).
 * Needs reimplementation using League\Flysystem for storage URL generation.
 * The media versioning concept (thumbnail sizes etc) should be reimplemented
 * using configuration-driven Flysystem path conventions.
 */
trait MediaVersionsTrait
{
    /**
     * Gets a list of media versions for a given record.
     * CakePHP5-TODO: Implement using Flysystem path conventions.
     *
     * @param \Cake\Datasource\EntityInterface $entity A media storage entity.
     * @param array $options Options for the version.
     * @return array A list of versions. Key = version name, value = URL.
     */
    public function getMediaVersions($entity, array $options = []): array
    {
        // CakePHP5-TODO: Implement media version URL generation via Flysystem
        return [];
    }

    /**
     * Gets the media version data configuration.
     * CakePHP5-TODO: Drive from Configure::read('FileStorage.mediaVersions.*')
     *
     * @param \Cake\Datasource\EntityInterface $entity A media storage entity.
     * @param array $options Options for the version.
     * @return array Version data configuration.
     */
    protected function _getMediaVersionData($entity, array $options = []): array
    {
        // CakePHP5-TODO: Load version config from Configure
        return [];
    }
}
