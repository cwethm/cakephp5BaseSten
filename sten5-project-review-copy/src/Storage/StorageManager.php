<?php
declare(strict_types=1);

namespace App\Storage;

use League\Flysystem\FilesystemOperator;
use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;

class StorageManager
{
    protected static array $configs = [];

    public static function setConfig(string $name, array $config): void
    {
        $adapterClass = $config['adapterClass'];
        $adapterOptions = $config['adapterOptions'];

        $adapter = new $adapterClass(...$adapterOptions);
        $filesystem = new Filesystem($adapter);

        static::$configs[$name] = $filesystem;
    }

    public static function get(string $name = 'Local'): FilesystemOperator
    {
        if (!isset(static::$configs[$name])) {
            throw new \RuntimeException("Storage config '{$name}' not found.");
        }

        return static::$configs[$name];
    }
}
