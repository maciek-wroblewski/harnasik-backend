<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class HealthController extends Controller
{
    #[OA\Get(
        path: '/api/health',
        operationId: 'healthCheck',
        tags: ['System'],
        summary: 'API health check',
        responses: [
            new OA\Response(
                response: 200,
                description: 'API works properly',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'status',
                            type: 'string',
                            example: 'ok'
                        ),
                        new OA\Property(
                            property: 'service',
                            type: 'string',
                            example: 'harnasik-api'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function show(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'service' => 'harnasik-api',
        ]);
    }
}