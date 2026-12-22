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
        return \App\Support\RichText::lines($this->hero_trust_pills);
    }
}
