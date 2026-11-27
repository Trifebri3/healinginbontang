<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecommendationSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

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

    public function getSubtitleAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->subtitle_en)) {
            return $this->subtitle_en;
        }
        return $value;
    }
}
