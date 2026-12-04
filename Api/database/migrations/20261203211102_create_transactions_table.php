<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateTransactionsTable extends AbstractMigration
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
        $this->table('transactions')
            ->addColumn('user_id', 'integer', ['signed' => false, 'null' => true])
            ->addColumn('product_id', 'integer', ['signed' => false])
            ->addColumn('quantity', 'integer', ['signed' => false])
            ->addColumn('amount', 'double')
            ->addColumn('method', 'string', ['limit' => 20, 'null' => true])
            ->addColumn('status', 'string', ['limit' => 20, 'default' => 'pending'])
            ->addColumn('gateway_id', 'string', ['limit' => 100, 'null' => true])
            ->addColumn('idempotency_key', 'string', ['limit' => 100])
            ->addTimestamps()
            ->addIndex(['user_id', 'idempotency_key'], ['unique' => true])
            ->addIndex(['gateway_id'], ['unique' => true])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'RESTRICT'])
            ->addForeignKey('product_id', 'products', 'id', ['delete' => 'RESTRICT'])
            ->create();
    }
}
