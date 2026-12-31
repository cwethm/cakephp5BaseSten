<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Lemon requires each lexical entry to have exactly one canonical form. Legacy data marks it with
 * `form_type = 'canonical'` instead of `is_canonical`, and some entries have no form at all.
 * Flags the legacy canonical form, and gives form-less entries a canonical form with a preferred
 * written representation built from the existing headword, so displayed headwords are unchanged.
 * Idempotent: entries that already have a canonical form are left alone.
 */
class BackfillCanonicalForms extends BaseMigration
{
    /**
     * @return void
     */
    public function up(): void
    {
        foreach (['lexical_entries', 'forms', 'form_representations'] as $table) {
            if (!$this->hasTable($table)) {
                return;
            }
        }

        $this->flagLegacyCanonicalForms();
        $this->createMissingCanonicalForms();
    }

    /**
     * Data backfill only; restore the pre-migration backup to undo it.
     *
     * @return void
     */
    public function down(): void
    {
    }

    /**
     * @return void
     */
    private function flagLegacyCanonicalForms(): void
    {
        // The derived table lets MySQL update `forms` while selecting from it.
        $this->execute(
            "UPDATE forms SET is_canonical = 1
            WHERE id IN (
                SELECT id FROM (
                    SELECT MIN(f.id) AS id FROM forms f
                    WHERE f.form_type = 'canonical'
                        AND NOT EXISTS (
                            SELECT 1 FROM forms c WHERE c.lexical_entry_id = f.lexical_entry_id AND c.is_canonical = 1
                        )
                    GROUP BY f.lexical_entry_id
                ) AS legacy_canonical
            )",
        );
    }

    /**
     * @return void
     */
    private function createMissingCanonicalForms(): void
    {
        $entries = $this->fetchAll(
            "SELECT le.id, le.language_id, COALESCE(NULLIF(TRIM(le.display_headword), ''), TRIM(le.name)) AS headword
            FROM lexical_entries le
            WHERE NOT EXISTS (SELECT 1 FROM forms f WHERE f.lexical_entry_id = le.id)",
        );
        $now = date('Y-m-d H:i:s');

        foreach ($entries as $entry) {
            $headword = (string)$entry['headword'];
            if ($headword === '') {
                continue;
            }

            $form = [
                'lexical_entry_id' => (int)$entry['id'],
                'form_type' => 'LexicalForm',
                'written_representation' => mb_substr($headword, 0, 258),
                'is_canonical' => 1,
                'order_index' => 0,
                'created' => $now,
                'modified' => $now,
            ];
            // Without an entry language, `forms.language_id` keeps its column default.
            if ($entry['language_id'] !== null) {
                $form['language_id'] = (int)$entry['language_id'];
            }
            $this->insertRow('forms', $form);

            $formId = $this->query(
                'SELECT id FROM forms WHERE lexical_entry_id = ? AND is_canonical = 1',
                [(int)$entry['id']],
            )->fetch('assoc')['id'];
            $this->insertRow('form_representations', [
                'form_id' => (int)$formId,
                'language_id' => $entry['language_id'] === null ? null : (int)$entry['language_id'],
                'value' => $form['written_representation'],
                'representation' => $form['written_representation'],
                'representation_type' => 'written',
                'is_preferred' => 1,
                'order_index' => 0,
                'created' => $now,
                'modified' => $now,
            ]);
        }
    }

    /**
     * @param string $table Table name
     * @param array<string, mixed> $row Column values
     * @return void
     */
    private function insertRow(string $table, array $row): void
    {
        $this->execute(
            sprintf(
                'INSERT INTO %s (%s) VALUES (%s)',
                $table,
                implode(', ', array_keys($row)),
                implode(', ', array_fill(0, count($row), '?')),
            ),
            array_values($row),
        );
    }
}
