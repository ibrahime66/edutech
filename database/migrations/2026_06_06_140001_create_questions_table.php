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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade');
            $table->text('question_text');
            $table->enum('question_type', ['multiple_choice', 'true_false', 'short_answer']);
            $table->json('options')->nullable(); // Pour multiple_choice et true_false
            $table->string('correct_answer'); // Stocke l'index ou la valeur correcte
            $table->text('explanation')->nullable(); // Explication de la réponse
            $table->integer('points')->default(1); // Points attribués à cette question
            $table->integer('order_index')->default(0); // Ordre d'affichage
            $table->timestamps();
            
            $table->index('quiz_id');
            $table->index('order_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
