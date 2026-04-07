<?php
declare(strict_types=1);

namespace DigitalAssetManager\Lib;

/**
 * DocumentVersionsTrait - CakePHP5 Migration stub
 *
 * CakePHP5-TODO: This trait previously used Burzum\FileStorage (abandoned).
 * Needs reimplementation using League\Flysystem.
 */
trait DocumentVersionsTrait
{
    /**
     * Gets document versions.
     * CakePHP5-TODO: Implement using Flysystem.
     *
     * @param \Cake\Datasource\EntityInterface $entity A document entity.
     * @param array $options Options.
     * @return array
     */
    public function getDocumentVersions($entity, array $options = []): array
    {
        return [];
    }
}
