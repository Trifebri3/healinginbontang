<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_en',
        'subtitle',
        'subtitle_en',
        'video_url',
        'wa_link',
    ];

    public function getTitleAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->title_en)) {
            return $this->title_en;
        }
        return $value;
    }

    public function getSubtitleAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->subtitle_en)) {
            return $this->subtitle_en;
        }
        return $value;
    }
}
