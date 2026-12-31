<?php
declare(strict_types=1);

namespace App\Test\TestCase\Infrastructure;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class IsolatedRunnerTest extends TestCase
{
    /**
     * @return array<string, array{list<string>}>
     */
    public static function isolatedArguments(): array
    {
        return [
            'isolated first' => [['--isolated']],
            'isolated after another option' => [['--reset-only', '--isolated']],
        ];
    }

    /**
     * @param list<string> $arguments
     */
    #[DataProvider('isolatedArguments')]
    public function testIsolatedSmokeSetupRejectsMissingTargetsBeforeInvokingCommands(array $arguments): void
    {
        [$status, $output, $error, $commands, $envContents] = $this->runSmokeSetup($arguments);

        $this->assertNotSame(0, $status, 'Isolated mode must reject missing database targets.');
        $this->assertStringContainsString('isolated', strtolower($output . $error));
        $this->assertSame([], $commands, 'No database or setup subprocess should run.');
        $this->assertNull($envContents, 'No smoke environment file should be written.');
    }

    public function testIsolatedSmokeResetUsesOnlyTheGuardedBrowserTarget(): void
    {
        [$status, , $error, $commands, $envContents] = $this->runSmokeSetup(['--isolated', '--reset-only'], true);

        $this->assertSame(0, $status, $error);
        $this->assertSame(['context:browser', 'php'], $commands);
        $this->assertNotNull($envContents);
        $this->assertStringContainsString("UI_SMOKE_DB=ld_browser_a1b2c3d4\n", $envContents);
        $this->assertStringContainsString("REPRESENTATION_ID=900001\n", $envContents);
    }

    /**
     * @return array<string, array{list<string>, list<string>}>
     */
    public static function legacyArguments(): array
    {
        return [
            'full' => [[], ['mysql', 'mysqldump', 'mysql', 'php', 'cat']],
            'reset only' => [['--reset-only'], ['php', 'cat']],
        ];
    }

    /**
     * @param list<string> $arguments
     * @param list<string> $expectedCommands
     */
    #[DataProvider('legacyArguments')]
    public function testLegacySmokeModesRemainAvailable(array $arguments, array $expectedCommands): void
    {
        [$status, $output, $error, $commands, $envContents] = $this->runSmokeSetup($arguments);

        $this->assertSame(0, $status, $error);
        $this->assertStringContainsString('UI smoke setup complete', $output);
        $this->assertEqualsCanonicalizing($expectedCommands, $commands);
        $this->assertNotNull($envContents);
        $this->assertStringContainsString("UI_SMOKE_DB=scratch_repro\n", $envContents);
    }

    /**
     * @param list<string> $arguments
     */
    #[DataProvider('isolatedArguments')]
    public function testIsolatedBrowserSetupNeverFallsBackToRoot(array $arguments): void
    {
        [$status, $output, $error, $commands, $envContents] = $this->runBrowserSetup($arguments);

        $this->assertNotSame(0, $status);
        $this->assertStringContainsString('isolated', strtolower($output . $error));
        $this->assertSame([], $commands, 'No browser setup subprocess should run.');
        $this->assertSame("fixture remains unchanged\n", $envContents);
    }

    /**
     * @return array<string, array{array<string, string>}>
     */
    public static function databaseUrlOverrides(): array
    {
        return [
            'DATABASE_URL' => [['DATABASE_URL' => 'mysql://fixture@db/cakephp_app']],
            'DATABASE_TEST_URL' => [['DATABASE_TEST_URL' => 'mysql://fixture@db/cakephp_app']],
        ];
    }

    /**
     * @param array<string, string> $override
     */
    #[DataProvider('databaseUrlOverrides')]
    public function testLegacySmokeSetupRefusesDatabaseUrlOverrides(array $override): void
    {
        [$status, , $error, $commands, $envContents] = $this->runSmokeSetup([], false, $override);

        $this->assertNotSame(0, $status);
        $this->assertStringContainsString('DATABASE_URL', $error);
        $this->assertSame([], $commands, 'No database or setup subprocess should run.');
        $this->assertNull($envContents);
    }

