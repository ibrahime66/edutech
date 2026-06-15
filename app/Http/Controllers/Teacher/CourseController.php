<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Services\CoursePublishService;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    /**
     * Display a listing of the teacher's courses.
     */
    public function index()
    {
        $this->authorize('viewAny', Course::class);
        
        $courses = Course::with(['category', 'modules'])
            ->where('teacher_id', auth()->id())
            ->withCount(['modules', 'enrollments'])
            ->latest()
            ->paginate(12);
        
        // Stats pour l'enseignant
        $stats = [
            'total' => Course::where('teacher_id', auth()->id())->count(),
            'draft' => Course::where('teacher_id', auth()->id())->where('status', 'draft')->count(),
            'under_review' => Course::where('teacher_id', auth()->id())->where('status', 'under_review')->count(),
            'published' => Course::where('teacher_id', auth()->id())->where('status', 'published')->count(),
            'rejected' => Course::where('teacher_id', auth()->id())->where('status', 'rejected')->count(),
        ];
        
        return view('teacher.courses.index', compact('courses', 'stats'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        $this->authorize('create', Course::class);
        
        // Récupérer uniquement les catégories actives
        $categories = Category::where('active', true)
            ->whereNull('parent_id') // Seulement les catégories principales
            ->with('children')
            ->orderBy('order_index')
            ->get();
        
        return view('teacher.courses.create', compact('categories'));
    }

    /**
     * Store a newly created course in storage.
     */
    public function store(CourseRequest $request)
    {
        $this->authorize('create', Course::class);
        
        $data = $request->validated();
        
        // Générer le slug
        $data['slug'] = Str::slug($data['title']);
        
        // S'assurer que le slug est unique
        $originalSlug = $data['slug'];
        $counter = 1;
        while (Course::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        // Définir l'enseignant
        $data['teacher_id'] = auth()->id();
        
        // Statut par défaut : draft
        $data['status'] = 'draft';
        
        // Gérer l'upload du thumbnail
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }
        
        // Prix par défaut : gratuit
        $data['price'] = $data['price'] ?? 0;
        
        $course = Course::create($data);
        
        return redirect()->route('teacher.courses.edit', $course)
            ->with('success', 'Cours créé avec succès ! Ajoutez maintenant des modules et des leçons.');
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course)
    {
        $this->authorize('view', $course);
        
        $course->load(['category', 'modules.lessons']);
        
        // Calculer quelques stats
        $stats = [
            'total_modules' => $course->modules()->count(),
            'total_lessons' => $course->modules()->withCount('lessons')->get()->sum('lessons_count'),
            'total_enrollments' => $course->enrollments()->count(),
            'total_duration' => $course->modules()->sum('duration_minutes'),
        ];
        
        return view('teacher.courses.show', compact('course', 'stats'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(Course $course)
    {
        $this->authorize('update', $course);
        
        $course->load(['modules.lessons']);
        
        $categories = Category::where('active', true)
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('order_index')
            ->get();
        
        return view('teacher.courses.edit', compact('course', 'categories'));
    }

    /**
     * Update the specified course in storage.
     */
    public function update(CourseRequest $request, Course $course)
    {
        $this->authorize('update', $course);
        
        $data = $request->validated();
        
        // Mettre à jour le slug si le titre a changé
        if ($data['title'] !== $course->title) {
            $data['slug'] = Str::slug($data['title']);
            
            // S'assurer que le slug est unique (sauf pour ce cours)
            $originalSlug = $data['slug'];
            $counter = 1;
            while (Course::where('slug', $data['slug'])->where('id', '!=', $course->id)->exists()) {
                $data['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }
        
        // Gérer l'upload du thumbnail
        if ($request->hasFile('thumbnail')) {
            // Supprimer l'ancien thumbnail
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            
            $data['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }
        
        $course->update($data);
        
        return back()->with('success', 'Cours mis à jour avec succès.');
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);
        
        // Vérifier qu'il n'y a pas d'inscriptions
        if ($course->enrollments()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer un cours avec des étudiants inscrits.');
        }
        
        // Supprimer le thumbnail
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }
        
        // Soft delete (les modules et leçons seront supprimés en cascade)
        $course->delete();
        
        return redirect()->route('teacher.courses.index')
            ->with('success', 'Cours supprimé avec succès.');
    }

    /**
     * Submit course for admin review.
     */
    public function submitForReview(Course $course, CoursePublishService $publishService)
    {
        $this->authorize('submitForReview', $course);
        
        try {
            $publishService->submitForReview($course);
            
            return back()->with('success', 'Cours soumis pour validation. Vous serez notifié de la décision.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Preview course as a student would see it.
     */
    public function preview(Course $course)
    {
        $this->authorize('view', $course);
        
        $course->load(['category', 'teacher', 'modules.lessons']);
        
        // Calculer quelques stats
        $stats = [
            'total_modules' => $course->modules()->count(),
            'total_lessons' => $course->modules()->withCount('lessons')->get()->sum('lessons_count'),
            'total_duration' => $course->modules()->sum('duration_minutes'),
        ];
        
        return view('teacher.courses.preview', compact('course', 'stats'));
    }
    
    /**
     * Get course completion percentage.
     */
    public function completion(Course $course, CoursePublishService $publishService)
    {
        $this->authorize('view', $course);
        
        $percentage = $publishService->getCompletionPercentage($course);
        $errors = $publishService->getSubmissionErrors($course);
        
        return response()->json([
            'percentage' => $percentage,
            'errors' => $errors,
            'can_submit' => $publishService->canBeSubmitted($course),
        ]);
    }

    /**
     * Duplicate a course.
     */
    public function duplicate(Course $course)
    {
        $this->authorize('view', $course);
        
        // Créer une copie du cours
        $newCourse = $course->replicate();
        $newCourse->title = $course->title . ' (Copie)';
        $newCourse->slug = Str::slug($newCourse->title);
        $newCourse->status = 'draft';
        $newCourse->published_at = null;
        $newCourse->save();
        
        // Copier les modules et leçons
        foreach ($course->modules as $module) {
            $newModule = $module->replicate();
            $newModule->course_id = $newCourse->id;
            $newModule->save();
            
            foreach ($module->lessons as $lesson) {
                $newLesson = $lesson->replicate();
                $newLesson->module_id = $newModule->id;
                $newLesson->save();
            }
        }
        
        return redirect()->route('teacher.courses.edit', $newCourse)
            ->with('success', 'Cours dupliqué avec succès.');
    }
}
