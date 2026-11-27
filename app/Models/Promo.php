<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'label', 
        'label_en',
        'title', 
        'title_en',
        'description', 
        'description_en',
        'end_date', 
        'wa_link', 
        'is_active'
    ];

    public function getLabelAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->label_en)) {
            return $this->label_en;
        }
        return $value;
    }

    public function getTitleAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->title_en)) {
            return $this->title_en;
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

    protected $casts = [
        'end_date' => 'datetime',
    ];

    /**
     * Relasi ke item tiket promo
     */
    public function items()
    {
        return $this->hasMany(PromoItem::class);
    }

    /**
     * Scope untuk mengambil promo yang sedang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('end_date', '>', now());
    }
}
