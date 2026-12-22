<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TravelPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'slug',
        'image',
        'duration',
        'duration_en',
        'rating',
        'old_price',
        'current_price',
        'promo_badge',
        'description',
        'meeting_point',
        'participant_note',
        'price_note',
        'includes',
        'excludes',
        'itinerary',
        'terms',
        'sort_order',
        'is_pinned',
    ];

    public function getNameAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->name_en)) {
            return $this->name_en;
        }
        return $value;
    }

    public function getDurationAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->duration_en)) {
            return $this->duration_en;
        }
        return $value;
    }

    // Cast attributes untuk memastikan tipe data benar
    protected $casts = [
        'old_price' => 'decimal:2',
        'current_price' => 'decimal:2',
        'is_pinned' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Fungsi otomatis membuat slug saat name diisi atau diperbarui
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($package) {
            $package->slug = Str::slug($package->name);
        });

        static::updating(function ($package) {
            // Update slug jika nama berubah
            if ($package->isDirty('name')) {
                $package->slug = Str::slug($package->name);
            }
        });
    }

    /**
     * Scope untuk mengurutkan paket secara otomatis
     * Gunakan di Controller: TravelPackage::ordered()->get();
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('is_pinned', 'desc')
                     ->orderBy('sort_order', 'asc')
                     ->orderBy('created_at', 'desc');
    }

    private function splitLines(?string $text): array
    {
        if (empty($text)) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }

    public function getIncludesListAttribute(): array
    {
        return $this->splitLines($this->includes);
    }

    public function getExcludesListAttribute(): array
    {
        return $this->splitLines($this->excludes);
    }

    public function getItineraryListAttribute(): array
    {
        $items = [];
        foreach ($this->splitLines($this->itinerary) as $line) {
            if (str_contains($line, '|')) {
                [$time, $desc] = array_map('trim', explode('|', $line, 2));
                $items[] = ['time' => $time, 'desc' => $desc];
            } else {
                $items[] = ['time' => '', 'desc' => $line];
            }
        }
        return $items;
    }
}