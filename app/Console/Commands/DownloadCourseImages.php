<?php

namespace App\Console\Commands;

use App\Models\Course;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DownloadCourseImages extends Command
{
    protected $signature   = 'courses:download-images';
    protected $description = 'Télécharge les thumbnails Unsplash des cours en local';

    public function handle(): int
    {
        $courses = Course::whereNotNull('thumbnail')
            ->where('thumbnail', 'like', 'http%')
            ->get();

        if ($courses->isEmpty()) {
            $this->info('Aucun cours avec une URL externe trouvé.');
            return 0;
        }

        $this->info("Téléchargement de {$courses->count()} images...");
        $bar = $this->output->createProgressBar($courses->count());
        $bar->start();

        Storage::disk('public')->makeDirectory('courses/thumbnails');

        foreach ($courses as $course) {
            try {
                // Désactiver vérification SSL pour environnement local
                $response = Http::withOptions(['verify' => false])->timeout(20)->get($course->thumbnail);

                if ($response->successful()) {
                    $filename = 'courses/thumbnails/course-' . $course->id . '.jpg';
                    Storage::disk('public')->put($filename, $response->body());
                    $course->update(['thumbnail' => $filename]);
                } else {
                    $this->generatePlaceholder($course);
                }
            } catch (\Exception $e) {
                // Générer un placeholder SVG si le téléchargement échoue
                $this->generatePlaceholder($course);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info('✅ Images traitées et chemins mis à jour en base.');

        return 0;
    }

    private function generatePlaceholder(Course $course): void
    {
        // Palette de couleurs selon l'index du cours
        $gradients = [
            ['#4f46e5', '#7c3aed'], // indigo → violet
            ['#0ea5e9', '#2563eb'], // sky → blue
            ['#10b981', '#059669'], // emerald
            ['#f59e0b', '#d97706'], // amber
            ['#ef4444', '#dc2626'], // red
            ['#8b5cf6', '#6d28d9'], // violet → purple
            ['#06b6d4', '#0284c7'], // cyan → blue
            ['#ec4899', '#db2777'], // pink
            ['#14b8a6', '#0d9488'], // teal
            ['#f97316', '#ea580c'], // orange
        ];

        $idx      = ($course->id - 1) % count($gradients);
        $color1   = $gradients[$idx][0];
        $color2   = $gradients[$idx][1];
        $initials = mb_strtoupper(mb_substr($course->title, 0, 2));

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450">
  <defs>
    <linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:{$color1}"/>
      <stop offset="100%" style="stop-color:{$color2}"/>
    </linearGradient>
    <pattern id="p" width="40" height="40" patternUnits="userSpaceOnUse">
      <path d="M0 40L40 0" stroke="rgba(255,255,255,0.07)" stroke-width="1" fill="none"/>
    </pattern>
  </defs>
  <rect width="800" height="450" fill="url(#g)"/>
  <rect width="800" height="450" fill="url(#p)"/>
  <circle cx="400" cy="195" r="70" fill="rgba(255,255,255,0.15)"/>
  <text x="400" y="215" font-family="Arial,sans-serif" font-size="52" font-weight="bold"
        fill="white" text-anchor="middle" dominant-baseline="middle">{$initials}</text>
  <text x="400" y="320" font-family="Arial,sans-serif" font-size="18" font-weight="600"
        fill="rgba(255,255,255,0.9)" text-anchor="middle"
        style="max-width:600px">{$this->truncate($course->title, 45)}</text>
  <text x="400" y="355" font-family="Arial,sans-serif" font-size="14"
        fill="rgba(255,255,255,0.6)" text-anchor="middle">EduTech</text>
</svg>
SVG;

        $filename = 'courses/thumbnails/course-' . $course->id . '.svg';
        Storage::disk('public')->put($filename, $svg);
        $course->update(['thumbnail' => $filename]);
    }

    private function truncate(string $str, int $max): string
    {
        return mb_strlen($str) > $max ? mb_substr($str, 0, $max) . '…' : $str;
    }
}
