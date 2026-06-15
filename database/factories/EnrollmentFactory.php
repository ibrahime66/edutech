<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        return [
            'user_id'           => User::factory()->state(['role' => 'student']),
            'course_id'         => Course::factory()->published(),
            'enrolled_at'       => $this->faker->dateTimeBetween('-6 months', 'now'),
            'completed_at'      => null,
            'certificate_issued' => false,
            'certificate_uuid'  => null,
            'last_accessed_at'  => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /** Inscription avec cours complété */
    public function completed(): static
    {
        return $this->state(fn () => [
            'completed_at'       => $this->faker->dateTimeBetween('-3 months', 'now'),
            'certificate_issued' => true,
            'certificate_uuid'   => (string) \Illuminate\Support\Str::uuid(),
        ]);
    }

    /** Inscription récente (moins de 7 jours) */
    public function recent(): static
    {
        return $this->state(fn () => [
            'enrolled_at'      => $this->faker->dateTimeBetween('-7 days', 'now'),
            'last_accessed_at' => now(),
        ]);
    }
}
