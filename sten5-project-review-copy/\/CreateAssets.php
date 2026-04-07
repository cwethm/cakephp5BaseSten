<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateAssets extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('assets');
        $table
            ->addColumn('uuid', 'uuid', ['null' => false])
            ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('filename', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('mime_type', 'string', ['limit' => 127, 'null' => false])
            ->addColumn('filesize', 'integer', ['null' => false])
            ->addColumn('width', 'integer', ['null' => true])
            ->addColumn('height', 'integer', ['null' => true])
            ->addColumn('duration', 'integer', ['null' => true]) // For media files
            ->addColumn('ext', 'string', ['limit' => 10, 'null' => true])
            ->addColumn('path', 'string', ['limit' => 255, 'null' => true]) // Subfolder sharded path
            ->addColumn('created', 'datetime')
            ->addColumn('modified', 'datetime')
            ->addIndex(['uuid'], ['unique' => true])
            ->create();
    }
}
