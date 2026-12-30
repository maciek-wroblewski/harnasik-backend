<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Issues\CheckSimilarIssuesRequest;
use App\Services\IssueSimilarityService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class IssueSimilarityController extends Controller
{
    public function __construct(
        private readonly IssueSimilarityService $issueSimilarityService,
    ) {
    }

    #[OA\Post(
        path: '/api/v1/issues/check-similar',
        operationId: 'checkSimilarIssues',
        summary: 'Find similar issues nearby',
        description: 'Returns active issues within the specified geographic radius.',
        tags: ['Issues'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['latitude', 'longitude'],
                properties: [
                    new OA\Property(
                        property: 'latitude',
                        type: 'number',
                        format: 'float',
                        example: 51.5343,
                    ),
                    new OA\Property(
                        property: 'longitude',
                        type: 'number',
                        format: 'float',
                        example: 15.5321,
                    ),
                    new OA\Property(
                        property: 'radius_meters',
                        type: 'integer',
                        default: 100,
                        example: 100,
                    ),
                    new OA\Property(
                        property: 'category_id',
                        type: 'integer',
                        nullable: true,
                        example: 1,
                    ),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Similar issues found successfully.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(
                                        property: 'id',
                                        type: 'integer',
                                        example: 12,
                                    ),
                                    new OA\Property(
                                        property: 'title',
                                        type: 'string',
                                        example: 'Uszkodzona nawierzchnia',
                                    ),
                                    new OA\Property(
                                        property: 'category_id',
                                        type: 'integer',
                                        example: 1,
                                    ),
                                    new OA\Property(
                                        property: 'status',
                                        type: 'string',
                                        example: 'reported',
                                    ),
                                    new OA\Property(
                                        property: 'distance_meters',
                                        type: 'number',
                                        format: 'float',
                                        example: 32.5,
                                    ),
                                ],
                            ),
                        ),
                    ],
                ),
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error.',
            ),
        ],
    )]
    public function __invoke(
        CheckSimilarIssuesRequest $request,
    ): JsonResponse {
        $validated = $request->validated();

        $issues = $this->issueSimilarityService->findSimilar(
            latitude: (float) $validated['latitude'],
            longitude: (float) $validated['longitude'],
            radiusMeters: (int) ($validated['radius_meters'] ?? 100),
            categoryId: isset($validated['category_id'])
                ? (int) $validated['category_id']
                : null,
        );

        return response()->json([
            'data' => $issues,
        ]);
    }
}
