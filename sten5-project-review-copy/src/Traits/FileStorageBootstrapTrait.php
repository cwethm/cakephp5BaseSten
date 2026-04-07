<?php
declare(strict_types=1);

namespace App\Traits;

use App\Storage\StorageManager; // 👈 your own class now
use League\Flysystem\Local\LocalFilesystemAdapter;
use League\Flysystem\Filesystem;

trait FileStorageBootstrapTrait
{
    public function setupFileStorage(): void
    {
        $this->setupStorageAdapters();
    }

    protected function setupStorageAdapters(): void
    {
        StorageManager::setConfig('Local', [
            'adapterOptions' => [WWW_ROOT . 'file_storage', true],
            'adapterClass' => LocalFilesystemAdapter::class,
            'filesystemClass' => Filesystem::class,
        ]);
    }
}
