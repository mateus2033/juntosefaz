<?php

namespace Source\Controllers;

use Source\Helpers\Entry;
use Source\Helpers\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Source\FormRequest\Transaction\StoreTransactionFormRequest;
use Source\Services\Transaction\StoreTransactionService;
use Fig\Http\Message\StatusCodeInterface as HttpResponse;

class TransactionController {
    
    public function __construct(
        protected StoreTransactionService $storeService
    ){}

    public function store(
        ServerRequestInterface $request,
        ResponseInterface $response,
        StoreTransactionFormRequest $formRequest
    ): ResponseInterface
    {
        $data = Entry::data($request);
    
        if (!$formRequest->validate($data)) {
            return Response::json(
                $response,
                ['error' => 'Invalid data', 'details' => $formRequest->errors()],
                HttpResponse::STATUS_UNPROCESSABLE_ENTITY
            );
        }
        
        $transaction = $this->storeService->execute($data);

        return Response::json(
            $response,
            ['transaction' => $transaction],
            HttpResponse::STATUS_CREATED
        );
    }
}