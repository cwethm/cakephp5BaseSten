<?php
declare(strict_types=1);

namespace Workbench\Support;

/**
 * Small helper to keep paths consistent.
 * Because typos are the #1 cause of "why is my exporter empty?".
 */
final class Paths
{
    public static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    public static function config(string $file): string
    {
        return self::root() . '/workbench/config/' . ltrim($file, '/');
    }

    public static function generated(string $file): string
    {
        return self::root() . '/workbench/generated/' . ltrim($file, '/');
    }
}
