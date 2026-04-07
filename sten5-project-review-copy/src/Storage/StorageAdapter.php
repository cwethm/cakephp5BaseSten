<?php
declare(strict_types=1);

namespace App\Storage;

use League\Flysystem\FilesystemOperator;
use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;

class StorageAdapter
{
    protected static array $configs = [];

    /**
     * Set up a new storage configuration
     *
     * @param string $name
     * @param array $config
     * @return void
     */
    public static function setConfig(string $name, array $config): void
    {
        $adapterClass = $config['adapterClass'];
        $adapterOptions = $config['adapterOptions'];

        $adapter = new $adapterClass(...$adapterOptions);
        $filesystem = new Filesystem($adapter);

        static::$configs[$name] = $filesystem;
    }

    /**
     * Get a FilesystemOperator for a configured storage
     *
     * @param string $name
     * @return FilesystemOperator
     */
    public static function get(string $name = 'Local'): FilesystemOperator
    {
        if (!isset(static::$configs[$name])) {
            throw new \RuntimeException("Storage config '{$name}' not found.");
        }

        return static::$configs[$name];
    }

    /**
     * Write file contents
     *
     * @param string $storage
     * @param string $path
     * @param string $contents
     * @return bool
     */
    public static function write(string $storage, string $path, string $contents): bool
    {
        return static::get($storage)->write($path, $contents);
    }

    /**
     * Write file stream
     *
     * @param string $storage
     * @param string $path
     * @param resource $stream
     * @return bool
     */
    public static function writeStream(string $storage, string $path, $stream): bool
    {
        return static::get($storage)->writeStream($path, $stream);
    }

    /**
     * Read file contents
     *
     * @param string $storage
     * @param string $path
     * @return string
     */
    public static function read(string $storage, string $path): string
    {
        return static::get($storage)->read($path);
    }

    /**
     * Read file stream
     *
     * @param string $storage
     * @param string $path
     * @return resource
     */
    public static function readStream(string $storage, string $path)
    {
        return static::get($storage)->readStream($path);
    }

    /**
     * Delete a file
     *
     * @param string $storage
     * @param string $path
     * @return bool
     */
    public static function delete(string $storage, string $path): bool
    {
        return static::get($storage)->delete($path);
    }

    /**
     * Check if file exists
     *
     * @param string $storage
     * @param string $path
     * @return bool
     */
    public static function exists(string $storage, string $path): bool
    {
        return static::get($storage)->fileExists($path);
    }
}
