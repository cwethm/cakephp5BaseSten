<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\EntityInterface;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\I18n\DateTime;
use Cake\ORM\Locator\LocatorAwareTrait;
use LanguageDictionary\Model\Table\FormRepresentationsTable;

class FormRepresentationService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'representation_type_id',
        'language_id',
        'language_variety_id',
        'orthography_id',
        'value',
        'is_preferred',
        'order_index',
    ];

    private const CONFLICT_MESSAGE = 'This record was changed by another editor.';

    public const WRITE_ID_PATTERN = '/^[A-Za-z0-9-]{16,64}$/';

    public const OUTCOME_COMMITTED = 'committed';
    public const OUTCOME_NOT_COMMITTED = 'not_committed';
    public const OUTCOME_PENDING = 'pending';

    /**
     * Creates a representation on a form from the Add Representation editor.
     */
    public function create(int $formId, mixed $value): EditorWriteResult
    {
        $representations = $this->representations();
        if (!is_string($value) || preg_match('/[^\s\p{Z}]/u', $value) !== 1) {
            $representation = $representations->newEmptyEntity();
            $representation->setError('value', ['requiredValue' => 'Please provide a representation value.']);

            return EditorWriteResult::failure($representation, 'The representation could not be saved.');
        }

        $representation = $representations->newEntity([
            'form_id' => $formId,
            'value' => $value,
            'representation' => $value,
        ], ['associated' => []]);
        $saved = $representations->save($representation);
        if ($saved === false) {
            return EditorWriteResult::failure($representation, 'The representation could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The representation has been saved.');
    }

    /**
     * @param array<string, mixed> $payload
     * @param string|null $writeId Client write identifier, recorded with the committed write (M6).
     */
    public function update(
        int $formId,
        int $representationId,
        array $payload,
        ?string $writeId = null,
    ): EditorWriteResult {
        $representations = $this->representations();
        $representation = $representations->find()
            ->where([
                'FormRepresentations.id' => $representationId,
                'FormRepresentations.form_id' => $formId,
            ])
            ->first();

        if ($representation === null) {
            throw new RecordNotFoundException('Representation not found in the requested form.');
        }

        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        $data = EditorPayload::emptyStringsToNull($data, [
            'representation_type_id',
            'language_id',
            'language_variety_id',
            'orthography_id',
            'order_index',
        ]);
        $data = $this->removeUnavailableOptionalColumns($data);

        if (array_key_exists('value', $data)) {
            $data['representation'] = $data['value'];
        }

        $representation = $representations->patchEntity($representation, $data, [
            'associated' => [],
            'fields' => array_merge(self::ALLOWED_FIELDS, ['representation']),
        ]);

        $expectedVersion = $this->expectedVersion($payload);
        if ($expectedVersion === null) {
            $representation->setError('lock_version', [
                'required' => 'This form is missing its record version. Reload and try again.',
            ]);

            return EditorWriteResult::failure($representation, 'The representation could not be saved.');
        }

        return $this->writeIfVersionMatches($formId, $representationId, $representation, $expectedVersion, $writeId);
    }

    /**
     * Correlated outcome of a write that was based on $expectedVersion. $currentVersion must have been read
     * before this lookup: a committed write records its identifier in the same transaction that advances
     * the version, so a version past $expectedVersion without the identifier proves the write never committed.
     *
     * @return array{outcome: string, resultingVersion: int|null}
     */
    public function writeOutcome(
        int $representationId,
        string $writeId,
        int $expectedVersion,
        int $currentVersion,
    ): array {
        $row = $this->representations()->getConnection()
            ->selectQuery(['resulting_lock_version'], 'form_representation_writes')
            ->where(['form_representation_id' => $representationId, 'write_id' => $writeId])
            ->execute()
            ->fetch('assoc');
        if (is_array($row)) {
            return ['outcome' => self::OUTCOME_COMMITTED, 'resultingVersion' => (int)$row['resulting_lock_version']];
        }

        return [
            'outcome' => $currentVersion > $expectedVersion ? self::OUTCOME_NOT_COMMITTED : self::OUTCOME_PENDING,
            'resultingVersion' => null,
        ];
    }

    /**
     * Claims the expected version with one conditional UPDATE (row-locked until commit), then saves the fields
     * in the same transaction, so overlapping same-version writes cannot both commit.
     *
     * The one-preferred-per-form check runs inside the transaction while holding a lock on the parent form row,
     * so concurrent edits of different representations of one form cannot both become preferred.
     */
    private function writeIfVersionMatches(
        int $formId,
        int $representationId,
        EntityInterface $representation,
        int $expectedVersion,
        ?string $writeId,
    ): EditorWriteResult {
        $representations = $this->representations();
        $outcome = 'failed';

        $representations->getConnection()->transactional(
            function () use (
                $representations,
                $formId,
                $representationId,
                $representation,
                $expectedVersion,
                $writeId,
                &$outcome,
            ): bool {
                $representations->getConnection()->execute(
                    'SELECT id FROM forms WHERE id = ? FOR UPDATE',
                    [$formId],
                    ['integer'],
                );
                if ($this->wouldCreateSecondPreferredRepresentation($formId, $representationId, $representation)) {
                    $outcome = 'preferred';

                    return false;
                }

                $claimed = $representations->updateAll(
                    ['lock_version' => $expectedVersion + 1],
                    ['id' => $representationId, 'form_id' => $formId, 'lock_version' => $expectedVersion],
                );
                if ($claimed !== 1) {
                    $outcome = 'conflict';

                    return false;
                }

                $representation->set('lock_version', $expectedVersion + 1);
                $representation->setDirty('lock_version', false);
                if ($representations->save($representation, ['atomic' => false]) === false) {
                    return false;
                }
                if ($writeId !== null) {
                    $representations->getConnection()->insert('form_representation_writes', [
                        'form_representation_id' => $representationId,
                        'write_id' => $writeId,
                        'resulting_lock_version' => $expectedVersion + 1,
                        'created' => DateTime::now(),
                    ], ['created' => 'datetime']);
                }
                $outcome = 'saved';

                return true;
            },
        );

        if ($outcome === 'saved') {
            return EditorWriteResult::success($representation, 'The representation has been saved.');
        }

        $representation->set('lock_version', $expectedVersion);
        $representation->setDirty('lock_version', false);
        if ($outcome === 'conflict') {
            $representation->setError('lock_version', ['stale' => self::CONFLICT_MESSAGE]);
        }
        if ($outcome === 'preferred') {
            $representation->setError('is_preferred', [
                'uniquePreferred' => 'Only one preferred representation is allowed per form.',
            ]);
        }

        return EditorWriteResult::failure($representation, 'The representation could not be saved.');
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function expectedVersion(array $payload): ?int
    {
        $submitted = $payload['lock_version'] ?? null;
        if (is_int($submitted)) {
            return $submitted;
        }
        if (is_string($submitted) && preg_match('/^\d+$/', $submitted) === 1) {
            return (int)$submitted;
        }

        return null;
    }

    /**
     * Must run inside the write transaction after the parent form row is locked. The locking read sees rows
     * committed by a writer that held the form lock before this one.
     */
    private function wouldCreateSecondPreferredRepresentation(
        int $formId,
        int $representationId,
        mixed $representation,
    ): bool {
        $isPreferred = $representation->get('is_preferred');
        if (!in_array($isPreferred, [true, 1, '1'], true)) {
            return false;
        }

        $conditions = [
            'form_id' => $formId,
            'is_preferred' => true,
            'id !=' => $representationId,
        ];

        $representationType = $representation->get('representation_type');
        if (is_string($representationType) && $representationType !== '') {
            $conditions['representation_type'] = $representationType;
        }

        return $this->representations()->find()
            ->select(['id'])
            ->where($conditions)
            ->epilog('FOR UPDATE')
            ->first() !== null;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function removeUnavailableOptionalColumns(array $data): array
    {
        $schema = $this->representations()->getSchema();

        $optional = ['representation_type_id', 'language_id', 'language_variety_id', 'orthography_id', 'order_index'];
        foreach ($optional as $field) {
            if (!$schema->hasColumn($field)) {
                unset($data[$field]);
            }
        }

        return $data;
    }

    /**
     * representations method.
     */
    private function representations(): FormRepresentationsTable
    {
        /** @var \LanguageDictionary\Model\Table\FormRepresentationsTable $table */
        $table = $this->fetchTable('LanguageDictionary.FormRepresentations');

        return $table;
    }
}
