<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');

        Schema::create('issues', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users');

            $table->foreignId('category_id')
                ->constrained('categories');

            $table->string('title');
            $table->text('description');

            $table->string('address_hint')->nullable();

            $table->string('status', 32)->default('reported');

            $table->unsignedInteger('upvotes_count')->default(0);

            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('category_id');
            $table->index('created_at');
            $table->index('resolved_at');
        });

        DB::statement(
            'ALTER TABLE issues ADD COLUMN location geography(Point, 4326) NOT NULL'
        );

        DB::statement(
            'CREATE INDEX issues_location_gist_index ON issues USING GIST (location)'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};