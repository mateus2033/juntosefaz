<?php

namespace Source\Docs;

use OpenApi\Attributes as OA;

#[OA\Response(
    response: 'Unauthorized',
    description: 'Token ausente, inválido ou expirado',
    content: new OA\JsonContent(ref: '#/components/schemas/Error')
)]
#[OA\Response(
    response: 'ValidationError',
    description: 'Dados inválidos',
    content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')
)]
#[OA\Response(
    response: 'ServerError',
    description: 'Erro interno',
    content: new OA\JsonContent(ref: '#/components/schemas/Error')
)]
class Responses
{
}
