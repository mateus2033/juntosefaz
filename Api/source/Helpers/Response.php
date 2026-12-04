<?php

namespace Source\Helpers;

use Psr\Http\Message\ResponseInterface;

class Response
{
    public static function json(ResponseInterface $response, mixed $data = null, int $status = 200): ResponseInterface
    {
        $response = $response->withStatus($status);

        if ($status === 204) {
            return $response;
        }

        $response->getBody()->write(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));

        return $response->withHeader('Content-Type', 'application/json; charset=utf-8');
    }
}