    /**
     * @param array<string, string> $override
     */
    #[DataProvider('databaseUrlOverrides')]
    public function testLegacyBrowserModeRefusesDatabaseUrlOverrides(array $override): void
    {
        [$status, , $error, $commands, $envContents] = $this->runBrowserSetup([], $override);

        $this->assertNotSame(0, $status);
        $this->assertStringContainsString('DATABASE_URL', $error);
        $this->assertSame([], $commands, 'No browser setup subprocess should run.');
        $this->assertSame("fixture remains unchanged\n", $envContents);
    }

    public function testLegacyBrowserModeRemainsAvailable(): void
    {
        [$status, $output, $error, $commands, $envContents] = $this->runBrowserSetup([]);

        $this->assertSame(0, $status, $error);
        $this->assertStringContainsString('[browser] PASS', $output);
        $this->assertContains('mysql', $commands);
        $this->assertContains('npx', $commands);
        $this->assertSame("fixture remains unchanged\n", $envContents);
    }

    /**
     * @param list<string> $arguments
     * @param array<string, string> $extraEnv
     * @return array{int, string, string, list<string>, string}
     */
    private function runBrowserSetup(array $arguments, array $extraEnv = []): array
    {
        $directory = sys_get_temp_dir() . '/ld-isolated-browser-' . bin2hex(random_bytes(8));
        $scriptDirectory = $directory . '/scripts/browser';
        $smokeDirectory = $directory . '/scripts/ui-smoke';
        $binDirectory = $directory . '/bin';
        $commands = ['dirname', 'git', 'mktemp', 'cp', 'rm', 'mysql', 'bash', 'npx', 'tee', 'grep'];
        foreach ([$scriptDirectory, $smokeDirectory, $binDirectory] as $path) {
            if (!mkdir($path, 0700, true)) {
                throw new RuntimeException('Could not create the browser test fixture.');
            }
        }

        $script = $scriptDirectory . '/run-browser.sh';
        $trace = $directory . '/trace';
        $envFile = $smokeDirectory . '/.ui-smoke.env';
        $originalEnv = "fixture remains unchanged\n";

        try {
            $source = dirname(__DIR__, 3) . '/scripts/browser/run-browser.sh';
            $contents = $this->readAuditedScript($source, [
                'bef5026ed2880a809ff8de536cb37b4df814cd447ee0834d0946f781c91b2ba2',
                '6e559789040a49065fa0c52fa14c801996b35b643c1987fd2fe6751ba31689d4',
                'c05195917b053f9d3b6a347b5ff493bd7e2e95b137f27173749782c3dd86b61c',
                'a5dbc897a6c82b58653a4d5a7e18eeaf1250d6c868f226dfd2e80d0d6093c8fa',
            ]);
            if (
                substr_count($contents, '/dev/tcp/') !== 1 ||
                substr_count($contents, '/dev/tcp/127.0.0.1/8766') !== 1
            ) {
                throw new RuntimeException('The browser fixture port check must be re-audited.');
            }
            $contents = str_replace('/dev/tcp/127.0.0.1/8766', escapeshellarg($directory), $contents);
            if (file_put_contents($script, $contents) === false || file_put_contents($envFile, $originalEnv) === false) {
                throw new RuntimeException('Could not prepare the browser test fixture.');
            }
            $fakeCommand = <<<'SH'
#!/bin/bash
printf '%s\n' "${0##*/}" >> "$FAKE_TRACE"
case "${0##*/}" in
    dirname) printf '%s\n' "${1%/*}" ;;
    mktemp) printf '%s/temporary-%s\n' "$FAKE_ROOT" "$BASHPID" ;;
esac
SH;
            foreach ([...$commands, 'cake'] as $command) {
                $path = $binDirectory . '/' . $command;
                if (file_put_contents($path, $fakeCommand . "\n") === false || !chmod($path, 0700)) {
                    throw new RuntimeException('Could not create a fake browser command.');
                }
            }

