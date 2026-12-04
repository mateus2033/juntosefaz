<?php

namespace Source\Docs;

use OpenApi\Attributes as OA;

#[OA\Parameter(
    parameter: 'Page',
    name: 'page',
    in: 'query',
    required: false,
    schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)
)]
#[OA\Parameter(
    parameter: 'PerPage',
    name: 'per_page',
    in: 'query',
    required: false,
    schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)
)]
class Parameters
{
}
