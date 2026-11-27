<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSetting extends Model
{
    protected $fillable = [
        'founder_name',
        'heading',
        'heading_en',
        'opening_story',
        'opening_story_en',
        'quote',
        'quote_en',
        'mission_text',
        'mission_text_en',
        'image_path',
    ];

    public function getHeadingAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->heading_en)) {
            return $this->heading_en;
        }
        return $value;
    }

    public function getOpeningStoryAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->opening_story_en)) {
            return $this->opening_story_en;
        }
        return $value;
    }

    public function getQuoteAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->quote_en)) {
            return $this->quote_en;
        }
        return $value;
    }

    public function getMissionTextAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->mission_text_en)) {
            return $this->mission_text_en;
        }
        return $value;
    }
}
