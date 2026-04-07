<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

use Workbench\Support\Paths;
use Workbench\Support\Yaml;

$arch = Yaml::read(Paths::config('architecture.yml'));

$system = $arch['system'] ?? [];
$nodes  = $arch['nodes'] ?? [];
$edges  = $arch['edges'] ?? [];

$systemName = $system['name'] ?? 'System';
$systemDesc = $system['description'] ?? '';

/**
 * MVP Structurizr DSL emitter:
 * - Treats all nodes as elements in a single workspace.
 * - You can evolve this to proper C4 (System/Container/Component) mapping later.
 */
$lines = [];
$lines[] = "workspace {";
$lines[] = "  model {";
$lines[] = "    {$system['id']} = softwareSystem "{$systemName}" "{$systemDesc}"";

foreach ($nodes as $n) {
    $id = $n['id'] ?? null;
    if (!$id) continue;
    $name = addslashes((string)($n['name'] ?? $id));
    $type = (string)($n['type'] ?? 'component');
    $desc = addslashes((string)($n['description'] ?? ''));
    $lines[] = "    {$id} = container "{$name}" "{$desc}"";
    // Add simple tags for layer/access/type
    $tags = array_filter([
        $type,
        $n['layer'] ?? null,
        $n['access'] ?? null,
    ]);
    if ($tags) {
        $lines[] = "    {$id}.tags "" . implode(',', $tags) . """;
    }
}

foreach ($edges as $e) {
    $from = $e['from'] ?? null;
    $to = $e['to'] ?? null;
    if (!$from || !$to) continue;
    $rel = addslashes((string)($e['relation'] ?? 'uses'));
    $lines[] = "    {$from} -> {$to} "{$rel}"";
}

$lines[] = "  }";
$lines[] = "  views {";
$lines[] = "    systemContext {$system['id']} "System Context" { include * autoLayout }";
$lines[] = "    container {$system['id']} "Containers" { include * autoLayout }";
$lines[] = "    styles {";
$lines[] = "      element "datastore" { shape cylinder }";
$lines[] = "    }";
$lines[] = "  }";
$lines[] = "}";

$out = Paths::generated('structurizr/workspace.dsl');
file_put_contents($out, implode("\n", $lines) . "\n");

fwrite(STDOUT, "✅ Wrote Structurizr DSL to {$out}\n");
