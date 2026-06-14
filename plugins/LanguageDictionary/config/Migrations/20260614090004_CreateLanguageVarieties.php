<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateLanguageVarieties extends BaseMigration
{
    public function change(): void
    {
        $table = $this->table('language_varieties');
        $table
            ->addColumn('language_id', 'integer', [
                'limit' => 10,
                'signed' => false,
                'null' => false,
            ])
            ->addColumn('parent_id', 'integer', [
                'limit' => 10,
                'signed' => false,
                'null' => true,
                'default' => null,
            ])
            ->addColumn('name', 'string', [
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('code', 'string', [
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('description', 'text', [
                'null' => true,
                'default' => null,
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
            ->addIndex(['language_id'], ['name' => 'idx_lv_language_id'])
            ->addIndex(['parent_id'], ['name' => 'idx_lv_parent_id'])
            ->addIndex(['language_id', 'code'], ['name' => 'uq_lv_language_code', 'unique' => true])
            ->addIndex(['is_active'], ['name' => 'idx_lv_is_active'])
            ->addForeignKey('language_id', 'languages', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'CASCADE',
                'constraint' => 'fk_lv_language',
            ])
            ->addForeignKey('parent_id', 'language_varieties', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'CASCADE',
                'constraint' => 'fk_lv_parent',
            ])
            ->create();
    }
}
