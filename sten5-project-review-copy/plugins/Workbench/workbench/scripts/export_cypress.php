<?php
declare(strict_types=1);

require __DIR__ . '/_bootstrap.php';

use Workbench\Support\Paths;
use Workbench\Support\Yaml;

$cfg = Yaml::read(Paths::config('scenarios.yml'));
$scenarios = $cfg['scenarios'] ?? [];

$outDir = Paths::generated('cypress/e2e/generated');
@mkdir($outDir, 0775, true);

$idx = 1;
foreach ($scenarios as $scenario) {
    $tags = $scenario['tags'] ?? [];
    if (is_string($tags)) $tags = [$tags];
    if (!in_array('cypress', $tags, true)) {
        continue; // only generate Cypress specs for tagged scenarios
    }

    $name = (string)($scenario['name'] ?? "Scenario {$idx}");
    $safe = preg_replace('/[^a-z0-9]+/i', '-', strtolower($name));
    $file = $outDir . '/' . str_pad((string)$idx, 3, '0', STR_PAD_LEFT) . '-' . $safe . '.cy.js';

    $lines = [];
    $lines[] = "describe(" . json_encode($name) . ", () => {";
    $lines[] = "  const baseUrl = Cypress.env('baseUrl') || 'http://localhost:8765';";
    $lines[] = "  it('runs', () => {";

    foreach (($scenario['steps'] ?? []) as $step) {
        $req = $step['request'] ?? [];
        $assert = $step['assert'] ?? [];

        $method = strtoupper((string)($req['method'] ?? 'GET'));
        $url = (string)($req['url'] ?? '/');

        if ($method === 'GET') {
            $lines[] = "    cy.visit(baseUrl + " . json_encode($url) . ");";
        } else {
            // MVP: non-GET steps become cy.request
            $data = $req['data'] ?? new stdClass();
            $headers = $req['headers'] ?? new stdClass();
            $lines[] = "    cy.request({";
            $lines[] = "      method: " . json_encode($method) . ",";
            $lines[] = "      url: baseUrl + " . json_encode($url) . ",";
            $lines[] = "      headers: " . json_encode($headers, JSON_PRETTY_PRINT) . ",";
            $lines[] = "      body: " . json_encode($data, JSON_PRETTY_PRINT) . ",";
            $lines[] = "      failOnStatusCode: false,";
            $lines[] = "    }).then((resp) => {";
            if (isset($assert['status'])) {
                $lines[] = "      expect(resp.status).to.eq(" . (int)$assert['status'] . ");";
            }
            $lines[] = "    });";
        }

        // MVP: basic status assertion for GET pages via cy.location/cy.request is optional; keep minimal.
        if ($method === 'GET' && isset($assert['status']) && (int)$assert['status'] === 302) {
            // For redirects, Cypress visit may follow; so we can check location includes login if provided
            $headers = $assert['headers'] ?? [];
            if (!empty($headers['Location']['contains'])) {
                $contains = (string)$headers['Location']['contains'];
                $lines[] = "    cy.location('pathname').should('include', " . json_encode($contains) . ");";
            }
        }
    }

    $lines[] = "  });";
    $lines[] = "});";
    file_put_contents($file, implode("\n", $lines) . "\n");
    $idx++;
}

fwrite(STDOUT, "✅ Wrote Cypress specs to workbench/generated/cypress/e2e/generated\n");
