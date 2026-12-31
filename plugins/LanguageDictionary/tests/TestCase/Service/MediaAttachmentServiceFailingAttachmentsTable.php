<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\EntityInterface;
use DigitalAssetManager\Model\Table\AttachmentsTable;
use RuntimeException;

class MediaAttachmentServiceFailingAttachmentsTable extends AttachmentsTable
{
    public function saveOrFail(EntityInterface $entity, array $options = []): EntityInterface
    {
        throw new RuntimeException('Simulated transactional save failure.');
    }
}
