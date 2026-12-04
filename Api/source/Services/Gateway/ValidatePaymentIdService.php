<?php

namespace Source\Services\Gateway;

class ValidatePaymentIdService {

    public function __construct(protected InvalidGatewayResponseService $invalidResponse)
    {}

    public function execute(array $payment): string
    {
        $id = $payment['id'] ?? null;

        if (!is_string($id) || $id === '' || strlen($id) > 100) {
            $this->invalidResponse->execute('invalid id');
        }

        return $id;
    }
}