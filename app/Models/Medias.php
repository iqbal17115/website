<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Medias extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['id', 'mediaable_id', 'mediaable_type', 'file_path'];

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
    public function mediaable()
    {
        return $this->morphTo(Medias::class, 'mediaable');
    }
}
