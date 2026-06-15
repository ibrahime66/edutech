<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display teacher dashboard with statistics.
     */
    public function index()
    {
        $teacherId = auth()->id();
        
        // Statistiques globales
        $stats = [
            'total_courses' => Course::where('teacher_id', $teacherId)->count(),
            'published_courses' => Course::where('teacher_id', $teacherId)->where('status', 'published')->count(),
            'draft_courses' => Course::where('teacher_id', $teacherId)->where('status', 'draft')->count(),
            'pending_courses' => Course::where('teacher_id', $teacherId)->where('status', 'under_review')->count(),
            'total_students' => Enrollment::whereIn('course_id', function($query) use ($teacherId) {
                $query->select('id')
                    ->from('courses')
                    ->where('teacher_id', $teacherId);
            })->distinct('user_id')->count('user_id'),
            'total_enrollments' => Enrollment::whereIn('course_id', function($query) use ($teacherId) {
                $query->select('id')
                    ->from('courses')
                    ->where('teacher_id', $teacherId);
            })->count(),
        ];
        
        // Cours récents
        $recentCourses = Course::where('teacher_id', $teacherId)
            ->with('category')
            ->withCount(['modules', 'enrollments'])
            ->latest()
            ->take(5)
            ->get();
        
        // Inscriptions récentes aux cours de l'enseignant
        $recentEnrollments = Enrollment::whereIn('course_id', function($query) use ($teacherId) {
                $query->select('id')
                    ->from('courses')
                    ->where('teacher_id', $teacherId);
            })
            ->with(['user', 'course'])
            ->orderBy('enrolled_at', 'desc')
            ->take(10)
            ->get();
        
        // Cours par statut (pour graphique)
        $coursesByStatus = [
            'draft' => Course::where('teacher_id', $teacherId)->where('status', 'draft')->count(),
            'under_review' => Course::where('teacher_id', $teacherId)->where('status', 'under_review')->count(),
            'published' => Course::where('teacher_id', $teacherId)->where('status', 'published')->count(),
            'rejected' => Course::where('teacher_id', $teacherId)->where('status', 'rejected')->count(),
        ];
        
        // Inscriptions par mois (6 derniers mois)
        $enrollmentsByMonth = Enrollment::whereIn('course_id', function($query) use ($teacherId) {
                $query->select('id')
                    ->from('courses')
                    ->where('teacher_id', $teacherId);
            })
            ->where('enrolled_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('DATE_FORMAT(enrolled_at, "%b %Y") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('month')
            ->orderBy(DB::raw('MIN(enrolled_at)'))
            ->pluck('count', 'month')
            ->toArray();
        
        return view('teacher.dashboard', compact(
            'stats',
            'recentCourses',
            'recentEnrollments',
            'coursesByStatus',
            'enrollmentsByMonth'
        ));
    }
}

