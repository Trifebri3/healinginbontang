<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">

<!-- Primary SEO & GEO Metadata -->
<title>@yield('title', 'Paket Wisata Bontang | Tour & Snorkeling Bahari - Healing in Bontang')</title>

<meta name="description" content="@yield('meta_description', 'Jelajahi wisata bahari terbaik di Kota Bontang: Paket Pulau Beras Basah, Pulau Segajah, Snorkeling, dan Sewa Kapal Wisata aman & terpercaya bersama Healing in Bontang.')">
<meta name="keywords" content="@yield('meta_keywords', 'paket wisata bontang, wisata bahari bontang, snorkeling bontang, pulau beras basah, pulau segajah, sewa kapal wisata bontang, tour bontang, healing in bontang')">
<meta name="author" content="Healing in Bontang">
<meta name="robots" content="index, follow">

<!-- Geographic Meta for Local Search (EO / Local SEO) -->
<meta name="geo.region" content="ID-KI">
<meta name="geo.placename" content="Bontang, Kalimantan Timur">
<meta name="geo.position" content="0.1333;117.5000">
<meta name="ICBM" content="0.1333, 117.5000">

<!-- Canonical URL & Agentic Discovery -->
<link rel="canonical" href="{{ url()->current() }}">
<link rel="alternate" type="text/plain" title="LLMs.txt" href="{{ url('/llms.txt') }}">
<link rel="ard" type="application/json" href="{{ url('/.well-known/ard.json') }}">

<!-- Favicon & Mobile Icons -->
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
<link rel="preload" as="image" href="{{ asset('images/logo-96.webp') }}" type="image/webp" fetchpriority="high">

<!-- Open Graph / Meta (Facebook, WhatsApp Rich Preview, Instagram) -->
<meta property="og:type" content="website">
<meta property="og:title" content="@yield('og_title', 'Paket Wisata Bontang | Tour & Snorkeling Bahari - Healing in Bontang')">
<meta property="og:description" content="@yield('og_description', 'Jelajahi wisata bahari terbaik di Kota Bontang: Paket Pulau Beras Basah, Pulau Segajah, Snorkeling, dan Sewa Kapal Wisata aman & terpercaya bersama Healing in Bontang.')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image', asset('images/logo-healinginbontang.jpg'))">
<meta property="og:image:secure_url" content="@yield('og_image', asset('images/logo-healinginbontang.jpg'))">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Healing in Bontang - Wisata Bahari & Paket Snorkeling">
<meta property="og:site_name" content="Healing in Bontang">
<meta property="og:locale" content="{{ app()->getLocale() == 'en' ? 'en_US' : 'id_ID' }}">

<!-- Twitter / X Cards -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('og_title', 'Paket Wisata Bontang | Tour & Snorkeling Bahari - Healing in Bontang')">
<meta name="twitter:description" content="@yield('og_description', 'Jelajahi wisata bahari terbaik di Kota Bontang: Paket Pulau Beras Basah, Pulau Segajah, Snorkeling, dan Sewa Kapal Wisata aman & terpercaya bersama Healing in Bontang.')">
<meta name="twitter:image" content="@yield('og_image', asset('images/logo-healinginbontang.jpg'))">
<meta name="twitter:image:alt" content="Healing in Bontang - Wisata Bahari & Paket Snorkeling">

<!-- Google Analytics (GA4 - Non-blocking / Deferred) -->
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-Q4GCWECKGH');
  window.addEventListener('load', function() {
    var ga = document.createElement('script');
    ga.async = true;
    ga.src = 'https://www.googletagmanager.com/gtag/js?id=G-Q4GCWECKGH';
    document.head.appendChild(ga);
  });
</script>

<!-- Structured Data (Schema.org @graph for LocalBusiness, WebSite, FAQPage, SEO, AEO & GEO) -->
@php
    $__site = \App\Models\SiteSetting::current();
    $__hero = \App\Models\HeroSetting::first();
    $__waRaw = preg_replace('/[^0-9]/', '', $__hero->wa_link ?? '6281252118668');
    $__waNum = !empty($__waRaw) ? $__waRaw : '6281252118668';
    $__schemaEmail = $__site->email ?? 'healinginbontang@gmail.com';
    $__schemaName = $__site->site_name ?? 'Healing in Bontang';
