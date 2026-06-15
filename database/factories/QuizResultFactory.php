<?php

namespace Database\Factories;

use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizResultFactory extends Factory
{
    protected $model = QuizResult::class;

    private static int $attempt = 1;

    public function definition(): array
    {
        $score = $this->faker->randomFloat(2, 0, 100);

        return [
            'user_id'        => User::factory()->state(['role' => 'student']),
            'quiz_id'        => Quiz::factory(),
            'score'          => $score,
            'passed'         => $score >= 70,
            'answers'        => json_encode([]),
            'attempt_number' => self::$attempt++,
            'started_at'     => now()->subMinutes(30),
            'submitted_at'   => now(),
        ];
    }

    public function passed(): static
    {
        return $this->state(fn () => ['score' => 85.0, 'passed' => true]);
    }

    public function failed(): static
    {
        return $this->state(fn () => ['score' => 40.0, 'passed' => false]);
    }
}
