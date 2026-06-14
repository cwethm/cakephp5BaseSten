<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

class EditorPayload
{
    /**
     * @param array<string, mixed> $payload
     * @param list<string> $allowedFields
     * @return array<string, mixed>
     */
    public static function allow(array $payload, array $allowedFields): array
    {
        return array_intersect_key($payload, array_flip($allowedFields));
    }

    /**
     * @param array<string, mixed> $payload
     * @param list<string> $fields
     * @return array<string, mixed>
     */
    public static function emptyStringsToNull(array $payload, array $fields): array
    {
        foreach ($fields as $field) {
            if (array_key_exists($field, $payload) && $payload[$field] === '') {
                $payload[$field] = null;
            }
        }

        return $payload;
    }
}
