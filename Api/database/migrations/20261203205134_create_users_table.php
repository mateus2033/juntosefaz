<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateUsersTable extends AbstractMigration
{
    public function change(): void
    {
        $this->table('users')
            ->addColumn('name', 'string', ['limit' => 100])
            ->addColumn('email', 'string', ['limit' => 150])
            ->addIndex(['email'], ['unique' => true])
            ->addColumn('password', 'string', ['limit' => 255])
            ->addTimestamps()
            ->create();  
    }
}
