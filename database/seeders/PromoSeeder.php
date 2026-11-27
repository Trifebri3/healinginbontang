<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
// database/seeders/PromoSeeder.php
public function run(): void
{
    $promo = \App\Models\Promo::create([
        'label' => 'Limited Offer',
        'title' => 'Promo Spesial Healing di Bontang',
        'description' => 'Kesempatan terbatas untuk menikmati keasrian alam dan jernihnya perairan Bontang.',
        'end_date' => now()->addDays(2),
        'wa_link' => 'https://wa.me/628123456789',
    ]);

    $promo->items()->create([
        'category' => 'Snorkeling Island Tour',
        'old_price' => 300000,
        'new_price' => 265000,
        'type' => 'main'
    ]);

    $promo->items()->create([
        'category' => 'Paket Anak',
        'badge_text' => 'Spesial Anak',
        'discount_label' => 'Save 50%',
        'short_desc' => 'Khusus usia di bawah 6 tahun',
        'new_price' => 0, // Placeholder
        'type' => 'child',
        'pricing_details' => [
            ['label' => 'Snorkeling', 'price' => 132500],
            ['label' => 'Non-Snorkeling', 'price' => 107500]
        ]
    ]);
}
}
