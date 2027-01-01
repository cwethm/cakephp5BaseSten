<?php
declare(strict_types=1);

namespace DigitalAssetManager\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;
use Cake\I18n\DateTime;
use RuntimeException;

class MigrationRehearsalCommand extends Command
{
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription(
                'Build and compare migration rehearsal snapshots (counts + checksum coverage) for DAM cutover validation.'
            )
            ->addOption('baseline-json', [
                'help' => 'Path to baseline snapshot JSON to compare against current snapshot.',
                'default' => null,
            ])
            ->addOption('output-json', [
                'help' => 'Path to write current snapshot JSON.',
                'default' => null,
            ])
            ->addOption('strict', [
                'help' => 'Exit with CODE_ERROR when mismatches are detected during compare.',
                'boolean' => true,
                'default' => true,
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $connection = ConnectionManager::get('default');
        $requiredTables = ['assets', 'attachments'];
        foreach ($requiredTables as $tableName) {
            if (!$this->tableExists($connection, $tableName)) {
                $io->err(sprintf('Required table missing: %s', $tableName));

                return static::CODE_ERROR;
            }
        }

        $snapshot = $this->buildSnapshot($connection);

        $outputJson = $args->getOption('output-json');
        if (is_string($outputJson) && trim($outputJson) !== '') {
            $written = file_put_contents(
                $outputJson,
                json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL
            );
            if ($written === false) {
                $io->err(sprintf('Failed to write snapshot JSON: %s', $outputJson));

                return static::CODE_ERROR;
            }
            $io->out(sprintf('Current snapshot written: %s', $outputJson));
        }

        $baselinePath = $args->getOption('baseline-json');
        $strict = (bool)$args->getOption('strict');

        if (!is_string($baselinePath) || trim($baselinePath) === '') {
            $this->printSnapshotSummary($io, $snapshot);

            return static::CODE_SUCCESS;
        }

        $baselineJson = file_get_contents($baselinePath);
        if (!is_string($baselineJson) || trim($baselineJson) === '') {
            $io->err(sprintf('Could not read baseline JSON: %s', $baselinePath));

            return static::CODE_ERROR;
        }

        $baselineSnapshot = json_decode($baselineJson, true);
        if (!is_array($baselineSnapshot)) {
            $io->err(sprintf('Baseline JSON is invalid: %s', $baselinePath));

            return static::CODE_ERROR;
        }

        $mismatches = $this->compareSnapshots($baselineSnapshot, $snapshot);

        $this->printSnapshotSummary($io, $snapshot);
        if ($mismatches === []) {
            $io->out('Rehearsal compare: no mismatches detected.');

            return static::CODE_SUCCESS;
        }

        $io->warning('Rehearsal compare mismatches detected:');
        foreach ($mismatches as $mismatch) {
            $io->out('- ' . $mismatch);
        }

        if ($strict) {
            return static::CODE_ERROR;
        }

        return static::CODE_SUCCESS;
    }

    protected function tableExists(Connection $connection, string $tableName): bool
    {
        return in_array($tableName, $connection->getSchemaCollection()->listTables(), true);
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildSnapshot(Connection $connection): array
    {
        $snapshot = [
            'generated_at' => (new DateTime())->format(DATE_ATOM),
            'assets_total' => $this->scalarCount($connection, 'SELECT COUNT(*) AS c FROM assets'),
            'attachments_total' => $this->scalarCount($connection, 'SELECT COUNT(*) AS c FROM attachments'),
            'assets_checksum_missing_total' => $this->scalarCount(
                $connection,
                "SELECT COUNT(*) AS c FROM assets WHERE checksum IS NULL OR checksum = ''"
            ),
            'assets_checksum_sha256_like_total' => $this->scalarCount(
                $connection,
                "SELECT COUNT(*) AS c FROM assets WHERE checksum REGEXP '^[a-fA-F0-9]{64}$'"
            ),
            'assets_by_type' => $this->toKeyedCountMap(
                $this->fetchAllAssoc(
                    $connection,
                    'SELECT asset_type_id AS metric_key, COUNT(*) AS metric_count
                     FROM assets
                     GROUP BY asset_type_id
                     ORDER BY asset_type_id ASC'
                )
            ),
            'attachments_by_model' => $this->toKeyedCountMap(
                $this->fetchAllAssoc(
                    $connection,
                    'SELECT model AS metric_key, COUNT(*) AS metric_count
                     FROM attachments
                     GROUP BY model
                     ORDER BY model ASC'
                )
            ),
        ];

        if ($this->tableExists($connection, 'file_storage')) {
            $snapshot['file_storage_total'] = $this->scalarCount($connection, 'SELECT COUNT(*) AS c FROM file_storage');
            $snapshot['file_storage_hash_missing_total'] = $this->scalarCount(
                $connection,
                "SELECT COUNT(*) AS c FROM file_storage WHERE hash IS NULL OR hash = ''"
            );
            $snapshot['file_storage_hash_sha256_like_total'] = $this->scalarCount(
                $connection,
                "SELECT COUNT(*) AS c FROM file_storage WHERE hash REGEXP '^[a-fA-F0-9]{64}$'"
            );
        }

        return $snapshot;
    }

    protected function scalarCount(Connection $connection, string $sql): int
    {
        $row = $connection->execute($sql)->fetch('assoc');
        if (!is_array($row) || !array_key_exists('c', $row)) {
            throw new RuntimeException(sprintf('Count query did not return "c": %s', $sql));
        }

        return (int)$row['c'];
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function fetchAllAssoc(Connection $connection, string $sql): array
    {
        /** @var list<array<string, mixed>> */
        return $connection->execute($sql)->fetchAll('assoc');
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @return array<string, int>
     */
    protected function toKeyedCountMap(array $rows): array
    {
        $map = [];
        foreach ($rows as $row) {
            $key = (string)($row['metric_key'] ?? '');
            $count = (int)($row['metric_count'] ?? 0);
            $map[$key] = $count;
        }

        ksort($map);

        return $map;
    }

    /**
     * @param array<string, mixed> $baseline
     * @param array<string, mixed> $current
     * @return list<string>
     */
    protected function compareSnapshots(array $baseline, array $current): array
    {
        $mismatches = [];
        $scalarKeys = [
            'assets_total',
            'attachments_total',
            'assets_checksum_missing_total',
            'assets_checksum_sha256_like_total',
            'file_storage_total',
            'file_storage_hash_missing_total',
            'file_storage_hash_sha256_like_total',
        ];

        foreach ($scalarKeys as $key) {
            if (!array_key_exists($key, $baseline) && !array_key_exists($key, $current)) {
                continue;
            }
            $baselineValue = $baseline[$key] ?? null;
            $currentValue = $current[$key] ?? null;
            if ((int)$baselineValue !== (int)$currentValue) {
                $mismatches[] = sprintf('%s mismatch: baseline=%s current=%s', $key, (string)$baselineValue, (string)$currentValue);
            }
        }

        $mapKeys = ['assets_by_type', 'attachments_by_model'];
        foreach ($mapKeys as $mapKey) {
            $baselineMap = is_array($baseline[$mapKey] ?? null) ? $baseline[$mapKey] : [];
            $currentMap = is_array($current[$mapKey] ?? null) ? $current[$mapKey] : [];
            $allMetricKeys = array_unique(array_merge(array_keys($baselineMap), array_keys($currentMap)));
            sort($allMetricKeys);

            foreach ($allMetricKeys as $metricKey) {
                $baselineValue = (int)($baselineMap[$metricKey] ?? 0);
                $currentValue = (int)($currentMap[$metricKey] ?? 0);
                if ($baselineValue !== $currentValue) {
                    $mismatches[] = sprintf(
                        '%s[%s] mismatch: baseline=%d current=%d',
                        $mapKey,
                        $metricKey,
                        $baselineValue,
                        $currentValue
                    );
                }
            }
        }

        return $mismatches;
    }

    /**
     * @param array<string, mixed> $snapshot
     */
    protected function printSnapshotSummary(ConsoleIo $io, array $snapshot): void
    {
        $io->out('DAM migration rehearsal snapshot');
        $io->hr();
        $io->out(sprintf('assets_total: %d', (int)$snapshot['assets_total']));
        $io->out(sprintf('attachments_total: %d', (int)$snapshot['attachments_total']));
        $io->out(sprintf(
            'assets_checksum_missing_total: %d',
            (int)($snapshot['assets_checksum_missing_total'] ?? 0)
        ));
        $io->out(sprintf(
            'assets_checksum_sha256_like_total: %d',
            (int)($snapshot['assets_checksum_sha256_like_total'] ?? 0)
        ));
        if (isset($snapshot['file_storage_total'])) {
            $io->out(sprintf('file_storage_total: %d', (int)$snapshot['file_storage_total']));
            $io->out(sprintf(
                'file_storage_hash_missing_total: %d',
                (int)($snapshot['file_storage_hash_missing_total'] ?? 0)
            ));
            $io->out(sprintf(
                'file_storage_hash_sha256_like_total: %d',
                (int)($snapshot['file_storage_hash_sha256_like_total'] ?? 0)
            ));
        } else {
            $io->out('file_storage_total: (table missing)');
        }
    }
}
