<?php

namespace Source\Helpers;

use Illuminate\Database\UniqueConstraintViolationException;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use RuntimeException;
use Slim\Interfaces\ErrorHandlerInterface;
use Throwable;

class Error implements ErrorHandlerInterface
{
    public function __construct(protected ResponseFactoryInterface $responseFactory)
    {}

    public function __invoke(
        ServerRequestInterface $request,
        Throwable $exception,
        bool $displayErrorDetails,
        bool $logErrors,
        bool $logErrorDetails
    ): ResponseInterface {
        $code = $exception->getCode();
        
        [$status, $message] = match (true) {
            $exception instanceof UniqueConstraintViolationException => [409, 'Record already exists.'],
            is_int($code) && $code >= 400 && $code <= 599 => [$code, $exception->getMessage()],
            $exception::class === RuntimeException::class => [500, $exception->getMessage()],
            default => [500, 'Internal server error.'],
        };

        if ($status === 500) {
            error_log((string) $exception);
        }

        return Response::json($this->responseFactory->createResponse($status), ['error' => $message], $status);
    }
}
