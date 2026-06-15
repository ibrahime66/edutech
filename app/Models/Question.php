<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'quiz_id',
        'question_text',
        'question_type',
        'options',
        'correct_answer',
        'explanation',
        'points',
        'order_index',
    ];
    
    protected $casts = [
        'options' => 'array',
    ];
    
    /**
     * Relation: Une question appartient à un quiz
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
    
    /**
     * Scope: Questions d'un type spécifique
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('question_type', $type);
    }
    
    /**
     * Helper: Vérifie si une réponse est correcte
     */
    public function isCorrectAnswer(string $userAnswer): bool
    {
        return match($this->question_type) {
            'multiple_choice', 'true_false' => $userAnswer === $this->correct_answer,
            'short_answer' => $this->compareTextAnswers($userAnswer, $this->correct_answer),
            default => false,
        };
    }
    
    /**
     * Comparaison insensible à la casse pour réponses courtes
     */
    private function compareTextAnswers(string $userAnswer, string $correctAnswer): bool
    {
        $user = strtolower(trim($userAnswer));
        $correct = strtolower(trim($correctAnswer));
        
        return $user === $correct;
    }
}
