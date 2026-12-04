<?php

namespace Source\Services\Transaction;

use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;
use Source\Model\Transaction;
use Throwable;

class LogTransactionService {

    protected Logger $logger;

    public function __construct()
    {
        $file = dirname(__DIR__, 3) . '/storage/logs/transactions.log';

        $this->logger = new Logger('transactions', [new StreamHandler($file, Level::Info)]);
    }

    public function execute(string $message, Transaction $transaction, ?Throwable $error = null): void
    {
        $context = [
            'transaction_id' => $transaction->id,
            'user_id' => $transaction->user_id,
            'amount' => $transaction->amount,
            'status' => $transaction->status,
            'gateway_id' => $transaction->gateway_id,
            'idempotency_key' => $transaction->idempotency_key,
        ];

        if ($error !== null) {
            $context['error'] = $error->getMessage();
        }

        // A failure to write the log must never interrupt the sale.
        try {
            $this->logger->log($error === null ? Level::Info : Level::Error, $message, $context);
        } catch (Throwable $e) {
            error_log('Transaction log unavailable: ' . $e->getMessage());
        }
    }
}
