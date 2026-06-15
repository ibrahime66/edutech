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
        Schema::create('quiz_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade');
            $table->decimal('score', 5, 2); // Score en pourcentage (0.00 à 100.00)
            $table->boolean('passed')->default(false); // true si score >= passing_score
            $table->json('answers'); // Stocke les réponses de l'étudiant
            $table->integer('attempt_number')->default(1); // Numéro de la tentative
            $table->timestamp('started_at')->nullable(); // Début du quiz
            $table->timestamp('submitted_at')->nullable(); // Fin du quiz
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('quiz_id');
            $table->index(['user_id', 'quiz_id']);
            $table->index('passed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_results');
    }
};
