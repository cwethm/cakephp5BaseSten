<?php
declare(strict_types=1);

namespace LemonTools\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use LemonTools\Service\LemonMappingService;

class MappingValidatorCommand extends Command
{
    /**
     * Fields that are considered internal-only (no RDF mapping needed)
     */
    protected array $ignoreFields = [
        'id', 'slug', 'coverimg', 'coversound', 'coversnd',
        'tag_count', 'trashed', 'user_id', 'created_by', 'modified_by',
        'lexical_entry_id', 'entry_name'
    ];

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser->setDescription('Validate that all fields in Lemon Entities have Ontology mappings.');

        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $entitiesToCheck = [
            'LanguageDictionary\Model\Entity\LexicalEntry',
            'LanguageDictionary\Model\Entity\Form',
            'LanguageDictionary\Model\Entity\Sense',
            // Expand if needed
        ];

        $errors = [];

        foreach ($entitiesToCheck as $entityClass) {
            $table = $this->getTableFromEntity($entityClass);
            if (!$table) {
                $io->error("Could not find table for entity {$entityClass}");
                continue;
            }

            $schema = $table->getSchema();
            $fields = $schema->columns();

            foreach ($fields as $field) {
                if (in_array($field, $this->ignoreFields, true)) {
                    continue; // Skip known-safe internal fields
                }
                $ontology = LemonMappingService::getOntologyField($entityClass, $field);
                if ($ontology === null) {
                    $errors[] = "{$entityClass}: Missing mapping for field '{$field}'";
                }
            }
        }

        if (empty($errors)) {
            $io->success('✅ All semantic fields have ontology mappings!');
            return static::CODE_SUCCESS;
        }

        $io->warning('⚠️ Some fields are missing ontology mappings:');
        foreach ($errors as $error) {
            $io->out("- {$error}");
        }

        return static::CODE_ERROR;
    }

    protected function getTableFromEntity(string $entityClass)
    {
        $parts = explode('\\', $entityClass);
        $entityName = end($parts);
        $tableName = \Cake\Utility\Inflector::tableize($entityName);

        try {
            return $this->getTableLocator()->get("LanguageDictionary.{$tableName}");
        } catch (\Exception $e) {
            return null;
        }
    }
}
