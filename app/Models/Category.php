<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, SoftDeletes;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $fillable = [
        'parent_id',
        'name',
        'display_order'
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('display_order', 'asc');
    }

    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }

    // Method to get the full category path
    public function getCategoryPath()
    {
        $path = collect([]);
        $currentCategory = $this;

        while ($currentCategory) {
            $path->prepend($currentCategory);  // Add current category at the beginning
            $currentCategory = $currentCategory->parent;  // Move up to the parent category
        }

        return $path;
    }
    
    public function media()
    {
        return $this->hasOne(Medias::class, 'mediaable_id');
    }
    public function getIdAttribute($value)
    {
        return $value;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = Str::uuid()->toString();
        });
    }
}