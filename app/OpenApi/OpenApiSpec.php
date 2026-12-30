<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'Harnasik API',
    version: '1.0.0',
    description: 'REST API for the Harnasik infrastructure reporting platform.'
)]
#[OA\Server(
    url: '/',
    description: 'Current API server'
)]
#[OA\Components(
    securitySchemes: [
        new OA\SecurityScheme(
            securityScheme: 'bearerAuth',
            type: 'http',
            scheme: 'bearer',
            description: 'Sanctum personal access token.'
        ),
    ]
)]
class OpenApiSpec
{
}