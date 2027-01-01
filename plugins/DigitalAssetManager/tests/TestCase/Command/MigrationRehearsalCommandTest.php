<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Command;

use DigitalAssetManager\Command\MigrationRehearsalCommand;
use PHPUnit\Framework\TestCase;

class MigrationRehearsalCommandTest extends TestCase
{
    public function testToKeyedCountMapBuildsSortedMap(): void
    {
        $command = new class () extends MigrationRehearsalCommand {
            /**
             * @param list<array<string,mixed>> $rows
             * @return array<string,int>
             */
            public function mapRows(array $rows): array
            {
                return $this->toKeyedCountMap($rows);
            }
        };

        $map = $command->mapRows([
            ['metric_key' => 'b', 'metric_count' => 2],
            ['metric_key' => 'a', 'metric_count' => 1],
        ]);

        $this->assertSame(['a' => 1, 'b' => 2], $map);
    }

    public function testCompareSnapshotsDetectsNoMismatchesWhenEqual(): void
    {
        $command = new class () extends MigrationRehearsalCommand {
            /**
             * @param array<string,mixed> $baseline
             * @param array<string,mixed> $current
             * @return list<string>
             */
            public function compare(array $baseline, array $current): array
            {
                return $this->compareSnapshots($baseline, $current);
            }
        };

        $snapshot = [
            'assets_total' => 10,
            'attachments_total' => 20,
            'assets_checksum_missing_total' => 1,
            'assets_checksum_sha256_like_total' => 9,
            'assets_by_type' => ['4' => 6, '6' => 4],
            'attachments_by_model' => ['LexicalEntries' => 12, 'Senses' => 8],
        ];

        $this->assertSame([], $command->compare($snapshot, $snapshot));
    }

    public function testCompareSnapshotsReportsMismatches(): void
    {
        $command = new class () extends MigrationRehearsalCommand {
            /**
             * @param array<string,mixed> $baseline
             * @param array<string,mixed> $current
             * @return list<string>
             */
            public function compare(array $baseline, array $current): array
            {
                return $this->compareSnapshots($baseline, $current);
            }
        };

        $baseline = [
            'assets_total' => 10,
            'attachments_total' => 20,
            'assets_checksum_missing_total' => 1,
            'assets_checksum_sha256_like_total' => 9,
            'assets_by_type' => ['4' => 6],
            'attachments_by_model' => ['LexicalEntries' => 12],
        ];
        $current = [
            'assets_total' => 11,
            'attachments_total' => 20,
            'assets_checksum_missing_total' => 2,
            'assets_checksum_sha256_like_total' => 9,
            'assets_by_type' => ['4' => 7],
            'attachments_by_model' => ['LexicalEntries' => 11, 'Senses' => 1],
        ];

        $mismatches = $command->compare($baseline, $current);

        $this->assertNotEmpty($mismatches);
        $this->assertTrue(
            (bool)array_filter($mismatches, static fn (string $mismatch): bool => str_contains($mismatch, 'assets_total mismatch'))
        );
        $this->assertTrue(
            (bool)array_filter($mismatches, static fn (string $mismatch): bool => str_contains($mismatch, 'attachments_by_model[Senses] mismatch'))
        );
    }
}
