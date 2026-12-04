<?php

namespace Source\Services\Gateway;

use Exception;
use Fig\Http\Message\StatusCodeInterface as HttpResponse;

class InvalidGatewayResponseService {

    public function execute(string $reason): never
    {
        error_log('Invalid gateway response: ' . $reason);

        throw new Exception('Invalid response from payment gateway.', HttpResponse::STATUS_BAD_GATEWAY);
    }
}