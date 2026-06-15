<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\ProgressRecord;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:teacher']);
    }
    
    /**
     * Statistiques générales de l'enseignant
     */
    public function index()
    {
        $teacher = auth()->user();
        
        // Récupérer tous les cours de l'enseignant
        $courses = Course::where('teacher_id', $teacher->id)
            ->with(['modules.lessons', 'enrollments.user'])
            ->get();
        
        // Statistiques globales
        $globalStats = [
            'total_courses' => $courses->count(),
            'published_courses' => $courses->where('status', 'published')->count(),
            'total_students' => Enrollment::whereIn('course_id', $courses->pluck('id'))->distinct('user_id')->count('user_id'),
            'total_enrollments' => Enrollment::whereIn('course_id', $courses->pluck('id'))->count(),
            'average_completion' => $this->calculateAverageCompletion($courses),
        ];
        
        // Progression par cours
        $coursesStats = $courses->map(function ($course) {
            $totalLessons = $course->modules->sum(fn($m) => $m->lessons->count());
            $enrollments = $course->enrollments;
            
            if ($enrollments->count() === 0) {
                return [
                    'course' => $course,
                    'total_students' => 0,
                    'average_progress' => 0,
                    'completed_students' => 0,
                ];
            }
            
            $progressData = $enrollments->map(function ($enrollment) use ($course, $totalLessons) {
                if ($totalLessons === 0) {
                    return 0;
                }
                
                $lessonIds = $course->modules->pluck('lessons')->flatten()->pluck('id');
                $completedLessons = ProgressRecord::where('user_id', $enrollment->user_id)
                    ->whereIn('lesson_id', $lessonIds)
                    ->where('completed', true)
                    ->count();
                
                return ($completedLessons / $totalLessons) * 100;
            });
            
            return [
                'course' => $course,
                'total_students' => $enrollments->count(),
                'average_progress' => round($progressData->avg(), 1),
                'completed_students' => $progressData->filter(fn($p) => $p >= 100)->count(),
            ];
        });
        
        // Top 5 étudiants les plus actifs
        $topStudents = $this->getTopStudents($courses);
        
        // Données pour les graphiques
        $chartData = [
            // Inscriptions par mois (6 derniers mois)
            'monthly_enrollments' => $this->getMonthlyEnrollments($courses),
            
            // Progression par cours (top 5)
            'courses_progress' => $coursesStats->sortByDesc('average_progress')
                ->take(5)
                ->map(fn($cs) => [
                    'name' => $cs['course']->title,
                    'progress' => $cs['average_progress'],
                    'students' => $cs['total_students'],
                ]),
        ];
        
        return view('teacher.statistics.index', compact(
            'globalStats',
            'coursesStats',
            'topStudents',
            'chartData'
        ));
    }
    
    /**
     * Détails des statistiques pour un cours spécifique
     */
    public function show(Course $course)
    {
        $this->authorize('view', $course);
        
        $course->load(['modules.lessons', 'enrollments.user']);
        
        $totalLessons = $course->modules->sum(fn($m) => $m->lessons->count());
        
        // Progression de chaque étudiant
        $studentsProgress = $course->enrollments->map(function ($enrollment) use ($course, $totalLessons) {
            $student = $enrollment->user;
            $lessonIds = $course->modules->pluck('lessons')->flatten()->pluck('id');
            
            if ($totalLessons === 0) {
                return [
                    'student' => $student,
                    'enrollment_date' => $enrollment->created_at,
                    'completed_lessons' => 0,
                    'total_lessons' => 0,
                    'progress_percentage' => 0,
                    'time_spent' => 0,
                    'last_activity' => null,
                ];
            }
            
            $completedLessons = ProgressRecord::where('user_id', $student->id)
                ->whereIn('lesson_id', $lessonIds)
                ->where('completed', true)
                ->count();
            
            $timeSpent = ProgressRecord::where('user_id', $student->id)
                ->whereIn('lesson_id', $lessonIds)
                ->sum('watch_duration_seconds');
            
            $lastActivity = ProgressRecord::where('user_id', $student->id)
                ->whereIn('lesson_id', $lessonIds)
                ->latest('last_accessed_at')
                ->first();
            
            return [
                'student' => $student,
                'enrollment_date' => $enrollment->created_at,
                'completed_lessons' => $completedLessons,
                'total_lessons' => $totalLessons,
                'progress_percentage' => round(($completedLessons / $totalLessons) * 100, 1),
                'time_spent' => $timeSpent,
                'last_activity' => $lastActivity?->last_accessed_at,
            ];
        })->sortByDesc('progress_percentage');
        
        // Statistiques du cours
        $courseStats = [
            'total_students' => $studentsProgress->count(),
            'active_students' => $studentsProgress->filter(fn($sp) => $sp['progress_percentage'] > 0)->count(),
            'completed_students' => $studentsProgress->filter(fn($sp) => $sp['progress_percentage'] >= 100)->count(),
            'average_progress' => $studentsProgress->count() > 0 
                ? round($studentsProgress->avg('progress_percentage'), 1) 
                : 0,
            'total_time_spent' => $studentsProgress->sum('time_spent'),
        ];
        
        return view('teacher.statistics.show', compact(
            'course',
            'studentsProgress',
            'courseStats'
        ));
    }
    
    /**
     * Calculer la progression moyenne globale
     */
    private function calculateAverageCompletion($courses)
    {
        $allProgress = [];
        
        foreach ($courses as $course) {
            $totalLessons = $course->modules->sum(fn($m) => $m->lessons->count());
            
            if ($totalLessons === 0) {
                continue;
            }
            
            foreach ($course->enrollments as $enrollment) {
                $lessonIds = $course->modules->pluck('lessons')->flatten()->pluck('id');
                $completedLessons = ProgressRecord::where('user_id', $enrollment->user_id)
                    ->whereIn('lesson_id', $lessonIds)
                    ->where('completed', true)
                    ->count();
                
                $allProgress[] = ($completedLessons / $totalLessons) * 100;
            }
        }
        
        return count($allProgress) > 0 ? round(array_sum($allProgress) / count($allProgress), 1) : 0;
    }
    
    /**
     * Top 5 étudiants les plus actifs
     */
    private function getTopStudents($courses)
    {
        $courseIds = $courses->pluck('id');
        $lessonIds = $courses->pluck('modules')->flatten()->pluck('lessons')->flatten()->pluck('id');
        
        return ProgressRecord::whereIn('lesson_id', $lessonIds)
            ->select('user_id', DB::raw('COUNT(*) as completed_count'), DB::raw('SUM(watch_duration_seconds) as total_time'))
            ->where('completed', true)
            ->groupBy('user_id')
            ->orderByDesc('completed_count')
            ->limit(5)
            ->with('user')
            ->get()
            ->map(fn($record) => [
                'user' => $record->user,
                'completed_lessons' => $record->completed_count,
                'total_time' => $record->total_time,
            ]);
    }
    
    /**
     * Inscriptions par mois (6 derniers mois)
     */
    private function getMonthlyEnrollments($courses)
    {
        $courseIds = $courses->pluck('id');
        $startDate = now()->subMonths(5)->startOfMonth();
        
        $monthlyData = Enrollment::whereIn('course_id', $courseIds)
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');
        
        // Remplir les mois manquants
        $result = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $key = $month->format('Y-m');
            $result[] = [
                'month' => $month->format('M Y'),
                'count' => $monthlyData->get($key)->count ?? 0,
            ];
        }
        
        return collect($result);
    }
}
