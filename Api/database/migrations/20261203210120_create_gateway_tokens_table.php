<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateGatewayTokensTable extends AbstractMigration
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change(): void
    {
        $this->table('gateway_tokens')
            ->addColumn('gateway', 'string', ['limit' => 50])
            ->addColumn('access_token', 'text')
            ->addColumn('expires_at', 'datetime')
            ->addTimestamps()
            ->addIndex(['gateway'], ['unique' => true])
            ->create();
    }
}
