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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner');
            $table->string('language', 10)->default('fr');
            $table->enum('status', ['draft', 'under_review', 'published', 'rejected'])->default('draft');
            $table->text('rejection_reason')->nullable();
            $table->string('thumbnail')->nullable();
            $table->decimal('price', 10, 2)->nullable()->default(0.00);
            $table->unsignedSmallInteger('duration_hours')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('teacher_id');
            $table->index('category_id');
            $table->index('status');
            $table->index('slug');
            $table->index('published_at');

            // FULLTEXT uniquement sur MySQL — ignoré sur SQLite (tests)
            if (\DB::getDriverName() === 'mysql') {
                $table->fullText(['title', 'description']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
