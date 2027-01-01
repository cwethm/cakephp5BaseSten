<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * UX-S01 M6: correlates each enhanced representation write with the version it committed, so an
 * outcome-unknown save can later be proven committed or not committed.
 */
class CreateFormRepresentationWrites extends BaseMigration
{
    /**
     * @return void
     */
    public function up(): void
    {
        if ($this->hasTable('form_representation_writes')) {
            return;
        }

        $this->table('form_representation_writes')
            ->addColumn('form_representation_id', 'integer', ['null' => false])
            ->addColumn('write_id', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('resulting_lock_version', 'integer', ['null' => false])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addIndex(['write_id'], ['unique' => true, 'name' => 'uniq_form_representation_writes_write_id'])
            ->addIndex(['form_representation_id'], ['name' => 'idx_form_representation_writes_representation'])
            ->create();
    }

    /**
     * @return void
     */
    public function down(): void
    {
        if ($this->hasTable('form_representation_writes')) {
            $this->table('form_representation_writes')->drop()->save();
        }
    }
}
