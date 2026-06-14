<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateLanguageVarieties extends BaseMigration
{
    public function up(): void
    {
        if ($this->hasTable('language_varieties')) {
            // Recover from partial migrations where the table exists but FK column
            // signedness does not match languages.id.
            $this->execute('ALTER TABLE language_varieties MODIFY language_id INT NOT NULL');
            $this->execute('ALTER TABLE language_varieties MODIFY parent_id INT NULL');

            $this->execute(
                "ALTER TABLE language_varieties ADD CONSTRAINT fk_lv_language FOREIGN KEY (language_id) REFERENCES languages (id) ON DELETE RESTRICT ON UPDATE CASCADE",
            );
            $this->execute(
                "ALTER TABLE language_varieties ADD CONSTRAINT fk_lv_parent FOREIGN KEY (parent_id) REFERENCES language_varieties (id) ON DELETE RESTRICT ON UPDATE CASCADE",
            );

            return;
        }

        $table = $this->table('language_varieties');
        $table
            ->addColumn('language_id', 'integer', [
                'limit' => 10,
                'signed' => true,
                'null' => false,
            ])
            ->addColumn('parent_id', 'integer', [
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

    public function down(): void
    {
        if ($this->hasTable('language_varieties')) {
            $this->table('language_varieties')->drop()->save();
        }
    }
}
