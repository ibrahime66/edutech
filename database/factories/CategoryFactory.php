<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true);

        return [
            'name'        => ucwords($name),
            'slug'        => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1, 9999),
            'description' => $this->faker->sentence(),
            'icon'        => $this->faker->randomElement(['📚', '💻', '🎨', '🔬', '🎵', '📐', '🌍', '💼']),
            'parent_id'   => null,
            'order_index' => $this->faker->numberBetween(0, 20),
            'active'      => true,
        ];
    }

    /** Sous-catégorie */
    public function child(Category $parent): static
    {
        return $this->state(fn () => ['parent_id' => $parent->id]);
    }

    /** Catégorie inactive */
    public function inactive(): static
    {
        return $this->state(fn () => ['active' => false]);
    }
}
