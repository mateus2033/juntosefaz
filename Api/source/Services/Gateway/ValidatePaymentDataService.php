<?php

namespace Source\Services\Gateway;

class ValidatePaymentDataService {

    public function __construct(protected InvalidGatewayResponseService $invalidResponse)
    {}

    public function execute(array $payment, array $sent): void
    {
        if (($payment['reference'] ?? null) !== $sent['reference']) {
            $this->invalidResponse->execute('reference mismatch');
        }

        $amount = $payment['amount'] ?? null;

        if (!is_numeric($amount) || abs((float) $amount - (float) $sent['amount']) >= 0.01) {
            $this->invalidResponse->execute('amount mismatch');
        }
    }
}