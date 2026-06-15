<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Course, Enrollment, ProgressRecord};
use App\Services\ProgressService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private ProgressService $progressService) {}

    public function index()
    {
        $enrollments = Enrollment::where('user_id', auth()->id())
            ->with(['course.modules.lessons'])
            ->latest('enrolled_at')
            ->get();

        // Calculer la progression pour chaque inscription (batch, pas N+1)
        $allLessonIds = $enrollments->flatMap(
            fn($e) => $e->course->modules->flatMap(fn($m) => $m->lessons->pluck('id'))
        )->unique()->values();

        $completedByLesson = ProgressRecord::where('user_id', auth()->id())
            ->whereIn('lesson_id', $allLessonIds)
            ->where('completed', true)
            ->pluck('lesson_id')
            ->flip(); // set pour lookup O(1)

        $enrollments = $enrollments->map(function ($enrollment) use ($completedByLesson) {
            $lessons    = $enrollment->course->modules->flatMap(fn($m) => $m->lessons);
            $total      = $lessons->count();
            $completed  = $lessons->filter(fn($l) => $completedByLesson->has($l->id))->count();
            $enrollment->progress_percentage = $total > 0 ? round(($completed / $total) * 100) : 0;
            return $enrollment;
        });

        $stats = [
            'total_enrollments' => $enrollments->count(),
            'completed_courses' => $enrollments->whereNotNull('completed_at')->count(),
            'in_progress'       => $enrollments->where('progress_percentage', '>', 0)
                                               ->whereNull('completed_at')->count(),
        ];

        $available_courses = Course::published()
            ->with(['category', 'teacher'])
            ->latest()
            ->take(6)
            ->get();

        return view('student.dashboard', compact('stats', 'enrollments', 'available_courses'));
    }
}
