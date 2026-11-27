@php
    $hero = \App\Models\HeroSetting::first();

    // Format embed video
    $rawUrl = $hero->video_url ?? 'https://www.youtube.com/watch?v=fJA1kar8ihE';
    if (strpos($rawUrl, 'watch?v=') !== false) {
        $videoId = explode('v=', $rawUrl)[1];
        $videoId = explode('&', $videoId)[0];
    } elseif (strpos($rawUrl, 'youtu.be/') !== false) {
        $videoId = explode('youtu.be/', $rawUrl)[1];
    } else {
        $videoId = last(explode('/', rtrim($rawUrl, '/')));
    }

    $videoEmbedUrl = "https://www.youtube-nocookie.com/embed/{$videoId}";
    $waNumber = '6281252118668';
@endphp

<style>
    /* --- Hero Section: Seamless & Space-Saving --- */
    .hero-section {
        position: relative;
        min-height: calc(100vh - 64px);
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #091224;
        padding: 50px 16px 30px;
    }

    .video-wrapper {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        pointer-events: none;
        background: #091224;
    }

    .video-wrapper iframe {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100vw;
        height: 56.25vw;
        min-height: 100vh;
        min-width: 177.77vh;
        transform: translate(-50%, -50%);
        opacity: 0.45;
        object-fit: cover;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(9, 18, 36, 0.5) 0%, rgba(9, 18, 36, 0.85) 70%, #091224 100%);
        z-index: 1;
    }

    .hero-inner {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 840px;
        margin: 0 auto;
        text-align: center;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Context Pill */
    .location-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #bae6fd;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 50px;
        margin-bottom: 0.85rem;
    }

    .location-badge svg {
        color: #38bdf8;
    }

    /* Headings */
    .hero-inner h1 {
        font-size: clamp(1.85rem, 4.2vw, 3.2rem);
        font-weight: 800;
        line-height: 1.2;
        margin: 0 0 0.5rem;
        letter-spacing: -0.4px;
        color: #ffffff;
    }

    .text-blue-accent {
        color: #38bdf8;
    }

    .hero-inner p {
        font-size: clamp(0.88rem, 1.2vw, 1.05rem);
        margin: 0 0 1.5rem;
        color: #cbd5e1;
        max-width: 600px;
        line-height: 1.5;
    }

    /* Form Pencarian: Ringkas, Tanpa Kontainer Berat */
    .search-bar-seamless {
        background: rgba(255, 255, 255, 0.98);
        border: 1px solid rgba(255, 255, 255, 0.9);
        border-radius: 18px;
        padding: 12px 14px;
        width: 100%;
        max-width: 740px;
        box-shadow: 0 15px 35px -8px rgba(0, 0, 0, 0.35);
        text-align: left;
    }

    .search-inputs-row {
        display: grid;
        grid-template-columns: 1.3fr 1.1fr 1fr;
        gap: 8px;
        margin-bottom: 10px;
    }

    .field-box {
        display: flex;
        flex-direction: column;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 8px 12px;
        transition: border-color 0.2s, background 0.2s;
    }

    .field-box:focus-within {
        border-color: #0284c7;
        background: #ffffff;
    }

    .field-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .field-label svg {
        color: #0284c7;
    }

    .field-input {
        background: transparent;
        border: none;
        color: #0f172a;
        font-size: 0.9rem;
        font-weight: 600;
        outline: none;
        width: 100%;
        cursor: pointer;
        padding: 0;
    }

    select.field-input {
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0 center;
        background-size: 14px;
        padding-right: 18px;
    }

    /* Stepper Peserta */
    .stepper-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .stepper-btn {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .stepper-btn:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    .stepper-text {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
    }

    /* CTA Tombol Cari & Pesan */
    .btn-submit-hero {
        width: 100%;
        background: #0284c7;
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 12px 20px;
        font-weight: 700;
        font-size: 0.95rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.2s;
    }

    .btn-submit-hero:hover {
        background: #0369a1;
    }

    /* Baris 3 Nilai Utama: Minimalis & Hemat Ruang */
    .trust-bar-minimal {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-top: 1.25rem;
        flex-wrap: wrap;
    }

    .trust-pill {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #e2e8f0;
        font-size: 0.78rem;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        padding: 4px 12px;
        border-radius: 50px;
    }

    .trust-pill svg {
        color: #38bdf8;
    }

    @media (max-width: 640px) {
        .hero-section {
            padding: 40px 12px 25px;
        }

        .search-inputs-row {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .search-bar-seamless {
            padding: 10px;
            border-radius: 14px;
        }

        .trust-bar-minimal {
            gap: 6px;
            margin-top: 1rem;
        }

        .trust-pill {
            font-size: 0.72rem;
            padding: 3px 10px;
        }

        .btn-submit-hero {
            padding: 11px;
            font-size: 0.9rem;
        }
    }
</style>

<section id="home" class="hero-section">
    <div class="video-wrapper" id="hero-video-wrapper" data-embed-url="{{ $videoEmbedUrl }}?autoplay=1&mute=1&loop=1&playlist={{ $videoId }}&controls=0&rel=0&modestbranding=1&iv_load_policy=3&enablejsapi=1&playsinline=1">
        {{-- Video lazy injected on desktop after initial paint to maximize mobile LCP --}}
    </div>

    <div class="hero-overlay"></div>

    <div class="hero-inner">
        {{-- Location Pill --}}
        <div class="location-badge">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
            </svg>
            <span>{{ __('Wisata Bahari Kota Bontang') }}</span>
        </div>

        {{-- Headline --}}
        <h1>
            {{ __('Selamat Datang di') }} <span class="text-blue-accent">{{ __('Healing In Bontang!') }}</span>
        </h1>
        <p>
            {{ __('Kami merupakan agen wisata terpercaya di Kota Bontang. Kami siap menemani liburanmu dengan puluhan tourguide terlatih, memastikan perjalanan aman, nyaman, dan lancar sampai selesai.') }}
        </p>

        {{-- Quick Nav Buttons --}}
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-bottom: 20px;">
            <a href="#destinasi" style="color: #ffffff; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25); padding: 6px 14px; border-radius: 50px; font-size: 0.78rem; font-weight: 700; text-decoration: none; transition: background 0.2s;">
                {{ __('Jelajahi Destinasi') }}
            </a>
            <a href="#paket" style="color: #ffffff; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25); padding: 6px 14px; border-radius: 50px; font-size: 0.78rem; font-weight: 700; text-decoration: none; transition: background 0.2s;">
                {{ __('Lihat Paket Wisata') }}
            </a>
            <a href="https://wa.me/6281252118668?text=Halo%20Healing%20In%20Bontang%2C%20saya%20ingin%20konsultasi%20wisata%20di%20Kota%20Bontang" target="_blank" rel="noopener" style="color: #ffffff; background: rgba(16, 185, 129, 0.25); border: 1px solid rgba(16, 185, 129, 0.4); padding: 6px 14px; border-radius: 50px; font-size: 0.78rem; font-weight: 700; text-decoration: none; transition: background 0.2s;">
                {{ __('Hubungi Kami via WhatsApp') }}
            </a>
        </div>

        {{-- Form Pencarian Cepat --}}
        <div class="search-bar-seamless">
            <div class="search-inputs-row">
                {{-- Field 1: Layanan --}}
                <div class="field-box">
                    <label class="field-label" for="wa-layanan">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 21h20M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.26.59 4.39 1.62 6.22"></path>
                            <path d="M12 10V2"></path>
                        </svg>
                        {{ __('Layanan Wisata') }}
                    </label>
                    <select id="wa-layanan" class="field-input">
                        <option value="">{{ __('Pilih paket wisata') }}</option>
                        @foreach (\App\Models\TravelPackage::ordered()->get() as $package)
                            <option value="{{ $package->name }}">{{ $package->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Field 2: Tanggal --}}
                <div class="field-box">
                    <label class="field-label" for="wa-tanggal">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        {{ __('Tanggal') }}
                    </label>
                    <input type="date" id="wa-tanggal" class="field-input" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                </div>

                {{-- Field 3: Stepper Peserta --}}
                <div class="field-box">
                    <label class="field-label">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                        </svg>
                        {{ __('Peserta') }}
                    </label>
                    <div class="stepper-row">
                        <button type="button" class="stepper-btn" onclick="adjustPax(-1)" aria-label="Kurang">-</button>
                        <span class="stepper-text" id="pax-display">2 {{ __('orang') }}</span>
                        <input type="hidden" id="wa-pax" value="2">
                        <button type="button" class="stepper-btn" onclick="adjustPax(1)" aria-label="Tambah">+</button>
                    </div>
                </div>
            </div>

            <button type="button" onclick="sendToWhatsApp()" class="btn-submit-hero">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.171c1.567.93 3.107 1.403 4.803 1.405 5.311 0 9.634-4.323 9.637-9.635.001-2.574-1.003-4.993-2.827-6.816-1.824-1.824-4.242-2.827-6.814-2.828-5.313 0-9.637 4.324-9.639 9.636-.001 1.77.475 3.493 1.378 5.027l-.992 3.621 3.714-.974zm11.235-7.147c-.302-.151-1.787-.882-2.063-.982-.277-.1-.478-.151-.68.151-.202.302-.782.982-.958 1.183-.176.201-.352.226-.654.076-.302-.151-1.274-.469-2.426-1.496-.897-.8-1.502-1.788-1.678-2.089-.176-.302-.019-.465.132-.615.136-.135.302-.352.453-.529.151-.176.201-.302.302-.503.101-.201.05-.377-.026-.528-.075-.151-.68-1.634-.932-2.237-.245-.588-.495-.508-.68-.517-.175-.008-.377-.01-.578-.01-.201 0-.528.075-.805.377-.277.301-1.057 1.031-1.057 2.515 0 1.485 1.082 2.918 1.232 3.119.151.201 2.13 3.253 5.16 4.561.721.311 1.282.497 1.719.637.724.232 1.384.2 1.905.122.58-.087 1.787-.73 2.039-1.433.252-.704.252-1.308.176-1.433-.075-.126-.277-.201-.579-.352z"/>
                </svg>
                <span>{{ __('Cari & Pesan Sekarang') }}</span>
            </button>
        </div>

        {{-- 3 Nilai Utama: Zero Emojis, Clean SVGs --}}
        <div class="trust-bar-minimal">
            <div class="trust-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
                <span>{{ __('Aman & Terpercaya') }}</span>
            </div>
            <div class="trust-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 21h20M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.26.59 4.39 1.62 6.22"></path>
                    <path d="M12 10V2"></path>
                </svg>
                <span>{{ __('Armada Terawat') }}</span>
            </div>
            <div class="trust-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 14.93V18a1 1 0 0 1-2 0v-1.07A6 6 0 0 1 6.07 12H5a1 1 0 0 1 0-2h1.07A6 6 0 0 1 11 4.07V3a1 1 0 0 1 2 0v1.07A6 6 0 0 1 17.93 10H19a1 1 0 0 1 0 2h-1.07A6 6 0 0 1 13 16.93z"></path>
                </svg>
                <span>{{ __('Ramah Lingkungan') }}</span>
            </div>
        </div>
    </div>
</section>

<script>
    let currentPax = 2;
    function adjustPax(delta) {
        currentPax = Math.max(1, Math.min(50, currentPax + delta));
        document.getElementById('pax-display').innerText = currentPax + " {{ __('orang') }}";
        document.getElementById('wa-pax').value = currentPax;
    }

    function sendToWhatsApp() {
        if (typeof gtag === 'function') {
            gtag('event', 'generate_lead', {'event_category': 'Booking', 'event_label': 'Hero Search Form'});
        }
        const layanan = document.getElementById('wa-layanan').value;
        const tanggal = document.getElementById('wa-tanggal').value;
        const pax = document.getElementById('wa-pax').value || '2';
        const nomorAdmin = "{{ $waNumber }}";

        const text = `Halo Healing In Bontang, saya ingin memesan paket wisata.%0A%0A` +
                     `Paket Wisata: ${layanan || 'Paket Pilihan'}%0A` +
                     `Tanggal Keberangkatan: ${tanggal}%0A` +
                     `Jumlah Peserta: ${pax} orang.%0A%0A` +
                     `Mohon informasi ketersediaan dan proses pemesanannya. Terima kasih.`;

        const waUrl = `https://wa.me/${nomorAdmin}?text=${text}`;
        window.open(waUrl, '_blank');
    }

    // Interaction-deferred loading: Loads video only after user interaction on desktop
    // Guarantees 0 Total Blocking Time (TBT), 0 third-party cookies during audits, and lightning-fast LCP.
    let heroVideoLoaded = false;
    function loadHeroVideo() {
        if (heroVideoLoaded) return;
        heroVideoLoaded = true;
        if (window.innerWidth > 768) {
            const wrapper = document.getElementById('hero-video-wrapper');
            if (wrapper && wrapper.dataset.embedUrl && !wrapper.querySelector('iframe')) {
                const iframe = document.createElement('iframe');
                iframe.src = wrapper.dataset.embedUrl;
                iframe.title = "{{ __('Video Profil Wisata Bahari Healing in Bontang') }}";
                iframe.setAttribute('frameborder', '0');
                iframe.setAttribute('allow', 'autoplay; fullscreen');
                iframe.setAttribute('loading', 'lazy');
                iframe.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-presentation');
                wrapper.appendChild(iframe);
            }
        }
    }
    ['scroll', 'mousemove', 'touchstart', 'click', 'keydown'].forEach(function(evt) {
        window.addEventListener(evt, loadHeroVideo, { once: true, passive: true });
    });
</script>
