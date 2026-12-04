<?php

namespace Source\Docs;

use OpenApi\Attributes as OA;

#[OA\OpenApi(openapi: '3.0.3')]
#[OA\Info(
    version: '1.0.0',
    title: 'API juntosefaz',
    description: 'Autenticação, produtos e transações com integração ao gateway de pagamento. Nas rotas protegidas, clique em "Authorize" e informe o token retornado por /auth/login.'
)]
#[OA\Server(url: '/', description: 'Servidor atual')]
#[OA\SecurityScheme(securityScheme: 'bearerAuth', type: 'http', scheme: 'bearer', bearerFormat: 'JWT')]
#[OA\Tag(name: 'Auth', description: 'Cadastro e login')]
#[OA\Tag(name: 'Produtos', description: 'Gestão de produtos')]
#[OA\Tag(name: 'Transações', description: 'Pagamentos via gateway')]
class OpenApiDefinition
{
}
