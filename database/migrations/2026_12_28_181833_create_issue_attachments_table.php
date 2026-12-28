<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('issue_attachments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('issue_id')
                ->constrained('issues')
                ->restrictOnDelete();

            $table->foreignId('uploaded_by')
                ->constrained('users');

            $table->string('file_path');

            $table->string('type', 16);

            $table->string('mime_type', 100);

            $table->unsignedBigInteger('file_size');

            $table->timestamps();

            $table->index(['issue_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issue_attachments');
    }
};