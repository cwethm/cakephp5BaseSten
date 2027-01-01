<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class BackfillLanguagesPhase1Fields extends BaseMigration
{
    public function up(): void
    {
        $this->execute("UPDATE languages SET is_active = 1 WHERE is_active IS NULL");
        $this->execute("UPDATE languages SET direction = 'ltr' WHERE direction IS NULL OR direction = ''");

        $languages = $this->table('languages');
        if ($languages->hasColumn('iso_code')) {
            // Copy any existing iso_code value into bcp47_tag when possible.
            $this->execute("UPDATE languages SET bcp47_tag = iso_code WHERE bcp47_tag IS NULL AND iso_code IS NOT NULL AND iso_code <> ''");

            // Populate iso_639_3 from legacy iso_code when it is exactly three letters.
            $this->execute("UPDATE languages SET iso_639_3 = LOWER(iso_code) WHERE iso_639_3 IS NULL AND iso_code REGEXP '^[A-Za-z]{3}$'");
        }
    }

    public function down(): void
    {
        $languages = $this->table('languages');

        if ($languages->hasColumn('bcp47_tag')) {
            $this->execute("UPDATE languages SET bcp47_tag = NULL");
        }
        if ($languages->hasColumn('iso_639_3')) {
            $this->execute("UPDATE languages SET iso_639_3 = NULL");
        }
    }
}
