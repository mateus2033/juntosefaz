<?php

namespace Source\Controllers;

use OpenApi\Generator;
use Psr\Http\Message\ResponseInterface;

class DocsController {

    public function ui(ResponseInterface $response): ResponseInterface
    {
        $response->getBody()->write(file_get_contents(dirname(__DIR__, 2) . '/resources/docs/swagger.html'));

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }

    public function specification(ResponseInterface $response): ResponseInterface
    {
        $openApi = (new Generator())->generate([dirname(__DIR__) . '/Docs']);

        $response->getBody()->write($openApi->toJson());

        return $response->withHeader('Content-Type', 'application/json; charset=utf-8');
    }
}
