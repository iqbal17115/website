<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @method static first()
 */
class Setting extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['company_name','company_title_1', 'company_title_2', 'company_title_3', 'address_1','address_2','address_3','phone','email','google_map_address','facebook','linkedin','twitter','instagram','about_us_details', 'logo', 'image', 'focus_image'];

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
