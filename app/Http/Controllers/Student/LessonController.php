<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Course, Module, Lesson, ProgressRecord, Enrollment};
use App\Services\ProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LessonController extends Controller
{
    public function __construct(private ProgressService $progressService)
    {
        $this->middleware(['auth']);
    }
    
    /**
     * Afficher une leçon
     */
    public function show(Course $course, Module $module, Lesson $lesson)
    {
        // Vérifier que l'étudiant est inscrit au cours
        $enrollment = auth()->user()->enrollments()
            ->where('course_id', $course->id)
            ->first();
        
        if (!$enrollment && !$lesson->is_free) {
            return redirect()->route('student.courses.show', $course)
                ->with('error', 'Vous devez être inscrit à ce cours pour accéder à cette leçon');
        }
        
        // Vérifier que la leçon appartient au module et que le module appartient au cours
        if ($lesson->module_id !== $module->id || $module->course_id !== $course->id) {
            abort(404);
        }
        
        // Charger les relations nécessaires
        $course->load(['modules.lessons' => function($query) {
            $query->orderBy('order_index');
        }]);
        
        // Récupérer la progression actuelle
        $progress = ProgressRecord::firstOrCreate(
            [
                'user_id'   => auth()->id(),
                'lesson_id' => $lesson->id,
            ],
            [
                'completed'              => false,
                'completion_percentage'  => 0,
                'watch_duration_seconds' => 0,
            ]
        );

        // Mettre à jour last_accessed_at
        $progress->update(['last_accessed_at' => now()]);

        // Auto-compléter les leçons texte et lien dès la première visite
        if (!$progress->completed && in_array($lesson->content_type, ['text', 'link'])) {
            // Utiliser duration_minutes si dispo, sinon estimer via le nombre de mots
            if ($lesson->duration_minutes > 0) {
                $readingSeconds = $lesson->duration_minutes * 60;
            } else {
                $wordCount      = $lesson->content_body ? str_word_count(strip_tags($lesson->content_body)) : 0;
                $readingSeconds = max(60, (int) ceil($wordCount / 200 * 60));
            }

            $progress->update([
                'completed'              => true,
                'completion_percentage'  => 100,
                'watch_duration_seconds' => $progress->watch_duration_seconds + $readingSeconds,
            ]);
        }
        
        // Calculer la navigation (leçon précédente/suivante)
        $navigation = $this->getNavigation($course, $lesson);
        
        // Calculer les statistiques de progression du cours
        $courseProgress = $this->progressService->getCourseProgress(auth()->user(), $course);
        
        return view('student.lessons.show', compact(
            'course',
            'module',
            'lesson',
            'progress',
            'navigation',
            'courseProgress'
        ));
    }
    
    /**
     * Marquer une leçon comme complétée
     */
    public function complete(Lesson $lesson, Request $request)
    {
        // Vérifier que l'étudiant est inscrit au cours parent
        $courseId = $lesson->module->course_id;
        $enrolled = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $courseId)
            ->exists();

        if (!$enrolled) {
            abort(403, 'Vous devez être inscrit au cours pour marquer cette leçon.');
        }

        $progress = ProgressRecord::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'lesson_id' => $lesson->id,
            ],
            [
                'completed' => true,
                'completion_percentage' => 100,
                'last_accessed_at' => now(),
            ]
        );
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Leçon marquée comme complétée',
                'progress' => $progress,
            ]);
        }
        
        return back()->with('success', 'Leçon marquée comme complétée !');
    }
    
    /**
     * Mettre à jour la progression d'une leçon (AJAX)
     */
    public function updateProgress(Lesson $lesson, Request $request)
    {
        // Vérifier que l'étudiant est inscrit au cours parent
        $courseId = $lesson->module->course_id;
        $enrolled = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $courseId)
            ->exists();

        if (!$enrolled) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $validated = $request->validate([
            'completion_percentage'  => 'required|integer|min:0|max:100',
            'watch_duration_seconds' => 'nullable|integer|min:0',
        ]);

        $completed = $validated['completion_percentage'] >= 90;

        // Récupérer ou créer l'enregistrement existant
        $progress = ProgressRecord::firstOrCreate(
            [
                'user_id'   => auth()->id(),
                'lesson_id' => $lesson->id,
            ],
            [
                'completed'              => false,
                'completion_percentage'  => 0,
                'watch_duration_seconds' => 0,
                'last_accessed_at'       => now(),
            ]
        );

        // Accumuler la durée au lieu de l'écraser
        $addedSeconds = $validated['watch_duration_seconds'] ?? 0;

        $progress->update([
            'completion_percentage'  => max($progress->completion_percentage, $validated['completion_percentage']),
            'watch_duration_seconds' => $progress->watch_duration_seconds + $addedSeconds,
            'completed'              => $progress->completed || $completed,
            'last_accessed_at'       => now(),
        ]);

        return response()->json([
            'success'  => true,
            'progress' => $progress->fresh(),
        ]);
    }
    
    /**
     * Calculer la navigation (précédent/suivant)
     */
    private function getNavigation(Course $course, Lesson $currentLesson): array
    {
        $allLessons = collect();
        
        foreach ($course->modules as $module) {
            foreach ($module->lessons as $lesson) {
                $allLessons->push([
                    'lesson' => $lesson,
                    'module' => $module,
                ]);
            }
        }
        
        $currentIndex = $allLessons->search(function($item) use ($currentLesson) {
            return $item['lesson']->id === $currentLesson->id;
        });
        
        $prev = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
        $next = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;
        
        return [
            'prev' => $prev,
            'next' => $next,
            'current_index' => $currentIndex + 1,
            'total' => $allLessons->count(),
        ];
    }
    
    /**
     * Calculer la progression globale dans un cours
     */
    private function calculateCourseProgress(Course $course): array
    {
        $totalLessons = 0;
        $completedLessons = 0;
        
        foreach ($course->modules as $module) {
            $totalLessons += $module->lessons->count();
            
            foreach ($module->lessons as $lesson) {
                $progress = ProgressRecord::where('user_id', auth()->id())
                    ->where('lesson_id', $lesson->id)
                    ->where('completed', true)
                    ->first();
                
                if ($progress) {
                    $completedLessons++;
                }
            }
        }
        
        $percentage = $totalLessons > 0 ? ($completedLessons / $totalLessons) * 100 : 0;
        
        return [
            'total' => $totalLessons,
            'completed' => $completedLessons,
            'percentage' => round($percentage, 2),
        ];
    }
}
