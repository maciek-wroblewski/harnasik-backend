<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IssueSimilarityControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_similar_issues_with_distance(): void
    {
        $userId = DB::table('users')->insertGetId([
            'name' => 'Test User',
            'email' => 'api-similarity-test@example.com',
            'password' => bcrypt('password'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $categoryId = DB::table('categories')->insertGetId([
            'name' => 'Testowa kategoria',
            'slug' => 'test-category',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $issueId = DB::table('issues')->insertGetId([
            'user_id' => $userId,
            'category_id' => $categoryId,
            'title' => 'Uszkodzona nawierzchnia',
            'description' => 'Dziura w jezdni',
            'status' => 'reported',
            'upvotes_count' => 0,
            'location' => DB::raw(
                'ST_SetSRID(ST_MakePoint(15.5321, 51.5346), 4326)::geography'
            ),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson('/api/v1/issues/check-similar', [
            'latitude' => 51.5343,
            'longitude' => 15.5321,
            'radius_meters' => 100,
        ]);

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $issueId)
            ->assertJsonPath('data.0.title', 'Uszkodzona nawierzchnia')
            ->assertJsonPath('data.0.status', 'reported');

        $this->assertGreaterThan(
            0,
            $response->json('data.0.distance_meters'),
        );
    }

    public function test_it_rejects_invalid_coordinates(): void
    {
        $response = $this->postJson('/api/v1/issues/check-similar', [
            'latitude' => 120,
            'longitude' => 200,
            'radius_meters' => 100,
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'latitude',
                'longitude',
            ]);
    }

    public function test_it_filters_similar_issues_by_category(): void
    {
        $userId = DB::table('users')->insertGetId([
            'name' => 'Test User',
            'email' => 'category-filter-test@example.com',
            'password' => bcrypt('password'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $categoryId = DB::table('categories')->insertGetId([
            'name' => 'Dziury w drogach',
            'slug' => 'road-damage-test',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $otherCategoryId = DB::table('categories')->insertGetId([
            'name' => 'Uszkodzone latarnie',
            'slug' => 'street-lights-test',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $matchingIssueId = DB::table('issues')->insertGetId([
            'user_id' => $userId,
            'category_id' => $categoryId,
            'title' => 'Dziura w jezdni',
            'description' => 'Uszkodzona nawierzchnia',
            'status' => 'reported',
            'upvotes_count' => 0,
            'location' => DB::raw(
                'ST_SetSRID(ST_MakePoint(15.5321, 51.5346), 4326)::geography'
            ),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('issues')->insert([
            'user_id' => $userId,
            'category_id' => $otherCategoryId,
            'title' => 'Uszkodzona latarnia',
            'description' => 'Latarnia nie świeci',
            'status' => 'reported',
            'upvotes_count' => 0,
            'location' => DB::raw(
                'ST_SetSRID(ST_MakePoint(15.5321, 51.5346), 4326)::geography'
            ),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson('/api/v1/issues/check-similar', [
            'latitude' => 51.5343,
            'longitude' => 15.5321,
            'radius_meters' => 100,
            'category_id' => $categoryId,
        ]);

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $matchingIssueId)
            ->assertJsonPath('data.0.category_id', $categoryId);
    }
}