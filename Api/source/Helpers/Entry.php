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
}
