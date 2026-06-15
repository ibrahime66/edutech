<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'quiz_id',
        'score',
        'passed',
        'answers',
        'attempt_number',
        'started_at',
        'submitted_at',
    ];
    
    protected $casts = [
        'passed' => 'boolean',
        'answers' => 'array',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];
    
    /**
     * Relation: Un résultat appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Relation: Un résultat appartient à un quiz
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
    
    /**
     * Scope: Résultats réussis uniquement
     */
    public function scopePassed($query)
    {
        return $query->where('passed', true);
    }
    
    /**
     * Scope: Résultats échoués uniquement
     */
    public function scopeFailed($query)
    {
        return $query->where('passed', false);
    }
    
    /**
     * Scope: Résultats d'un utilisateur
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
    
    /**
     * Scope: Résultats d'un quiz
     */
    public function scopeForQuiz($query, $quizId)
    {
        return $query->where('quiz_id', $quizId);
    }
    
    /**
     * Accesseur: Durée de passation du quiz
     */
    public function getDurationAttribute(): ?int
    {
        if ($this->started_at && $this->submitted_at) {
            return $this->started_at->diffInMinutes($this->submitted_at);
        }
        
        return null;
    }
    
    /**
     * Accesseur: Durée formatée
     */
    public function getDurationFormattedAttribute(): string
    {
        $duration = $this->duration;
        
        if (!$duration) {
            return 'N/A';
        }
        
        $hours = floor($duration / 60);
        $minutes = $duration % 60;
        
        if ($hours > 0) {
            return "{$hours}h {$minutes}min";
        }
        
        return "{$minutes} min";
    }
}
