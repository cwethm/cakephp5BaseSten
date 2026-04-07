<?php
declare(strict_types=1);

namespace Workbench\Support;

use Symfony\Component\Yaml\Yaml as SymfonyYaml;

final class Yaml
{
    public static function read(string $path): array
    {
        if (!is_file($path)) {
            throw new \RuntimeException("YAML not found: {$path}");
        }
        $data = SymfonyYaml::parseFile($path);
        return is_array($data) ? $data : [];
    }
}
