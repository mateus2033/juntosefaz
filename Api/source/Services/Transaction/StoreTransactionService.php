<?php

namespace Source\Services\Transaction;

use Exception;
use Source\Model\Product;
use Source\Model\Transaction;
use Source\Repositories\Base\BaseRepository;
use Source\Services\Gateway\GatewayClientService;

class StoreTransactionService extends BaseRepository {

    public function __construct(protected GatewayClientService $gateway)
    {
        parent::__construct();
    }

    protected function model(): Transaction
    {
        return new Transaction();
    }

    public function execute(array $data): Transaction
    {   
        $product = Product::find($data['product_id']) ?? throw new Exception('Product not found.', 404);

        $transaction = $this->newQuery()->firstOrCreate(
            ['idempotency_key' => $data['idempotency_key']],
            [
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'amount' => round($product->price * $data['quantity'], 2),
            ]
        );

        if ($transaction->gateway_id) {
            return $transaction;
        }

        $payment = $this->gateway->createPayment([
            'amount' => $transaction->amount,
            'currency' => 'BRL',
            'method' => 'pix',
            'reference' => $transaction->idempotency_key,
        ]);

        return $this->update($transaction, [
            'gateway_id' => $payment['id'],
            'status' => $payment['status'] === 'failed' ? 'declined' : $payment['status'],
        ]);
    }
}