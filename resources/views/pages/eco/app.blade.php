<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Eco-Tourism Bontang | Healing in Bontang</title>

    <!-- Font yang lebih dinamis -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,900;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        :root {
            --bg-color: #f8fafc;
            --text-color: #0f172a;
            --primary-eco: #00695c;
            --accent-lime: #c6ff00;
            --glass: rgba(255, 255, 255, 0.8);
            --card-bg: #ffffff;
        }

        body.dark-mode {
            --bg-color: #051412;
            --text-color: #f1f5f9;
            --glass: rgba(10, 31, 28, 0.8);
            --card-bg: #0d2b26;
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            overflow-x: hidden;
            transition: background-color 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* --- Custom Cursor Nyentrik --- */
        .cursor-dot {
            width: 8px; height: 8px; background: var(--accent-lime);
            position: fixed; top: 0; left: 0; border-radius: 50%;
            z-index: 9999; pointer-events: none; transition: transform 0.1s;
        }
        .cursor-outline {
            width: 40px; height: 40px; border: 2px solid var(--primary-eco);
            position: fixed; top: 0; left: 0; border-radius: 50%;
            z-index: 9998; pointer-events: none; transition: transform 0.15s cubic-bezier(0.25, 1, 0.5, 1);
        }

        /* --- Preloader dengan Animasi Liquid --- */
        #preloader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: var(--primary-eco); display: flex; justify-content: center; align-items: center; z-index: 9999;
        }
        .loader-content { text-align: center; color: white; }
        .loader-logo { width: 120px; filter: brightness(0) invert(1); animation: float 3s ease-in-out infinite; }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }



        /* Typography Focus */
        h1, h2, .font-playfair { font-family: 'Playfair Display', serif; }

        @stack('styles')
    </style>
</head>
<body class="light-mode">

    <!-- Custom Cursor Elements -->
    <div class="cursor-dot"></div>
    <div class="cursor-outline"></div>

    <!-- Preloader -->
    <div id="preloader">
        <div class="loader-content">
            <img src="{{ asset('images/eco.png') }}" alt="Loading" class="loader-logo">
            <p style="margin-top: 20px; letter-spacing: 5px; font-weight: 800;">{{ __('MENYELAM...') }}</p>
        </div>
    </div>

    @include('pages.eco.header')

    <main>
        @yield('content')
    </main>

    @include('pages.eco.footer')

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        // AOS Animation
        AOS.init({ duration: 1000, once: true, offset: 100 });

        // Custom Cursor Logic
        const dot = document.querySelector('.cursor-dot');
        const outline = document.querySelector('.cursor-outline');
        window.addEventListener('mousemove', (e) => {
            dot.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`;
            outline.style.transform = `translate(${e.clientX - 16}px, ${e.clientY - 16}px)`;
        });

        // Preloader Logic
        window.addEventListener('load', () => {
            const preloader = document.getElementById('preloader');
            preloader.style.transition = 'opacity 0.8s ease';
            preloader.style.opacity = '0';
            setTimeout(() => { preloader.style.display = 'none'; }, 800);
        });

    </script>
</body>
</html>
