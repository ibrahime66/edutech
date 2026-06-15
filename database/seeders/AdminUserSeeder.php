<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer l'admin principal
        \App\Models\User::create([
            'name' => 'Admin EduTech',
            'email' => 'admin@edutech.com',
            'password' => \Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'country' => 'Guinée',
        ]);

        // Créer un enseignant de test
        \App\Models\User::create([
            'name' => 'Prof. Mohamed Diallo',
            'email' => 'teacher@edutech.com',
            'password' => \Hash::make('password'),
            'role' => 'teacher',
            'email_verified_at' => now(),
            'bio' => 'Enseignant de mathématiques avec 10 ans d\'expérience',
            'country' => 'Guinée',
        ]);

        // Créer un étudiant de test
        \App\Models\User::create([
            'name' => 'Étudiant Test',
            'email' => 'student@edutech.com',
            'password' => \Hash::make('password'),
            'role' => 'student',
            'email_verified_at' => now(),
            'country' => 'Guinée',
        ]);
    }
}
