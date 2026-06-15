<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Notifications\StudentEnrolled;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:student']);
    }

    /**
     * Enroll in a course.
     */
    public function enroll(Course $course)
    {
        // Vérifier que le cours est publié
        if ($course->status !== 'published') {
            return back()->with('error', 'Ce cours n\'est pas disponible pour le moment.');
        }
        
        // Vérifier si déjà inscrit
        $existingEnrollment = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();
        
        if ($existingEnrollment) {
            return back()->with('info', 'Vous êtes déjà inscrit à ce cours.');
        }
        
        // Créer l'inscription
        $enrollment = Enrollment::create([
            'user_id'     => auth()->id(),
            'course_id'   => $course->id,
            'enrolled_at' => now(),
        ]);

        // Notifier l'enseignant
        $course->teacher->notify(new StudentEnrolled($enrollment));

        return redirect()->route('student.courses.show', $course)
            ->with('success', 'Inscription réussie ! Vous pouvez maintenant commencer le cours.');
    }
    
    /**
     * Unenroll from a course.
     */
    public function unenroll(Course $course)
    {
        $enrollment = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();
        
        if (!$enrollment) {
            return back()->with('error', 'Vous n\'êtes pas inscrit à ce cours.');
        }
        
        // Empêcher la désinscription si cours complété
        if ($enrollment->completed_at) {
            return back()->with('error', 'Impossible de se désinscrire d\'un cours déjà complété.');
        }
        
        $enrollment->delete();
        
        return redirect()->route('student.courses.index')
            ->with('success', 'Désinscription réussie.');
    }
    
    /**
     * Show enrolled courses.
     */
    public function index()
    {
        $enrollments = Enrollment::with(['course.teacher', 'course.modules.lessons'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);
        
        // Calculer la progression pour chaque cours
        $enrollments->getCollection()->transform(function ($enrollment) {
            $course = $enrollment->course;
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
                
                $enrollment->progress_percentage = round(($completedLessons / $totalLessons) * 100, 1);
            } else {
                $enrollment->progress_percentage = 0;
            }
            
            return $enrollment;
        });
        
        return view('student.enrollments.index', compact('enrollments'));
    }
    
    /**
     * Show a specific enrolled course — redirige vers la page du cours.
     */
    public function show(Course $course)
    {
        // Vérifier que l'étudiant est bien inscrit à ce cours
        $enrollment = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return redirect()->route('student.courses.show', $course)
                ->with('info', 'Vous n\'êtes pas encore inscrit à ce cours.');
        }

        // Trouver la première leçon non complétée pour reprendre où l'étudiant s'est arrêté
        $firstIncompleteLesson = null;
        foreach ($course->modules()->with('lessons')->orderBy('order_index')->get() as $module) {
            foreach ($module->lessons->sortBy('order_index') as $lesson) {
                $completed = \App\Models\ProgressRecord::where('user_id', auth()->id())
                    ->where('lesson_id', $lesson->id)
                    ->where('completed', true)
                    ->exists();
                if (!$completed) {
                    $firstIncompleteLesson = ['module' => $module, 'lesson' => $lesson];
                    break 2;
                }
            }
        }

        // Si une leçon non complétée existe, y rediriger directement
        if ($firstIncompleteLesson) {
            return redirect()->route('student.lessons.show', [
                $course,
                $firstIncompleteLesson['module'],
                $firstIncompleteLesson['lesson'],
            ]);
        }

        // Sinon (cours terminé), rediriger vers la page du cours
        return redirect()->route('student.courses.show', $course);
    }
}
