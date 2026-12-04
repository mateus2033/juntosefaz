<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateGatewayTokensTable extends AbstractMigration
{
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
