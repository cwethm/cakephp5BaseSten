<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\EntityInterface;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use LemonInterop\Contract\SemanticAssignmentValidatorInterface;
use LemonInterop\Semantic\SemanticAssignment;
use LemonInterop\Semantic\SemanticValidationIssue;
use LemonInterop\Service\ConfiguredSemanticCatalog;
use LemonInterop\Service\SemanticAssignmentValidator;
use LemonInterop\Vocabulary\Ontolex;
use LanguageDictionary\Model\Table\FormPropertyAssignmentsTable;

class FormPropertyAssignmentService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'property_uri',
        'value_uri',
        'literal_value',
        'literal_language_tag',
        'datatype_uri',
        'source_id',
        'lock_version',
    ];

    private SemanticAssignmentValidatorInterface $validator;

    public function __construct(?SemanticAssignmentValidatorInterface $validator = null)
    {
        $this->validator = $validator ?? new SemanticAssignmentValidator(
            ConfiguredSemanticCatalog::fromPluginConfig(),
        );
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(int $formId, array $payload): EditorWriteResult
    {
        $assignments = $this->assignments();
        $form = $this->forms()->get($formId);

        $data = $this->normalizePayload($payload);
        $data['form_id'] = $formId;

        $assignment = $assignments->newEntity($data, [
            'fields' => array_merge(self::ALLOWED_FIELDS, ['form_id']),
        ]);

        if (!$this->validateSemanticAssignment($formId, $assignment, null)) {
            return EditorWriteResult::failure($assignment, 'The form property assignment could not be saved.');
        }

        $saved = $assignments->save($assignment);
        if ($saved === false) {
            return EditorWriteResult::failure($assignment, 'The form property assignment could not be saved.');
        }

        $saved->set('lexical_entry_id', $form->lexical_entry_id);

        return EditorWriteResult::success($saved, 'The form property assignment has been saved.');
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(int $formId, int $assignmentId, array $payload): EditorWriteResult
    {
        $assignments = $this->assignments();
        $assignment = $assignments->find()
            ->where([
                'FormPropertyAssignments.id' => $assignmentId,
                'FormPropertyAssignments.form_id' => $formId,
            ])
            ->contain(['Forms'])
            ->first();

        if ($assignment === null) {
            throw new RecordNotFoundException('Form property assignment not found in the requested form.');
        }

        $data = $this->normalizePayload($payload);
        $data['form_id'] = $formId;

        $assignment = $assignments->patchEntity($assignment, $data, [
            'associated' => [],
            'fields' => array_merge(self::ALLOWED_FIELDS, ['form_id']),
        ]);

        if (!$this->validateSemanticAssignment($formId, $assignment, (int)$assignmentId)) {
            return EditorWriteResult::failure($assignment, 'The form property assignment could not be saved.');
        }

        $saved = $assignments->save($assignment);
        if ($saved === false) {
            return EditorWriteResult::failure($assignment, 'The form property assignment could not be saved.');
        }

        $saved->set('lexical_entry_id', $saved->form->lexical_entry_id ?? $assignment->form->lexical_entry_id);

        return EditorWriteResult::success($saved, 'The form property assignment has been saved.');
    }

    public function delete(int $formId, int $assignmentId): EditorWriteResult
    {
        $assignments = $this->assignments();
        $assignment = $assignments->find()
            ->where([
                'FormPropertyAssignments.id' => $assignmentId,
                'FormPropertyAssignments.form_id' => $formId,
            ])
            ->contain(['Forms'])
            ->first();

        if ($assignment === null) {
            throw new RecordNotFoundException('Form property assignment not found in the requested form.');
        }

        if ($assignments->delete($assignment) === false) {
            return EditorWriteResult::failure($assignment, 'The form property assignment could not be deleted.');
        }

        $assignment->set('lexical_entry_id', $assignment->form->lexical_entry_id ?? null);

        return EditorWriteResult::success($assignment, 'The form property assignment has been deleted.');
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function normalizePayload(array $payload): array
    {
        $data = EditorPayload::allow($payload, array_merge(self::ALLOWED_FIELDS, [
            'ontology_term_uri',
            'ontology_property_uri',
        ]));

        if (!isset($data['value_uri']) && isset($data['ontology_term_uri'])) {
            $data['value_uri'] = $data['ontology_term_uri'];
        }

        if (!isset($data['property_uri']) && isset($data['ontology_property_uri'])) {
            $data['property_uri'] = $data['ontology_property_uri'];
        }

        $data = EditorPayload::emptyStringsToNull($data, [
            'property_uri',
            'value_uri',
            'literal_value',
            'literal_language_tag',
            'datatype_uri',
            'source_id',
            'lock_version',
        ]);

        return $data;
    }

    private function validateSemanticAssignment(int $formId, object $assignment, ?int $ignoreAssignmentId): bool
    {
        $propertyUri = trim((string)($assignment->property_uri ?? ''));
        if ($propertyUri === '') {
            if (method_exists($assignment, 'setError')) {
                $assignment->setError('property_uri', ['required' => 'Property URI is required.']);
            }

            return false;
        }

        $existingCount = $this->countExistingAssignments(
            $formId,
            $propertyUri,
            $ignoreAssignmentId,
        );

        $result = $this->validator->validate(new SemanticAssignment(
            targetClassUri: Ontolex::FORM,
            propertyUri: $propertyUri,
            ontologyTermUri: $this->normalizedString($assignment->value_uri ?? null),
            literalValue: $this->normalizedString($assignment->literal_value ?? null),
            languageTag: $this->normalizedString($assignment->literal_language_tag ?? null),
            datatypeUri: $this->normalizedString($assignment->datatype_uri ?? null),
            existingAssignmentCount: $existingCount,
        ));

        if ($result->hasErrors()) {
            $this->applySemanticIssues($assignment, $result->errors());

            return false;
        }

        return true;
    }

    /**
     * @param list<SemanticValidationIssue> $issues
     */
    private function applySemanticIssues(EntityInterface $assignment, array $issues): void
    {
        foreach ($issues as $issue) {
            if (!$issue instanceof SemanticValidationIssue) {
                continue;
            }

            match ($issue->code) {
                'unsupported_property',
                'invalid_domain',
                'non_repeatable_property' => $assignment->setError('property_uri', [$issue->code => $issue->message]),
                'missing_value' => $assignment->setError('value_uri', [$issue->code => $issue->message]),
                'multiple_value_types' => $this->setMultipleValueErrors($assignment, $issue->message),
                'invalid_value_type' => $issue->path === 'literalValue'
                    ? $assignment->setError('literal_value', [$issue->code => $issue->message])
                    : $assignment->setError('value_uri', [$issue->code => $issue->message]),
                'invalid_controlled_value' => $assignment->setError('value_uri', [$issue->code => $issue->message]),
                default => $assignment->setError('property_uri', [$issue->code => $issue->message]),
            };
        }
    }

    private function setMultipleValueErrors(EntityInterface $assignment, string $message): void
    {
        $assignment->setError('value_uri', ['multiple_value_types' => $message]);
        $assignment->setError('literal_value', ['multiple_value_types' => $message]);
    }

    private function countExistingAssignments(int $formId, string $propertyUri, ?int $ignoreAssignmentId): int
    {
        if ($propertyUri === '') {
            return 0;
        }

        $query = $this->assignments()->find()
            ->where([
                'form_id' => $formId,
                'property_uri' => $propertyUri,
            ]);

        if ($ignoreAssignmentId !== null) {
            $query->andWhere(['id !=' => $ignoreAssignmentId]);
        }

        return $query->count();
    }

    private function normalizedString(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function assignments(): FormPropertyAssignmentsTable
    {
        /** @var \LanguageDictionary\Model\Table\FormPropertyAssignmentsTable $table */
        $table = $this->fetchTable('LanguageDictionary.FormPropertyAssignments');

        return $table;
    }

    private function forms(): \LanguageDictionary\Model\Table\FormsTable
    {
        /** @var \LanguageDictionary\Model\Table\FormsTable $table */
        $table = $this->fetchTable('LanguageDictionary.Forms');

        return $table;
    }
}
