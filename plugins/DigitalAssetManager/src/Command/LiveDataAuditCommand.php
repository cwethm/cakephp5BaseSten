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
use DigitalAssetManager\Model\Table\AttachmentsTable;
use RuntimeException;

class LiveDataAuditCommand extends Command
{
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription(
                'Audit DAM live-data consistency: orphan rows, attachment target integrity, and optional file_storage disk checks.'
            )
            ->addOption('sample-limit', [
                'help' => 'Maximum number of exception sample rows per section.',
                'default' => 50,
                'short' => 's',
            ])
            ->addOption('file-root', [
                'help' => 'Absolute path to the copied webroot/file_storage directory for on-disk verification.',
                'default' => null,
            ])
            ->addOption('scan-unindexed', [
                'help' => 'Also scan disk files that have no matching file_storage row (requires --file-root).',
                'boolean' => true,
                'default' => false,
            ])
            ->addOption('fail-on-exceptions', [
                'help' => 'Exit with CODE_ERROR when any exceptions are detected.',
                'boolean' => true,
                'default' => false,
            ])
            ->addOption('json-output', [
                'help' => 'Write full report JSON to this file path.',
                'default' => null,
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $sampleLimit = max(1, (int)$args->getOption('sample-limit'));
        $fileRoot = $this->normalizeFileRootOption($args->getOption('file-root'));
        $scanUnindexed = (bool)$args->getOption('scan-unindexed');
        $failOnExceptions = (bool)$args->getOption('fail-on-exceptions');
        $jsonOutputPath = $args->getOption('json-output');
        if ($jsonOutputPath !== null && !is_string($jsonOutputPath)) {
            $io->err('Invalid --json-output value.');

            return static::CODE_ERROR;
        }

        if ($scanUnindexed && $fileRoot === null) {
            $io->err('--scan-unindexed requires --file-root.');

            return static::CODE_ERROR;
        }

        if ($fileRoot !== null && !is_dir($fileRoot)) {
            $io->err(sprintf('file-root does not exist or is not a directory: %s', $fileRoot));

            return static::CODE_ERROR;
        }

        $connection = ConnectionManager::get('default');
        $requiredTables = ['assets', 'attachments', 'meta_infos'];
        foreach ($requiredTables as $tableName) {
            if (!$this->tableExists($connection, $tableName)) {
                $io->err(sprintf('Required table missing: %s', $tableName));

                return static::CODE_ERROR;
            }
        }

        $report = [
            'generated_at' => (new DateTime())->format(DATE_ATOM),
            'database' => [
                'assets_total' => $this->scalarCount($connection, 'SELECT COUNT(*) AS c FROM assets'),
                'attachments_total' => $this->scalarCount($connection, 'SELECT COUNT(*) AS c FROM attachments'),
                'meta_infos_total' => $this->scalarCount($connection, 'SELECT COUNT(*) AS c FROM meta_infos'),
                'unattached_assets_total' => $this->scalarCount(
                    $connection,
                    'SELECT COUNT(*) AS c FROM assets s LEFT JOIN attachments a ON a.asset_id = s.id WHERE a.id IS NULL'
                ),
                'orphan_attachments' => $this->buildOrphanAttachmentsSection($connection, $sampleLimit),
                'orphan_meta_infos' => $this->buildOrphanMetaInfosSection($connection, $sampleLimit),
                'attachment_model_counts' => $this->fetchAllAssoc(
                    $connection,
                    'SELECT model, COUNT(*) AS total FROM attachments GROUP BY model ORDER BY total DESC, model ASC'
                ),
                'attachment_target_integrity' => $this->buildAttachmentTargetIntegritySection($connection, $sampleLimit),
            ],
            'file_storage' => $this->buildFileStorageSection($connection, $fileRoot, $scanUnindexed, $sampleLimit),
        ];

        $exceptionCount = $this->countExceptions($report);

        $this->printSummary($io, $report, $exceptionCount);

        if (is_string($jsonOutputPath) && $jsonOutputPath !== '') {
            $jsonBytes = file_put_contents(
                $jsonOutputPath,
                json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL
            );
            if ($jsonBytes === false) {
                $io->err(sprintf('Failed to write JSON report to: %s', $jsonOutputPath));

                return static::CODE_ERROR;
            }
            $io->out(sprintf('JSON report written: %s', $jsonOutputPath));
        }

        if ($failOnExceptions && $exceptionCount > 0) {
            return static::CODE_ERROR;
        }

        return static::CODE_SUCCESS;
    }

    protected function normalizeFileRootOption(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        return rtrim($trimmed, DIRECTORY_SEPARATOR);
    }

    protected function tableExists(Connection $connection, string $tableName): bool
    {
        return in_array($tableName, $connection->getSchemaCollection()->listTables(), true);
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
     * @return array{count:int,samples:list<array<string,mixed>>}
     */
    protected function buildOrphanAttachmentsSection(Connection $connection, int $sampleLimit): array
    {
        return [
            'count' => $this->scalarCount(
                $connection,
                'SELECT COUNT(*) AS c FROM attachments a LEFT JOIN assets s ON s.id = a.asset_id WHERE s.id IS NULL'
            ),
            'samples' => $this->fetchAllAssoc(
                $connection,
                sprintf(
                    'SELECT a.id, a.asset_id, a.model, a.foreign_key, a.type
                     FROM attachments a
                     LEFT JOIN assets s ON s.id = a.asset_id
                     WHERE s.id IS NULL
                     ORDER BY a.id ASC
                     LIMIT %d',
                    $sampleLimit
                )
            ),
        ];
    }

    /**
     * @return array{count:int,samples:list<array<string,mixed>>}
     */
    protected function buildOrphanMetaInfosSection(Connection $connection, int $sampleLimit): array
    {
        return [
            'count' => $this->scalarCount(
                $connection,
                'SELECT COUNT(*) AS c FROM meta_infos m LEFT JOIN assets s ON s.id = m.asset_id WHERE s.id IS NULL'
            ),
            'samples' => $this->fetchAllAssoc(
                $connection,
                sprintf(
                    'SELECT m.id, m.asset_id, m.name, m.section
                     FROM meta_infos m
                     LEFT JOIN assets s ON s.id = m.asset_id
                     WHERE s.id IS NULL
                     ORDER BY m.id ASC
                     LIMIT %d',
                    $sampleLimit
                )
            ),
        ];
    }

    /**
     * @return array<string, array{target_table:?string,count:int,samples:list<array<string,mixed>>,status:string}>
     */
    protected function buildAttachmentTargetIntegritySection(Connection $connection, int $sampleLimit): array
    {
        $sections = [];
        foreach (AttachmentsTable::getAttachmentModelRegistry() as $canonicalModel => $config) {
            $targetTableName = $config['table_name'];
            $aliases = AttachmentsTable::getModelAliases($canonicalModel);
            $quotedAliases = implode(
                ', ',
                array_map(
                    static fn (string $alias): string => "'" . str_replace("'", "''", $alias) . "'",
                    $aliases
                )
            );

            if (!$this->tableExists($connection, $targetTableName)) {
                $sections[$canonicalModel] = [
                    'target_table' => $targetTableName,
                    'count' => 0,
                    'samples' => [],
                    'status' => 'skipped_target_table_missing',
                ];

                continue;
            }

            $sections[$canonicalModel] = [
                'target_table' => $targetTableName,
                'count' => $this->scalarCount(
                    $connection,
                    sprintf(
                        'SELECT COUNT(*) AS c
                         FROM attachments a
                         LEFT JOIN %s t ON t.id = a.foreign_key
                         WHERE a.model IN (%s) AND t.id IS NULL',
                        $targetTableName,
                        $quotedAliases
                    )
                ),
                'samples' => $this->fetchAllAssoc(
                    $connection,
                    sprintf(
                        'SELECT a.id, a.asset_id, a.model, a.foreign_key, a.type
                         FROM attachments a
                         LEFT JOIN %s t ON t.id = a.foreign_key
                         WHERE a.model IN (%s) AND t.id IS NULL
                         ORDER BY a.id ASC
                         LIMIT %d',
                        $targetTableName,
                        $quotedAliases,
                        $sampleLimit
                    )
                ),
                'status' => 'ok',
            ];
        }

        return $sections;
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildFileStorageSection(
        Connection $connection,
        ?string $fileRoot,
        bool $scanUnindexed,
        int $sampleLimit
    ): array {
        if (!$this->tableExists($connection, 'file_storage')) {
            return [
                'status' => 'skipped_table_missing',
                'rows_total' => 0,
            ];
        }

        $section = [
            'status' => 'ok',
            'rows_total' => $this->scalarCount($connection, 'SELECT COUNT(*) AS c FROM file_storage'),
            'rows_with_missing_asset_reference' => $this->scalarCount(
                $connection,
                'SELECT COUNT(*) AS c
                 FROM file_storage f
                 LEFT JOIN assets a ON CAST(f.foreign_key AS UNSIGNED) = a.id
                 WHERE a.id IS NULL'
            ),
        ];

        if ($fileRoot === null) {
            $section['status'] = 'skipped_disk_check_missing_file_root';

            return $section;
        }

        $rows = $this->fetchAllAssoc(
            $connection,
            'SELECT id, path, filename, filesize FROM file_storage ORDER BY id ASC'
        );
        $indexedRelativePaths = [];
        $missingOnDisk = 0;
        $sizeMismatches = 0;
        $matched = 0;
        $missingSamples = [];
        $sizeMismatchSamples = [];
        foreach ($rows as $row) {
            $absolutePath = $this->buildAbsoluteFilePath(
                $fileRoot,
                (string)($row['path'] ?? ''),
                (string)($row['filename'] ?? '')
            );
            $relativePath = ltrim(
                str_replace($fileRoot, '', $absolutePath),
                DIRECTORY_SEPARATOR
            );
            $indexedRelativePaths[$relativePath] = true;

            if (!is_file($absolutePath)) {
                $missingOnDisk++;
                if (count($missingSamples) < $sampleLimit) {
                    $missingSamples[] = [
                        'id' => $row['id'] ?? null,
                        'path' => $absolutePath,
                    ];
                }

                continue;
            }

            $actualFileSize = filesize($absolutePath);
            $expectedFileSize = (int)($row['filesize'] ?? 0);
            if ($actualFileSize === false || $actualFileSize !== $expectedFileSize) {
                $sizeMismatches++;
                if (count($sizeMismatchSamples) < $sampleLimit) {
                    $sizeMismatchSamples[] = [
                        'id' => $row['id'] ?? null,
                        'path' => $absolutePath,
                        'expected_size' => $expectedFileSize,
                        'actual_size' => $actualFileSize === false ? null : $actualFileSize,
                    ];
                }

                continue;
            }

            $matched++;
        }

        $section['disk_check'] = [
            'matched_rows' => $matched,
            'missing_on_disk_count' => $missingOnDisk,
            'size_mismatch_count' => $sizeMismatches,
            'missing_on_disk_samples' => $missingSamples,
            'size_mismatch_samples' => $sizeMismatchSamples,
        ];

        if ($scanUnindexed) {
            $section['disk_check']['unindexed_files'] = $this->scanForUnindexedFiles(
                $fileRoot,
                $indexedRelativePaths,
                $sampleLimit
            );
        }

        return $section;
    }

    protected function buildAbsoluteFilePath(string $fileRoot, string $storedPath, string $filename): string
    {
        $path = trim($storedPath);
        if ($path === '' || $path === '.') {
            return $fileRoot . DIRECTORY_SEPARATOR . ltrim($filename, DIRECTORY_SEPARATOR);
        }

        return $fileRoot
            . DIRECTORY_SEPARATOR
            . trim($path, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . ltrim($filename, DIRECTORY_SEPARATOR);
    }

    /**
     * @param array<string, bool> $indexedRelativePaths
     * @return array{count:int,samples:list<string>}
     */
    protected function scanForUnindexedFiles(string $fileRoot, array $indexedRelativePaths, int $sampleLimit): array
    {
        $count = 0;
        $samples = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($fileRoot, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $item) {
            if (!$item instanceof \SplFileInfo || !$item->isFile()) {
                continue;
            }
            $absolutePath = (string)$item->getPathname();
            $relativePath = ltrim(
                str_replace($fileRoot, '', $absolutePath),
                DIRECTORY_SEPARATOR
            );
            if (isset($indexedRelativePaths[$relativePath])) {
                continue;
            }

            $count++;
            if (count($samples) < $sampleLimit) {
                $samples[] = $relativePath;
            }
        }

        return [
            'count' => $count,
            'samples' => $samples,
        ];
    }

    /**
     * @param array<string,mixed> $report
     */
    protected function countExceptions(array $report): int
    {
        $exceptions = 0;

        $exceptions += (int)($report['database']['orphan_attachments']['count'] ?? 0);
        $exceptions += (int)($report['database']['orphan_meta_infos']['count'] ?? 0);
        foreach (($report['database']['attachment_target_integrity'] ?? []) as $section) {
            $exceptions += (int)($section['count'] ?? 0);
        }

        if (isset($report['file_storage']['disk_check'])) {
            $exceptions += (int)($report['file_storage']['disk_check']['missing_on_disk_count'] ?? 0);
            $exceptions += (int)($report['file_storage']['disk_check']['size_mismatch_count'] ?? 0);
            $exceptions += (int)($report['file_storage']['disk_check']['unindexed_files']['count'] ?? 0);
        }

        return $exceptions;
    }

    /**
     * @param array<string,mixed> $report
     */
    protected function printSummary(ConsoleIo $io, array $report, int $exceptionCount): void
    {
        $io->out('DAM live-data audit summary');
        $io->hr();
        $io->out(sprintf('Assets total: %d', (int)$report['database']['assets_total']));
        $io->out(sprintf('Attachments total: %d', (int)$report['database']['attachments_total']));
        $io->out(sprintf('Meta infos total: %d', (int)$report['database']['meta_infos_total']));
        $io->out(sprintf('Unattached assets total: %d', (int)$report['database']['unattached_assets_total']));
        $io->out(sprintf(
            'Orphan attachments (asset missing): %d',
            (int)$report['database']['orphan_attachments']['count']
        ));
        $io->out(sprintf(
            'Orphan meta_infos (asset missing): %d',
            (int)$report['database']['orphan_meta_infos']['count']
        ));

        $fileStorageStatus = (string)($report['file_storage']['status'] ?? 'unknown');
        $io->out(sprintf('file_storage status: %s', $fileStorageStatus));
        if (isset($report['file_storage']['disk_check'])) {
            $io->out(sprintf(
                'file_storage missing files: %d',
                (int)$report['file_storage']['disk_check']['missing_on_disk_count']
            ));
            $io->out(sprintf(
                'file_storage size mismatches: %d',
                (int)$report['file_storage']['disk_check']['size_mismatch_count']
            ));
            if (isset($report['file_storage']['disk_check']['unindexed_files'])) {
                $io->out(sprintf(
                    'unindexed disk files: %d',
                    (int)$report['file_storage']['disk_check']['unindexed_files']['count']
                ));
            }
        }

        $io->out(sprintf('Total exceptions found: %d', $exceptionCount));
    }
}
