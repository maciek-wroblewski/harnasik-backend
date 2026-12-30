<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class IssueSimilarityService
{
    /**
     * Find active issues within the given geographic radius.
     */
    public function findSimilar(
        float $latitude,
        float $longitude,
        int $radiusMeters = 100,
        ?int $categoryId = null,
    ): Collection {
        $point = 'ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography';

        $query = DB::table('issues')
            ->select([
                'id',
                'title',
                'category_id',
                'status',
            ])
            ->selectRaw(
                "ST_Distance(location, {$point}) AS distance_meters",
                [$longitude, $latitude],
            )
            ->whereNotIn('status', ['resolved', 'rejected'])
            ->whereRaw(
                "ST_DWithin(location, {$point}, ?)",
                [$longitude, $latitude, $radiusMeters],
            )
            ->when(
                $categoryId !== null,
                fn ($query) => $query->where('category_id', $categoryId),
            )
            ->orderBy('distance_meters');

        return $query->get();
    }
}