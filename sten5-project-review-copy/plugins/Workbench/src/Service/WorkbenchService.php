<?php
declare(strict_types=1);

namespace Workbench\Service;

use Throwable;
use Workbench\Support\Paths;
use Workbench\Support\Yaml;

final class WorkbenchService
{
    /**
     * Ensure all generated directories exist.
     */
    public function ensureGeneratedDirs(): void
    {
        @mkdir(Paths::generated('structurizr'), 0775, true);
        @mkdir(Paths::generated('postman'), 0775, true);
        @mkdir(Paths::generated('cypress/e2e/generated'), 0775, true);
        @mkdir(Paths::generated('reports'), 0775, true);
    }

    /**
     * @return string[] list of validation errors; empty array means OK
     */
    public function validateConfig(): array
    {
        $errors = [];

        $requireKeys = static function (array $data, array $keys, string $label) use (&$errors): void {
            foreach ($keys as $k) {
                if (!array_key_exists($k, $data)) {
                    $errors[] = "{$label}: missing key '{$k}'";
                }
            }
        };

        try {
            $arch = Yaml::read(Paths::config('architecture.yml'));
            $requireKeys($arch, ['system', 'nodes', 'edges'], 'architecture.yml');
        } catch (Throwable $e) {
            $errors[] = 'architecture.yml: ' . $e->getMessage();
        }

        try {
            $sc = Yaml::read(Paths::config('scenarios.yml'));
            $requireKeys($sc, ['scenarios'], 'scenarios.yml');

            if (!empty($sc['scenarios']) && is_array($sc['scenarios'])) {
                foreach ($sc['scenarios'] as $i => $scenario) {
                    if (!is_array($scenario)) {
                        $errors[] = "scenario #{$i}: not an object";
                        continue;
                    }
                    $label = "scenario '" . (string)($scenario['name'] ?? "#{$i}") . "'";
                    $requireKeys($scenario, ['name', 'steps'], $label);
                }
            }
        } catch (Throwable $e) {
            $errors[] = 'scenarios.yml: ' . $e->getMessage();
        }

        return $errors;
    }

    public function exportAll(): void
    {
        $this->ensureGeneratedDirs();
        $this->exportStructurizr();
        $this->exportPostman();
        $this->exportCypress();
    }

    public function exportStructurizr(): void
    {
        $arch = Yaml::read(Paths::config('architecture.yml'));

        $system = $arch['system'] ?? [];
        $nodes = $arch['nodes'] ?? [];
        $edges = $arch['edges'] ?? [];

        $name = (string)($system['name'] ?? 'System');
        $desc = (string)($system['description'] ?? '');

        $dsl = [];
        $dsl[] = "workspace \"{$name}\" \"{$desc}\" {";
        $dsl[] = "  model {";
        $systemId = (string)($system['id'] ?? 'system');
        $dsl[] = "    {$systemId} = softwareSystem \"{$name}\" \"{$desc}\"";

        // Separate nodes by type: persons/external systems go outside, containers go inside
        $containers = [];
        $externalElements = [];
        $nodeMap = [];

        foreach ($nodes as $n) {
            if (!is_array($n)) {
                continue;
            }
            $id = (string)($n['id'] ?? '');
            $nName = (string)($n['name'] ?? $id);
            $nDesc = (string)($n['description'] ?? '');
            $type = (string)($n['type'] ?? 'container');

            if ($id === '') {
                continue;
            }

            if ($type === 'person') {
                $externalElements[] = "    {$id} = person \"{$nName}\" \"{$nDesc}\"";
            } elseif ($type === 'softwareSystem') {
                $externalElements[] = "    {$id} = softwareSystem \"{$nName}\" \"{$nDesc}\"";
            } else {
                // Containers - store for later nesting inside softwareSystem
                $containers[] = [
                    'id' => $id,
                    'name' => $nName,
                    'desc' => $nDesc,
                    'type' => $type,
                ];
            }
            $nodeMap[$id] = true;
        }

        // Add external elements (persons, external systems) at model level
        foreach ($externalElements as $line) {
            $dsl[] = $line;
        }

        // Open softwareSystem block for containers
        $dsl[] = "    softwareSystem {$systemId} {";
        // Add containers inside the softwareSystem
        foreach ($containers as $c) {
            $dsl[] = "      {$c['id']} = container \"{$c['name']}\" \"{$c['desc']}\"";
        }

        // Close softwareSystem block
        $dsl[] = "    }";

        // Add relationships
        foreach ($edges as $e) {
            if (!is_array($e)) {
                continue;
            }
            $from = (string)($e['from'] ?? '');
            $to = (string)($e['to'] ?? '');
            $label = (string)($e['label'] ?? 'uses');

            if ($from === '' || $to === '' || !isset($nodeMap[$from]) || !isset($nodeMap[$to])) {
                continue;
            }
            $dsl[] = "    {$from} -> {$to} \"{$label}\"";
        }

        $dsl[] = "  }";
        $dsl[] = "  views {";

        $dsl[] = "    systemContext {$systemId} \"SystemContext\" {";
        $dsl[] = "      include *";
        $dsl[] = "      autoLayout lr";
        $dsl[] = "    }";

        $dsl[] = "    container {$systemId} \"Containers\" {";
        $dsl[] = "      include *";
        $dsl[] = "      autoLayout lr";
        $dsl[] = "    }";

        $dsl[] = "    theme default";
        $dsl[] = "  }";

        $dsl[] = "}";

        file_put_contents(Paths::generated('structurizr/workspace.dsl'), implode("\n", $dsl) . "\n");
    }

