<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

class Asset extends Entity
{
    protected array $_accessible = [
        '*' => true,
        'id' => false,
    ];

    /**
     * Virtual field to get human-readable file size
     */
    protected array $_virtual = ['human_filesize'];

    protected function _getHumanFilesize(): ?string
    {
        if (empty($this->filesize)) {
            return null;
        }

        $size = (int) $this->filesize;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 1) . ' ' . $units[$unit];
    }
}
