<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use App\Services\CoursePublishService;
use Illuminate\Http\Request;

class CourseReviewController extends Controller
{
    public function __construct(
        private CoursePublishService $publishService
    ) {
        $this->middleware(['auth', 'role:admin']);
    }
    
    /**
     * Liste des cours en attente de validation
     */
    public function index()
    {
        $pendingCourses = Course::with(['teacher', 'category', 'modules.lessons'])
            ->where('status', 'under_review')
            ->latest('updated_at')
            ->paginate(15);
        
        $stats = [
            'pending' => Course::where('status', 'under_review')->count(),
            'approved_today' => Course::where('status', 'published')
                ->whereDate('published_at', today())
                ->count(),
            'rejected_today' => Course::where('status', 'rejected')
                ->whereDate('updated_at', today())
                ->count(),
        ];
        
        return view('admin.courses.index', compact('pendingCourses', 'stats'));
    }
    
    /**
     * Page de review détaillée d'un cours
     */
    public function review(Course $course)
    {
        // Vérifier que le cours est bien en attente
        if ($course->status !== 'under_review') {
            return redirect()->route('admin.courses.index')
                ->with('error', 'Ce cours n\'est pas en attente de validation');
        }
        
        // Charger toutes les relations nécessaires
        $course->load([
            'teacher',
            'category',
            'modules.lessons' => function($query) {
                $query->orderBy('order_index');
            }
        ]);
        
        // Calculer des statistiques
        $stats = [
            'total_modules' => $course->modules->count(),
            'total_lessons' => $course->modules->sum(fn($m) => $m->lessons->count()),
            'total_duration' => $course->modules->sum('duration_minutes'),
            'video_lessons' => 0,
            'pdf_lessons' => 0,
            'text_lessons' => 0,
            'link_lessons' => 0,
        ];
        
        foreach ($course->modules as $module) {
            foreach ($module->lessons as $lesson) {
                $stats[$lesson->content_type . '_lessons']++;
            }
        }
        
        // Vérifier les critères de qualité
        $qualityChecks = [
            'has_thumbnail' => !empty($course->thumbnail),
            'has_description' => strlen($course->description) >= 100,
            'has_category' => !empty($course->category_id),
            'has_level' => !empty($course->level),
            'min_modules' => $course->modules->count() >= 1,
            'min_lessons' => $stats['total_lessons'] >= 2,
            'has_duration' => !empty($course->duration_hours),
        ];
        
        $qualityScore = round((count(array_filter($qualityChecks)) / count($qualityChecks)) * 100);
        
        return view('admin.courses.review', compact('course', 'stats', 'qualityChecks', 'qualityScore'));
    }

    /**
     * Afficher une leçon en lecture seule pour l'admin (aucune progression enregistrée).
     */
    public function lesson(Course $course, Module $module, Lesson $lesson)
    {
        if ($lesson->module_id !== $module->id || $module->course_id !== $course->id) {
            abort(404);
        }

        $course->load([
            'modules'         => fn ($q) => $q->orderBy('order_index'),
            'modules.lessons' => fn ($q) => $q->orderBy('order_index'),
        ]);

        $navigation = $this->buildNavigation($course, $lesson);

        $backUrl   = $course->status === 'under_review'
            ? route('admin.courses.review', $course)
            : route('admin.courses.index');
        $backLabel = $course->status === 'under_review'
            ? "Retour à l'examen"
            : 'Retour aux cours';

        return view('shared.lesson-viewer', [
            'course'     => $course,
            'module'     => $module,
            'lesson'     => $lesson,
            'navigation' => $navigation,
            'viewerRole' => 'admin',
            'backUrl'    => $backUrl,
            'backLabel'  => $backLabel,
        ]);
    }

    private function buildNavigation(Course $course, Lesson $lesson): array
    {
        $all = collect();
        foreach ($course->modules as $mod) {
            foreach ($mod->lessons as $les) {
                $all->push(['module' => $mod, 'lesson' => $les]);
            }
        }
        $idx = $all->search(fn ($item) => $item['lesson']->id === $lesson->id);

        return [
            'prev'          => $idx > 0 ? $all[$idx - 1] : null,
            'next'          => $idx !== false && $idx < $all->count() - 1 ? $all[$idx + 1] : null,
            'current_index' => ($idx !== false ? $idx : 0) + 1,
            'total'         => $all->count(),
        ];
    }

    /**
     * Approuver un cours
     */
    public function approve(Course $course)
    {
        try {
            $this->publishService->approve($course);
            
            return redirect()->route('admin.courses.index')
                ->with('success', "Le cours \"{$course->title}\" a été approuvé et publié !");
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'approbation : ' . $e->getMessage());
        }
    }
    
    /**
     * Rejeter un cours avec raison
     */
    public function reject(Request $request, Course $course)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10|max:1000',
        ], [
            'rejection_reason.required' => 'Veuillez indiquer la raison du rejet',
            'rejection_reason.min' => 'La raison doit contenir au moins 10 caractères',
            'rejection_reason.max' => 'La raison ne peut pas dépasser 1000 caractères',
        ]);
        
        try {
            $this->publishService->reject($course, $validated['rejection_reason']);
            
            return redirect()->route('admin.courses.index')
                ->with('success', "Le cours \"{$course->title}\" a été rejeté. L'enseignant a été notifié.");
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du rejet : ' . $e->getMessage());
        }
    }
    
    /**
     * Historique de tous les cours (published, rejected, draft)
     */
    public function history(Request $request)
    {
        $query = Course::with(['teacher', 'category'])
            ->whereIn('status', ['published', 'rejected', 'draft']);
        
        // Filtre par statut
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        
        // Filtre par enseignant
        if ($teacherId = $request->input('teacher_id')) {
            $query->where('teacher_id', $teacherId);
        }
        
        $courses = $query->latest('updated_at')->paginate(20);
        
        return view('admin.courses.history', compact('courses'));
    }
}
