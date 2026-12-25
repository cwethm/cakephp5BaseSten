<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\FormRepresentationService;

class FormRepresentationServiceTest extends TestCase
{
    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.FormRepresentations',
    ];

    public function testUpdateUsesRouteFormAndPreservesUnicodeValue(): void
    {
        $service = new FormRepresentationService();
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $siblingBefore = $representations->get(2);
        $submitted = "k\u{0313}w\u{00E9}t7 re tmicw";

        $result = $service->update(1, 1, [
            'form_id' => 2,
            'value' => $submitted,
            'language_id' => '',
            'language_variety_id' => '',
            'orthography_id' => '',
            'is_preferred' => true,
            'lock_version' => 1,
        ]);

        $this->assertTrue($result->isSuccess());

        $representation = $representations->get(1);
        $this->assertSame(1, $representation->form_id);
        $this->assertSame($submitted, $representation->representation);
        $siblingAfter = $representations->get(2);
        $this->assertSame($siblingBefore->representation, $siblingAfter->representation);
        $this->assertSame($siblingBefore->form_id, $siblingAfter->form_id);
    }

    public function testUpdateRejectsChildOutsideRouteForm(): void
    {
        $this->expectException(RecordNotFoundException::class);

        (new FormRepresentationService())->update(2, 1, [
            'value' => 'Wrong parent',
        ]);
    }

    public function testUpdateRejectsSecondPreferredRepresentation(): void
    {
        $service = new FormRepresentationService();
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $duplicate = $representations->newEntity([
            'form_id' => 1,
            'representation' => 'Second written representation',
            'representation_type' => 'written',
            'is_preferred' => false,
        ]);
        $savedDuplicate = $representations->saveOrFail($duplicate);

        $result = $service->update(1, 2, [
            'is_preferred' => true,
            'lock_version' => 1,
        ]);

        $this->assertTrue($result->isSuccess());

        $result = $service->update(1, (int)$savedDuplicate->id, [
            'is_preferred' => true,
            'lock_version' => 1,
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertNotEmpty($result->getEntity()->getError('is_preferred'));
    }

    public function testLockVersionIsNotMassAssignable(): void
    {
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');

        $entity = $representations->patchEntity($representations->get(1), [
            'value' => 'Mass assignment probe',
            'lock_version' => 9,
        ]);

        $this->assertSame('Mass assignment probe', $entity->get('value'));
        $this->assertSame(1, (int)$entity->get('lock_version'));
    }

    public function testUpdateAdvancesLockVersionByExactlyOne(): void
    {
        $result = (new FormRepresentationService())->update(1, 1, [
            'value' => 'R05-a advanced',
            'lock_version' => 1,
        ]);

        $this->assertTrue($result->isSuccess());
        $this->assertSame(2, (int)$result->getEntity()->get('lock_version'));
        $stored = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations')->get(1);
        $this->assertSame(2, (int)$stored->lock_version);
        $this->assertSame('R05-a advanced', $stored->representation);
    }

    public function testSubmittedLockVersionNeverBecomesStoredVersion(): void
    {
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $before = $representations->get(1);

        foreach ([5, 0] as $forged) {
            $result = (new FormRepresentationService())->update(1, 1, [
                'value' => 'R05-b forged ' . $forged,
                'lock_version' => $forged,
            ]);

            $this->assertFalse($result->isSuccess(), 'forged version ' . $forged);
            $stored = $representations->get(1);
            $this->assertSame(1, (int)$stored->lock_version, 'forged version ' . $forged);
            $this->assertSame($before->representation, $stored->representation, 'forged version ' . $forged);
        }
    }

    public function testUpdateWithoutUsableLockVersionIsRejectedWithoutMutation(): void
    {
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $before = $representations->get(1);

        foreach (['missing' => null, 'empty' => '', 'non-numeric' => 'abc'] as $case => $version) {
            $payload = ['value' => 'R05-c ' . $case];
            if ($version !== null) {
                $payload['lock_version'] = $version;
            }

            $result = (new FormRepresentationService())->update(1, 1, $payload);

            $this->assertFalse($result->isSuccess(), $case);
            $this->assertNotEmpty($result->getEntity()->getError('lock_version'), $case);
            $stored = $representations->get(1);
            $this->assertSame($before->representation, $stored->representation, $case);
            $this->assertSame((int)$before->lock_version, (int)$stored->lock_version, $case);
        }
    }

    public function testFailedSaveRollsBackClaimedVersion(): void
    {
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $before = $representations->get(1);

        $result = (new FormRepresentationService())->update(1, 1, [
            'value' => 'Rejected by existsIn rule',
            'language_id' => 999999,
            'lock_version' => 1,
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertNotEmpty($result->getEntity()->getError('language_id'));
        $stored = $representations->get(1);
        $this->assertSame(1, (int)$stored->lock_version);
        $this->assertSame($before->representation, $stored->representation);
    }

    public function testOverlappingSameVersionWriteLosesWithoutEffects(): void
    {
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $connection = $representations->getConnection();
        $siblingBefore = $representations->get(2);
        $fired = false;

        // Another editor commits after this request has read the row but before it writes.
        $listener = function ($event, $query) use (&$fired, $connection): void {
            $query->formatResults(function ($results) use (&$fired, $connection) {
                if (!$fired && !$results->isEmpty()) {
                    $fired = true;
                    $connection->execute(
                        'UPDATE form_representations SET representation = ?, lock_version = lock_version + 1 WHERE id = 1',
                        ['Other editor won'],
                    );
                }

                return $results;
            });
        };
        $representations->getEventManager()->on('Model.beforeFind', $listener);

        try {
            $result = (new FormRepresentationService())->update(1, 1, [
                'value' => 'Overlapping loser',
                'lock_version' => 1,
            ]);
        } finally {
            $representations->getEventManager()->off('Model.beforeFind', $listener);
        }

        $this->assertTrue($fired, 'concurrent writer was not injected');
        $this->assertFalse($result->isSuccess());
        $this->assertNotEmpty($result->getEntity()->getError('lock_version'));
        $stored = $representations->get(1);
        $this->assertSame('Other editor won', $stored->representation);
        $this->assertSame(2, (int)$stored->lock_version);
        $this->assertSame($siblingBefore->representation, $representations->get(2)->representation);
    }
}
