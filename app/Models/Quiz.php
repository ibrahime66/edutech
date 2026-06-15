<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'course_id',
        'module_id',
        'title',
        'description',
        'passing_score',
        'time_limit_minutes',
        'max_attempts',
        'randomize',
        'show_correct_answers',
    ];
    
    protected $casts = [
        'randomize' => 'boolean',
        'show_correct_answers' => 'boolean',
    ];
    
    /**
     * Relation: Un quiz appartient à un cours
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    /**
     * Relation: Un quiz peut appartenir à un module (optionnel)
     */
    public function module()
    {
        return $this->belongsTo(Module::class);
    }
    
    /**
     * Relation: Un quiz a plusieurs questions
     */
    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order_index');
    }
    
    /**
     * Relation: Un quiz a plusieurs résultats (tentatives)
     */
    public function results()
    {
        return $this->hasMany(QuizResult::class);
    }
    
    /**
     * Accesseur: Total des points du quiz
     */
    public function getTotalPointsAttribute(): int
    {
        return $this->questions()->sum('points');
    }
    
    /**
     * Scope: Quiz d'un cours spécifique
     */
    public function scopeForCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }
    
    /**
     * Scope: Quiz d'un module spécifique
     */
    public function scopeForModule($query, $moduleId)
    {
        return $query->where('module_id', $moduleId);
    }
}