@endphp
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "TravelAgency",
      "@id": "{{ url('/') }}#organization",
      "name": "{{ $__schemaName }}",
      "alternateName": [
        "Healing In Bontang",
        "Wisata Bahari Bontang",
        "Tour Guide Bontang",
        "Snorkeling Bontang"
      ],
      "url": "{{ url('/') }}",
      "logo": "{{ asset('images/logo.png') }}",
      "image": "{{ asset('images/kapal.jpg') }}",
      "description": "Jasa wisata bahari dan ekowisata resmi di Kota Bontang: Paket Pulau Beras Basah, Pulau Segajah, Snorkeling, dan Sewa Kapal Wisata.",
      "telephone": "+{{ $__waNum }}",
      "email": "{{ $__schemaEmail }}",
      "priceRange": "Rp 150.000 - Rp 1.500.000",
      "currenciesAccepted": "IDR",
      "paymentAccepted": "Cash, Bank Transfer, QRIS",
      "areaServed": [
        {
          "@@type": "City",
          "name": "Bontang"
        },
        {
          "@@type": "AdministrativeArea",
          "name": "Kalimantan Timur"
        },
        {
          "@@type": "Country",
          "name": "Indonesia"
        }
      ],
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "Pelabuhan Tanjung Laut",
        "addressLocality": "Bontang",
        "addressRegion": "Kalimantan Timur",
        "postalCode": "75321",
        "addressCountry": "ID"
      },
      "geo": {
        "@@type": "GeoCoordinates",
        "latitude": 0.1333,
        "longitude": 117.5000
      },
      "openingHoursSpecification": {
        "@@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"
        ],
        "opens": "07:00",
        "closes": "18:00"
      },
      "sameAs": [
        "https://www.instagram.com/healinginbontang",
        "https://www.tiktok.com/@healinginbontang",
        "https://www.facebook.com/share/1DEk3UQwbk/"
      ]
    },
    {
      "@@type": "WebSite",
      "@id": "{{ url('/') }}#website",
      "url": "{{ url('/') }}",
      "name": "Healing in Bontang",
      "publisher": {
        "@id": "{{ url('/') }}#organization"
      },
      "potentialAction": {
        "@@type": "SearchAction",
        "target": "{{ route('packages.index') }}?search={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    },
    {
      "@@type": "FAQPage",
      "@id": "{{ url('/') }}#faq",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "Apa saja destinasi wisata bahari unggulan di Bontang?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Destinasi wisata bahari unggulan di Kota Bontang meliputi Pulau Beras Basah dengan pasir putih dan mercusuarnya, Pulau Segajah yang hanya timbul saat air laut surut, Pondok Pasilan, dan Kampung Atas Air Bontang Kuala."
          }
        },
        {
          "@@type": "Question",
          "name": "Berapa harga paket wisata dan snorkeling di Healing in Bontang?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Harga paket wisata dan snorkeling di Healing in Bontang mulai dari Rp 150.000 hingga Rp 300.000 per orang, sudah mencakup sewa kapal wisata PP, pelampung (life jacket) SNI, masker snorkel, pemandu lokal berlisensi, dan dokumentasi foto bawah air."
          }
        },
        {
          "@@type": "Question",
          "name": "Apakah aman berwisata bahari bagi pemula yang tidak bisa berenang?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Sangat aman. Setiap peserta difasilitasi pelampung bersertifikasi SNI dengan daya apung tinggi dan didampingi langsung oleh pemandu lokal berlisensi selama di kapal maupun saat berada di dalam air."
          }
        },
        {
          "@@type": "Question",
          "name": "Berapa kapasitas kapal wisata andalan Healing in Bontang?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Armada utama kami, KM Healing Bontang, memiliki kapasitas resmi hingga 30 orang penumpang dengan fasilitas kabin nyaman, deck santai, pelampung keselamatan lengkap, dan sound system."
          }
        },
        {
          "@@type": "Question",
          "name": "Apakah ada minimal peserta untuk paket wisata?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Tidak ada minimal peserta. Healing in Bontang melayani perjalanan mulai dari 1 orang peserta maupun rombongan keluarga dan instansi."
          }
        },
        {
          "@@type": "Question",
          "name": "Bagaimana cara melakukan pemesanan paket wisata?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Pemesanan dapat dilakukan langsung secara mudah dan cepat melalui kontak WhatsApp resmi Healing in Bontang di nomor +62 812-5211-8668."
          }
        }
      ]
    }
  ]
}
</script>

