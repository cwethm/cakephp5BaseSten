<?php
declare(strict_types=1);

namespace DigitalAssetManager\View\Helper;

use Cake\View\Helper;

/**
 * DamHelper - CakePHP5 Migration stub
 *
 * CakePHP5-TODO: This helper previously extended Burzum\FileStorage\View\Helper\StorageHelper.
 * It needs to be reimplemented using the new Flysystem-based storage service.
 */
class DamHelper extends Helper
{
    /**
     * Get the URL for a stored file.
     * CakePHP5-TODO: Implement using Flysystem URL generation.
     *
     * @param \Cake\ORM\Entity|null $entity The file storage entity.
     * @param string $size The image size variant (e.g., 'small', 'medium').
     * @return string|null The file URL or null if not available.
     */
    public function imageUrl($entity = null, string $size = 'original'): ?string
    {
        // CakePHP5-TODO: Implement proper URL generation via Flysystem
        return null;
    }
}
