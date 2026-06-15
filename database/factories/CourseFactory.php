<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(4, false);

        return [
            'title'          => rtrim($title, '.'),
            'slug'           => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1, 9999),
            'description'    => $this->faker->paragraphs(3, true),
            'teacher_id'     => User::factory()->state(['role' => 'teacher']),
            'category_id'    => Category::factory(),
            'level'          => $this->faker->randomElement(['beginner', 'intermediate', 'advanced']),
            'language'       => $this->faker->randomElement(['Français', 'Anglais', 'Arabe']),
            'status'         => 'draft',
            'price'          => $this->faker->randomElement([0, 0, 0, 5000, 10000, 25000]),
            'duration_hours' => $this->faker->numberBetween(1, 40),
            'views_count'    => 0,
            'published_at'   => null,
        ];
    }

    /** Cours publié */
    public function published(): static
    {
        return $this->state(fn () => [
            'status'       => 'published',
            'published_at' => now(),
        ]);
    }

    /** Cours en attente de validation */
    public function underReview(): static
    {
        return $this->state(fn () => ['status' => 'under_review']);
    }

    /** Cours rejeté */
    public function rejected(): static
    {
        return $this->state(fn () => [
            'status'           => 'rejected',
            'rejection_reason' => $this->faker->sentence(),
        ]);
    }

    /** Cours gratuit */
    public function free(): static
    {
        return $this->state(fn () => ['price' => 0]);
    }
}
