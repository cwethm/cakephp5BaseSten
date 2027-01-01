<?php
declare(strict_types=1);

/**
 * Lightweight I18n stubs for the DB-free test suite.
 *
 * The real CakePHP I18n stack requires Cache → Laminas\Diactoros, which is
 * unavailable in the sandboxed CI environment. These stubs implement only
 * the passthrough behaviour needed by CakePHP's Validator error messages.
 */

// Cake\I18n namespace functions — used directly by Validator internals.
namespace Cake\I18n {
    if (!function_exists(__NAMESPACE__ . '\__')) {
        function __(string $s, mixed ...$a): string { return $s; }
    }
    if (!function_exists(__NAMESPACE__ . '\__n')) {
        function __n(string $s, string $p, int $c, mixed ...$a): string { return $c === 1 ? $s : $p; }
    }
    if (!function_exists(__NAMESPACE__ . '\__d')) {
        function __d(string $d, string $s, mixed ...$a): string { return $s; }
    }
    if (!function_exists(__NAMESPACE__ . '\__dn')) {
        function __dn(string $d, string $s, string $p, int $c, mixed ...$a): string { return $c === 1 ? $s : $p; }
    }
    if (!function_exists(__NAMESPACE__ . '\__x')) {
        function __x(string $x, string $s, mixed ...$a): string { return $s; }
    }
    if (!function_exists(__NAMESPACE__ . '\__xn')) {
        function __xn(string $x, string $s, string $p, int $c, mixed ...$a): string { return $c === 1 ? $s : $p; }
    }
    if (!function_exists(__NAMESPACE__ . '\__dx')) {
        function __dx(string $d, string $x, string $s, mixed ...$a): string { return $s; }
    }
    if (!function_exists(__NAMESPACE__ . '\__dxn')) {
        function __dxn(string $d, string $x, string $s, string $p, int $c, mixed ...$a): string { return $c === 1 ? $s : $p; }
    }
}

// Global aliases — same signatures as the real CakePHP helpers.
namespace {
    if (!function_exists('__'))    { function __(string $s, mixed ...$a): string { return $s; } }
    if (!function_exists('__n'))   { function __n(string $s, string $p, int $c, mixed ...$a): string { return $c === 1 ? $s : $p; } }
    if (!function_exists('__d'))   { function __d(string $d, string $s, mixed ...$a): string { return $s; } }
    if (!function_exists('__dn'))  { function __dn(string $d, string $s, string $p, int $c, mixed ...$a): string { return $c === 1 ? $s : $p; } }
    if (!function_exists('__x'))   { function __x(string $x, string $s, mixed ...$a): string { return $s; } }
    if (!function_exists('__xn'))  { function __xn(string $x, string $s, string $p, int $c, mixed ...$a): string { return $c === 1 ? $s : $p; } }
    if (!function_exists('__dx'))  { function __dx(string $d, string $x, string $s, mixed ...$a): string { return $s; } }
    if (!function_exists('__dxn')) { function __dxn(string $d, string $x, string $s, string $p, int $c, mixed ...$a): string { return $c === 1 ? $s : $p; } }
}
