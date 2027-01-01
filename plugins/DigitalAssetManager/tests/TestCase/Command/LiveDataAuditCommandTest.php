<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Command;

use DigitalAssetManager\Command\LiveDataAuditCommand;
use PHPUnit\Framework\TestCase;

class LiveDataAuditCommandTest extends TestCase
{
    public function testNormalizeFileRootOption(): void
    {
        $command = new class () extends LiveDataAuditCommand {
            public function normalize(mixed $value): ?string
            {
                return $this->normalizeFileRootOption($value);
            }
        };

        $this->assertNull($command->normalize(null));
        $this->assertNull($command->normalize('   '));
        $this->assertSame('/tmp/files', $command->normalize('/tmp/files/'));
    }

    public function testBuildAbsoluteFilePath(): void
    {
        $command = new class () extends LiveDataAuditCommand {
            public function buildPath(string $fileRoot, string $storedPath, string $filename): string
            {
                return $this->buildAbsoluteFilePath($fileRoot, $storedPath, $filename);
            }
        };

        $this->assertSame('/data/root/file.mp3', $command->buildPath('/data/root', '', 'file.mp3'));
        $this->assertSame('/data/root/sub/file.mp3', $command->buildPath('/data/root', '/sub/', 'file.mp3'));
    }

    public function testCountExceptions(): void
    {
        $command = new class () extends LiveDataAuditCommand {
            /**
             * @param array<string,mixed> $report
             */
            public function countReportExceptions(array $report): int
            {
                return $this->countExceptions($report);
            }
        };

        $report = [
            'database' => [
                'orphan_attachments' => ['count' => 2],
                'orphan_meta_infos' => ['count' => 3],
                'attachment_target_integrity' => [
                    'LexicalEntries' => ['count' => 4],
                    'Senses' => ['count' => 1],
                ],
            ],
            'file_storage' => [
                'disk_check' => [
                    'missing_on_disk_count' => 5,
                    'size_mismatch_count' => 2,
                    'unindexed_files' => ['count' => 7],
                ],
            ],
        ];

        $this->assertSame(24, $command->countReportExceptions($report));
    }
}
