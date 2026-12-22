@php
    $hero = \App\Models\HeroSetting::first();
    $site = \App\Models\SiteSetting::current();
    $heroNoMinLabel = $site->hero_no_min_label ?? __('Tanpa Minimal Peserta');
    $heroTrustPills = ($site && !empty($site->hero_trust_pills_list))
        ? $site->hero_trust_pills_list
        : [__('Aman & Terpercaya'), __('Armada Terawat'), __('Ramah Lingkungan')];

    // Format embed video (mendukung watch?v=, youtu.be/, embed/, shorts/)
    $rawUrl = $hero->video_url ?? 'https://www.youtube.com/watch?v=fJA1kar8ihE';
    $videoId = 'fJA1kar8ihE';
    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $rawUrl, $matches)) {
        $videoId = $matches[1];
    }

    $videoOrigin = urlencode(request()->getSchemeAndHttpHost());
    $videoEmbedUrl = "https://www.youtube-nocookie.com/embed/{$videoId}?autoplay=1&mute=1&loop=1&playlist={$videoId}&controls=0&rel=0&modestbranding=1&iv_load_policy=3&disablekb=1&fs=0&playsinline=1&enablejsapi=1&origin={$videoOrigin}";
    $videoPosterUrl = "https://i.ytimg.com/vi/{$videoId}/maxresdefault.jpg";
    $heroPackages = \App\Models\TravelPackage::ordered()->get();
    
    // Dynamic WhatsApp link from Admin Hero Setting
    $rawWa = $hero->wa_link ?? '6281252118668';
    $waClean = preg_replace('/[^0-9]/', '', $rawWa);
    if (empty($waClean)) {
        $waClean = '6281252118668';
    }
    $waNumber = $waClean;
    $waBaseUrl = "https://wa.me/{$waNumber}";
@endphp

