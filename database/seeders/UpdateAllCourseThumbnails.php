<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class UpdateAllCourseThumbnails extends Seeder
{
    /**
     * Collection d'images Unsplash pour différents types de cours
     */
    private array $thumbnails = [
        // Développement & Programmation
        'https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=800&h=450&fit=crop', // Code laptop
        'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&h=450&fit=crop', // Code screen
        'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=800&h=450&fit=crop', // Developer
        'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=450&fit=crop', // Coding
        'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800&h=450&fit=crop', // Development
        'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=450&fit=crop', // Programming
        'https://images.unsplash.com/photo-1488590528505-98d2b5aba04b?w=800&h=450&fit=crop', // Tech
        'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&h=450&fit=crop', // Code editor
        
        // Data Science & Analytics
        'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&h=450&fit=crop', // Analytics
        'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&h=450&fit=crop', // Data viz
        'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&h=450&fit=crop', // Charts
        'https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?w=800&h=450&fit=crop', // Graphs
        'https://images.unsplash.com/photo-1543286386-713bdd548da4?w=800&h=450&fit=crop', // Data analysis
        
        // Design & Créativité
        'https://images.unsplash.com/photo-1626785774625-ddcddc3445e9?w=800&h=450&fit=crop', // Design colors
        'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=800&h=450&fit=crop', // Graphic design
        'https://images.unsplash.com/photo-1609921212029-bb5a28e60960?w=800&h=450&fit=crop', // Creative
        'https://images.unsplash.com/photo-1572044162444-ad60f128bdea?w=800&h=450&fit=crop', // Design tools
        'https://images.unsplash.com/photo-1558655146-d09347e92766?w=800&h=450&fit=crop', // UI/UX
        
        // Business & Marketing
        'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=800&h=450&fit=crop', // Business team
        'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800&h=450&fit=crop', // Business
        'https://images.unsplash.com/photo-1553729459-efe14ef6055d?w=800&h=450&fit=crop', // Marketing
        'https://images.unsplash.com/photo-1432888622747-4eb9a8f2c293?w=800&h=450&fit=crop', // Strategy
        'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=450&fit=crop', // Team meeting
        
        // Education & Learning
        'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&h=450&fit=crop', // Books
        'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800&h=450&fit=crop', // Learning
        'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&h=450&fit=crop', // Education
        'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=800&h=450&fit=crop', // Study
        'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=800&h=450&fit=crop', // Books stack
        
        // Science & Research
        'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=800&h=450&fit=crop', // Science
        'https://images.unsplash.com/photo-1507413245164-6160d8298b31?w=800&h=450&fit=crop', // Research
        'https://images.unsplash.com/photo-1453847668862-487637052f8a?w=800&h=450&fit=crop', // Lab
        
        // Photography & Media
        'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=800&h=450&fit=crop', // Camera
        'https://images.unsplash.com/photo-1502982899975-b4fbfe63f7e0?w=800&h=450&fit=crop', // Photography
        'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?w=800&h=450&fit=crop', // Video
        
        // Health & Wellness
        'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&h=450&fit=crop', // Health
        'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=450&fit=crop', // Fitness
        
        // Finance & Economics
        'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?w=800&h=450&fit=crop', // Finance
        'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=800&h=450&fit=crop', // Money
        
        // General
        'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800&h=450&fit=crop', // Workspace
        'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=800&h=450&fit=crop', // Desk
        'https://images.unsplash.com/photo-1487058792275-0ad4aaf24ca7?w=800&h=450&fit=crop', // Office
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🖼️  Mise à jour des thumbnails pour tous les cours...');
        
        $courses = Course::all();
        $totalCourses = $courses->count();
        $updated = 0;
        
        foreach ($courses as $index => $course) {
            // Si le cours a déjà une thumbnail valide (URL externe), on la garde
            if ($course->thumbnail && filter_var($course->thumbnail, FILTER_VALIDATE_URL)) {
                $this->command->info("  ✓ Cours #{$course->id} a déjà une image valide");
                continue;
            }
            
            // Attribuer une image aléatoire depuis notre collection
            $randomThumbnail = $this->thumbnails[array_rand($this->thumbnails)];
            
            $course->update([
                'thumbnail' => $randomThumbnail
            ]);
            
            $updated++;
            $this->command->info("  ✓ Cours #{$course->id}: {$course->title}");
        }
        
        $this->command->newLine();
        $this->command->info("✅ {$updated}/{$totalCourses} cours mis à jour avec des images");
        $this->command->info("📊 " . ($totalCourses - $updated) . " cours avaient déjà des images valides");
    }
}
