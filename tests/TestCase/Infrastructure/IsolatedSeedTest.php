<?php
declare(strict_types=1);

namespace App\Test\TestCase\Infrastructure;

use PHPUnit\Framework\TestCase;
use RuntimeException;

class IsolatedSeedTest extends TestCase
{
    public function testSyntheticSeedInputsMatchReviewedFixtureRecords(): void
    {
        $root = dirname(__DIR__, 3);
        $fixtureDirectory = $root . '/plugins/LanguageDictionary/tests/Fixture';
        $fixtureHashes = [
            'LanguagesFixture.php' => 'bedc6780ff6a623272292cab7e91d7e353b7b43afe6b7dbb0084558a453a6dad',
            'EntryTypesFixture.php' => '18532ddc0ed65dbe4d36f4b3c3528f452fbac7b2faa56b549dd01af4706b745d',
            'PartsOfSpeechFixture.php' => '9f50d4f04fd34a03feddf8c7b2c28ddb847eab121d9e6ab2b784f97e59f0137f',
            'WorkflowStatusesFixture.php' => '4c6c364e156763cafc30ec925a48594ffd44e5d322d8cfb2d51af1b4b90251f0',
            'VisibilityStatusesFixture.php' => '5258600978a755881e2698f5387787aef9b4bd9a9049fcbeb047f04ffb468544',
            'RepresentationTypesFixture.php' => 'b96324db0bcf844723da38e7f489c0449f16840462b5e4523e618c718ea84589',
        ];
        foreach ($fixtureHashes as $file => $expectedHash) {
            $hash = hash_file('sha256', $fixtureDirectory . '/' . $file);
            if ($hash !== $expectedHash) {
                throw new RuntimeException('A seed fixture changed and must be re-audited before execution.');
            }
        }

        $script = <<<'PHP'
namespace Cake\TestSuite\Fixture {
    class TestFixture {
        public array $records = [];
        public function __construct() { $this->init(); }
        public function init(): void {}
    }
}
namespace {
    $files = [
        'languages' => 'LanguagesFixture',
        'entry_types' => 'EntryTypesFixture',
        'parts_of_speech' => 'PartsOfSpeechFixture',
        'workflow_statuses' => 'WorkflowStatusesFixture',
        'visibility_statuses' => 'VisibilityStatusesFixture',
        'representation_types' => 'RepresentationTypesFixture',
    ];
    $records = [];
    foreach ($files as $table => $name) {
        require $argv[1] . '/' . $name . '.php';
        $class = 'LanguageDictionary\\Test\\Fixture\\' . $name;
        $fixture = new $class();
        $records[$table] = $fixture->records[0];
    }
    echo json_encode($records, JSON_THROW_ON_ERROR);
}
PHP;
        $process = proc_open(
            [PHP_BINARY, '-r', $script, $fixtureDirectory],
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            null,
            ['PATH' => '', 'HOME' => sys_get_temp_dir(), 'TMPDIR' => sys_get_temp_dir()],
        );
        if (!is_resource($process)) {
            throw new RuntimeException('Could not start the seed fixture reader.');
        }
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $status = proc_close($process);
        if ($output === false || $error === false) {
            throw new RuntimeException('Could not read the synthetic fixture records.');
        }
        $this->assertSame(0, $status, $error);
        $expected = json_decode($output, true, flags: JSON_THROW_ON_ERROR);
        $this->assertIsArray($expected);

        $seedPath = $root . '/scripts/test-db/seed-isolated-browser.php';
        $seedInputs = is_file($seedPath) ? require $seedPath : null;
        $actual = is_callable($seedInputs) ? $seedInputs() : [];
        $this->assertSame($expected, $actual, 'Seed inputs must match the reviewed first fixture records.');
    }

    public function testStandaloneSeedSetupFailsClosed(): void
    {
        $seedPath = dirname(__DIR__, 3) . '/scripts/test-db/seed-isolated-browser.php';
        $process = proc_open(
            [PHP_BINARY, $seedPath],
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            null,
            ['PATH' => '', 'HOME' => sys_get_temp_dir(), 'TMPDIR' => sys_get_temp_dir()],
        );
        if (!is_resource($process)) {
            throw new RuntimeException('Could not start the isolated seed setup.');
        }
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $status = proc_close($process);
        if ($output === false || $error === false) {
            throw new RuntimeException('Could not read the isolated seed setup result.');
        }

        $this->assertSame(2, $status);
        $this->assertStringContainsString('Isolated seed provisioning requires a guarded seed context', $error);
    }
}
