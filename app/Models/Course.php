<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'title',
        'slug',
        'description',
        'teacher_id',
        'category_id',
        'level',
        'language',
        'status',
        'rejection_reason',
        'thumbnail',
        'price',
        'duration_hours',
        'views_count',
        'published_at',
    ];
    
    protected $casts = [
        'published_at' => 'datetime',
        'price' => 'decimal:2',
    ];
    
    // Relations
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order_index');
    }
    
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    
    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withTimestamps();
    }
    
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
    
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
    
    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at');
    }
    
    public function scopePending($query)
    {
        return $query->where('status', 'under_review');
    }
    
    public function scopeByTeacher($query, $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }
    
    // Helpers
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            // Vérifier si c'est une URL externe
            if (filter_var($this->thumbnail, FILTER_VALIDATE_URL)) {
                return $this->thumbnail;
            }
            // Sinon, utiliser le storage local
            return asset('storage/' . $this->thumbnail);
        }
        
        // Placeholder en ligne avec le titre du cours
        $title = urlencode($this->title ?? 'Cours');
        return "https://ui-avatars.com/api/?name={$title}&size=400&background=4f46e5&color=fff&bold=true&format=svg";
    }
}
