<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Quiz, QuizResult, Enrollment};
use App\Services\QuizScoringService;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function __construct(
        private QuizScoringService $scoringService
    ) {
        $this->middleware(['auth']);
    }
    
    /**
     * Affiche le quiz avant de le commencer
     */
    public function show(Quiz $quiz)
    {
        // Vérifier l'accès au cours
        $course = $quiz->course;
        $enrollment = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();
        
        if (!$enrollment) {
            abort(403, 'Vous devez être inscrit au cours pour accéder à ce quiz');
        }
        
        // Charger les informations du quiz
        $quiz->load(['course', 'module', 'questions']);
        
        // Vérifier les tentatives restantes
        $remainingAttempts = $this->scoringService->getRemainingAttempts($quiz, auth()->user());
        $canAttempt = $remainingAttempts > 0;
        
        // Récupérer l'historique des tentatives
        $attempts = QuizResult::where('user_id', auth()->id())
            ->where('quiz_id', $quiz->id)
            ->orderBy('attempt_number', 'desc')
            ->get();
        
        // Meilleure note
        $bestScore = $this->scoringService->getBestScore($quiz, auth()->user());
        $hasPassed = $this->scoringService->hasPassed($quiz, auth()->user());
        
        return view('student.quizzes.show', compact(
            'quiz',
            'remainingAttempts',
            'canAttempt',
            'attempts',
            'bestScore',
            'hasPassed'
        ));
    }
    
    /**
     * Démarre le quiz (affiche les questions)
     */
    public function start(Quiz $quiz)
    {
        // Vérifier l'accès au cours
        $course = $quiz->course;
        $enrollment = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();
        
        if (!$enrollment) {
            abort(403, 'Vous devez être inscrit au cours pour accéder à ce quiz');
        }
        
        // Vérifier les tentatives restantes
        if (!$this->scoringService->canAttempt($quiz, auth()->user())) {
            return redirect()
                ->route('student.quizzes.show', $quiz)
                ->with('error', 'Vous avez épuisé vos tentatives pour ce quiz');
        }
        
        // Enregistrer l'heure de début dans la session
        session(['quiz_' . $quiz->id . '_started_at' => now()]);
        
        // Charger les questions (randomisées si configuré)
        $questions = $quiz->randomize 
            ? $quiz->questions()->inRandomOrder()->get()
            : $quiz->questions;
        
        // Charger les réponses sauvegardées (autosave)
        $savedAnswers = session('quiz_' . $quiz->id . '_answers', []);
        
        return view('student.quizzes.take', compact('quiz', 'questions', 'savedAnswers'));
    }
    
    /**
     * Soumet le quiz pour correction
     */
    public function submit(Request $request, Quiz $quiz)
    {
        // Vérifier l'accès au cours
        $course = $quiz->course;
        $enrollment = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();
        
        if (!$enrollment) {
            abort(403);
        }
        
        // Récupérer les réponses
        $answers = $request->input('answers', []);
        
        // Calculer le score
        $scoreData = $this->scoringService->calculateScore($quiz, auth()->user(), $answers);
        
        // Sauvegarder le résultat
        $result = $this->scoringService->saveResult($quiz, auth()->user(), $scoreData);
        
        // Nettoyer la session
        session()->forget('quiz_' . $quiz->id . '_started_at');
        session()->forget('quiz_' . $quiz->id . '_answers');
        
        // Redirection vers les résultats
        return redirect()
            ->route('student.quizzes.result', $result)
            ->with('success', 'Quiz soumis avec succès');
    }
    
    /**
     * Affiche les résultats d'une tentative
     */
    public function result(QuizResult $result)
    {
        // Vérifier que le résultat appartient à l'utilisateur
        if ($result->user_id !== auth()->id()) {
            abort(403);
        }
        
        $result->load(['quiz.questions', 'quiz.course']);
        
        // Décoder les réponses détaillées
        $answers = json_decode($result->answers, true);
        
        return view('student.quizzes.result', compact('result', 'answers'));
    }
    
    /**
     * Affiche l'historique des tentatives pour un quiz
     */
    public function history(Quiz $quiz)
    {
        // Vérifier l'accès au cours
        $course = $quiz->course;
        $enrollment = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();
        
        if (!$enrollment) {
            abort(403);
        }
        
        $quiz->load('course');
        
        $attempts = QuizResult::where('user_id', auth()->id())
            ->where('quiz_id', $quiz->id)
            ->orderBy('attempt_number', 'desc')
            ->paginate(10);
        
        $stats = [
            'total_attempts' => $attempts->total(),
            'passed_attempts' => QuizResult::where('user_id', auth()->id())
                ->where('quiz_id', $quiz->id)
                ->where('passed', true)
                ->count(),
            'best_score' => $this->scoringService->getBestScore($quiz, auth()->user()),
            'average_score' => QuizResult::where('user_id', auth()->id())
                ->where('quiz_id', $quiz->id)
                ->avg('score'),
        ];
        
        return view('student.quizzes.history', compact('quiz', 'attempts', 'stats'));
    }
    
    /**
     * Sauvegarde automatique des réponses (AJAX)
     */
    public function autosave(Request $request, Quiz $quiz)
    {
        // Sauvegarder les réponses en cours dans la session
        session()->put('quiz_' . $quiz->id . '_answers', $request->input('answers', []));
        
        return response()->json([
            'success' => true,
            'message' => 'Réponses sauvegardées',
        ]);
    }
}
