<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'category',
        'image',
        'excerpt',
        'excerpt_en',
        'content',
        'content_en',
        'read_time',
        'published_at',
        'meta_json'
    ];

    /**
     * Casting atribut ke tipe data tertentu
     */
    protected $casts = [
        'published_at' => 'date',
        'meta_json' => 'json',
        'read_time' => 'integer'
    ];

    /**
     * Accessor untuk Judul Bilingual
     */
    public function getTitleAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->title_en)) {
            return $this->title_en;
        }
        return $value;
    }

    /**
     * Accessor untuk Excerpt Bilingual
     */
    public function getExcerptAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->excerpt_en)) {
            return $this->excerpt_en;
        }
        return $value;
    }

    /**
     * Accessor untuk Konten Bilingual
     */
    public function getContentAttribute($value)
    {
        if (app()->getLocale() === 'en' && !empty($this->content_en)) {
            return $this->content_en;
        }
        return $value;
    }

    /**
     * Otomatis membuat slug saat judul diinput jika slug kosong
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }
}
