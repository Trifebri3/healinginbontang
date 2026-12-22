@php
    $site = \App\Models\SiteSetting::current();
    $galleries = \App\Models\Gallery::where('is_active', true)
        ->orderBy('order', 'asc')
        ->orderBy('id', 'desc')
        ->take(9)
        ->get();

    if ($galleries->isEmpty()) {
        $galleries = \App\Models\Gallery::latest()->take(9)->get();
    }
@endphp

<style>
    /* --- Galeri Perjalanan: Direct Grid, No Unnecessary Clicks --- */
    .galeri-section-modern {
        padding: 48px 8%;
        background-color: #ffffff;
    }

    .container-galeri {
        max-width: 1020px;
        margin: 0 auto;
    }

    /* Section Header */
    .galeri-head-wrap {
        text-align: center;
        margin-bottom: 24px;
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

    /* Direct Responsive Photo Grid */
    .galeri-strip-wrapper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .galeri-photo-card {
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        aspect-ratio: 4 / 3;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
    }

    .galeri-photo-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .galeri-photo-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 55%, rgba(15, 23, 42, 0.78) 100%);
        display: flex;
        align-items: flex-end;
        padding: 10px 12px;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 600;
        line-height: 1.25;
    }

    @media (max-width: 640px) {
        .galeri-section-modern {
            padding: 36px 16px;
        }

        .galeri-strip-wrapper {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .galeri-photo-card {
            border-radius: 10px;
        }

        .galeri-photo-overlay {
            padding: 6px 8px;
            font-size: 0.68rem;
        }
    }
</style>

<section class="galeri-section-modern" id="galeri">
    <div class="container-galeri">
        {{-- Section Header --}}
        <div class="galeri-head-wrap">
            <span class="galeri-badge-top">{{ $site->galeri_eyebrow ?? __('Galeri Perjalanan') }}</span>
            <h2 class="galeri-main-title">{{ $site->galeri_title ?? __('Momen Seru di Bontang') }}</h2>
            <p class="galeri-sub-title">{{ $site->galeri_subtitle ?? __('Dokumentasi langsung perjalanan, keindahan destinasi, dan pengalaman wisata bersama kami.') }}</p>
        </div>

        {{-- Direct Gallery Grid --}}
        <div class="galeri-strip-wrapper">
            @if($galleries->isNotEmpty())
                @foreach($galleries as $photo)
                    <div class="galeri-photo-card">
                        <img src="{{ asset('storage/' . $photo->image) }}" alt="{{ $photo->title ?? 'Momen Wisata Bontang' }}" width="360" height="270" loading="lazy">
                        @if($photo->title)
                            <div class="galeri-photo-overlay">
                                <span>{{ $photo->title }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="galeri-photo-card">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="Aktivitas Snorkeling di Beras Basah" width="360" height="270" loading="lazy">
                    <div class="galeri-photo-overlay">
                        <span>Aktivitas Snorkeling</span>
                    </div>
                </div>
                <div class="galeri-photo-card">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="Keindahan Pulau Segajah dan Beras Basah" width="360" height="270" loading="lazy">
                    <div class="galeri-photo-overlay">
                        <span>Destinasi Pulau</span>
                    </div>
                </div>
                <div class="galeri-photo-card">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="Armada Kapal Wisata Modern" width="360" height="270" loading="lazy">
                    <div class="galeri-photo-overlay">
                        <span>Armada Kapal</span>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
