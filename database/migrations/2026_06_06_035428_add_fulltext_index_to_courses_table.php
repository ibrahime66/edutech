<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * FULLTEXT uniquement sur MySQL/MariaDB — ignoré sur SQLite (tests).
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE courses ADD FULLTEXT INDEX courses_search_index (title, description)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE courses DROP INDEX courses_search_index');
        }
    }
};
