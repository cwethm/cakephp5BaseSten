<?php
declare(strict_types=1);

namespace LemonTools\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use LemonTools\Service\LemonComplianceService;

class FixReportCommand extends Command
{
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser
            ->setDescription('Scan LexicalEntries and report those missing required Ontolex-Lemon relationships (e.g., missing CanonicalForms).');

        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $LexicalEntries = $this->fetchTable('LanguageDictionary.LexicalEntries');

        $query = $LexicalEntries->find()
            ->contain(['Forms', 'Senses']); // preload relationships

        $total = 0;
        $issues = 0;

        foreach ($query as $entry) {
            $total++;

            $service = new LemonComplianceService($entry);
            $report = $service->validate();

            $hasProblems = false;

            foreach ($report as $item) {
                if ($item['type'] === 'error') {
                    $hasProblems = true;
                    break;
                }
            }

            if ($hasProblems) {
                $io->warning("LexicalEntry ID {$entry->id} has validation errors.");

                foreach ($report as $item) {
                    if ($item['type'] === 'error') {
                        $io->out("  [ERROR] {$item['message']}");
                    }
                }

                $issues++;
            }
        }

        $io->out("\nScan complete:");
        $io->out("Total LexicalEntries checked: {$total}");
        $io->out("Entries needing fixes: {$issues}");

        return static::CODE_SUCCESS;
    }
}
