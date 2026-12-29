<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE system_logs
            ADD CONSTRAINT system_logs_level_check
            CHECK (level IN ('INFO', 'WARNING', 'ERROR', 'AUDIT'))
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE system_logs
            DROP CONSTRAINT system_logs_level_check
        ");
    }
};