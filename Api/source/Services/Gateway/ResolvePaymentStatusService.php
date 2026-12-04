<?php

namespace Source\Services\Gateway;

use Source\Enum\TransactionStatus;

class ResolvePaymentStatusService {

    public function __construct(protected InvalidGatewayResponseService $invalidResponse)
    {}

    public function execute(array $payment): string
    {
        return match ($payment['status'] ?? null) {
            'pending' => TransactionStatus::STATUS_PENDING,
            'approved' => TransactionStatus::STATUS_APPROVED,
            'declined', 'failed' => TransactionStatus::STATUS_DECLINED,
            default => $this->invalidResponse->execute('unknown status'),
        };
    }
}