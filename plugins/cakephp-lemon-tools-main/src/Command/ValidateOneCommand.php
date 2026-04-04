<?php
declare(strict_types=1);

namespace LemonTools\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use LemonTools\Service\LemonComplianceService;

class ValidateOneCommand extends Command
{
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser
            ->setDescription('Validate a single LexicalEntry by ID for Ontolex-Lemon compliance.')
            ->addArgument('id', [
                'help' => 'The ID of the LexicalEntry to validate',
                'required' => true,
            ]);

        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $id = (int) $args->getArgument('id');

        $LexicalEntries = $this->fetchTable('LanguageDictionary.LexicalEntries');

        try {
            $entry = $LexicalEntries->get($id, ['contain' => ['CanonicalForm', 'Senses']]);
        } catch (\Exception $e) {
            $io->err("LexicalEntry with ID {$id} not found.");
            return static::CODE_ERROR;
        }

        $service = new LemonComplianceService($entry);
        $report = $service->validate();

        if (empty($report)) {
            $io->success("LexicalEntry ID {$id} passed compliance validation ✅");
            return static::CODE_SUCCESS;
        }

        $io->warning("LexicalEntry ID {$id} validation issues:");

        foreach ($report as $item) {
            $type = strtoupper($item['type']);
            $message = $item['message'];
            $io->out("  [{$type}] {$message}");
        }

        return static::CODE_SUCCESS;
    }
}
