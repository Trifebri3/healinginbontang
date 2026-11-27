<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HeroSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    \App\Models\HeroSetting::create([
        'title' => 'Discover Magic of East Borneo',
        'subtitle' => 'Travel is the movement of people between distant geographical locations...',
        'video_url' => 'https://www.youtube.com/embed/fJA1kar8ihE',
        'wa_link' => 'https://wa.me/628123456789',
    ]);
}
}
