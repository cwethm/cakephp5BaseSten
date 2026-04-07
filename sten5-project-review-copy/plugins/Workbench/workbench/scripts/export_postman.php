<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

use Workbench\Support\Paths;
use Workbench\Support\Yaml;

$cfg = Yaml::read(Paths::config('scenarios.yml'));
$scenarios = $cfg['scenarios'] ?? [];

$collection = [
  'info' => [
    'name' => 'Workbench MVP Generated Collection',
    'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
  ],
  'item' => [],
];

foreach ($scenarios as $scenario) {
    $items = [];
    foreach (($scenario['steps'] ?? []) as $step) {
        $req = $step['request'] ?? [];
        $assert = $step['assert'] ?? [];

        $method = strtoupper((string)($req['method'] ?? 'GET'));
        $url = (string)($req['url'] ?? '/');
        $headers = $req['headers'] ?? [];

        $pmHeaders = [];
        foreach ($headers as $k => $v) {
            $pmHeaders[] = ['key' => (string)$k, 'value' => (string)$v];
        }

        // MVP test script: status + header contains/equals
        $testLines = [];
        if (isset($assert['status'])) {
            $code = (int)$assert['status'];
            $testLines[] = "pm.test('Status is {$code}', function () { pm.response.to.have.status({$code}); });";
        }
        if (!empty($assert['headers'])) {
            foreach ($assert['headers'] as $hName => $rule) {
                $hNameJs = json_encode((string)$hName);
                if (isset($rule['contains'])) {
                    $needle = json_encode((string)$rule['contains']);
                    $testLines[] = "pm.test('Header {$hName} contains', function () { pm.expect(pm.response.headers.get({$hNameJs}) || '').to.include({$needle}); });";
                }
                if (isset($rule['equals'])) {
                    $eq = json_encode((string)$rule['equals']);
                    $testLines[] = "pm.test('Header {$hName} equals', function () { pm.expect(pm.response.headers.get({$hNameJs}) || '').to.eql({$eq}); });";
                }
            }
        }

        // Body contains / regex
        $bodyAssert = $assert['body'] ?? [];
        if (!empty($bodyAssert['contains'])) {
            foreach ($bodyAssert['contains'] as $needle) {
                $needleJs = json_encode((string)$needle);
                $testLines[] = "pm.test('Body contains', function () { pm.expect(pm.response.text()).to.include({$needleJs}); });";
            }
        }
        if (!empty($bodyAssert['regex'])) {
            foreach ($bodyAssert['regex'] as $pattern) {
                $patternJs = json_encode((string)$pattern);
                $testLines[] = "pm.test('Body matches regex', function () { pm.expect(pm.response.text()).to.match(new RegExp({$patternJs}.replace(/^\/(.*)\/[gimsuy]*$/, '$1'))); });";
            }
        }

        $items[] = [
            'name' => "{$method} {$url}",
            'request' => [
                'method' => $method,
                'header' => $pmHeaders,
                'url' => [
                    'raw' => '{{baseUrl}}' . $url,
                    'host' => ['{{baseUrl}}'],
                    'path' => array_values(array_filter(explode('/', $url))),
                ],
            ],
            'event' => [[
                'listen' => 'test',
                'script' => [
                    'type' => 'text/javascript',
                    'exec' => $testLines ?: ["pm.test('No assertions defined', function () { pm.expect(true).to.eql(true); });"],
                ],
            ]],
        ];
    }

    $collection['item'][] = [
        'name' => (string)($scenario['name'] ?? 'Scenario'),
        'item' => $items,
    ];
}

file_put_contents(Paths::generated('postman/collection.json'), json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

$env = [
  'name' => 'Workbench MVP Env',
  'values' => [
    ['key' => 'baseUrl', 'value' => 'http://localhost:8765', 'enabled' => true],
  ],
  '_postman_variable_scope' => 'environment',
  '_postman_exported_using' => 'Workbench MVP',
];

file_put_contents(Paths::generated('postman/environment.json'), json_encode($env, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

fwrite(STDOUT, "✅ Wrote Postman collection + env to workbench/generated/postman/\n");
