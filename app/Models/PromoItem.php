<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoItem extends Model
{
    protected $fillable = [
        'promo_id', 
        'category', 
        'category_en',
        'old_price', 
        'new_price',
        'badge_text', 
        'badge_text_en',
        'discount_label', 
        'discount_label_en',
        'short_desc', 
        'short_desc_en',
        'type', 
        'pricing_details'
    ];

    public function getCategoryAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->category_en)) {
            return $this->category_en;
        }
        return $value;
    }

    public function getBadgeTextAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->badge_text_en)) {
            return $this->badge_text_en;
        }
        return $value;
    }

    public function getDiscountLabelAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->discount_label_en)) {
            return $this->discount_label_en;
        }
        return $value;
    }

    public function getShortDescAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->short_desc_en)) {
            return $this->short_desc_en;
        }
        return $value;
    }

    protected $casts = [
        'pricing_details' => 'array', // Memudahkan manipulasi data harga ganda
    ];

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }
}
