<?php

namespace Source\Docs\Paths;

use OpenApi\Attributes as OA;

class ProductPaths
{
    #[OA\Get(
        path: '/product',
        operationId: 'listProducts',
        summary: 'Lista os produtos',
        security: [['bearerAuth' => []]],
        tags: ['Produtos'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Page'),
            new OA\Parameter(ref: '#/components/parameters/PerPage'),
            new OA\Parameter(
                name: 'search',
                in: 'query',
                required: false,
                description: 'Busca por parte do nome ou pelo preço exato (ex.: mouse, 89.90 ou 89,90)',
                schema: new OA\Schema(type: 'string', maxLength: 150)
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista paginada', content: new OA\JsonContent(
                allOf: [
                    new OA\Schema(ref: '#/components/schemas/Pagination'),
                    new OA\Schema(properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Product')),
                    ]),
                ]
            )),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Post(
        path: '/product/store',
        operationId: 'storeProduct',
        summary: 'Cadastra um produto',
        security: [['bearerAuth' => []]],
        tags: ['Produtos'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'price'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', minLength: 2, maxLength: 150, example: 'Camiseta'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', minimum: 0, example: 49.9),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Produto criado', content: new OA\JsonContent(
                properties: [new OA\Property(property: 'product', ref: '#/components/schemas/Product')]
            )),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function store(): void
    {
    }

    #[OA\Delete(
        path: '/product/{id}',
        operationId: 'deleteProduct',
        summary: 'Remove um produto',
        security: [['bearerAuth' => []]],
        tags: ['Produtos'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Produto removido'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 404, description: 'Produto não encontrado', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function delete(): void
    {
    }
}
