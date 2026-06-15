<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CourseController extends Controller
{
    /**
     * Display catalog of published courses.
     */
    public function index(Request $request)
    {
        $query = Course::with(['teacher', 'category'])
            ->where('status', 'published')
            ->withCount('enrollments');
        
        // Recherche full-text avancée
        if ($search = $request->input('search')) {
            // Utiliser FULLTEXT search si plus de 3 caractères
            if (strlen($search) >= 3) {
                $query->whereRaw(
                    'MATCH(title, description) AGAINST(? IN BOOLEAN MODE)',
                    [$search . '*']
                );
            } else {
                // Fallback pour recherche courte
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }
        }
        
        // Filtrer par catégorie
        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }
        
        // Filtrer par niveau
        if ($level = $request->input('level')) {
            $query->where('level', $level);
        }
        
        // Filtrer par langue
        if ($language = $request->input('language')) {
            $query->where('language', $language);
        }
        
        // Filtrer par durée
        if ($duration = $request->input('duration')) {
            switch ($duration) {
                case '0-5':
                    $query->where('duration_hours', '<=', 5);
                    break;
                case '5-10':
                    $query->whereBetween('duration_hours', [5, 10]);
                    break;
                case '10-20':
                    $query->whereBetween('duration_hours', [10, 20]);
                    break;
                case '20+':
                    $query->where('duration_hours', '>=', 20);
                    break;
            }
        }
        
        // Tri
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'popular':
                $query->orderBy('enrollments_count', 'desc');
                break;
            case 'oldest':
                $query->oldest('published_at');
                break;
            case 'shortest':
                $query->orderBy('duration_hours', 'asc');
                break;
            case 'longest':
                $query->orderBy('duration_hours', 'desc');
                break;
            default:
                $query->latest('published_at');
                break;
        }
        
        $courses = $query->paginate(12);
        
        // Charger les catégories pour les filtres — mises en cache 10 min
        $categories = Cache::remember('categories.active.roots', 600, function () {
            return Category::where('active', true)
                ->whereNull('parent_id')
                ->with('children')
                ->get();
        });
        
        return view('student.courses.index', compact('courses', 'categories'));
    }
    
    /**
     * API endpoint for course autocomplete.
     */
    public function autocomplete(Request $request)
    {
        $search = $request->input('q', '');
        
        if (strlen($search) < 2) {
            return response()->json([]);
        }
        
        $courses = Course::where('status', 'published')
            ->where(function($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->select('id', 'title', 'slug')
            ->limit(10)
            ->get()
            ->map(function($course) {
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'url' => route('student.courses.show', $course),
                ];
            });
        
        return response()->json($courses);
    }
    
    /**
     * Display course details.
     */
    public function show(Course $course)
    {
        // Vérifier que le cours est publié (sauf si déjà inscrit)
        $enrollment = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();
        
        if ($course->status !== 'published' && !$enrollment) {
            abort(404, 'Ce cours n\'est pas disponible.');
        }

        // Incrémenter le compteur de vues (uniquement pour les cours publiés)
        if ($course->status === 'published') {
            $course->increment('views_count');
        }

        // Charger les relations
        $course->load([
            'teacher',
            'category',
            'modules.lessons' => function($query) {
                $query->orderBy('order_index');
            }
        ]);
        
        // Vérifier si l'utilisateur est inscrit
        $isEnrolled = (bool) $enrollment;
        
        // Calculer la progression si inscrit
        $progressPercentage = 0;
        if ($isEnrolled) {
            $totalLessons = $course->modules->sum(fn($m) => $m->lessons->count());
            
            if ($totalLessons > 0) {
                $completedLessons = \App\Models\ProgressRecord::where('user_id', auth()->id())
                    ->whereIn('lesson_id', function($query) use ($course) {
                        $query->select('lessons.id')
                            ->from('lessons')
                            ->join('modules', 'lessons.module_id', '=', 'modules.id')
                            ->where('modules.course_id', $course->id);
                    })
                    ->where('completed', true)
                    ->count();
                
                $progressPercentage = round(($completedLessons / $totalLessons) * 100, 1);
            }
        }
        
        // Compter le total de leçons
        $totalLessons = $course->modules->sum(fn($m) => $m->lessons->count());
        
        // Compter le nombre d'étudiants
        $studentsCount = $course->enrollments()->count();
        
        return view('student.courses.show', compact(
            'course',
            'isEnrolled',
            'progressPercentage',
            'totalLessons',
            'studentsCount'
        ));
    }
}
