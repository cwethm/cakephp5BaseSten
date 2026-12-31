<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * The legacy "western" dialect row (code `@w`) was created with eastern's abbreviation `secw@e`.
 * Only that exact miscopied value is corrected, so any later edit is left alone.
 */
class FixWesternLanguageAbbreviation extends BaseMigration
{
    /**
     * @return void
     */
    public function up(): void
    {
        if (!$this->hasTable('languages') || !$this->table('languages')->hasColumn('abbreviation')) {
            return;
        }

        $count = $this->execute(
            "UPDATE languages SET abbreviation = 'secw@w', modified = ?
            WHERE name = 'western' AND code = '@w' AND abbreviation = 'secw@e'",
            [date('Y-m-d H:i:s')],
        );
        $this->getIo()?->out(sprintf('  languages: %d abbreviation(s) fixed', $count));
    }

    /**
     * @return void
     */
    public function down(): void
    {
        if (!$this->hasTable('languages') || !$this->table('languages')->hasColumn('abbreviation')) {
            return;
        }

        $this->execute(
            "UPDATE languages SET abbreviation = 'secw@e', modified = ?
            WHERE name = 'western' AND code = '@w' AND abbreviation = 'secw@w'",
            [date('Y-m-d H:i:s')],
        );
    }
}
