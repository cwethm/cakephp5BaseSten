<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Trashes legacy forms that hold nothing: not canonical, blank text and no representations. They
 * render as empty rows in the editor. Uses the legacy `trashed` column, so it is a no-op on schemas
 * without it and on a second run.
 */
class TrashEmptyLegacyForms extends BaseMigration
{
    /**
     * @return void
     */
    public function up(): void
    {
        if (!$this->hasTable('forms') || !$this->table('forms')->hasColumn('trashed')) {
            return;
        }

        $noRepresentations = $this->hasTable('form_representations')
            ? 'AND NOT EXISTS (SELECT 1 FROM form_representations r WHERE r.form_id = f.id)'
            : '';
        $now = date('Y-m-d H:i:s');
        $count = $this->execute(
            "UPDATE forms f SET f.trashed = ?, f.modified = ?, f.lock_version = f.lock_version + 1
            WHERE f.trashed IS NULL AND f.is_canonical = 0
                AND TRIM(COALESCE(f.written_representation, '')) = '' {$noRepresentations}",
            [$now, $now],
        );
        $this->getIo()?->out(sprintf('  forms: %d empty form(s) trashed', $count));
    }

    /**
     * Data cleanup only; restore the pre-migration backup to undo it.
     *
     * @return void
     */
    public function down(): void
    {
    }
}
