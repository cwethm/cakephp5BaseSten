<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

use Workbench\Support\Paths;
use Workbench\Support\Yaml;

$errors = [];

function requireKeys(array $data, array $keys, string $label, array &$errors): void {
    foreach ($keys as $k) {
        if (!array_key_exists($k, $data)) {
            $errors[] = "{$label}: missing key '{$k}'";
        }
    }
}

try {
    $arch = Yaml::read(Paths::config('architecture.yml'));
    requireKeys($arch, ['system', 'nodes', 'edges'], 'architecture.yml', $errors);
} catch (Throwable $e) {
    $errors[] = "architecture.yml: " . $e->getMessage();
}

try {
    $sc = Yaml::read(Paths::config('scenarios.yml'));
    requireKeys($sc, ['scenarios'], 'scenarios.yml', $errors);
    if (!empty($sc['scenarios']) && is_array($sc['scenarios'])) {
        foreach ($sc['scenarios'] as $i => $scenario) {
            if (!is_array($scenario)) { $errors[] = "scenario #{$i}: not an object"; continue; }
            requireKeys($scenario, ['name', 'steps'], "scenario '{$scenario['name'] ?? "#{$i}"}'", $errors);
        }
    }
} catch (Throwable $e) {
    $errors[] = "scenarios.yml: " . $e->getMessage();
}

if ($errors) {
    fwrite(STDERR, "❌ Validation failed:\n" . implode("\n", array_map(fn($x) => "- {$x}", $errors)) . "\n");
    exit(1);
}

fwrite(STDOUT, "✅ Config validation OK\n");
