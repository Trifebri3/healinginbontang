<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visitor extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'ip_address',
        'page_url',
        'user_agent',
        'device',
        'platform',
        'browser',
        'visit_date'
    ];

    /**
     * Casting tipe data agar lebih mudah dikelola.
     */
    protected $casts = [
        'visit_date' => 'date',
    ];

    /**
     * Scope untuk mengambil statistik hari ini.
     */
    public function scopeToday($query)
    {
        return $query->where('visit_date', now()->toDateString());
    }

    /**
     * Scope untuk mengambil tren kunjungan beberapa hari terakhir.
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('visit_date', '>=', now()->subDays($days))
                     ->selectRaw('visit_date, count(*) as total')
                     ->groupBy('visit_date')
                     ->orderBy('visit_date', 'asc');
    }
}
