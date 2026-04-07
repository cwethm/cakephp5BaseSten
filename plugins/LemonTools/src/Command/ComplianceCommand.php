<?php
namespace LemonTools\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use LemonTools\Service\LemonComplianceService;

class ComplianceCommand extends Command
{
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser->setDescription('Validate all LexicalEntries for OntoLex-Lemon compliance.');
        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io)
    {
        $LexicalEntries = $this->fetchTable('LanguageDictionary.LexicalEntries');

        $query = $LexicalEntries->find()->contain(['CanonicalForm', 'Sense']);

        $count = 0;
        $errors = 0;
        $warnings = 0;

        foreach ($query as $entry) {
            $count++;
            $service = new LemonComplianceService($entry);
            $report = $service->validate();

            if (!empty($report)) {
                $io->out("\nLexicalEntry ID: {$entry->id}");

                foreach ($report as $item) {
                    $type = strtoupper($item['type']);
                    $message = $item['message'];
                    $io->out("  [{$type}] {$message}");

                    if ($type === 'ERROR') {
                        $errors++;
                    }
                    if ($type === 'WARNING') {
                        $warnings++;
                    }
                }
            }
        }

        $io->out("\nValidation completed:");
        $io->out("Entries checked: {$count}");
        $io->out("Errors: {$errors}");
        $io->out("Warnings: {$warnings}");

        return static::CODE_SUCCESS;
    }
}
