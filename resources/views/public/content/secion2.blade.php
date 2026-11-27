@php
    $clients = \App\Models\Client::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->get();
@endphp

<style>
    /* --- Modern Mitra / Trusted Clients Section (Mobile-First) --- */
    .mitra-section-compact {
        padding: 32px 8%;
        background: #ffffff;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .mitra-header {
        text-align: center;
        margin-bottom: 35px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
    }

    .mitra-header::before,
    .mitra-header::after {
        content: "";
        flex: 1;
        max-width: 140px;
        height: 1px;
        background: #e2e8f0;
    }

    .mitra-header h2,
    .mitra-header h3 {
        font-family: 'Inter', sans-serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: #475569;
        margin: 0;
        letter-spacing: -0.3px;
    }

    .mitra-header h2 span,
    .mitra-header h3 span {
        color: #2563eb;
    }

    /* --- Horizontal Marquee Track --- */
    .mitra-marquee-container {
        position: relative;
        overflow: hidden;
        width: 100%;
        padding: 10px 0;
    }

    /* Edge gradients for smooth fading */
    .mitra-marquee-container::before,
    .mitra-marquee-container::after {
        content: "";
        position: absolute;
        top: 0;
        width: 120px;
        height: 100%;
        z-index: 2;
        pointer-events: none;
    }

    .mitra-marquee-container::before {
        left: 0;
        background: linear-gradient(to right, #ffffff, rgba(255, 255, 255, 0));
    }

    .mitra-marquee-container::after {
        right: 0;
        background: linear-gradient(to left, #ffffff, rgba(255, 255, 255, 0));
    }

    .mitra-track {
        display: flex;
        width: max-content;
        animation: marquee-smooth 28s linear infinite;
        align-items: center;
        gap: 60px;
    }

    .mitra-logo-item {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 48px;
        padding: 0 10px;
    }

    .mitra-logo-item img {
        height: 38px;
        max-width: 130px;
        width: auto;
        object-fit: contain;
        filter: grayscale(100%);
        opacity: 0.55;
        transition: all 0.3s ease;
    }

    .mitra-logo-item:hover img {
        filter: grayscale(0%);
        opacity: 1;
        transform: scale(1.08);
    }

    @keyframes marquee-smooth {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* Pause animation on hover or touch */
    .mitra-marquee-container:hover .mitra-track,
    .mitra-marquee-container:active .mitra-track {
        animation-play-state: paused;
    }

    /* Static Grid Fallback jika logo sedikit (<= 4) */
    .mitra-grid-static {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 40px;
        padding: 10px 0;
    }

    /* Respect accessibility prefers-reduced-motion */
    @media (prefers-reduced-motion: reduce) {
        .mitra-track {
            animation: none;
            justify-content: center;
            width: 100%;
            flex-wrap: wrap;
        }
    }

    @media (max-width: 768px) {
        .mitra-section-compact {
            padding: 40px 5%;
        }

        .mitra-header::before,
        .mitra-header::after {
            max-width: 50px;
        }

        .mitra-header h2,
        .mitra-header h3 {
            font-size: 1.05rem;
        }

        .mitra-track {
            gap: 40px;
        }

        .mitra-logo-item img {
            height: 30px;
            max-width: 100px;
        }
    }
</style>

<section class="mitra-section-compact" id="mitra">
    <div class="container-custom">
        {{-- Section Title --}}
        <div class="mitra-header" data-aos="fade-up">
            <h2>{{ __('Mitra dan') }} <span>{{ __('Klien Kami') }}</span></h2>
        </div>

        @if($clients->count() > 4)
            {{-- Opsi A: Logo Berjalan (Marquee) untuk banyak logo --}}
            <div class="mitra-marquee-container" data-aos="fade-in">
                <div class="mitra-track">
                    @foreach($clients as $client)
                        <div class="mitra-logo-item">
                            @if($client->logo)
                                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" title="{{ $client->name }}" width="120" height="38" loading="lazy">
                            @else
                                <span style="font-weight: 700; color: #64748b; font-size: 1.1rem;">{{ $client->name }}</span>
                            @endif
                        </div>
                    @endforeach

                    {{-- Duplikasi untuk infinite marquee loop halus --}}
                    @foreach($clients as $client)
                        <div class="mitra-logo-item" aria-hidden="true">
                            @if($client->logo)
                                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" width="120" height="38" loading="lazy">
                            @else
                                <span style="font-weight: 700; color: #64748b; font-size: 1.1rem;">{{ $client->name }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            {{-- Opsi B: Grid Statis jika jumlah logo sedikit (2-4 logo) --}}
            <div class="mitra-grid-static" data-aos="fade-in">
                @forelse($clients as $client)
                    <div class="mitra-logo-item">
                        @if($client->logo)
                            <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" title="{{ $client->name }}" width="120" height="38" loading="lazy">
                        @else
                            <span style="font-weight: 700; color: #64748b; font-size: 1.1rem;">{{ $client->name }}</span>
                        @endif
                    </div>
                @empty
                    <div class="mitra-logo-item">
                        <span style="font-weight: 700; color: #94a3b8; font-size: 1rem;">SCTV</span>
                    </div>
                    <div class="mitra-logo-item">
                        <span style="font-weight: 700; color: #94a3b8; font-size: 1rem;">TVRI Nasional</span>
                    </div>
                    <div class="mitra-logo-item">
                        <span style="font-weight: 700; color: #94a3b8; font-size: 1rem;">TVRI Kalimantan Timur</span>
                    </div>
                    <div class="mitra-logo-item">
                        <span style="font-weight: 700; color: #94a3b8; font-size: 1rem;">Starvision</span>
                    </div>
                @endforelse
            </div>
        @endif
    </div>
</section>
