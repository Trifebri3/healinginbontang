<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    // Tambahkan semua field yang diisi melalui $request di Controller ke sini
    protected $fillable = [
        'name',
        'location',
        'message',
        'rating',
        'photo',
        'is_active',
    ];
}