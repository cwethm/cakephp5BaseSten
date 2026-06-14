<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\EntityInterface;

class EditorWriteResult
{
    public function __construct(
        private readonly bool $success,
        private readonly EntityInterface $entity,
        private readonly string $message = '',
    ) {
    }

    public static function success(EntityInterface $entity, string $message = ''): self
    {
        return new self(true, $entity, $message);
    }

    public static function failure(EntityInterface $entity, string $message = ''): self
    {
        return new self(false, $entity, $message);
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getEntity(): EntityInterface
    {
        return $this->entity;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}
