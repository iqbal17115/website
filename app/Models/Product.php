<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @method static whereIn(string $string, string[] $array)
 * @method static pluck(string $string)
 * @method static select(string $string, string $string1, string $string2, string $string3)
 * @method static create(array $data)
 */
class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $fillable = ['type', 'category_id', 'name', 'capacity', 'short_description', 'details'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function media()
    {
        return $this->hasMany(Medias::class, 'mediaable_id');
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