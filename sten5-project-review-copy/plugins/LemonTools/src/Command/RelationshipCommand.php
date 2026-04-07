<?php
declare(strict_types=1);

namespace LemonTools\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use LemonTools\Service\LemonRelationshipService;

class RelationshipCommand extends Command
{
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser
            ->setDescription('Fix missing Ontolex-Lemon relationships, like CanonicalForms for LexicalEntries.');
        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $LexicalEntries = $this->fetchTable('LanguageDictionary.LexicalEntries');

        $query = $LexicalEntries->find()
            ->contain(['Forms', 'Senses']); // preload related data for efficiency

        $total = 0;
        $fixed = 0;

        foreach ($query as $entry) {
            $total++;
            $service = new LemonRelationshipService($entry);
            $actions = $service->ensureRelationships();

            if (!empty($actions)) {
                $io->out("\nLexicalEntry ID {$entry->id}");
                foreach ($actions as $action) {
                    $io->out("  - {$action}");
                }
                $fixed++;
            }
        }

        $io->out("\nScan complete:");
        $io->out("Total LexicalEntries checked: {$total}");
        $io->out("Entries fixed: {$fixed}");

        return static::CODE_SUCCESS;
    }
}
