<?php

namespace Source\Helpers;

use Psr\Http\Message\ServerRequestInterface;

class Entry
{
    public static function data(ServerRequestInterface $request): array
    {
        $body = $request->getParsedBody();

        return is_array($body) ? $body : [];
    }

    public static function consultation(ServerRequestInterface $request, array $chaves): array
    {
        return array_intersect_key(
            $request->getQueryParams(), 
            array_flip($chaves)
        );
    }
}
