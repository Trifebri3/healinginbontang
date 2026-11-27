<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    \App\Models\AboutSetting::create([
        'founder_name' => 'Suryani Ino',
        'heading' => 'Lebih dari Sekadar Perjalanan, Jembatan Keseimbangan.',
        'opening_story' => 'Halo, saya Suryani Ino...',
        'quote' => 'Healing adalah undangan untuk menemukan kembali makna liburan yang sesungguhnya.',
        'mission_text' => 'Kami berkomitmen pada ekowisata berkelanjutan...',
        // image_path dikosongkan dulu agar pakai fallback kakino.png
    ]);
}
}
