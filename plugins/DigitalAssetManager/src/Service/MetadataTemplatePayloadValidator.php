<?php
declare(strict_types=1);

namespace DigitalAssetManager\Service;

use DigitalAssetManager\Model\Table\MetadataFieldsTable;
use InvalidArgumentException;

class MetadataTemplatePayloadValidator
{
    /**
     * @param array<string, mixed> $payload
     * @return array{
     *   templateId:?int,
     *   name:string,
     *   description:string,
     *   active:bool,
     *   fields:list<array{
     *     id:?int,
     *     name:string,
     *     label:string,
     *     fieldType:string,
     *     required:bool,
     *     repeatable:bool,
     *     searchable:bool,
     *     sortOrder:int,
     *     helpText:string,
     *     active:bool,
     *     options:list<array{
     *       id:?int,
     *       value:string,
     *       label:string,
     *       sortOrder:int,
     *       active:bool
     *     }>
     *   }>
     * }
     */
    public function validateUpsertPayload(array $payload): array
    {
        $templateId = $this->parseOptionalPositiveInt($payload['template_id'] ?? null, 'template_id');

        $name = trim((string)($payload['name'] ?? ''));
        if ($name === '') {
            throw new InvalidArgumentException('name is required');
        }
        if (mb_strlen($name) > 255) {
            throw new InvalidArgumentException('name must be 255 characters or fewer');
        }

        $description = (string)($payload['description'] ?? '');
        $active = $this->parseBool($payload['active'] ?? true, 'active');

        $rawFields = $payload['fields'] ?? [];
        if (!is_array($rawFields)) {
            throw new InvalidArgumentException('fields must be an array');
        }

        $fields = [];
        $seenFieldNames = [];
        foreach (array_values($rawFields) as $index => $rawField) {
            if (!is_array($rawField)) {
                throw new InvalidArgumentException(sprintf('fields[%d] must be an object', $index));
            }

            $fieldName = trim((string)($rawField['name'] ?? ''));
            if ($fieldName === '') {
                throw new InvalidArgumentException(sprintf('fields[%d].name is required', $index));
            }
            if (mb_strlen($fieldName) > 255) {
                throw new InvalidArgumentException(sprintf('fields[%d].name must be 255 characters or fewer', $index));
            }
            $fieldNameKey = mb_strtolower($fieldName);
            if (isset($seenFieldNames[$fieldNameKey])) {
                throw new InvalidArgumentException(sprintf('fields[%d].name duplicates another field name', $index));
            }
            $seenFieldNames[$fieldNameKey] = true;

            $label = trim((string)($rawField['label'] ?? ''));
            if ($label === '') {
                throw new InvalidArgumentException(sprintf('fields[%d].label is required', $index));
            }
            if (mb_strlen($label) > 255) {
                throw new InvalidArgumentException(sprintf('fields[%d].label must be 255 characters or fewer', $index));
            }

            $fieldType = trim((string)($rawField['field_type'] ?? ''));
            if ($fieldType === '') {
                throw new InvalidArgumentException(sprintf('fields[%d].field_type is required', $index));
            }
            if (!in_array($fieldType, MetadataFieldsTable::FIELD_TYPES, true)) {
                throw new InvalidArgumentException(sprintf('fields[%d].field_type is not allowed', $index));
            }

            $rawOptions = $rawField['options'] ?? [];
            if (!is_array($rawOptions)) {
                throw new InvalidArgumentException(sprintf('fields[%d].options must be an array', $index));
            }
            $options = [];
            $seenOptionValues = [];
            foreach (array_values($rawOptions) as $optionIndex => $rawOption) {
                if (!is_array($rawOption)) {
                    throw new InvalidArgumentException(sprintf('fields[%d].options[%d] must be an object', $index, $optionIndex));
                }

                $optionValue = trim((string)($rawOption['value'] ?? ''));
                if ($optionValue === '') {
                    throw new InvalidArgumentException(sprintf('fields[%d].options[%d].value is required', $index, $optionIndex));
                }
                if (mb_strlen($optionValue) > 255) {
                    throw new InvalidArgumentException(sprintf('fields[%d].options[%d].value must be 255 characters or fewer', $index, $optionIndex));
                }
                $optionValueKey = mb_strtolower($optionValue);
                if (isset($seenOptionValues[$optionValueKey])) {
                    throw new InvalidArgumentException(sprintf('fields[%d].options[%d].value duplicates another option value', $index, $optionIndex));
                }
                $seenOptionValues[$optionValueKey] = true;

                $optionLabel = (string)($rawOption['label'] ?? '');
                if (mb_strlen($optionLabel) > 255) {
                    throw new InvalidArgumentException(sprintf('fields[%d].options[%d].label must be 255 characters or fewer', $index, $optionIndex));
                }

                $optionSortOrder = $this->parseOptionalNonNegativeInt($rawOption['sort_order'] ?? null, sprintf('fields[%d].options[%d].sort_order', $index, $optionIndex));
                if ($optionSortOrder === null) {
                    $optionSortOrder = $optionIndex + 1;
                }

                $options[] = [
                    'id' => $this->parseOptionalPositiveInt($rawOption['id'] ?? null, sprintf('fields[%d].options[%d].id', $index, $optionIndex)),
                    'value' => $optionValue,
                    'label' => $optionLabel,
                    'sortOrder' => $optionSortOrder,
                    'active' => $this->parseBool($rawOption['active'] ?? true, sprintf('fields[%d].options[%d].active', $index, $optionIndex)),
                ];
            }

            $sortOrder = $this->parseOptionalNonNegativeInt($rawField['sort_order'] ?? null, sprintf('fields[%d].sort_order', $index));
            if ($sortOrder === null) {
                $sortOrder = $index + 1;
            }

            $fields[] = [
                'id' => $this->parseOptionalPositiveInt($rawField['id'] ?? null, sprintf('fields[%d].id', $index)),
                'name' => $fieldName,
                'label' => $label,
                'fieldType' => $fieldType,
                'required' => $this->parseBool($rawField['required'] ?? false, sprintf('fields[%d].required', $index)),
                'repeatable' => $this->parseBool($rawField['repeatable'] ?? false, sprintf('fields[%d].repeatable', $index)),
                'searchable' => $this->parseBool($rawField['searchable'] ?? true, sprintf('fields[%d].searchable', $index)),
                'sortOrder' => $sortOrder,
                'helpText' => (string)($rawField['help_text'] ?? ''),
                'active' => $this->parseBool($rawField['active'] ?? true, sprintf('fields[%d].active', $index)),
                'options' => $options,
            ];
        }

        return [
            'templateId' => $templateId,
            'name' => $name,
            'description' => $description,
            'active' => $active,
            'fields' => $fields,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     * @return array{
     *   assignmentId:?int,
     *   metadataTemplateId:int,
     *   assetId:?int,
     *   assetTypeId:?int,
     *   userGroupId:?int,
     *   active:bool
     * }
     */
    public function validateAssignmentPayload(array $payload): array
    {
        $assignmentId = $this->parseOptionalPositiveInt($payload['assignment_id'] ?? null, 'assignment_id');
        $metadataTemplateId = $this->parseRequiredPositiveInt($payload['metadata_template_id'] ?? null, 'metadata_template_id');
        $assetId = $this->parseOptionalPositiveInt($payload['asset_id'] ?? null, 'asset_id');
        $assetTypeId = $this->parseOptionalPositiveInt($payload['asset_type_id'] ?? null, 'asset_type_id');
        $userGroupId = $this->parseOptionalPositiveInt($payload['user_group_id'] ?? null, 'user_group_id');

        if ($assignmentId === null && $assetId === null && $assetTypeId === null && $userGroupId === null) {
            throw new InvalidArgumentException('At least one assignment scope is required: asset_id, asset_type_id, or user_group_id');
        }

        return [
            'assignmentId' => $assignmentId,
            'metadataTemplateId' => $metadataTemplateId,
            'assetId' => $assetId,
            'assetTypeId' => $assetTypeId,
            'userGroupId' => $userGroupId,
            'active' => $this->parseBool($payload['active'] ?? true, 'active'),
        ];
    }

    private function parseRequiredPositiveInt(mixed $value, string $field): int
    {
        $parsed = $this->parseOptionalPositiveInt($value, $field);
        if ($parsed === null) {
            throw new InvalidArgumentException($field . ' must be a positive integer');
        }

        return $parsed;
    }

    private function parseOptionalPositiveInt(mixed $value, string $field): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_int($value)) {
            if ($value > 0) {
                return $value;
            }
            throw new InvalidArgumentException($field . ' must be a positive integer');
        }
        if (!is_string($value)) {
            throw new InvalidArgumentException($field . ' must be a positive integer');
        }
        $trimmed = trim($value);
        if ($trimmed === '' || !ctype_digit($trimmed)) {
            throw new InvalidArgumentException($field . ' must be a positive integer');
        }
        $parsed = (int)$trimmed;
        if ($parsed <= 0) {
            throw new InvalidArgumentException($field . ' must be a positive integer');
        }

        return $parsed;
    }

    private function parseOptionalNonNegativeInt(mixed $value, string $field): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_int($value)) {
            if ($value >= 0) {
                return $value;
            }
            throw new InvalidArgumentException($field . ' must be a non-negative integer');
        }
        if (!is_string($value)) {
            throw new InvalidArgumentException($field . ' must be a non-negative integer');
        }
        $trimmed = trim($value);
        if ($trimmed === '' || !ctype_digit($trimmed)) {
            throw new InvalidArgumentException($field . ' must be a non-negative integer');
        }

        return (int)$trimmed;
    }

    private function parseBool(mixed $value, string $field): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($parsed === null) {
            throw new InvalidArgumentException($field . ' must be boolean-like');
        }

        return $parsed;
    }
}
