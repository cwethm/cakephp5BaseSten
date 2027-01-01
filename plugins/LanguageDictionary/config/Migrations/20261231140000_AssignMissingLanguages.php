<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Legacy entries and representations may have no language, which leaves them out of
 * language-filtered lists. Entries without one belong to the Secwepemctsin (`shs`) dictionary;
 * representations without one take their form's language. No-op when every row has a language or
 * no `shs` language exists.
 */
class AssignMissingLanguages extends BaseMigration
{
    /**
     * @return void
     */
    public function up(): void
    {
        if (!$this->hasTable('languages')) {
            return;
        }

        if ($this->hasTable('form_representations') && $this->hasTable('forms')) {
            $count = $this->execute(
                'UPDATE form_representations r JOIN forms f ON f.id = r.form_id
                SET r.language_id = f.language_id
                WHERE r.language_id IS NULL AND f.language_id IS NOT NULL',
            );
            $this->getIo()?->out(sprintf('  form_representations: %d row(s) assigned', $count));
        }

        $shs = $this->fetchRow("SELECT id FROM languages WHERE bcp47_tag = 'shs' ORDER BY id LIMIT 1");
        if ($shs === false || !$this->hasTable('lexical_entries')) {
            return;
        }
        $count = $this->execute(
            'UPDATE lexical_entries SET language_id = ? WHERE language_id IS NULL',
            [(int)$shs['id']],
        );
        $this->getIo()?->out(sprintf('  lexical_entries: %d row(s) assigned', $count));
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
