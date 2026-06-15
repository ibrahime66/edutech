<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(['video', 'text', 'pdf', 'link']);

        return [
            'module_id'        => Module::factory(),
            'title'            => $this->faker->sentence(5, false),
            'content_type'     => $type,
            'content_url'      => in_array($type, ['video', 'link'])
                ? $this->faker->url()
                : null,
            'content_body'     => $type === 'text'
                ? $this->faker->paragraphs(4, true)
                : null,
            'duration_minutes' => $this->faker->numberBetween(5, 60),
            'order_index'      => $this->faker->numberBetween(0, 10),
            'is_free'          => $this->faker->boolean(20), // 20% de chance d'être gratuit
        ];
    }

    public function video(): static
    {
        return $this->state(fn () => [
            'content_type' => 'video',
            'content_url'  => 'https://www.youtube.com/watch?v=' . $this->faker->regexify('[A-Za-z0-9]{11}'),
            'content_body' => null,
        ]);
    }

    public function text(): static
    {
        return $this->state(fn () => [
            'content_type' => 'text',
            'content_url'  => null,
            'content_body' => $this->faker->paragraphs(5, true),
        ]);
    }

    public function free(): static
    {
        return $this->state(fn () => ['is_free' => true]);
    }

    public function withOrder(int $order): static
    {
        return $this->state(fn () => ['order_index' => $order]);
    }
}
