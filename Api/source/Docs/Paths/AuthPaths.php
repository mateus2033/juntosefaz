<?php

namespace Source\Docs\Paths;

use OpenApi\Attributes as OA;

class AuthPaths
{
    #[OA\Post(
        path: '/auth/register',
        operationId: 'register',
        summary: 'Cadastra um usuário',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', minLength: 2, maxLength: 255, example: 'Maria Silva'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255, example: 'maria@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8, maxLength: 255),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Usuário criado', content: new OA\JsonContent(
                properties: [new OA\Property(property: 'user', ref: '#/components/schemas/User')]
            )),
            new OA\Response(response: 409, description: 'E-mail já cadastrado', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function register(): void
    {
    }

    #[OA\Post(
        path: '/auth/login',
        operationId: 'login',
        summary: 'Autentica e retorna o token JWT',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255, example: 'maria@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', maxLength: 255),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Autenticado', content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'token', type: 'string'),
                    new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
                    new OA\Property(property: 'expires_in', type: 'integer', example: 7200),
                ]
            )),
            new OA\Response(response: 401, description: 'E-mail ou senha inválidos', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function login(): void
    {
    }
}
