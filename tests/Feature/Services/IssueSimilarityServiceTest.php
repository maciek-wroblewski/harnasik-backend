<?php

namespace Tests\Feature\Services;

use App\Services\IssueSimilarityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IssueSimilarityServiceTest extends TestCase
{
    use RefreshDatabase;

    private int $userId;
    private int $categoryId;
    private int $otherCategoryId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userId = DB::table('users')->insertGetId([
            'name' => 'Test User',
            'email' => 'similarity-test@example.com',
            'password' => bcrypt('password'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->categoryId = DB::table('categories')->insertGetId([
            'name' => 'Dziury w drogach',
            'slug' => 'roads-and-sidewalks',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->otherCategoryId = DB::table('categories')->insertGetId([
            'name' => 'Uszkodzone latarnie',
            'slug' => 'street-lighting',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_it_finds_issues_within_radius_and_sorts_by_distance(): void
    {
        $nearestId = $this->createIssue(0.0003, 0.0);
        $fartherId = $this->createIssue(0.0008, 0.0);

        $this->createIssue(0.002, 0.0);

        $results = app(IssueSimilarityService::class)->findSimilar(
            latitude: 0.0,
            longitude: 0.0,
            radiusMeters: 100,
        );

        $this->assertCount(2, $results);
        $this->assertSame(
            [$nearestId, $fartherId],
            $results->pluck('id')->all(),
        );

        $this->assertGreaterThan(0, $results[0]->distance_meters);
        $this->assertLessThan(
            $results[1]->distance_meters,
            $results[0]->distance_meters,
        );
    }

    public function test_it_filters_issues_by_category_when_category_is_provided(): void
    {
        $matchingId = $this->createIssue(
            0.0003,
            0.0,
            categoryId: $this->categoryId,
        );

        $this->createIssue(
            0.0004,
            0.0,
            categoryId: $this->otherCategoryId,
        );

        $results = app(IssueSimilarityService::class)->findSimilar(
            latitude: 0.0,
            longitude: 0.0,
            radiusMeters: 100,
            categoryId: $this->categoryId,
        );

        $this->assertCount(1, $results);
        $this->assertSame($matchingId, $results->first()->id);
    }

    public function test_it_excludes_resolved_and_rejected_issues(): void
    {
        $activeId = $this->createIssue(0.0003, 0.0, status: 'reported');

        $this->createIssue(0.0004, 0.0, status: 'resolved');
        $this->createIssue(0.0005, 0.0, status: 'rejected');

        $results = app(IssueSimilarityService::class)->findSimilar(
            latitude: 0.0,
            longitude: 0.0,
            radiusMeters: 100,
        );

        $this->assertCount(1, $results);
        $this->assertSame($activeId, $results->first()->id);
    }

    private function createIssue(
        float $longitude,
        float $latitude,
        ?int $categoryId = null,
        string $status = 'reported',
    ): int {
        $id = DB::table('issues')->insertGetId([
            'user_id' => $this->userId,
            'category_id' => $categoryId ?? $this->categoryId,
            'title' => 'Test issue',
            'description' => 'Test issue description',
            'status' => $status,
            'upvotes_count' => 0,
            'location' => DB::raw(
                "ST_SetSRID(ST_MakePoint({$longitude}, {$latitude}), 4326)::geography"
            ),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return (int) $id;
    }
}
