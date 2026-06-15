<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(['multiple_choice', 'true_false', 'short_answer']);

        $options = match ($type) {
            'multiple_choice' => ['A', 'B', 'C', 'D'],
            'true_false'      => ['Vrai', 'Faux'],
            default           => null,
        };

        $correct = match ($type) {
            'multiple_choice' => 'A',
            'true_false'      => 'Vrai',
            default           => $this->faker->word(),
        };

        return [
            'quiz_id'        => Quiz::factory(),
            'question_text'  => $this->faker->sentence() . '?',
            'question_type'  => $type,
            'options'        => $options,
            'correct_answer' => $correct,
            'explanation'    => $this->faker->sentence(),
            'points'         => $this->faker->randomElement([1, 2, 5, 10]),
            'order_index'    => $this->faker->numberBetween(0, 10),
        ];
    }
}