    /**
     * Return the absolute path to the Structurizr CLI shell script.
     */
    public function structurizrCliPath(): string
    {
        return ROOT . DS . 'src' . DS . 'Utility' . DS . 'structurizr' . DS . 'structurizr.sh';
    }

    /**
     * Run the Structurizr CLI against the generated workspace.dsl.
     *
     * @param string $subcommand  CLI sub-command: validate|export|push|pull|lock|unlock
     * @param array<string,string> $extraArgs  Additional CLI arguments (e.g. ['-format' => 'json'])
     * @return array{exit_code: int, output: string}
     */
    public function runStructurizrCli(string $subcommand = 'validate', array $extraArgs = []): array
    {
        $cli = $this->structurizrCliPath();
        if (!is_file($cli)) {
            return [
                'exit_code' => 1,
                'output' => "Structurizr CLI not found at: {$cli}",
            ];
        }

        $dslPath = Paths::generated('structurizr/workspace.dsl');
        if (!is_file($dslPath)) {
            return [
                'exit_code' => 1,
                'output' => "workspace.dsl not found. Run exportStructurizr() first.",
            ];
        }

        $args = [
            escapeshellarg($cli),
            escapeshellarg($subcommand),
            '-workspace', escapeshellarg($dslPath),
        ];

        foreach ($extraArgs as $key => $value) {
            $args[] = escapeshellarg($key);
            if ($value !== '') {
                $args[] = escapeshellarg($value);
            }
        }

        $cmd = 'bash ' . implode(' ', $args);
        $timeoutSeconds = 120;
        $descriptorSpec = [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $proc = proc_open($cmd, $descriptorSpec, $pipes);
        if (!is_resource($proc)) {
            return [
                'exit_code' => 2,
                'output' => 'Failed to start Structurizr CLI process.',
            ];
        }

        foreach ($pipes as $pipe) {
            stream_set_blocking($pipe, false);
        }

        $stdout = '';
        $stderr = '';
        $start = microtime(true);
        $timedOut = false;
        while (true) {
            $status = proc_get_status($proc);
            $stdout .= (string)stream_get_contents($pipes[1]);
            $stderr .= (string)stream_get_contents($pipes[2]);

            if (!$status['running']) {
                break;
            }

            if ($timeoutSeconds > 0 && (microtime(true) - $start) > $timeoutSeconds) {
                $timedOut = true;
                proc_terminate($proc);
                usleep(100000);
                $status = proc_get_status($proc);
                if ($status['running']) {
                    proc_terminate($proc, 9);
                }
                break;
            }

            usleep(100000);
        }

        $stdout .= (string)stream_get_contents($pipes[1]);
        $stderr .= (string)stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($proc);
        if ($timedOut) {
            $exitCode = 124;
            $stderr = "Structurizr CLI timed out after {$timeoutSeconds}s.\n" . $stderr;
        }
        $output = trim($stdout . ($stderr !== '' ? "\n" . $stderr : ''));

        return [
            'exit_code' => $exitCode,
            'output' => $output,
        ];
    }

    public function exportPostman(): void
    {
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
                        $testLines[] = "pm.test('Body matches regex', function () { pm.expect(pm.response.text()).to.match(new RegExp({$patternJs}.replace(/^\\/(.*)\\/[gimsuy]*$/, '$1'))); });";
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

        file_put_contents(
            Paths::generated('postman/collection.json'),
            json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        $env = [
            'name' => 'Workbench MVP Env',
            'values' => [
                ['key' => 'baseUrl', 'value' => 'http://localhost:8765', 'enabled' => true],
            ],
            '_postman_variable_scope' => 'environment',
            '_postman_exported_using' => 'Workbench MVP',
        ];

        file_put_contents(
            Paths::generated('postman/environment.json'),
            json_encode($env, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    public function exportCypress(): void
    {
        $cfg = Yaml::read(Paths::config('scenarios.yml'));
        $scenarios = $cfg['scenarios'] ?? [];

        $specLines = [];
        $specLines[] = "// Generated by Workbench - do not edit manually";
        $specLines[] = "describe('Workbench Generated Scenarios', () => {";
        $specLines[] = "  const baseUrl = Cypress.env('baseUrl') || 'http://localhost:8765';";
        $specLines[] = "";

        foreach ($scenarios as $scenario) {
            $sName = (string)($scenario['name'] ?? 'Scenario');
            $specLines[] = "  it(" . json_encode($sName) . ", () => {";
            foreach (($scenario['steps'] ?? []) as $step) {
                $req = $step['request'] ?? [];
                $assert = $step['assert'] ?? [];
                $method = strtoupper((string)($req['method'] ?? 'GET'));
                $url = (string)($req['url'] ?? '/');

                $specLines[] = "    cy.request({";
                $specLines[] = "      method: " . json_encode($method) . ",";
                $specLines[] = "      url: baseUrl + " . json_encode($url) . ",";
                $specLines[] = "      failOnStatusCode: false,";
                $specLines[] = "    }).then((resp) => {";
                if (isset($assert['status'])) {
                    $specLines[] = "      expect(resp.status).to.eq(" . (int)$assert['status'] . ");";
                }
                $bodyAssert = $assert['body'] ?? [];
                if (!empty($bodyAssert['contains'])) {
                    foreach ($bodyAssert['contains'] as $needle) {
                        $specLines[] = "      expect(resp.body ? JSON.stringify(resp.body) : '').to.include(" . json_encode((string)$needle) . ");";
                    }
                }
                $specLines[] = "    });";
            }
            $specLines[] = "  });";
            $specLines[] = "";
        }

        $specLines[] = "});";
        $spec = implode("\n", $specLines) . "\n";

        file_put_contents(Paths::generated('cypress/e2e/generated/workbench.generated.cy.js'), $spec);
    }
}
