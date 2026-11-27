<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_en',
        'description',
        'description_en',
        'image',
        'type',
        'order',
        'is_active'
    ];

    /**
     * Accessor untuk Judul Bilingual
     */
    public function getTitleAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->title_en)) {
            return $this->title_en;
        }
        return $value;
    }

    /**
     * Accessor untuk Deskripsi Bilingual
     */
    public function getDescriptionAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->description_en)) {
            return $this->description_en;
        }
        return $value;
    }

    /**
     * Scope untuk mengambil galeri yang aktif dan urut
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order', 'asc');
    }

    /**
     * Helper untuk mendapatkan class CSS Bento Grid berdasarkan tipe
     */
    public function getGridClassAttribute()
    {
        return match ($this->type) {
            'large' => 'item-large',
            'wide'  => 'item-wide',
            default => '',
        };
    }

    /**
     * Mendapatkan label tipe galeri yang terjemahkan
     */
    public function getTypeLabelAttribute()
    {
        return match ($this->type) {
            'large' => __('Large'),
            'wide'  => __('Wide'),
            default => __('Normal'),
        };
    }
}
