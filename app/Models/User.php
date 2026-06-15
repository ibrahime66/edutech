<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'bio',
        'country',
        'notification_preferences',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'notification_preferences' => 'array',
            'password' => 'hashed',
        ];
    }
    
    // Relations
    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }
    
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    
    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withTimestamps()
            ->withPivot('completed_at', 'certificate_issued', 'certificate_uuid');
    }
    
    public function progressRecords()
    {
        return $this->hasMany(ProgressRecord::class);
    }
    
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
    
    // Helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }
    
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }
    
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && str_starts_with($this->avatar, 'http')) {
            return $this->avatar;
        }
        
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name);
    }
}
