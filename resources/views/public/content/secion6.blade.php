@php
    $galleries = \App\Models\Gallery::latest()->take(3)->get();
@endphp

<style>
    /* --- Galeri Perjalanan: Super Seamless, Compact, No Emojis --- */
    .galeri-section-modern {
        padding: 48px 8%;
        background-color: #ffffff;
    }

    .container-galeri {
        max-width: 860px;
        margin: 0 auto;
    }

    /* Section Header */
    .galeri-head-wrap {
        text-align: center;
        margin-bottom: 22px;
    }

    .galeri-badge-top {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 4px;
    }

    .galeri-main-title {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.4rem, 2.8vw, 2.1rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.25;
        letter-spacing: -0.4px;
    }

    .galeri-main-title span {
        color: #0284c7;
    }

    .galeri-sub-title {
        color: #64748b;
        font-size: 0.9rem;
        max-width: 520px;
        margin: 0 auto;
        line-height: 1.45;
    }

    /* 3-Photo Horizontal Grid */
    .galeri-strip-wrapper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 18px;
    }

    .galeri-photo-card {
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        aspect-ratio: 4 / 5;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .galeri-photo-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -3px rgba(15, 23, 42, 0.1);
    }

    .galeri-photo-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .galeri-photo-card:hover img {
        transform: scale(1.05);
    }

    .galeri-photo-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 55%, rgba(15, 23, 42, 0.75) 100%);
        display: flex;
        align-items: flex-end;
        padding: 10px 12px;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 600;
        line-height: 1.25;
    }

    /* Indicator Dots */
    .galeri-dots {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-bottom: 20px;
    }

    .galeri-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #cbd5e1;
        transition: all 0.3s;
    }

    .galeri-dot.active {
        width: 18px;
        border-radius: 8px;
        background: #0284c7;
    }

    /* Bottom Button */
    .galeri-cta-wrap {
        text-align: center;
    }

    .btn-galeri-all {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        max-width: 320px;
        padding: 12px 20px;
        background: #0284c7;
        color: #ffffff;
        font-size: 0.92rem;
        font-weight: 700;
        border-radius: 12px;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.22);
        transition: all 0.25s ease;
    }

    .btn-galeri-all:hover {
        background: #0369a1;
        transform: translateY(-1px);
    }

    @media (max-width: 640px) {
        .galeri-section-modern {
            padding: 36px 16px;
        }

        .galeri-strip-wrapper {
            gap: 8px;
        }

        .galeri-photo-card {
            border-radius: 10px;
        }

        .galeri-photo-overlay {
            padding: 6px 8px;
            font-size: 0.68rem;
        }

        .btn-galeri-all {
            max-width: 100%;
        }
    }
</style>

<section class="galeri-section-modern" id="galeri">
    <div class="container-galeri">
        {{-- Section Header --}}
        <div class="galeri-head-wrap" data-aos="fade-up">
            <span class="galeri-badge-top">{{ __('Galeri Perjalanan') }}</span>
            <h2 class="galeri-main-title">{{ __('Momen Seru di') }} <span>{{ __('Bontang') }}</span></h2>
            <p class="galeri-sub-title">{{ __('Lihat keseruan perjalanan, keindahan destinasi, dan pengalaman wisata bersama kami.') }}</p>
        </div>

        {{-- 3 Representative Photos: Aktivitas, Destinasi, Armada --}}
        <div class="galeri-strip-wrapper">
            @if($galleries->count() >= 3)
                @foreach($galleries as $index => $photo)
                    <a href="{{ route('galleries.index') }}" class="galeri-photo-card" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 60 }}" style="text-decoration: none; display: block;">
                        <img src="{{ asset('storage/' . $photo->image) }}" alt="{{ $photo->title ?? 'Momen Wisata Bontang' }}" loading="lazy">
                        @if($photo->title)
                            <div class="galeri-photo-overlay">
                                <span>{{ $photo->title }}</span>
                            </div>
                        @endif
                    </a>
                @endforeach
            @else
                {{-- Fallback 3 Representatif: Aktivitas Snorkeling, Destinasi Pulau, Armada Kapal --}}
                <a href="{{ route('galleries.index') }}" class="galeri-photo-card" data-aos="fade-up" data-aos-delay="60" style="text-decoration: none; display: block;">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="Aktivitas Snorkeling di Beras Basah" loading="lazy">
                    <div class="galeri-photo-overlay">
                        <span>Aktivitas Snorkeling</span>
                    </div>
                </a>
                <a href="{{ route('galleries.index') }}" class="galeri-photo-card" data-aos="fade-up" data-aos-delay="120" style="text-decoration: none; display: block;">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="Keindahan Pulau Segajah dan Beras Basah" loading="lazy">
                    <div class="galeri-photo-overlay">
                        <span>Destinasi Pulau</span>
                    </div>
                </a>
                <a href="{{ route('galleries.index') }}" class="galeri-photo-card" data-aos="fade-up" data-aos-delay="180" style="text-decoration: none; display: block;">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="Armada Kapal Wisata Modern" loading="lazy">
                    <div class="galeri-photo-overlay">
                        <span>Armada Kapal</span>
                    </div>
                </a>
            @endif
        </div>

        {{-- Dots Indicator --}}
        <div class="galeri-dots">
            <span class="galeri-dot active"></span>
            <span class="galeri-dot"></span>
            <span class="galeri-dot"></span>
        </div>

        {{-- Bottom CTA Button --}}
        <div class="galeri-cta-wrap" data-aos="zoom-in">
            <a href="{{ route('galleries.index') }}" class="btn-galeri-all">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <polyline points="21 15 16 10 5 21"></polyline>
                </svg>
                <span>{{ __('Lihat Semua Galeri') }}</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    </div>
</section>