            $process = proc_open(
                ['/bin/bash', $script, ...$arguments],
                [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
                $directory,
                [
                    'PATH' => $binDirectory,
                    'HOME' => $directory,
                    'TMPDIR' => $directory,
                    'FAKE_ROOT' => $directory,
                    'FAKE_TRACE' => $trace,
                    'DB_ROOT_PASSWORD' => 'fixture-only',
                ] + $extraEnv,
            );
            if (!is_resource($process)) {
                throw new RuntimeException('Could not start the browser setup fixture.');
            }
            fclose($pipes[0]);
            $output = stream_get_contents($pipes[1]);
            $error = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $status = proc_close($process);
            $traceContents = file_exists($trace) ? file_get_contents($trace) : '';
            $envContents = file_get_contents($envFile);
            if ($output === false || $error === false || $traceContents === false || $envContents === false) {
                throw new RuntimeException('Could not read the browser setup result.');
            }

            return [
                $status,
                $output,
                $error,
                $traceContents === '' ? [] : explode("\n", rtrim($traceContents, "\n")),
                $envContents,
            ];
        } finally {
            foreach ([...$commands, 'cake'] as $command) {
                $path = $binDirectory . '/' . $command;
                if (file_exists($path) && !unlink($path)) {
                    throw new RuntimeException('Could not remove a fake browser command.');
                }
            }
            foreach ([$trace, $envFile, $script] as $path) {
                if (file_exists($path) && !unlink($path)) {
                    throw new RuntimeException('Could not remove a browser test fixture.');
                }
            }
            foreach ([$binDirectory, $smokeDirectory, $scriptDirectory, $directory . '/scripts', $directory] as $path) {
                if (!rmdir($path)) {
                    throw new RuntimeException('Could not remove a browser fixture directory.');
                }
            }
        }
    }

    /**
     * @param list<string> $arguments
     * @param array<string, string> $extraEnv
     * @return array{int, string, string, list<string>, ?string}
     */
    private function runSmokeSetup(array $arguments, bool $isolated = false, array $extraEnv = []): array
    {
        $directory = sys_get_temp_dir() . '/ld-isolated-runner-' . bin2hex(random_bytes(8));
        $scriptDirectory = $directory . '/scripts/ui-smoke';
        $binDirectory = $directory . '/bin';
        if (!mkdir($scriptDirectory, 0700, true) || !mkdir($binDirectory, 0700)) {
            throw new RuntimeException('Could not create the isolated test fixture.');
        }

        $script = $scriptDirectory . '/setup.sh';
        $trace = $directory . '/trace';
        $envFile = $scriptDirectory . '/.ui-smoke.env';
        $guardDirectory = $directory . '/scripts/test-db';
        $guard = $guardDirectory . '/run-isolated-gates.sh';
        $commands = ['dirname', 'mysql', 'mysqldump', 'php', 'cat'];

        try {
            $source = dirname(__DIR__, 3) . '/scripts/ui-smoke/setup.sh';
            $contents = $this->readAuditedScript($source, [
                '7c37d9e1a8733599f8afd5a149893cf03a651f05266aaf1e3946f74797362752',
                '6dd5e70f2b013caf1d3e6083b34a91e7220974fe3aa009f8fd8303294e332149',
                'c71b52ec292941878b51ebdae43f0c30d6e736f8de7614941d898329efccf20b',
                'd08353fcc04b08dffc0c91ac40916a75d283b6488019ad8ddfb11d97553657ee',
            ]);
            if (file_put_contents($script, $contents) === false) {
                throw new RuntimeException('Could not copy the smoke setup fixture.');
            }
            if ($isolated) {
                $fakeGuard = <<<'SH'
isolated_context() {
    printf 'context:%s\n' "$1" >> "$FAKE_TRACE"
    [[ "$1" == browser ]] || return 2
    export DB_DATABASE=ld_browser_a1b2c3d4 DB_TEST_DATABASE=ld_browser_a1b2c3d4
}
SH;
                if (!mkdir($guardDirectory, 0700) || file_put_contents($guard, $fakeGuard) === false) {
                    throw new RuntimeException('Could not prepare the fake isolation guard.');
                }
            }

            $dirname = <<<'SH'
#!/bin/bash
case "$1" in
    /*/*) printf '%s\n' "${1%/*}" ;;
    *) exit 2 ;;
esac
SH;
            $fakeCommand = <<<'SH'
#!/bin/bash
printf '%s\n' "${0##*/}" >> "$FAKE_TRACE"
SH;
            $fakeCat = <<<'SH'
#!/bin/bash
printf '%s\n' "${0##*/}" >> "$FAKE_TRACE"
while IFS= read -r line || [[ -n "$line" ]]; do
    printf '%s\n' "$line"
done
SH;
            foreach ($commands as $command) {
                $path = $binDirectory . '/' . $command;
                $contents = match ($command) {
                    'dirname' => $dirname,
                    'cat' => $fakeCat,
                    default => $fakeCommand,
                };
                if (file_put_contents($path, $contents . "\n") === false || !chmod($path, 0700)) {
                    throw new RuntimeException('Could not create a fake command.');
                }
            }

            $process = proc_open(
                ['/bin/bash', $script, ...$arguments],
                [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
                $directory,
                [
                    'PATH' => $binDirectory,
                    'HOME' => $directory,
                    'TMPDIR' => $directory,
                    'FAKE_TRACE' => $trace,
                ] + ($isolated ? [
                    'LD_ISOLATED_ROOT' => $directory,
                    'UI_SMOKE_BASE_URL' => 'http://127.0.0.1:8765',
                    'UI_SMOKE_LOGIN_USER' => 'fixture-user',
                    'UI_SMOKE_LOGIN_PASSWORD' => 'fixture-only',
                ] : []) + $extraEnv,
            );
            if (!is_resource($process)) {
                throw new RuntimeException('Could not start the smoke setup fixture.');
            }
            fclose($pipes[0]);
            $output = stream_get_contents($pipes[1]);
            $error = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $status = proc_close($process);

            $traceContents = file_exists($trace) ? file_get_contents($trace) : '';
            $envContents = file_exists($envFile) ? file_get_contents($envFile) : null;
            if ($output === false || $error === false || $traceContents === false || $envContents === false) {
                throw new RuntimeException('Could not read the isolated test results.');
            }

            return [
                $status,
                $output,
                $error,
                $traceContents === '' ? [] : explode("\n", rtrim($traceContents, "\n")),
                $envContents,
            ];
        } finally {
            foreach ($commands as $command) {
                $path = $binDirectory . '/' . $command;
                if (file_exists($path) && !unlink($path)) {
                    throw new RuntimeException('Could not remove a fake command.');
                }
            }
            foreach ([$trace, $envFile, $script, $guard] as $path) {
                if (file_exists($path) && !unlink($path)) {
                    throw new RuntimeException('Could not remove an isolated test fixture.');
                }
            }
            if (is_dir($guardDirectory) && !rmdir($guardDirectory)) {
                throw new RuntimeException('Could not remove the fake isolation guard directory.');
            }
            foreach ([$binDirectory, $scriptDirectory, $directory . '/scripts', $directory] as $path) {
                if (!rmdir($path)) {
                    throw new RuntimeException('Could not remove an isolated fixture directory.');
                }
            }
        }
    }

    /**
     * @param list<string> $approvedHashes
     */
    private function readAuditedScript(string $path, array $approvedHashes): string
    {
        $contents = file_get_contents($path);
        if ($contents === false || !in_array(hash('sha256', $contents), $approvedHashes, true)) {
            throw new RuntimeException('The fixture script changed and must be re-audited before execution.');
        }

        return $contents;
    }
}
