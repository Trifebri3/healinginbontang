@php
    $heroSetting = App\Models\HeroSetting::first();
    $headerWa = $heroSetting->wa_link ?? '6281252118668';
    $headerWaClean = preg_replace('/[^0-9]/', '', $headerWa);
    $headerWaNumber = !empty($headerWaClean) ? $headerWaClean : '6281252118668';

    // Status Rekomendasi (Bisa diaktifkan/dinonaktifkan dari Admin)
    $rekomSetting = App\Models\RecommendationSetting::first();
    $showRekom = !$rekomSetting || $rekomSetting->is_active;

    // Ambil data promo aktif untuk dropdown
    $activePromos = App\Models\Promo::where('is_active', true)
                                    ->where('end_date', '>', now())
                                    ->orderBy('created_at', 'desc')
                                    ->take(3)
                                    ->get();
@endphp

<header class="site-header">
    <div class="header-container">
        <a href="{{ url('/') }}" class="logo-container">
            <picture>
                <source srcset="{{ asset('images/logo.webp') }}" type="image/webp">
                <img src="{{ asset('images/logo.png') }}" alt="Healing in Bontang Logo" class="logo-image" width="160" height="43" fetchpriority="high">
            </picture>
        </a>

        <nav id="nav-menu" class="nav-wrapper">
            <ul class="nav-list">
                <li><a href="{{ url('/#home') }}" class="nav-link" data-section="home">{{ __('Home') }}</a></li>
                <li><a href="{{ route('packages.index') }}" class="nav-link">{{ __('Paket Wisata') }}</a></li>
                <li><a href="{{ url('/#destinasi') }}" class="nav-link" data-section="destinasi">{{ __('Destinasi') }}</a></li>

                @if($activePromos->count() > 0)
                <li class="dropdown">
                    <a href="{{ url('/#promo') }}" class="dropbtn nav-link" data-section="promo">
                        {{ __('Promo') }}
                        <svg class="dropdown-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <path d="M6 9l6 6 6-6"/>
                        </svg>
                    </a>
                    <ul class="dropdown-content">
                        @foreach($activePromos as $promo)
                            <li><a href="{{ url('/#promo') }}">{{ $promo->title }}</a></li>
                        @endforeach
                    </ul>
                </li>
                @else
                    <li><a href="{{ url('/#promo') }}" class="nav-link" data-section="promo">{{ __('Promo') }}</a></li>
                @endif

                <li><a href="{{ url('/#statistik') }}" class="nav-link" data-section="tentang">{{ __('Tentang Kami') }}</a></li>
                <li><a href="{{ url('/#unit-kapal') }}" class="nav-link" data-section="unit-kapal">{{ __('Unit Kapal') }}</a></li>
                <li><a href="{{ url('/#testimoni') }}" class="nav-link" data-section="testimoni">{{ __('Testimoni') }}</a></li>
                @if($showRekom)
                    <li><a href="{{ url('/#rekomendasi') }}" class="nav-link" data-section="rekomendasi">{{ __('Rekomendasi') }}</a></li>
                @endif
                <li><a href="{{ route('galleries.index') }}" class="nav-link">{{ __('Galeri') }}</a></li>
                <li><a href="{{ route('posts.index') }}" class="nav-link">{{ __('Blog') }}</a></li>
                <li><a href="{{ url('/#kontak') }}" class="nav-link" data-section="kontak">{{ __('Kontak') }}</a></li>
            </ul>

            <div class="mobile-cta-wrapper">
                <a href="https://wa.me/{{ $headerWaNumber }}?text={{ urlencode(__('Halo saya ingin memesan paket wisata Healing In Bontang')) }}"
                   class="cta-button mobile-cta" target="_blank" rel="noopener noreferrer">
                    {{ __('Pesan Sekarang') }}
                </a>
            </div>
        </nav>

        <div class="header-actions">
            <div class="lang-selector">
                <a href="{{ route('lang.switch', 'id') }}" class="lang-btn {{ app()->getLocale() == 'id' ? 'active' : '' }}">ID</a>
                <span class="lang-separator">|</span>
                <a href="{{ route('lang.switch', 'en') }}" class="lang-btn {{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
            </div>

            <a href="https://wa.me/{{ $headerWaNumber }}?text={{ urlencode(__('Halo saya ingin memesan paket wisata Healing In Bontang')) }}"
               class="cta-button desktop-cta" target="_blank" rel="noopener noreferrer">
                {{ __('Pesan Sekarang') }}
            </a>

            <button class="mobile-toggle" id="menu-btn" aria-label="Menu" aria-expanded="false">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6" class="line-1"></line>
                    <line x1="3" y1="12" x2="21" y2="12" class="line-2"></line>
                    <line x1="3" y1="18" x2="21" y2="18" class="line-3"></line>
                </svg>
            </button>
        </div>
    </div>
