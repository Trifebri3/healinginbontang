<?php

namespace Database\Seeders;

use App\Models\Fleet;
use App\Models\SiteSetting;
use App\Models\TravelPackage;
use Illuminate\Database\Seeder;

class DynamicContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Site Settings (Kontak, Footer, Judul Section, Trust Pills, Keunggulan)
        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Healing in Bontang',
                'tagline' => 'Menyediakan pengalaman wisata bahari terbaik dan tak terlupakan di Kota Bontang.',
                'address' => 'Bontang, Kalimantan Timur',
                'email' => 'healinginbontang@gmail.com',
                'phone_display' => '+62 812-5211-8668',
                'instagram_url' => 'https://www.instagram.com/healinginbontang?igsh=c2xwdm1pYnk2cG9q',
                'tiktok_url' => 'https://www.tiktok.com/@healinginbontang?_r=1&_t=ZS-96ZLVrhvVKr',
                'facebook_url' => 'https://www.facebook.com/share/1DEk3UQwbk/?mibextid=wwXIfr',
                'hero_no_min_label' => 'Tanpa Minimal Peserta',
                'hero_trust_pills' => implode("\n", [
                    'Aman & Terpercaya',
                    'Armada Terawat',
                    'Ramah Lingkungan',
                ]),
                'pkg_eyebrow' => 'Harga & Fasilitas Lengkap',
                'pkg_title' => 'Paket Wisata Healing in Bontang',
                'pkg_subtitle' => 'Semua harga, fasilitas, jadwal perjalanan, dan info penting langsung tampil di bawah tanpa perlu klik sana-sini. Klik tombol hanya saat siap booking.',
                'pkg_banner_text' => 'Tidak Ada Minimal Peserta — Berangkat Mulai 1 Orang Maupun Rombongan!',
                'desti_eyebrow' => 'Destinasi Pilihan',
                'desti_title' => 'Jelajahi Keindahan Bontang',
                'desti_subtitle' => 'Seluruh destinasi bahari unggulan Kota Bontang yang dapat dikunjungi bersama kami.',
                'armada_eyebrow' => 'Armada Utama',
                'armada_title' => 'Kapal Wisata Andalan Healing in Bontang',
                'armada_subtitle' => 'Spesifikasi lengkap, fasilitas kapal, dan standar keselamatan langsung tampil tanpa perlu klik modal.',
                'why_badge' => 'Keunggulan Layanan',
                'why_title' => 'Mengapa Memilih Healing In Bontang?',
                'why_subtitle' => 'Kami siap memastikan perjalanan wisata Anda di Kota Bontang aman, menyenangkan, dan berkesan.',
                'galeri_eyebrow' => 'Galeri Perjalanan',
                'galeri_title' => 'Momen Seru di Bontang',
                'galeri_subtitle' => 'Dokumentasi langsung perjalanan, keindahan destinasi, dan pengalaman wisata bersama kami.',
                'testi_eyebrow' => 'Testimoni Pelanggan',
                'testi_title' => 'Pengalaman Nyata Wisatawan',
                'testi_subtitle' => 'Cerita asli dari mereka yang telah menjelajahi keindahan laut Bontang bersama kami.',
                'artikel_eyebrow' => 'Berita & Edukasi',
                'artikel_title' => 'Inspirasi Perjalanan',
                'artikel_subtitle' => 'Tips, panduan, dan cerita seru seputar wisata Bontang.',
                'cta_title' => 'Jangan Ragu untuk Hubungi Kami di WhatsApp Ya!',
                'cta_subtitle' => 'Kami siap membantu memberikan informasi dan menemani perjalanan wisata Anda di Kota Bontang. Tim kami siap merencanakan liburan terbaik Anda.',
                'cta_button_text' => 'Pesan Sekarang / Chat Admin',
            ]
        );

        // 2. Armada Utama Default
        if (Fleet::count() === 0) {
            Fleet::create([
                'name' => 'KM Healing Bontang',
                'badge' => 'Kapal Wisata Hiburan',
                'image' => null,
                'capacity' => 'Kapasitas: 30 Orang',
                'summary' => 'Panjang 16 Meter • Mesin Ganda',
                'description' => 'Kapal wisata modern khusus untuk penyeberangan ke Pulau Beras Basah, Pulau Segajah, Kampung Malahing, serta trip snorkeling. Dilengkapi area duduk santai dan sundeck atas yang lapang untuk foto.',
                'charter_price_text' => 'Mulai Rp 1.500.000 / trip',
                'charter_note' => 'Atau gabung trip reguler tanpa minimal peserta (mulai 1 orang).',
                'specs' => implode("\n", [
                    'Mesin ganda terawat, perjalanan stabil',
                    'Panjang 16 meter, kapasitas resmi 30 orang',
                    'Toilet bersih di kapal & ruang berteduh teduh',
                    'Dek atas (sundeck) lapang untuk bersantai & foto',
                ]),
                'facilities' => implode("\n", [
                    'Tempat duduk busa nyaman untuk 30 penumpang',
                    'Audio bluetooth & sound system karaoke/musik',
                    'Colokan charger HP selama perjalanan',
                    'Meja makan kecil untuk konsumsi di atas kapal',
                ]),
                'safety' => implode("\n", [
                    'Life jacket SNI 35 buah (dewasa & anak)',
                    'Ring buoy (ban pelampung darurat) 4 unit',
                    'Kotak P3K lengkap & obat darurat mabuk laut',
                    'Nahkoda & ABK berlisensi kecakapan laut resmi',
                ]),
                'order' => 1,
                'is_active' => true,
            ]);
        }

        // 3. Isi detail default ke TravelPackage yang field barunya masih kosong
        $defaultIncludes = implode("\n", [
            'Sewa kapal wisata PP & bahan bakar',
            'Pelampung (life jacket) SNI dewasa & anak',
            'Peralatan snorkeling (masker & snorkel)',
            'Pemandu wisata & nahkoda berlisensi resmi',
            'Kotak P3K laut & standar keamanan BPBD',
            'Dokumentasi foto selama perjalanan',
        ]);
        $defaultExcludes = 'belanja pribadi, transportasi luar kota ke pelabuhan Bontang, & tips sukarela crew.';
        $defaultItinerary = implode("\n", [
            '08.00–08.30 | Kumpul di Dermaga Tanjung Laut & briefing keselamatan',
            '08.30–09.30 | Berlayar menuju destinasi wisata bahari',
            '09.30–12.00 | Snorkeling, eksplorasi pulau & sesi foto underwater',
            '12.00–13.30 | Istirahat, makan siang & santai di pantai',
            '13.30–15.00 | Kembali ke Dermaga Tanjung Laut',
        ]);
        $defaultTerms = 'DP fleksibel via WhatsApp • Aman bagi yang tidak bisa berenang • Reschedule fleksibel bila cuaca buruk.';

        foreach (TravelPackage::all() as $pkg) {
            $updates = [];
            if (empty($pkg->description)) {
                $updates['description'] = 'Nikmati pengalaman wisata bahari terbaik di perairan jernih Kota Bontang bersama pemandu lokal berlisensi, aman untuk pemula, keluarga, maupun rombongan.';
            }
            if (empty($pkg->meeting_point)) {
                $updates['meeting_point'] = 'Dermaga Tanjung Laut';
            }
            if (empty($pkg->participant_note)) {
                $updates['participant_note'] = 'Tanpa Minimal Peserta';
            }
            if (empty($pkg->price_note)) {
                $updates['price_note'] = 'Bisa 1 orang • Diskon anak <6 thn';
            }
            if (empty($pkg->includes)) {
                $updates['includes'] = $defaultIncludes;
            }
            if (empty($pkg->excludes)) {
                $updates['excludes'] = $defaultExcludes;
            }
            if (empty($pkg->itinerary)) {
                $updates['itinerary'] = $defaultItinerary;
            }
            if (empty($pkg->terms)) {
                $updates['terms'] = $defaultTerms;
            }
            if (!empty($updates)) {
                $pkg->update($updates);
            }
        }
    }
}
