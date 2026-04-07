<?php
declare(strict_types=1);

namespace Workbench\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Workbench\Service\WorkbenchService;

final class ValidateCommand extends Command
{
    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $svc = new WorkbenchService();
        $errors = $svc->validateConfig();

        if ($errors) {
            $io->err('❌ Validation failed:');
            foreach ($errors as $e) {
                $io->err('- ' . $e);
            }
            return self::CODE_ERROR;
        }

        $io->out('✅ Config validation OK');
        return self::CODE_SUCCESS;
    }
}
