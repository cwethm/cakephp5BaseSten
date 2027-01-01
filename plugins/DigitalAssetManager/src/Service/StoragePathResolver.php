<?php
declare(strict_types=1);

namespace DigitalAssetManager\Service;

class StoragePathResolver
{
    public function buildAbsolutePath(string $rootPath, string $storedPath, string $filename): string
    {
        $cleanRoot = rtrim($rootPath, DIRECTORY_SEPARATOR);
        $cleanFile = ltrim($filename, DIRECTORY_SEPARATOR);
        $cleanStoredPath = trim($storedPath);

        if ($cleanStoredPath === '' || $cleanStoredPath === '.') {
            return $cleanRoot . DIRECTORY_SEPARATOR . $cleanFile;
        }

        return $cleanRoot
            . DIRECTORY_SEPARATOR
            . trim($cleanStoredPath, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . $cleanFile;
    }
}
