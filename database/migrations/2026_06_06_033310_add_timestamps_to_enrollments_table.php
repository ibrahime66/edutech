<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            // Ajouter les colonnes timestamps standards de Laravel
            $table->timestamp('created_at')->nullable()->after('last_accessed_at');
            $table->timestamp('updated_at')->nullable()->after('created_at');
        });
        
        // Mettre à jour les lignes existantes : created_at = enrolled_at
        DB::table('enrollments')->update([
            'created_at' => DB::raw('enrolled_at'),
            'updated_at' => DB::raw('enrolled_at')
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn(['created_at', 'updated_at']);
        });
    }
};
