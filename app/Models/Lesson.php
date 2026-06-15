<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;
    protected $fillable = [
        'module_id',
        'title',
        'content_type',
        'content_url',
        'content_body',
        'duration_minutes',
        'order_index',
        'is_free',
    ];
    
    protected $casts = [
        'is_free' => 'boolean',
    ];
    
    // Relations
    public function module()
    {
        return $this->belongsTo(Module::class);
    }
    
    public function progressRecords()
    {
        return $this->hasMany(ProgressRecord::class);
    }
    
    // Helpers
    public function getContentUrlFullAttribute(): ?string
    {
        if ($this->content_type === 'video' && $this->content_url) {
            if (str_starts_with($this->content_url, 'http')) {
                return $this->content_url;
            }
            return asset('storage/' . $this->content_url);
        }
        
        if ($this->content_type === 'pdf' && $this->content_url) {
            return asset('storage/' . $this->content_url);
        }
        
        return $this->content_url;
    }
}
