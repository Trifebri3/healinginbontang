<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Recommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'title',
        'title_en',
        'badge',
        'badge_en',
        'slug',
        'image',
        'location',
        'location_en',
        'short_description',
        'short_description_en',
        'content',
        'content_en',
        'price_range',
        'address',
        'phone',
        'order',
        'is_active',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $baseSlug = Str::slug($model->title);
                $slug = $baseSlug;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $count++;
                }
                $model->slug = $slug;
            }
        });
    }

    public function getTitleAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->title_en)) {
            return $this->title_en;
        }
        return $value;
    }

    public function getBadgeAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->badge_en)) {
            return $this->badge_en;
        }
        return $value;
    }

    public function getLocationAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->location_en)) {
            return $this->location_en;
        }
        return $value;
    }

    public function getShortDescriptionAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->short_description_en)) {
            return $this->short_description_en;
        }
        return $value;
    }

    public function getContentAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->content_en)) {
            return $this->content_en;
        }
        return $value;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order', 'asc');
    }

    public function scopeCategory($query, $cat)
    {
        return $query->where('category', $cat);
    }
}
