<?php

namespace Source\Docs;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'User',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Maria Silva'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'maria@example.com'),
    ]
)]
#[OA\Schema(
    schema: 'Product',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Camiseta'),
        new OA\Property(property: 'price', type: 'number', format: 'float', example: 49.9),
    ]
)]
#[OA\Schema(
    schema: 'Transaction',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'user_id', type: 'integer', example: 1),
        new OA\Property(property: 'product_id', type: 'integer', example: 1),
        new OA\Property(property: 'quantity', type: 'integer', example: 2),
        new OA\Property(property: 'amount', type: 'number', format: 'float', example: 99.8),
        new OA\Property(property: 'method', type: 'string', enum: ['pix', 'credit_card'], example: 'pix', nullable: true),
        new OA\Property(property: 'status', type: 'string', enum: ['pending', 'approved', 'declined'], example: 'approved'),
        new OA\Property(property: 'gateway_id', type: 'string', example: 'pay_123', nullable: true),
        new OA\Property(property: 'idempotency_key', type: 'string', example: 'pedido-0001'),
    ]
)]
#[OA\Schema(
    schema: 'TransactionWithProduct',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/Transaction'),
        new OA\Schema(properties: [
            new OA\Property(property: 'product', ref: '#/components/schemas/Product'),
        ]),
    ]
)]
#[OA\Schema(
    schema: 'Pagination',
    properties: [
        new OA\Property(property: 'page', type: 'integer', example: 1),
        new OA\Property(property: 'per_page', type: 'integer', example: 15),
        new OA\Property(property: 'total', type: 'integer', example: 1),
        new OA\Property(property: 'last_page', type: 'integer', example: 1),
    ]
)]
#[OA\Schema(
    schema: 'Error',
    properties: [
        new OA\Property(property: 'error', type: 'string', example: 'Mensagem de erro'),
    ]
)]
#[OA\Schema(
    schema: 'ValidationError',
    properties: [
        new OA\Property(property: 'error', type: 'string', example: 'Invalid data'),
        new OA\Property(
            property: 'details',
            type: 'object',
            example: ['email' => 'Email is required'],
            additionalProperties: new OA\AdditionalProperties(type: 'string')
        ),
    ]
)]
class Schemas
{
}
