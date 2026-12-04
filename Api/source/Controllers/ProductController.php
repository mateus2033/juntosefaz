<?php

namespace Source\Controllers;

use Source\Helpers\Entry;
use Source\Helpers\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Source\FormRequest\Product\IndexProductFormRequest;
use Source\Services\Product\IndexProductService;
use Fig\Http\Message\StatusCodeInterface as HttpResponse;
use Source\FormRequest\Product\StoreProductFormRequest;
use Source\Services\Product\DeleteProductService;
use Source\Services\Product\StoreProductService;

class ProductController {

    public function __construct(
        protected IndexProductService $indexService,
        protected StoreProductService $storeService,
        protected DeleteProductService $deleteService
    ){}

    public function index(
        ServerRequestInterface $request,
        ResponseInterface $response,
        IndexProductFormRequest $formRequest
    ): ResponseInterface 
    {
        $filtros = Entry::consultation($request, ['page', 'per_page']);
 
        if (!$formRequest->validate($filtros)) {
            return Response::json(
                $response, 
                ['error' => 'Dados inválidos', 'details' => $formRequest->errors()],
                HttpResponse::STATUS_UNPROCESSABLE_ENTITY
            );
        }

        $index = $this->indexService->execute($filtros);
        
        return Response::json(
            $response, 
            $index , 
            HttpResponse::STATUS_OK
        );
    }

    public function store(
        ServerRequestInterface $request,
        ResponseInterface $response,
        StoreProductFormRequest $formRequest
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

        $user = $this->storeService->execute($data);

        return Response::json(
            $response,
            $user,
            HttpResponse::STATUS_CREATED
        );
    }

    public function delete(
        ResponseInterface $response, 
        int $id
    ): ResponseInterface 
    {
        $this->deleteService->execute($id);
        return Response::json($response, null, 204);
    }
}