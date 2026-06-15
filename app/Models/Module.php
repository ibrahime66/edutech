<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'order_index',
        'duration_minutes',
    ];
    
    // Relations
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order_index');
    }
    
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}
