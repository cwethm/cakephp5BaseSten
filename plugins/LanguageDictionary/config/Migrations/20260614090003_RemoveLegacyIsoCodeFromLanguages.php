<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class RemoveLegacyIsoCodeFromLanguages extends BaseMigration
{
    public function up(): void
    {
        $table = $this->table('languages');
        if ($table->hasColumn('iso_code')) {
            $table->removeColumn('iso_code')->update();
        }
    }

    public function down(): void
    {
        $table = $this->table('languages');
        if (!$table->hasColumn('iso_code')) {
            $table->addColumn('iso_code', 'string', [
                'limit' => 10,
                'null' => true,
                'default' => null,
                'after' => 'name',
            ])->update();
        }
    }
}