@push('styles')
<link rel="preload" as="image" href="{{ $videoPosterUrl }}" fetchpriority="high">
@endpush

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
        background: radial-gradient(circle at 50% 30%, #13274f 0%, #091224 85%);
        padding: 50px 16px 30px;
    }

    .video-wrapper {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
        container-type: size;
        background-color: #091224;
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
    }

    .video-wrapper iframe {
        position: absolute;
        top: 50%;
        left: 50%;
        width: max(100cqw, 177.78cqh);
        height: max(56.25cqw, 100cqh);
        transform: translate(-50%, -50%) scale(1.14);
        opacity: 0.92;
        border: 0;
        pointer-events: none;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(9, 18, 36, 0.48) 0%, rgba(9, 18, 36, 0.56) 55%, rgba(9, 18, 36, 0.88) 100%);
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
        text-shadow: 0 2px 16px rgba(9, 18, 36, 0.75);
    }

    .text-blue-accent {
        color: #38bdf8;
    }

    .hero-inner p {
        font-size: clamp(0.88rem, 1.2vw, 1.05rem);
        margin: 0 0 1.5rem;
        color: #f1f5f9;
        max-width: 600px;
        line-height: 1.5;
        text-shadow: 0 2px 12px rgba(9, 18, 36, 0.85);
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
    <div class="video-wrapper" id="hero-video-wrapper" style="background-image: url('{{ $videoPosterUrl }}');">
        <iframe
            id="hero-video-iframe"
            src="{{ $videoEmbedUrl }}"
            title="{{ __('Video Latar Wisata Bahari Healing in Bontang') }}"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin"
            tabindex="-1"
            aria-hidden="true"></iframe>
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

        {{-- Headline (Dynamic from Admin HeroSetting with graceful fallback) --}}
        <h1>
            @if($hero && !empty($hero->title))
                {{ $hero->title }}
            @else
                {{ __('Selamat Datang di') }} <span class="text-blue-accent">{{ __('Healing In Bontang!') }}</span>
            @endif
        </h1>
        <p>
            {{ $hero && !empty($hero->subtitle) ? $hero->subtitle : __('Kami merupakan agen wisata terpercaya di Kota Bontang. Kami siap menemani liburanmu dengan puluhan tourguide terlatih, memastikan perjalanan aman, nyaman, dan lancar sampai selesai.') }}
        </p>

        {{-- Quick Nav Buttons --}}
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-bottom: 20px;">
            <a href="#paket" style="color: #ffffff; background: #0284c7; border: 1px solid #38bdf8; padding: 7px 16px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; text-decoration: none; transition: background 0.2s;">
                {{ __('Lihat Harga & Fasilitas') }}
            </a>
            <a href="#destinasi" style="color: #ffffff; background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.28); padding: 7px 16px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; text-decoration: none; transition: background 0.2s;">
                {{ __('Info Destinasi') }}
            </a>
            <a href="{{ $waBaseUrl }}?text={{ urlencode(__('Halo Healing In Bontang, saya ingin booking paket wisata di Kota Bontang')) }}" target="_blank" rel="noopener" style="color: #ffffff; background: rgba(16, 185, 129, 0.3); border: 1px solid rgba(16, 185, 129, 0.55); padding: 7px 16px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; text-decoration: none; transition: background 0.2s;">
                {{ __('Booking via WhatsApp') }}
            </a>
        </div>

        {{-- Form Booking Cepat (Harga Langsung Terlihat, Tanpa Minimal Peserta) --}}
        <div class="search-bar-seamless">
            <div class="search-inputs-row">
                {{-- Field 1: Layanan --}}
                <div class="field-box">
                    <label class="field-label" for="wa-layanan">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 21h20M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.26.59 4.39 1.62 6.22"></path>
                            <path d="M12 10V2"></path>
                        </svg>
                        {{ __('Layanan & Harga') }}
                    </label>
                    <select id="wa-layanan" class="field-input">
                        <option value="">{{ __('Pilih paket wisata') }}</option>
                        @foreach ($heroPackages as $package)
                            <option value="{{ $package->name }} (Rp {{ number_format($package->current_price, 0, ',', '.') }}/orang)">
                                {{ $package->name }} — Rp {{ number_format($package->current_price, 0, ',', '.') }}/orang
                            </option>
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
                        {{ __('Peserta (Tanpa Minimal)') }}
                    </label>
                    <div class="stepper-row">
                        <button type="button" class="stepper-btn" onclick="adjustPax(-1)" aria-label="Kurang">-</button>
                        <span class="stepper-text" id="pax-display">1 {{ __('orang') }}</span>
                        <input type="hidden" id="wa-pax" value="1">
                        <button type="button" class="stepper-btn" onclick="adjustPax(1)" aria-label="Tambah">+</button>
                    </div>
                </div>
            </div>

            <button type="button" onclick="sendToWhatsApp()" class="btn-submit-hero">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.171c1.567.93 3.107 1.403 4.803 1.405 5.311 0 9.634-4.323 9.637-9.635.001-2.574-1.003-4.993-2.827-6.816-1.824-1.824-4.242-2.827-6.814-2.828-5.313 0-9.637 4.324-9.639 9.636-.001 1.77.475 3.493 1.378 5.027l-.992 3.621 3.714-.974zm11.235-7.147c-.302-.151-1.787-.882-2.063-.982-.277-.1-.478-.151-.68.151-.202.302-.782.982-.958 1.183-.176.201-.352.226-.654.076-.302-.151-1.274-.469-2.426-1.496-.897-.8-1.502-1.788-1.678-2.089-.176-.302-.019-.465.132-.615.136-.135.302-.352.453-.529.151-.176.201-.302.302-.503.101-.201.05-.377-.026-.528-.075-.151-.68-1.634-.932-2.237-.245-.588-.495-.508-.68-.517-.175-.008-.377-.01-.578-.01-.201 0-.528.075-.805.377-.277.301-1.057 1.031-1.057 2.515 0 1.485 1.082 2.918 1.232 3.119.151.201 2.13 3.253 5.16 4.561.721.311 1.282.497 1.719.637.724.232 1.384.2 1.905.122.58-.087 1.787-.73 2.039-1.433.252-.704.252-1.308.176-1.433-.075-.126-.277-.201-.579-.352z"/>
                </svg>
                <span>{{ __('Booking via WhatsApp') }}</span>
            </button>
        </div>

        {{-- Nilai Utama: Tanpa Minimal Peserta, Clean SVGs --}}
        <div class="trust-bar-minimal">
            <div class="trust-pill" style="background: rgba(16, 185, 129, 0.22); border-color: rgba(16, 185, 129, 0.45); color: #d1fae5;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span>{{ $heroNoMinLabel }}</span>
            </div>
            @foreach($heroTrustPills as $pillIdx => $pillLabel)
                <div class="trust-pill">
                    @if($pillIdx === 0)
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    @elseif($pillIdx === 1)
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 21h20M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.26.59 4.39 1.62 6.22"></path>
                            <path d="M12 10V2"></path>
                        </svg>
                    @else
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 14.93V18a1 1 0 0 1-2 0v-1.07A6 6 0 0 1 6.07 12H5a1 1 0 0 1 0-2h1.07A6 6 0 0 1 11 4.07V3a1 1 0 0 1 2 0v1.07A6 6 0 0 1 17.93 10H19a1 1 0 0 1 0 2h-1.07A6 6 0 0 1 13 16.93z"></path>
                        </svg>
                    @endif
                    <span>{{ $pillLabel }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    let currentPax = 1;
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
        const pax = document.getElementById('wa-pax').value || '1';
        const nomorAdmin = "{{ $waNumber }}";

        const text = `Halo Healing In Bontang, saya ingin booking paket wisata.%0A%0A` +
                     `Paket Wisata: ${layanan || 'Paket Pilihan'}%0A` +
                     `Tanggal Keberangkatan: ${tanggal}%0A` +
                     `Jumlah Peserta: ${pax} orang (tanpa minimal peserta).%0A%0A` +
                     `Mohon informasi ketersediaan dan proses pemesanannya. Terima kasih.`;

        const waUrl = `https://wa.me/${nomorAdmin}?text=${text}`;
        window.open(waUrl, '_blank');
    }

    // Full-cover exact sizing untuk video YouTube (hilangkan ruang kosong di HP portrait / layar lebar)
    (function () {
        const wrapper = document.getElementById('hero-video-wrapper');
        const iframe = document.getElementById('hero-video-iframe');
        if (!wrapper || !iframe) return;

        function fitHeroVideo() {
            const w = wrapper.offsetWidth;
            const h = wrapper.offsetHeight;
            if (!w || !h) return;
            const videoRatio = 16 / 9;
            const overscan = 1.14;
            if (w / h > videoRatio) {
                const targetW = w * overscan;
                iframe.style.width = targetW + 'px';
                iframe.style.height = (targetW / videoRatio) + 'px';
            } else {
                const targetH = h * overscan;
                iframe.style.height = targetH + 'px';
                iframe.style.width = (targetH * videoRatio) + 'px';
            }
        }

        fitHeroVideo();
        window.addEventListener('resize', fitHeroVideo);
        window.addEventListener('orientationchange', fitHeroVideo);
        if (typeof ResizeObserver !== 'undefined') {
            new ResizeObserver(fitHeroVideo).observe(wrapper);
        }

        // Paksa autoplay muted + looping via YouTube IFrame API (dan fallback interaksi pertama di HP)
        let ytPlayer = null;
        let userGestureBound = false;

        function forcePlayMuted() {
            try {
                if (ytPlayer && typeof ytPlayer.mute === 'function') {
                    ytPlayer.mute();
                    ytPlayer.playVideo();
                } else if (iframe.contentWindow) {
                    iframe.contentWindow.postMessage(JSON.stringify({ event: 'command', func: 'mute', args: [] }), '*');
                    iframe.contentWindow.postMessage(JSON.stringify({ event: 'command', func: 'playVideo', args: [] }), '*');
                }
            } catch (e) {}
        }

        function bindGestureRetry() {
            if (userGestureBound) return;
            userGestureBound = true;
            ['touchstart', 'click', 'scroll'].forEach(function (evt) {
                window.addEventListener(evt, forcePlayMuted, { once: true, passive: true });
            });
        }

        window.onYouTubeIframeAPIReady = function () {
            try {
                ytPlayer = new YT.Player('hero-video-iframe', {
                    events: {
                        onReady: function (e) {
                            e.target.mute();
                            e.target.playVideo();
                            bindGestureRetry();
                        },
                        onStateChange: function (e) {
                            if (e.data === YT.PlayerState.ENDED) {
                                e.target.seekTo(0);
                                e.target.playVideo();
                            } else if (e.data === YT.PlayerState.PAUSED || e.data === YT.PlayerState.UNSTARTED) {
                                bindGestureRetry();
                            }
                        }
                    }
                });
            } catch (e) {
                bindGestureRetry();
            }
        };

        const ytScript = document.createElement('script');
        ytScript.src = 'https://www.youtube.com/iframe_api';
        ytScript.async = true;
        document.head.appendChild(ytScript);
        bindGestureRetry();
    })();
</script>
