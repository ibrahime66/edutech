<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CertificateFactory extends Factory
{
    protected $model = Certificate::class;

    public function definition(): array
    {
        return [
            'user_id'        => User::factory()->state(['role' => 'student']),
            'course_id'      => Course::factory()->published(),
            'uuid'           => (string) Str::uuid(),
            'score_obtained' => $this->faker->randomFloat(2, 70, 100),
            'pdf_path'       => '',
            'issued_at'      => now(),
        ];
    }
}
