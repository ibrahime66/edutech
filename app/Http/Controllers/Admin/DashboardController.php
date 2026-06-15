<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Course, Category, Enrollment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats principales
        $stats = [
            'total_users' => User::count(),
            'total_teachers' => User::where('role', 'teacher')->count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_courses' => Course::count(),
            'total_categories' => Category::count(),
            'pending_courses' => Course::where('status', 'under_review')->count(),
            'published_courses' => Course::where('status', 'published')->count(),
            'total_enrollments' => Enrollment::count(),
        ];
        
        // Cours en attente de validation
        $pendingCourses = Course::with(['teacher', 'category'])
            ->where('status', 'under_review')
            ->latest('updated_at')
            ->take(5)
            ->get();
        
        // Derniers utilisateurs inscrits
        $recentUsers = User::latest('created_at')
            ->take(5)
            ->get();
        
        // Statistiques pour graphiques
        // Utilisateurs inscrits par mois (6 derniers mois)
        $months = [];
        $userCounts = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthKey = $date->format('Y-m');
            $monthLabel = ucfirst($date->locale('fr')->isoFormat('MMM YYYY'));
            
            $count = User::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            
            $months[] = $monthLabel;
            $userCounts[] = $count;
        }
        
        $usersByMonth = [
            'labels' => $months,
            'data' => $userCounts
        ];
        
        // Cours par catégorie
        $coursesByCategory = Category::withCount('courses')
            ->having('courses_count', '>', 0)
            ->orderByDesc('courses_count')
            ->take(6)
            ->get();
        
        // Cours par statut
        $coursesByStatus = [
            'published' => Course::where('status', 'published')->count(),
            'under_review' => Course::where('status', 'under_review')->count(),
            'draft' => Course::where('status', 'draft')->count(),
            'rejected' => Course::where('status', 'rejected')->count(),
        ];
        
        return view('admin.dashboard', compact(
            'stats', 
            'pendingCourses', 
            'recentUsers', 
            'usersByMonth',
            'coursesByCategory',
            'coursesByStatus'
        ));
    }
}

