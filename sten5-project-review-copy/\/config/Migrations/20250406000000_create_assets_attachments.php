<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateAssetsAttachments extends AbstractMigration
{
    public function change(): void
    {
        // Assets Table
        $this->table('assets')
            ->addColumn('model', 'string', ['limit' => 180, 'null' => true])
            ->addColumn('adapter', 'string', ['limit' => 180, 'null' => true])
            ->addColumn('path', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('filename', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('extension', 'string', ['limit' => 50, 'null' => true])
            ->addColumn('mimetype', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('filesize', 'integer', ['null' => true])
            ->addColumn('width', 'integer', ['null' => true])
            ->addColumn('height', 'integer', ['null' => true])
            ->addColumn('hash', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('created', 'datetime')
            ->addColumn('modified', 'datetime')
            ->create();

        // Attachments Table
        $this->table('attachments')
            ->addColumn('asset_id', 'integer', ['null' => false])
            ->addColumn('model', 'string', ['limit' => 180, 'null' => false])
            ->addColumn('foreign_key', 'integer', ['null' => false])
            ->addColumn('type', 'string', ['limit' => 100, 'null' => true])
            ->addColumn('created', 'datetime')
            ->addColumn('modified', 'datetime')
            ->addForeignKey('asset_id', 'assets', 'id', ['delete'=> 'CASCADE', 'update'=> 'CASCADE'])
            ->create();
    }
}