<!-- Performance Preconnects & Non-Blocking Font/CSS Loading -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://www.youtube-nocookie.com" crossorigin>
<link rel="preconnect" href="https://www.youtube.com" crossorigin>
<link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&family=Inter:wght@400;600;700;800&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&family=Inter:wght@400;600;700;800&display=swap"></noscript>
<link rel="preload" href="{{ asset('vendor/aos/aos.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="{{ asset('vendor/aos/aos.css') }}"></noscript>

 <style>
    :root {
        --bg-color: #ffffff;
        --text-color: #1e293b;
        --primary-blue: #1a4f8b;
        --font-size-base: 16px;
        --line-height: 1.6;
    }

    /* --- Accessibility Modes --- */
    body.dark-mode {
        --bg-color: #0f172a;
        --text-color: #f8fafc;
        background-color: var(--bg-color);
        color: var(--text-color);
    }

    body.color-blind { filter: grayscale(1) contrast(1.3); }

    body.reading-mode {
        background-color: #f4ecd8 !important;
        color: #1a1a1a !important;
    }
    body.reading-mode main {
        max-width: 850px;
        margin: 0 auto;
        line-height: 2.2;
        font-size: 1.25rem;
        padding: 40px 20px;
    }

    /* High Contrast untuk Disabilitas Visual */
    body.high-contrast {
        --bg-color: #000000;
        --text-color: #ffff00;
        --primary-blue: #ffffff;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; transition: background 0.3s, color 0.3s, font-size 0.2s; }
    body { background-color: var(--bg-color); color: var(--text-color); font-size: var(--font-size-base); line-height: var(--line-height); overflow-x: hidden; }

    /* Preloader dengan Warna Logo Biru */
    #preloader { 
        position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
        background: var(--bg-color); display: flex; justify-content: center; 
        align-items: center; z-index: 9999; 
    }
    
    .loader-logo { 
        width: 120px; 
        animation: pulse-logo 1.5s infinite ease-in-out;
        /* Filter Biru Solid (mendekati #1a4f8b) */
        filter: brightness(0) saturate(100%) invert(17%) sepia(93%) saturate(1478%) hue-rotate(204deg) brightness(92%) contrast(97%);
    }

    @keyframes pulse-logo { 
        0%, 100% { transform: scale(1); opacity: 1; } 
        50% { transform: scale(1.1); opacity: 0.7; } 
    }

    @media (max-width: 768px) {
    }
</style>
    @stack('styles')
</head>
<body>

    <!-- Preloader -->


    @include('public.layouts.header')

    <main id="main-content" role="main">
        @yield('content')
    </main>

    @include('public.layouts.footer')

    <!-- Scripts (Deferred for Maximum Performance & Zero TBT) -->
    <script src="{{ asset('vendor/aos/aos.js') }}" defer></script>
    <script>
        window.addEventListener('load', function() {
            var runAos = function() {
                if (typeof AOS !== 'undefined') {
                    AOS.init({ duration: 700, once: true, offset: 50 });
                }
            };
            if ('requestIdleCallback' in window) {
                requestIdleCallback(runAos, { timeout: 600 });
            } else {
                setTimeout(runAos, 150);
            }
        });
    </script>


    @stack('scripts')


</body>
</html>
