<?php

namespace Source\Services\Gateway;

use Exception;
use Fig\Http\Message\StatusCodeInterface as HttpResponse;
use Source\Config;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Source\Services\Gateway\ValidatePaymentService;

class GatewayClientService {

    public function __construct(protected ValidatePaymentService $validatePayment)
    {}

    public function execute(array $data): array
    {
        $config = Config::gateway();
        $client = new Client(['base_uri' => $config['url'], 'timeout' => 10]);
        
        try {
            $response = $client->post('payments', [
                'headers' => ['Authorization' => 'Bearer ' . $config['token']],
                'json' => $data,
            ]);

           $payment = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
           return $this->validatePayment->execute($payment, $data);
        } catch (GuzzleException | \JsonException $e) {
            error_log((string) $e);
            throw new Exception('Payment gateway unavailable.', HttpResponse::STATUS_BAD_GATEWAY);
        }
    }
}