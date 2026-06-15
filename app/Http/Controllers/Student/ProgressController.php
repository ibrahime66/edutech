<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ProgressRecord;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    
    /**
     * Dashboard de progression de l'étudiant
     */
    public function index()
    {
        $user = auth()->user();
        
        // Récupérer tous les cours inscrits avec leurs modules et leçons
        $enrolledCourses = $user->enrolledCourses()
            ->with(['modules.lessons', 'teacher', 'category'])
            ->get();
        
        // Calculer la progression pour chaque cours
        $coursesProgress = $enrolledCourses->map(function ($course) use ($user) {
            $allLessons   = $course->modules->pluck('lessons')->flatten();
            $totalLessons = $allLessons->count();
            
            if ($totalLessons === 0) {
                return [
                    'course'              => $course,
                    'total_lessons'       => 0,
                    'completed_lessons'   => 0,
                    'progress_percentage' => 0,
                    'time_spent'          => 0,
                ];
            }
            
            $lessonIds = $allLessons->pluck('id');

            // Leçons complétées par cet étudiant
            $completedLessonIds = ProgressRecord::where('user_id', $user->id)
                ->whereIn('lesson_id', $lessonIds)
                ->where('completed', true)
                ->pluck('lesson_id');

            $completedLessons = $completedLessonIds->count();

            // ── Calcul du temps passé ─────────────────────────────────────────
            // Priorité 1 : watch_duration_seconds accumulé (AJAX tracker)
            $watchedSeconds = ProgressRecord::where('user_id', $user->id)
                ->whereIn('lesson_id', $lessonIds)
                ->sum('watch_duration_seconds');

            // Priorité 2 : si pas encore de données AJAX, estimer via
            //              duration_minutes des leçons complétées
            if ($watchedSeconds <= 0 && $completedLessons > 0) {
                $watchedSeconds = $allLessons
                    ->whereIn('id', $completedLessonIds->toArray())
                    ->sum(fn($l) => ($l->duration_minutes ?? 0) * 60);
            }

            $progressPercentage = round(($completedLessons / $totalLessons) * 100, 1);
            
            return [
                'course'              => $course,
                'total_lessons'       => $totalLessons,
                'completed_lessons'   => $completedLessons,
                'progress_percentage' => $progressPercentage,
                'time_spent'          => $watchedSeconds,
            ];
        });
        
        // Statistiques globales
        $globalStats = [
            'total_courses' => $enrolledCourses->count(),
            'completed_courses' => $coursesProgress->where('progress_percentage', 100)->count(),
            'in_progress_courses' => $coursesProgress->where('progress_percentage', '>', 0)->where('progress_percentage', '<', 100)->count(),
            'not_started_courses' => $coursesProgress->where('progress_percentage', 0)->count(),
            'total_lessons_completed' => $coursesProgress->sum('completed_lessons'),
            'total_time_spent' => $coursesProgress->sum('time_spent'),
            'total_time_spent_formatted' => $this->formatDuration($coursesProgress->sum('time_spent')),
            'average_progress' => $enrolledCourses->count() > 0 
                ? round($coursesProgress->avg('progress_percentage'), 1) 
                : 0,
        ];
        
        // Données pour les graphiques
        $chartData = [
            // Progression par cours (pour graphique en barres)
            'courses' => $coursesProgress->map(fn($cp) => [
                'name' => $cp['course']->title,
                'progress' => $cp['progress_percentage'],
            ])->take(5), // Top 5 cours
            
            // Progression dans le temps (derniers 7 jours)
            'daily_progress' => $this->getDailyProgress($user),
            
            // Répartition des cours par statut (pour graphique en donut)
            'status_distribution' => [
                'completed' => $globalStats['completed_courses'],
                'in_progress' => $globalStats['in_progress_courses'],
                'not_started' => $globalStats['not_started_courses'],
            ],
        ];
        
        return view('student.progress.index', compact(
            'coursesProgress',
            'globalStats',
            'chartData'
        ));
    }
    
    /**
     * Progression quotidienne des 7 derniers jours
     */
    private function getDailyProgress($user)
    {
        $startDate = now()->subDays(6)->startOfDay();
        
        $dailyData = ProgressRecord::where('user_id', $user->id)
            ->where('updated_at', '>=', $startDate)
            ->selectRaw('DATE(updated_at) as date, COUNT(*) as lessons_completed')
            ->where('completed', true)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');
        
        // Remplir les jours manquants avec 0
        $result = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $result[] = [
                'date' => now()->subDays($i)->format('d/m'),
                'count' => $dailyData->get($date)->lessons_completed ?? 0,
            ];
        }
        
        return collect($result); // Convertir en collection Laravel
    }
    
    /**
     * Formater la durée en heures/minutes
     */
    private function formatDuration(int $seconds): string
    {
        if ($seconds <= 0) {
            return '–';
        }

        $hours   = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}min";
        }

        if ($hours > 0) {
            return "{$hours}h";
        }

        if ($minutes > 0) {
            return "{$minutes} min";
        }

        return '< 1 min';
    }
}
