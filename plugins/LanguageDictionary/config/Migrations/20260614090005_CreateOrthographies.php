<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateOrthographies extends BaseMigration
{
    public function up(): void
    {
        if ($this->hasTable('orthographies')) {
            return;
        }

        $table = $this->table('orthographies');
        $table
            ->addColumn('language_id', 'integer', [
                'limit' => 10,
                'signed' => true,
                'null' => false,
            ])
            ->addColumn('language_variety_id', 'integer', [
                'limit' => 10,
                'signed' => true,
                'null' => true,
                'default' => null,
            ])
            ->addColumn('name', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('code', 'string', [
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('description', 'text', [
                'null' => true,
                'default' => null,
            ])
            ->addColumn('normalization_profile', 'string', [
                'limit' => 100,
                'null' => true,
                'default' => null,
            ])
            ->addColumn('collation_profile', 'string', [
                'limit' => 100,
                'null' => true,
                'default' => null,
            ])
            ->addColumn('is_default', 'boolean', [
                'default' => false,
                'null' => false,
            ])
            ->addColumn('is_active', 'boolean', [
                'default' => true,
                'null' => false,
            ])
            ->addColumn('display_order', 'integer', [
                'limit' => 5,
                'signed' => false,
                'null' => true,
                'default' => null,
            ])
            ->addColumn('created', 'datetime', [
                'null' => true,
                'default' => null,
            ])
            ->addColumn('modified', 'datetime', [
                'null' => true,
                'default' => null,
            ])
            ->addIndex(['language_id'], ['name' => 'idx_orth_language_id'])
            ->addIndex(['language_variety_id'], ['name' => 'idx_orth_language_variety_id'])
            ->addIndex(['language_id', 'language_variety_id', 'code'], ['name' => 'idx_orth_scope_code'])
            ->addIndex(['language_id', 'language_variety_id', 'is_default'], ['name' => 'idx_orth_scope_default'])
            ->addIndex(['is_active'], ['name' => 'idx_orth_is_active'])
            ->addForeignKey('language_id', 'languages', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'CASCADE',
                'constraint' => 'fk_orth_language',
            ])
            ->addForeignKey('language_variety_id', 'language_varieties', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'CASCADE',
                'constraint' => 'fk_orth_language_variety',
            ])
            ->create();
    }

    public function down(): void
    {
        if ($this->hasTable('orthographies')) {
            $this->table('orthographies')->drop()->save();
        }
    }
}
