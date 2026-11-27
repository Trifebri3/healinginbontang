<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PopularDestination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'slug',
        'image',
        'description',
        'description_en',
        'order',
        'is_active',
    ];

    public function getNameAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->name_en)) {
            return $this->name_en;
        }
        return $value;
    }

    public function getDescriptionAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->description_en)) {
            return $this->description_en;
        }
        return $value;
    }

    /**
     * Scope untuk mengambil destinasi yang aktif dan urut
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order', 'asc');
    }

    /**
     * Boot function untuk generate slug otomatis saat simpan data
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($destination) {
            $destination->slug = Str::slug($destination->name);
        });
    }
}
