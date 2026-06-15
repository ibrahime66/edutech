<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{User, Course, Category, Enrollment};
use Illuminate\Support\Facades\Hash;

class GenerateTestData extends Command
{
    protected $signature = 'test:generate-data';
    protected $description = 'Génère des données de test pour le dashboard admin';

    public function handle()
    {
        $this->info('🚀 Génération de données de test...');
        
        // Créer des utilisateurs sur les 6 derniers mois
        $this->info('📊 Création des utilisateurs...');
        for ($i = 5; $i >= 0; $i--) {
            $count = rand(3, 10);
            $date = now()->subMonths($i);
            
            for ($j = 0; $j < $count; $j++) {
                User::create([
                    'name' => fake()->name(),
                    'email' => fake()->unique()->safeEmail(),
                    'password' => Hash::make('password'),
                    'role' => fake()->randomElement(['student', 'teacher', 'admin']),
                    'email_verified_at' => $date,
                    'country' => fake()->randomElement(['Guinée', 'Sénégal', 'Mali', 'Côte d\'Ivoire']),
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }
            
            $this->info("✅ {$count} utilisateurs créés pour " . $date->format('F Y'));
        }
        
        // Créer des catégories si elles n'existent pas
        $this->info('📚 Vérification des catégories...');
        $categoriesData = [
            ['name' => 'Mathématiques', 'slug' => 'mathematiques', 'icon' => '➕'],
            ['name' => 'Informatique', 'slug' => 'informatique', 'icon' => '💻'],
            ['name' => 'Langues', 'slug' => 'langues', 'icon' => '🗣️'],
            ['name' => 'Sciences', 'slug' => 'sciences', 'icon' => '🔬'],
            ['name' => 'Histoire', 'slug' => 'histoire', 'icon' => '📜'],
            ['name' => 'Arts', 'slug' => 'arts', 'icon' => '🎨'],
        ];
        
        foreach ($categoriesData as $catData) {
            Category::firstOrCreate(
                ['slug' => $catData['slug']],
                array_merge($catData, ['active' => true])
            );
        }
        
        // Créer des cours avec différents statuts
        $this->info('📖 Création des cours...');
        $categories = Category::all();
        $teachers = User::where('role', 'teacher')->get();
        
        if ($teachers->isEmpty()) {
            // Créer un enseignant si aucun n'existe
            $teachers = collect([User::create([
                'name' => 'Prof. Mohamed Diallo',
                'email' => 'prof.test@edutech.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'email_verified_at' => now(),
                'country' => 'Guinée',
            ])]);
        }
        
        $statuses = ['published', 'under_review', 'draft', 'rejected'];
        $statusCounts = [
            'published' => rand(15, 25),
            'under_review' => rand(3, 8),
            'draft' => rand(5, 10),
            'rejected' => rand(1, 3),
        ];
        
        foreach ($statuses as $status) {
            for ($i = 0; $i < $statusCounts[$status]; $i++) {
                Course::create([
                    'title' => fake()->sentence(rand(3, 6)),
                    'slug' => fake()->unique()->slug(),
                    'description' => fake()->paragraph(3),
                    'teacher_id' => $teachers->random()->id,
                    'category_id' => $categories->random()->id,
                    'level' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
                    'language' => 'fr',
                    'status' => $status,
                    'duration_hours' => rand(10, 100),
                    'published_at' => $status === 'published' ? now() : null,
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }
            
            $this->info("✅ {$statusCounts[$status]} cours créés avec le statut '{$status}'");
        }
        
        // Créer des inscriptions
        $this->info('🎓 Création des inscriptions...');
        $students = User::where('role', 'student')->get();
        $publishedCourses = Course::where('status', 'published')->get();
        
        if ($students->isNotEmpty() && $publishedCourses->isNotEmpty()) {
            foreach ($students->random(min(10, $students->count())) as $student) {
                foreach ($publishedCourses->random(rand(1, 3)) as $course) {
                    Enrollment::firstOrCreate([
                        'user_id' => $student->id,
                        'course_id' => $course->id,
                    ]);
                }
            }
            
            $this->info("✅ Inscriptions créées");
        }
        
        $this->info('');
        $this->info('✨ Données de test générées avec succès !');
        $this->info('');
        $this->table(
            ['Ressource', 'Total'],
            [
                ['Utilisateurs', User::count()],
                ['Cours', Course::count()],
                ['Catégories', Category::count()],
                ['Inscriptions', Enrollment::count()],
            ]
        );
        
        return 0;
    }
}
