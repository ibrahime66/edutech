<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressRecord extends Model
{
    protected $fillable = [
        'user_id',
        'lesson_id',
        'completed',
        'completion_percentage',
        'watch_duration_seconds',
        'last_accessed_at',
    ];
    
    protected $casts = [
        'completed' => 'boolean',
        'last_accessed_at' => 'datetime',
    ];
    
    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
