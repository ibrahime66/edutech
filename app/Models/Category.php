<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'parent_id',
        'order_index',
        'active',
    ];
    
    protected $casts = [
        'active' => 'boolean',
    ];
    
    // Relations
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
    
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order_index');
    }
    
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
    
    public function scopeRootCategories($query)
    {
        return $query->whereNull('parent_id')->orderBy('order_index');
    }
}
