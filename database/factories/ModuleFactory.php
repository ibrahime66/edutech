<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    protected $model = Module::class;

    public function definition(): array
    {
        static $order = 0;

        return [
            'course_id'        => Course::factory(),
            'title'            => 'Module ' . $this->faker->words(3, true),
            'description'      => $this->faker->sentence(),
            'order_index'      => $order++,
            'duration_minutes' => $this->faker->numberBetween(15, 120),
        ];
    }

    /** Réinitialiser l'ordre pour un nouveau cours */
    public function withOrder(int $order): static
    {
        return $this->state(fn () => ['order_index' => $order]);
    }
}
