<?php

namespace Source\Services\Gateway;

use Exception;
use Source\Config;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class GatewayClientService {

    public function createPayment(array $data): array
    {
        $config = Config::gateway();
        $client = new Client(['base_uri' => $config['url'], 'timeout' => 10]);

        try {
            $response = $client->post('payments', [
                'headers' => ['Authorization' => 'Bearer ' . $config['token']],
                'json' => $data,
            ]);

            return json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
        } catch (GuzzleException | \JsonException $e) {
            error_log((string) $e);
            throw new Exception('Payment gateway unavailable.', 502);
        }
    }
}