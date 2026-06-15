<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizFactory extends Factory
{
    protected $model = Quiz::class;

    public function definition(): array
    {
        return [
            'course_id'            => Course::factory(),
            'module_id'            => null,
            'title'                => 'Quiz — ' . $this->faker->words(3, true),
            'description'          => $this->faker->sentence(),
            'passing_score'        => $this->faker->randomElement([50, 60, 70, 80]),
            'time_limit_minutes'   => $this->faker->randomElement([null, 15, 30, 60]),
            'max_attempts'         => $this->faker->numberBetween(1, 5),
            'randomize'            => $this->faker->boolean(30),
            'show_correct_answers' => $this->faker->boolean(70),
        ];
    }

    /** Quiz sans limite de temps */
    public function noTimeLimit(): static
    {
        return $this->state(fn () => ['time_limit_minutes' => null]);
    }

    /** Quiz avec tentatives illimitées */
    public function unlimited(): static
    {
        return $this->state(fn () => ['max_attempts' => 99]);
    }

    /** Quiz difficile (score minimal 80%) */
    public function strict(): static
    {
        return $this->state(fn () => ['passing_score' => 80]);
    }
}
