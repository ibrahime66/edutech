<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'course_id',
        'uuid',
        'score_obtained',
        'pdf_path',
        'issued_at',
    ];
    
    protected $casts = [
        'issued_at' => 'datetime',
        'score_obtained' => 'decimal:2',
    ];
    
    /**
     * Relations
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    /**
     * Scopes
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
    
    public function scopeForCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }
    
    public function scopeRecent($query)
    {
        return $query->orderBy('issued_at', 'desc');
    }
    
    /**
     * Accessors
     */
    public function getPdfUrlAttribute(): ?string
    {
        if ($this->pdf_path) {
            return asset('storage/' . $this->pdf_path);
        }
        return null;
    }
    
    public function getVerificationUrlAttribute(): string
    {
        return route('certificates.verify', $this->uuid);
    }
    
    public function getFormattedDateAttribute(): string
    {
        return $this->issued_at->format('d F Y');
    }
}
