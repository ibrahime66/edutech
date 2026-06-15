<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\User;

class QuizScoringService
{
    /**
     * Calcule le score d'un quiz
     * 
     * @param Quiz $quiz
     * @param User $user
     * @param array $answers Tableau associatif [question_id => user_answer]
     * @return array
     */
    public function calculateScore(Quiz $quiz, User $user, array $answers): array
    {
        $questions = $quiz->questions;
        $totalPoints = $questions->sum('points');
        $earnedPoints = 0;
        $detailedResults = [];
        
        foreach ($questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            $isCorrect = $this->checkAnswer($question, $userAnswer);
            
            if ($isCorrect) {
                $earnedPoints += $question->points;
            }
            
            $detailedResults[] = [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'user_answer' => $userAnswer,
                'correct_answer' => $question->correct_answer,
                'is_correct' => $isCorrect,
                'points_earned' => $isCorrect ? $question->points : 0,
                'points_possible' => $question->points,
                'explanation' => $question->explanation,
            ];
        }
        
        $score = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;
        $passed = $score >= $quiz->passing_score;
        
        return [
            'score' => round($score, 2),
            'passed' => $passed,
            'earned_points' => $earnedPoints,
            'total_points' => $totalPoints,
            'details' => $detailedResults,
        ];
    }
    
    /**
     * Vérifie si une réponse est correcte
     * 
     * @param Question $question
     * @param mixed $userAnswer
     * @return bool
     */
    private function checkAnswer($question, $userAnswer): bool
    {
        if ($userAnswer === null || $userAnswer === '') {
            return false;
        }
        
        return match($question->question_type) {
            'multiple_choice', 'true_false' => $userAnswer === $question->correct_answer,
            'short_answer' => $this->compareTextAnswers($userAnswer, $question->correct_answer),
            default => false,
        };
    }
    
    /**
     * Compare deux réponses textuelles (insensible à la casse et aux espaces)
     * 
     * @param string $userAnswer
     * @param string $correctAnswer
     * @return bool
     */
    private function compareTextAnswers(string $userAnswer, string $correctAnswer): bool
    {
        $user = strtolower(trim($userAnswer));
        $correct = strtolower(trim($correctAnswer));
        
        return $user === $correct;
    }
    
    /**
     * Sauvegarde le résultat du quiz
     * 
     * @param Quiz $quiz
     * @param User $user
     * @param array $scoreData
     * @return QuizResult
     */
    public function saveResult(Quiz $quiz, User $user, array $scoreData): QuizResult
    {
        // Déterminer le numéro de tentative
        $attemptNumber = QuizResult::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->max('attempt_number') ?? 0;
        
        $attemptNumber++;
        
        return QuizResult::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'score' => $scoreData['score'],
            'passed' => $scoreData['passed'],
            'answers' => json_encode($scoreData['details']),
            'attempt_number' => $attemptNumber,
            'started_at' => session('quiz_' . $quiz->id . '_started_at') ?? now()->subMinutes($quiz->time_limit_minutes ?? 30),
            'submitted_at' => now(),
        ]);
    }
    
    /**
     * Vérifie si un utilisateur peut tenter le quiz
     * 
     * @param Quiz $quiz
     * @param User $user
     * @return bool
     */
    public function canAttempt(Quiz $quiz, User $user): bool
    {
        $attempts = QuizResult::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->count();
        
        return $attempts < $quiz->max_attempts;
    }
    
    /**
     * Obtient le nombre de tentatives restantes
     * 
     * @param Quiz $quiz
     * @param User $user
     * @return int
     */
    public function getRemainingAttempts(Quiz $quiz, User $user): int
    {
        $attempts = QuizResult::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->count();
        
        return max(0, $quiz->max_attempts - $attempts);
    }
    
    /**
     * Obtient la meilleure note d'un utilisateur pour un quiz
     * 
     * @param Quiz $quiz
     * @param User $user
     * @return float|null
     */
    public function getBestScore(Quiz $quiz, User $user): ?float
    {
        $bestResult = QuizResult::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->orderBy('score', 'desc')
            ->first();
        
        return $bestResult?->score;
    }
    
    /**
     * Vérifie si un utilisateur a réussi le quiz
     * 
     * @param Quiz $quiz
     * @param User $user
     * @return bool
     */
    public function hasPassed(Quiz $quiz, User $user): bool
    {
        return QuizResult::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->where('passed', true)
            ->exists();
    }
}
