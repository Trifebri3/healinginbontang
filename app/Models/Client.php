<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    // Tambahkan baris ini
    protected $fillable = [
        'name',
        'logo',
        'website_link',
        'is_active',
        'sort_order'
    ];
}
