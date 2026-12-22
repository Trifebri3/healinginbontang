<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static ?self $cachedInstance = null;

    public static function current(): ?self
    {
        if (static::$cachedInstance === null) {
            static::$cachedInstance = static::first();
        }
        return static::$cachedInstance;
    }

    public static function clearCache(): void
    {
        static::$cachedInstance = null;
    }

    public function getHeroTrustPillsListAttribute(): array
    {
        if (empty($this->hero_trust_pills)) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->hero_trust_pills))));
    }
}
