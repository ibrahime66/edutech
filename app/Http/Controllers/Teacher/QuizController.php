<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Quiz, Course, Module, Question};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:teacher']);
    }
    
    /**
     * Liste tous les quiz de l'enseignant
     */
    public function index()
    {
        $quizzes = Quiz::whereHas('course', function($query) {
            $query->where('teacher_id', auth()->id());
        })
        ->with(['course', 'module'])
        ->withCount(['questions', 'results'])
        ->latest()
        ->paginate(15);
        
        return view('teacher.quizzes.index', compact('quizzes'));
    }
    
    /**
     * Affiche le formulaire de création d'un quiz
     */
    public function create(Request $request)
    {
        // Récupérer tous les cours de l'enseignant (pas seulement publiés)
        $courses = Course::where('teacher_id', auth()->id())
            ->whereIn('status', ['draft', 'under_review', 'published'])
            ->with('modules')
            ->get();
        
        // Si un course_id est passé en paramètre
        $selectedCourseId = $request->input('course_id');
        $modules = [];
        
        if ($selectedCourseId) {
            $modules = Module::where('course_id', $selectedCourseId)->get();
        }
        
        return view('teacher.quizzes.create', compact('courses', 'modules', 'selectedCourseId'));
    }
    
    /**
     * Sauvegarde un nouveau quiz
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'module_id' => 'nullable|exists:modules,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'passing_score' => 'required|integer|min:0|max:100',
            'time_limit_minutes' => 'nullable|integer|min:1',
            'max_attempts' => 'required|integer|min:1|max:10',
            'randomize' => 'boolean',
            'show_correct_answers' => 'boolean',
        ]);
        
        // Vérifier que le cours appartient à l'enseignant
        $course = Course::findOrFail($validated['course_id']);
        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }
        
        $quiz = Quiz::create($validated);
        
        return redirect()
            ->route('teacher.quizzes.edit', $quiz)
            ->with('success', 'Quiz créé avec succès. Ajoutez maintenant des questions.');
    }
    
    /**
     * Affiche un quiz avec ses statistiques
     */
    public function show(Quiz $quiz)
    {
        // Vérifier que le quiz appartient à l'enseignant
        if ($quiz->course->teacher_id !== auth()->id()) {
            abort(403);
        }
        
        $quiz->load([
            'course',
            'module',
            'questions',
            'results' => function($query) {
                $query->with('user')->latest();
            }
        ]);
        
        // Statistiques
        $stats = [
            'total_attempts' => $quiz->results->count(),
            'passed_attempts' => $quiz->results->where('passed', true)->count(),
            'failed_attempts' => $quiz->results->where('passed', false)->count(),
            'average_score' => round($quiz->results->avg('score'), 2),
            'best_score' => $quiz->results->max('score'),
            'worst_score' => $quiz->results->min('score'),
        ];
        
        return view('teacher.quizzes.show', compact('quiz', 'stats'));
    }
    
    /**
     * Affiche le formulaire d'édition
     */
    public function edit(Quiz $quiz)
    {
        // Vérifier que le quiz appartient à l'enseignant
        if ($quiz->course->teacher_id !== auth()->id()) {
            abort(403);
        }
        
        $quiz->load(['questions', 'course', 'module']);
        
        $courses = Course::where('teacher_id', auth()->id())
            ->where('status', 'published')
            ->get();
        
        $modules = Module::where('course_id', $quiz->course_id)->get();
        
        return view('teacher.quizzes.edit', compact('quiz', 'courses', 'modules'));
    }
    
    /**
     * Met à jour un quiz
     */
    public function update(Request $request, Quiz $quiz)
    {
        // Vérifier que le quiz appartient à l'enseignant
        if ($quiz->course->teacher_id !== auth()->id()) {
            abort(403);
        }
        
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'module_id' => 'nullable|exists:modules,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'passing_score' => 'required|integer|min:0|max:100',
            'time_limit_minutes' => 'nullable|integer|min:1',
            'max_attempts' => 'required|integer|min:1|max:10',
            'randomize' => 'boolean',
            'show_correct_answers' => 'boolean',
        ]);
        
        $quiz->update($validated);
        
        return back()->with('success', 'Quiz mis à jour avec succès');
    }
    
    /**
     * Supprime un quiz
     */
    public function destroy(Quiz $quiz)
    {
        // Vérifier que le quiz appartient à l'enseignant
        if ($quiz->course->teacher_id !== auth()->id()) {
            abort(403);
        }
        
        $quiz->delete();
        
        return redirect()
            ->route('teacher.quizzes.index')
            ->with('success', 'Quiz supprimé avec succès');
    }
    
    /**
     * Ajoute une question à un quiz
     */
    public function storeQuestion(Request $request, Quiz $quiz)
    {
        // Vérifier que le quiz appartient à l'enseignant
        if ($quiz->course->teacher_id !== auth()->id()) {
            abort(403);
        }
        
        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:multiple_choice,true_false,short_answer',
            'options' => 'nullable|array',
            'options.*' => 'nullable|string',
            'correct_answer' => 'required|string',
            'explanation' => 'nullable|string',
            'points' => 'required|integer|min:1|max:100',
        ]);
        
        // Pour multiple_choice et true_false, options est requis
        if (in_array($validated['question_type'], ['multiple_choice', 'true_false'])) {
            if (empty($validated['options'])) {
                return back()->withErrors(['options' => 'Les options sont requises pour ce type de question']);
            }
        }
        
        // Déterminer l'ordre
        $maxOrder = $quiz->questions()->max('order_index') ?? -1;
        
        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => $validated['question_text'],
            'question_type' => $validated['question_type'],
            'options' => $validated['options'] ?? null,
            'correct_answer' => $validated['correct_answer'],
            'explanation' => $validated['explanation'] ?? null,
            'points' => $validated['points'],
            'order_index' => $maxOrder + 1,
        ]);
        
        return back()->with('success', 'Question ajoutée avec succès');
    }
    
    /**
     * Met à jour une question
     */
    public function updateQuestion(Request $request, Quiz $quiz, Question $question)
    {
        // Vérifier que le quiz appartient à l'enseignant
        if ($quiz->course->teacher_id !== auth()->id()) {
            abort(403);
        }
        
        // Vérifier que la question appartient au quiz
        if ($question->quiz_id !== $quiz->id) {
            abort(403);
        }
        
        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:multiple_choice,true_false,short_answer',
            'options' => 'nullable|array',
            'options.*' => 'nullable|string',
            'correct_answer' => 'required|string',
            'explanation' => 'nullable|string',
            'points' => 'required|integer|min:1|max:100',
        ]);
        
        $question->update($validated);
        
        return back()->with('success', 'Question mise à jour avec succès');
    }
    
    /**
     * Supprime une question
     */
    public function destroyQuestion(Quiz $quiz, Question $question)
    {
        // Vérifier que le quiz appartient à l'enseignant
        if ($quiz->course->teacher_id !== auth()->id()) {
            abort(403);
        }
        
        // Vérifier que la question appartient au quiz
        if ($question->quiz_id !== $quiz->id) {
            abort(403);
        }
        
        $question->delete();
        
        return back()->with('success', 'Question supprimée avec succès');
    }
    
    /**
     * Récupère les modules d'un cours (pour AJAX)
     */
    public function getModules(Course $course)
    {
        // Vérifier que le cours appartient à l'enseignant
        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }
        
        $modules = $course->modules;
        
        return response()->json($modules);
    }
}
