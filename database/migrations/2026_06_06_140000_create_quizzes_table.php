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
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('module_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('passing_score')->default(70); // Score minimum en pourcentage
            $table->integer('time_limit_minutes')->nullable(); // NULL = pas de limite
            $table->integer('max_attempts')->default(3); // Nombre de tentatives autorisées
            $table->boolean('randomize')->default(false); // Mélanger les questions
            $table->boolean('show_correct_answers')->default(true); // Afficher les corrections
            $table->timestamps();
            
            $table->index('course_id');
            $table->index('module_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
