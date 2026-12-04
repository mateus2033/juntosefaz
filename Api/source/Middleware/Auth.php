<?php

namespace Source\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Exception\HttpUnauthorizedException;
use Source\Config;
use Throwable;

class Auth implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $token = $this->extractToken($request);

        if ($token === null) {
            throw new HttpUnauthorizedException($request, 'Access token not provided.');
        }

        $key = new Key(Config::jwt()['secret'], 'HS256');

        try {
            $payload = JWT::decode($token, $key);
        } catch (Throwable) {
            throw new HttpUnauthorizedException($request, 'Invalid or expired access token.');
        }

        return $handler->handle($request->withAttribute('user_id', $payload->id ?? null));
    }

    private function extractToken(ServerRequestInterface $request): ?string
    {
        if (preg_match('/^Bearer\s+(\S+)$/i', $request->getHeaderLine('Authorization'), $matches)) {
            return $matches[1];
        }

        return null;
    }
}
