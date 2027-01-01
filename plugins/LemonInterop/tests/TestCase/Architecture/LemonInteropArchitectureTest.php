<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Architecture;

use PHPUnit\Framework\TestCase;

class LemonInteropArchitectureTest extends TestCase
{
    private const ROOT = __DIR__ . '/../../../';

    public function testPluginHasNoControllerTemplateOrPersistenceDirectories(): void
    {
        $forbiddenPaths = [
            self::ROOT . 'src/Controller',
            self::ROOT . 'src/Model',
            self::ROOT . 'src/View',
            self::ROOT . 'templates',
            self::ROOT . 'src/Rdf',
            self::ROOT . 'src/Persistence',
        ];

        foreach ($forbiddenPaths as $path) {
            self::assertFalse(is_dir($path), sprintf('Forbidden path exists: %s', $path));
        }
    }

    public function testPluginSourceDoesNotDependOnLanguageDictionaryOrLemonTools(): void
    {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(self::ROOT . 'src', \FilesystemIterator::SKIP_DOTS),
        );

        foreach ($iterator as $fileInfo) {
            if (!$fileInfo->isFile() || $fileInfo->getExtension() !== 'php') {
                continue;
            }

            $content = file_get_contents($fileInfo->getPathname());
            self::assertIsString($content);
            self::assertStringNotContainsString('LanguageDictionary\\', $content, $fileInfo->getPathname());
            self::assertStringNotContainsString('LemonTools\\', $content, $fileInfo->getPathname());
            self::assertStringNotContainsString('TableRegistry', $content, $fileInfo->getPathname());
        }
    }
}
