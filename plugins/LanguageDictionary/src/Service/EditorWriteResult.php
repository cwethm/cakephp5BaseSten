<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\EntityInterface;

class EditorWriteResult
{
    /**
     * __construct method.
     */
    public function __construct(
        private readonly bool $success,
        private readonly EntityInterface $entity,
        private readonly string $message = '',
    ) {
    }

    /**
     * success method.
     */
    public static function success(EntityInterface $entity, string $message = ''): self
    {
        return new self(true, $entity, $message);
    }

    /**
     * failure method.
     */
    public static function failure(EntityInterface $entity, string $message = ''): self
    {
        return new self(false, $entity, $message);
    }

    /**
     * isSuccess method.
     */
    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * getEntity method.
     */
    public function getEntity(): EntityInterface
    {
        return $this->entity;
    }

    /**
     * getMessage method.
     */
    public function getMessage(): string
    {
        return $this->message;
    }
}
