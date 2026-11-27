<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $fillable = [
        'title',
        'image',
        'link',
        'position',
        'start_date',
        'end_date',
        'is_active'
    ];

    // Tambahkan ini agar kolom otomatis jadi objek Carbon
    protected $casts = [
        'start_date' => 'datetime',
        'end_date'   => 'datetime',
        'is_active'  => 'boolean',
    ];
}
