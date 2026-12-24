<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\EntityInterface;
use Cake\ORM\Table;
use RuntimeException;

class RelationshipServiceFailingLexicalEntryRelationsTable extends Table
{
    public function saveOrFail(EntityInterface $entity, array $options = []): EntityInterface
    {
        throw new RuntimeException('Simulated transactional save failure.');
    }
}
