<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Legacy forms store their text only in `forms.written_representation`, but the editor lists and
 * edits `form_representations` rows. Copies that text, unchanged, into one preferred written
 * representation per form that has none. Canonical forms already match their entry's headword, so
 * displayed headwords are unchanged. Blank and `?` placeholders are skipped. Idempotent.
 */
class BackfillFormRepresentations extends BaseMigration
{
    /**
     * @return void
     */
    public function up(): void
    {
        if (!$this->hasTable('forms') || !$this->hasTable('form_representations')) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $this->execute(
            "INSERT INTO form_representations
                (form_id, language_id, value, representation, representation_type, is_preferred, order_index,
                created, modified)
            SELECT f.id, f.language_id, f.written_representation, f.written_representation, 'written', 1, 0, ?, ?
            FROM forms f
            WHERE TRIM(f.written_representation) NOT IN ('', '?')
                AND NOT EXISTS (SELECT 1 FROM form_representations r WHERE r.form_id = f.id)",
            [$now, $now],
        );
    }

    /**
     * Data backfill only; restore the pre-migration backup to undo it.
     *
     * @return void
     */
    public function down(): void
    {
    }
}
