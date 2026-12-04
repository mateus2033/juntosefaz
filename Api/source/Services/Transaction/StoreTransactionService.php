<?php

namespace Source\Services\Transaction;

use Exception;
use Fig\Http\Message\StatusCodeInterface as HttpResponse;
use Source\Model\Product;
use Source\Model\Transaction;
use Source\Repositories\Base\BaseRepository;
use Source\Services\Gateway\GatewayClientService;

class StoreTransactionService extends BaseRepository {

    public function __construct(
        protected GatewayClientService $gateway,
        protected LogTransactionService $log
    ) {
        parent::__construct();
    }

    protected function model(): Transaction
    {
        return new Transaction();
    }

    public function execute(array $data, int $userId): Transaction
    {   
        $product = Product::find($data['product_id']) ?? throw new Exception('Product not found.', HttpResponse::STATUS_NOT_FOUND);
       
        $transaction = $this->newQuery()->firstOrCreate(
            ['user_id' => $userId, 'idempotency_key' => $data['idempotency_key']],
            [
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'amount' => round($product->price * $data['quantity'], 2),
                'method' => $data['method'],
            ]
        );

        if ($transaction->product_id !== $product->id || $transaction->quantity !== (int) $data['quantity']) {
            throw new Exception('Idempotency key already used with a different product or quantity.', HttpResponse::STATUS_CONFLICT);
        }

        if ($transaction->method !== null && $transaction->method !== $data['method']) {
            throw new Exception('Idempotency key already used with a different payment method.', HttpResponse::STATUS_CONFLICT);
        }

        if ($transaction->gateway_id) {
            return $transaction;
        }

        if ($transaction->method === null) {
            $transaction = $this->update($transaction, ['method' => $data['method']]);
        }

        $this->log->execute('Sending transaction to gateway', $transaction);

        try {
            $payment = $this->gateway->execute([
                'amount' => $transaction->amount,
                'currency' => 'BRL',
                'method' => $transaction->method,
                'reference' => $transaction->idempotency_key,
            ]);
        } catch (\Throwable $e) {
            $this->log->execute('Gateway request failed', $transaction, $e);
            throw $e;
        }
    
        $transaction = $this->update($transaction, [
            'gateway_id' => $payment['id'],
            'status' => $payment['status'],
        ]);

        $this->log->execute('Transaction updated by gateway', $transaction);

        return $transaction;
    }
}