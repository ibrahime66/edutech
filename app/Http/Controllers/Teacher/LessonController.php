<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LessonController extends Controller
{
    /**
     * Display a lesson in read-only mode (no progress tracking).
     */
    public function show(Course $course, Module $module, Lesson $lesson)
    {
        $this->authorize('view', $course);

        if ($lesson->module_id !== $module->id || $module->course_id !== $course->id) {
            abort(404);
        }

        $course->load([
            'modules' => fn ($q) => $q->orderBy('order_index'),
            'modules.lessons' => fn ($q) => $q->orderBy('order_index'),
        ]);

        $navigation = $this->buildNavigation($course, $lesson);

        return view('shared.lesson-viewer', [
            'course'     => $course,
            'module'     => $module,
            'lesson'     => $lesson,
            'navigation' => $navigation,
            'viewerRole' => 'teacher',
            'backUrl'    => route('teacher.courses.show', $course),
            'backLabel'  => 'Retour au cours',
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
     * Store a newly created lesson.
     */
    public function store(Request $request, Course $course, Module $module, FileUploadService $uploadService)
    {
        $this->authorize('update', $course);
        
        // Vérifier que le module appartient au cours
        if ($module->course_id !== $course->id) {
            abort(403);
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content_type' => ['required', Rule::in(['video', 'text', 'pdf', 'link'])],
            'content_url' => 'nullable|string|max:500',
            'content_body' => 'nullable|string',
            'content_file' => 'nullable|file|max:512000', // 500MB max
            'duration_minutes' => 'nullable|integer|min:1|max:500',
            'is_free' => 'boolean',
        ], [
            'title.required' => 'Le titre de la leçon est obligatoire.',
            'content_type.required' => 'Le type de contenu est obligatoire.',
            'content_type.in' => 'Type de contenu invalide.',
            'content_file.max' => 'Le fichier ne peut pas dépasser 500 Mo.',
        ]);
        
        // Gérer l'upload de fichier avec le service
        if ($request->hasFile('content_file')) {
            $contentType = $validated['content_type'];
            
            try {
                if ($contentType === 'video') {
                    $validated['content_url'] = $uploadService->uploadVideo($request->file('content_file'));
                } elseif ($contentType === 'pdf') {
                    $validated['content_url'] = $uploadService->uploadPdf($request->file('content_file'));
                }
            } catch (\Illuminate\Validation\ValidationException $e) {
                if ($request->expectsJson()) {
                    return response()->json(['errors' => $e->errors()], 422);
                }
                return back()->withErrors($e->errors())->withInput();
            }
        }
        
        // Déterminer l'ordre de la leçon
        $maxOrder = $module->lessons()->max('order_index') ?? -1;
        $validated['order_index'] = $maxOrder + 1;
        $validated['module_id'] = $module->id;
        $validated['is_free'] = $request->has('is_free') ? true : false;
        
        $lesson = Lesson::create($validated);
        
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'lesson' => $lesson]);
        }

        return back()->with('success', 'Leçon ajoutée avec succès.');
    }

    /**
     * Update the specified lesson.
     */
    public function update(Request $request, Course $course, Module $module, Lesson $lesson, FileUploadService $uploadService)
    {
        $this->authorize('update', $course);
        
        // Vérifier que la leçon appartient au module et au cours
        if ($lesson->module_id !== $module->id || $module->course_id !== $course->id) {
            abort(403);
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content_type' => ['required', Rule::in(['video', 'text', 'pdf', 'link'])],
            'content_url' => 'nullable|string|max:500',
            'content_body' => 'nullable|string',
            'content_file' => 'nullable|file|max:512000', // 500MB max
            'duration_minutes' => 'nullable|integer|min:1|max:500',
            'is_free' => 'boolean',
        ], [
            'title.required' => 'Le titre de la leçon est obligatoire.',
            'content_type.required' => 'Le type de contenu est obligatoire.',
            'content_type.in' => 'Type de contenu invalide.',
            'content_file.max' => 'Le fichier ne peut pas dépasser 500 Mo.',
        ]);
        
        // Gérer l'upload de fichier avec le service
        if ($request->hasFile('content_file')) {
            // Supprimer l'ancien fichier
            $uploadService->deleteFile($lesson->content_url);
            
            $contentType = $validated['content_type'];
            
            try {
                if ($contentType === 'video') {
                    $validated['content_url'] = $uploadService->uploadVideo($request->file('content_file'));
                } elseif ($contentType === 'pdf') {
                    $validated['content_url'] = $uploadService->uploadPdf($request->file('content_file'));
                }
            } catch (\Illuminate\Validation\ValidationException $e) {
                if ($request->expectsJson()) {
                    return response()->json(['errors' => $e->errors()], 422);
                }
                return back()->withErrors($e->errors())->withInput();
            }
        }
        
        $validated['is_free'] = $request->has('is_free') ? true : false;
        
        $lesson->update($validated);
        
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'lesson' => $lesson]);
        }

        return back()->with('success', 'Leçon mise à jour avec succès.');
    }

    /**
     * Remove the specified lesson.
     */
    public function destroy(Course $course, Module $module, Lesson $lesson)
    {
        $this->authorize('update', $course);
        
        // Vérifier que la leçon appartient au module et au cours
        if ($lesson->module_id !== $module->id || $module->course_id !== $course->id) {
            abort(403);
        }
        
        // Supprimer le fichier si existe
        if ($lesson->content_url && !str_starts_with($lesson->content_url, 'http')) {
            Storage::disk('public')->delete($lesson->content_url);
        }
        
        $lesson->delete();
        
        return back()->with('success', 'Leçon supprimée avec succès.');
    }

    /**
     * Reorder lessons within a module.
     */
    public function reorder(Request $request, Course $course, Module $module)
    {
        $this->authorize('update', $course);
        
        // Vérifier que le module appartient au cours
        if ($module->course_id !== $course->id) {
            abort(403);
        }
        
        $validated = $request->validate([
            'lessons' => 'required|array',
            'lessons.*.id' => 'required|exists:lessons,id',
            'lessons.*.order_index' => 'required|integer|min:0',
        ]);
        
        foreach ($validated['lessons'] as $lessonData) {
            Lesson::where('id', $lessonData['id'])
                ->where('module_id', $module->id)
                ->update(['order_index' => $lessonData['order_index']]);
        }
        
        return response()->json(['success' => true]);
    }
}
