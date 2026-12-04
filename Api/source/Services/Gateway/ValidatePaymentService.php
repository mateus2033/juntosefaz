<?php

namespace Source\Services\Gateway;

class ValidatePaymentService {

    public function __construct(
        protected ValidatePaymentIdService $validateId,
        protected ResolvePaymentStatusService $resolveStatus,
        protected ValidatePaymentDataService $validateData,
        protected InvalidGatewayResponseService $invalidResponse
    ){}

    public function execute(mixed $payment, array $sent): array
    {
        if (!is_array($payment)) {
            $this->invalidResponse->execute('body is not a JSON object');
        }

        $id = $this->validateId->execute($payment);
        $status = $this->resolveStatus->execute($payment);
        $this->validateData->execute($payment, $sent);

        return ['id' => $id, 'status' => $status];
    }
}