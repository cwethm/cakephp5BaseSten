<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddLanguagesPhase1Fields extends BaseMigration
{
    public function change(): void
    {
        $table = $this->table('languages');

        $table
            ->changeColumn('name', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('native_name', 'string', [
                'limit' => 255,
                'null' => true,
                'default' => null,
                'after' => 'name',
            ])
            ->addColumn('bcp47_tag', 'string', [
                'limit' => 35,
                'null' => true,
                'default' => null,
                'after' => 'native_name',
            ])
            ->addColumn('iso_639_3', 'string', [
                'limit' => 3,
                'null' => true,
                'default' => null,
                'after' => 'bcp47_tag',
            ])
            ->addColumn('direction', 'enum', [
                'values' => ['ltr', 'rtl', 'ttb'],
                'default' => 'ltr',
                'null' => false,
                'after' => 'iso_639_3',
            ])
            ->addColumn('is_active', 'boolean', [
                'default' => true,
                'null' => false,
                'after' => 'direction',
            ])
            ->addIndex(['bcp47_tag'], ['name' => 'uq_languages_bcp47', 'unique' => true])
            ->addIndex(['iso_639_3'], ['name' => 'uq_languages_iso639_3', 'unique' => true])
            ->addIndex(['is_active'], ['name' => 'idx_languages_is_active'])
            ->update();
    }
}