</header>

<style>
    /* --- Base & Reset Layout --- */
    html {
        scroll-padding-top: 80px;
        scroll-behavior: smooth;
    }

    .site-header {
        background-color: rgba(255, 255, 255, 0.98);
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        position: sticky;
        top: 0;
        width: 100%;
        z-index: 1000;
        transition: background 0.3s ease, box-shadow 0.3s ease;
    }

    .header-container {
        max-width: 1300px;
        margin: 0 auto;
        padding: 14px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .logo-container {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    .logo-image {
        height: 46px;
        width: auto;
        object-fit: contain;
        transition: height 0.3s ease;
    }

    /* --- Desktop Navigation --- */
    .nav-list {
        display: flex;
        list-style: none;
        gap: 22px;
        align-items: center;
        margin: 0;
        padding: 0;
    }

    .nav-link {
        text-decoration: none;
        color: #475569;
        font-size: 14px;
        font-weight: 500;
        padding: 6px 0;
        transition: color 0.25s ease;
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .nav-link:hover, .nav-link.active {
        color: #1a4f8b;
    }

    .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 100%;
        height: 2.5px;
        background: #1a4f8b;
        border-radius: 4px;
    }

    /* --- Dropdown Engine (Desktop) --- */
    .dropdown {
        position: relative;
    }

    .dropdown-icon {
        margin-left: 4px;
        transition: transform 0.2s ease;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        background-color: #ffffff;
        min-width: 200px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.1);
        border-radius: 10px;
        padding: 8px 0;
        margin-top: 12px;
        z-index: 100;
        border: 1px solid #f1f5f9;
        list-style: none;
    }

    .dropdown-content li a {
        padding: 10px 18px;
        display: block;
        color: #64748b;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .dropdown-content li a:hover {
        background-color: #f8fafc;
        color: #1a4f8b;
        padding-left: 22px;
    }

    .dropdown:hover .dropdown-content {
        display: block;
        animation: headerFadeIn 0.25s ease forwards;
    }

    .dropdown:hover .dropdown-icon {
        transform: rotate(180deg);
    }

    /* --- Actions Area --- */
    .header-actions {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-shrink: 0;
    }

    .lang-selector {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        padding: 6px 14px;
        border-radius: 30px;
        border: 1px solid #e2e8f0;
    }

    .lang-btn {
        text-decoration: none;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        transition: color 0.2s ease;
    }

    .lang-btn.active, .lang-btn:hover {
        color: #1a4f8b;
    }

    .lang-separator {
        color: #cbd5e1;
        font-size: 11px;
    }

    /* --- Buttons System --- */
    .cta-button {
        background-color: #1a4f8b;
        color: #ffffff;
        padding: 10px 24px;
        border-radius: 30px;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(26, 79, 139, 0.15);
        text-align: center;
        white-space: nowrap;
    }

    .cta-button:hover {
        background-color: #123c6d;
        transform: translateY(-1.5px);
        box-shadow: 0 6px 16px rgba(26, 79, 139, 0.25);
    }

    .mobile-cta-wrapper {
        display: none;
    }

    .mobile-toggle {
        display: none;
        background: none;
        border: none;
        color: #1a4f8b;
        padding: 4px;
        cursor: pointer;
    }

    /* Animation Keyframes */
    @keyframes headerFadeIn {
        from { opacity: 0; transform: translate(-50%, 6px); }
        to { opacity: 1; transform: translate(-50%, 0); }
    }

    /* ==========================================================================
       RESPONSIVE BREAKPOINTS (BREAKS TO MOBILE AT 1024PX)
       ========================================================================== */
    @media (max-width: 1024px) {
        .logo-image { height: 38px; }
        .desktop-cta { display: none; }
        .mobile-toggle { display: block; }

        /* Transformasi Menu Navigasi Menjadi Panel Drawer Dropdown */
        .nav-wrapper {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.08);
            padding: 24px;
            max-height: calc(100vh - 70px);
            overflow-y: auto;
            display: none; /* Dikontrol via class .open di JS */
        }

        .nav-wrapper.open {
            display: block;
        }

        .nav-list {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }

        .nav-list li {
            width: 100%;
        }

        .nav-link {
            display: flex;
            justify-content: space-between;
            padding: 12px 14px;
            background: #f8fafc;
            border-radius: 8px;
            font-size: 14.5px;
            color: #334155;
        }

        .nav-link.active {
            background: #f0f7ff;
            color: #1a4f8b;
            font-weight: 600;
        }

        .nav-link.active::after {
            display: none; /* Matikan underline di HP */
        }

        /* Penyesuaian Dropdown Menu di HP */
        .dropdown-content {
            position: static;
            transform: none;
            box-shadow: none;
            border: none;
            background: #ffffff;
            padding: 4px 0 4px 16px;
            margin-top: 4px;
            display: none;
        }

        .dropdown.active .dropdown-content {
            display: block;
        }

        .dropdown.active .dropdown-icon {
            transform: rotate(180deg);
        }

        /* Posisikan tombol CTA HP agar mencolok */
        .mobile-cta-wrapper {
            display: block;
            margin-top: 20px;
            padding: 0 4px;
        }

        .mobile-cta {
            display: block;
            width: 100%;
            padding: 14px;
            font-size: 15px;
        }

        /* Efek Animasi Hamburger Menu (X-state) */
        .nav-wrapper.open ~ .header-actions .mobile-toggle .line-2 { opacity: 0; }
        .nav-wrapper.open ~ .header-actions .mobile-toggle .line-1 { transform: translateY(6px) rotate(45deg); transform-origin: center; }
        .nav-wrapper.open ~ .header-actions .mobile-toggle .line-3 { transform: translateY(-6px) rotate(-45deg); transform-origin: center; }
    }

    @media (max-width: 480px) {
        .header-container { padding: 12px 16px; }
        .logo-image { height: 34px; }
        .lang-selector { padding: 5px 10px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuBtn = document.getElementById('menu-btn');
    const navMenu = document.getElementById('nav-menu');

    if (!menuBtn || !navMenu) return;

    // --- 1. TOGGLE MENU MOBILE ---
    menuBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        const isOpen = navMenu.classList.toggle('open');
        menuBtn.setAttribute('aria-expanded', isOpen);

        // Kunci/buka scroll body utama saat menu terbuka
        document.body.style.overflow = isOpen ? 'hidden' : '';
    });

    // --- 2. DROPDOWN KLIK DI HP ---
    const dropdowns = document.querySelectorAll('.dropdown');
    dropdowns.forEach(dropdown => {
        const dropbtn = dropdown.querySelector('.dropbtn');

        if (dropbtn) {
            dropbtn.addEventListener('click', function(e) {
                if (window.innerWidth <= 1024) {
                    e.preventDefault(); // Cegah lompat ke href anchor langsung
                    dropdown.classList.toggle('active');
                }
            });
        }
    });

    // --- 3. LINK CLICK ACTION (AUTO CLOSE MENU) ---
    const navLinks = document.querySelectorAll('.nav-link:not(.dropbtn), .dropdown-content a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 1024) {
                navMenu.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    });

    // --- 4. CLOSE MENU JIKA KLIK LUAR AREA ---
    document.addEventListener('click', function(event) {
        if (!navMenu.contains(event.target) && !menuBtn.contains(event.target)) {
            if (navMenu.classList.contains('open')) {
                navMenu.classList.remove('open');
                document.body.style.overflow = '';
            }
        }
    });

    // --- 5. DETEKSI SCROLL UNTUK HIGHLIGHT MENU (REDUCED THROTTLE) ---
    function updateActiveLinkOnScroll() {
        const sections = ['home', 'destinasi', 'promo', 'statistik', 'unit-kapal', 'testimoni', 'kontak'];
        let currentSection = '';
        const scrollPosition = window.scrollY + 120;

        sections.forEach(section => {
            const el = document.getElementById(section);
            if (el) {
                const top = el.offsetTop;
                const height = el.offsetHeight;
                if (scrollPosition >= top && scrollPosition < top + height) {
                    currentSection = section;
                }
            }
        });

        if (currentSection) {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${currentSection}` || link.getAttribute('href') === `{{ url('/#') }}${currentSection}`) {
                    link.classList.add('active');
                }
            });
        }
    }

    let scrollTimeout;
    window.addEventListener('scroll', function() {
        if (!scrollTimeout) {
            window.requestAnimationFrame(function() {
                updateActiveLinkOnScroll();
                scrollTimeout = null;
            });
            scrollTimeout = true;
        }
    });
});
</script>
