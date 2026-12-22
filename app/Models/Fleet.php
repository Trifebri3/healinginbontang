<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fleet extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'badge',
        'image',
        'capacity',
        'summary',
        'description',
        'charter_price_text',
        'charter_note',
        'specs',
        'facilities',
        'safety',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order', 'asc')->orderBy('id', 'asc');
    }

    private function splitLines(?string $text): array
    {
        if (empty($text)) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }

    public function getSpecsListAttribute(): array
    {
        return $this->splitLines($this->specs);
    }

    public function getFacilitiesListAttribute(): array
    {
        return $this->splitLines($this->facilities);
    }

    public function getSafetyListAttribute(): array
    {
        return $this->splitLines($this->safety);
    }
}
