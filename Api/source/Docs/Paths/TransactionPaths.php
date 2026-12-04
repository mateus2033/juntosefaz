<?php

namespace Source\Docs\Paths;

use OpenApi\Attributes as OA;

class TransactionPaths
{
    #[OA\Get(
        path: '/transaction',
        operationId: 'listTransactions',
        summary: 'Lista as transações do usuário autenticado',
        security: [['bearerAuth' => []]],
        tags: ['Transações'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Page'),
            new OA\Parameter(ref: '#/components/parameters/PerPage'),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista paginada, da mais recente para a mais antiga', content: new OA\JsonContent(
                allOf: [
                    new OA\Schema(ref: '#/components/schemas/Pagination'),
                    new OA\Schema(properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/TransactionWithProduct')),
                    ]),
                ]
            )),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Post(
        path: '/transaction/store',
        operationId: 'storeTransaction',
        summary: 'Cria uma transação e envia ao gateway',
        description: 'Repetir a requisição com a mesma idempotency_key não duplica a transação.',
        security: [['bearerAuth' => []]],
        tags: ['Transações'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['product_id', 'quantity', 'idempotency_key', 'method'],
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', minimum: 1, example: 1),
                    new OA\Property(property: 'quantity', type: 'integer', minimum: 1, example: 2),
                    new OA\Property(property: 'idempotency_key', type: 'string', maxLength: 100, example: 'pedido-0001'),
                    new OA\Property(property: 'method', type: 'string', enum: ['pix', 'credit_card'], example: 'pix'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Transação processada', content: new OA\JsonContent(
                properties: [new OA\Property(property: 'transaction', ref: '#/components/schemas/Transaction')]
            )),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 404, description: 'Produto não encontrado', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 409, description: 'idempotency_key já usada com outros dados', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
            new OA\Response(response: 502, description: 'Gateway indisponível ou resposta inválida', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
        ]
    )]
    public function store(): void
    {
    }
}
