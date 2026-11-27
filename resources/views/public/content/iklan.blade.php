@php
    // Ambil data dengan filter yang lebih aman
    $activeAds = \App\Models\Ad::where('is_active', true)->latest()->get();
@endphp

<section class="premium-ads-section">
    <div class="container ads-custom-container">
        @if($activeAds->isEmpty())
            {{-- State saat kosong: Tetap rapi tanpa merusak layout --}}
            <div class="ads-empty-state text-center py-5">
                <p class="text-muted m-0">{{ __('Informasi promosi akan segera hadir.') }}</p>
            </div>
        @else
            <div class="ads-header mb-4" data-aos="fade-up">
                <div class="ads-label">{{ __('Featured Promotion') }}</div>
                <h3 class="fw-bold mt-2 ads-section-title">{{ __('Penawaran Eksklusif') }}</h3>
            </div>

            <div class="ads-grid">
                @foreach($activeAds as $ad)
                    <div class="ad-card-item" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
                        <a href="{{ $ad->link ?? '#' }}" target="_blank" class="ad-link">
                            <div class="ad-image-box">
                                <img src="{{ asset('storage/' . $ad->image) }}"
                                     alt="{{ $ad->title }}"
                                     class="ad-main-img"
                                     onerror="this.src='https://placehold.co/800x450/f1f5f9/64748b?text=Image+Not+Found'">

                                <div class="ad-overlay">
                                    <div class="ad-text-content">
                                        <h4 class="ad-title">{{ $ad->title }}</h4>
                                        <div class="ad-action">
                                            <span>{{ __('Lihat Detail') }}</span>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                                <polyline points="12 5 19 12 12 19"></polyline>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<style>
    /* --- Base Section & Layout Container --- */
    .premium-ads-section {
        padding: 80px 0;
        background-color: transparent;
    }

    .ads-custom-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .ads-empty-state {
        border: 2px dashed #e2e8f0;
        border-radius: 24px;
        padding: 40px 20px;
    }

    .ads-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: #3b82f6;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ads-label::before {
        content: '';
        width: 24px;
        height: 2px;
        background: #3b82f6;
    }

    .ads-section-title {
        color: #1e293b;
    }

    /* --- Grid System Desktop --- */
    .ads-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 30px;
    }

    /* --- Card Structure & Behavior --- */
    .ad-card-item {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 12px 30px -10px rgba(15, 23, 42, 0.08);
        transition: transform 0.45s cubic-bezier(0.25, 1, 0.5, 1),
                    box-shadow 0.45s cubic-bezier(0.25, 1, 0.5, 1);
        width: 100%;
    }

    .ad-link {
        text-decoration: none;
        display: block;
        width: 100%;
    }

    .ad-image-box {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        overflow: hidden;
    }

    .ad-main-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.65s cubic-bezier(0.25, 1, 0.5, 1);
    }

    /* --- Elegant Gradient Overlay --- */
    .ad-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(15, 23, 42, 0.95) 0%,
            rgba(15, 23, 42, 0.4) 60%,
            transparent 100%
        );
        display: flex;
        align-items: flex-end;
        padding: 24px;
        transition: background 0.4s ease;
    }

    .ad-text-content {
        width: 100%;
    }

    .ad-title {
        color: #ffffff;
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0;
        line-height: 1.4;
        transform: translateY(18px);
        transition: transform 0.4s cubic-bezier(0.25, 1, 0.5, 1);
        word-wrap: break-word;
    }

    .ad-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #93c5fa;
        font-size: 0.85rem;
        font-weight: 600;
        margin-top: 10px;
        opacity: 0;
        transform: translateY(12px);
        transition: opacity 0.35s ease, transform 0.35s cubic-bezier(0.25, 1, 0.5, 1);
    }

    /* --- Desktop Hover Animation Rules --- */
    @media (min-width: 993px) {
        .ad-card-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -15px rgba(15, 23, 42, 0.2);
        }

        .ad-card-item:hover .ad-main-img {
            transform: scale(1.08);
        }

        .ad-card-item:hover .ad-overlay {
            background: linear-gradient(
                to top,
                rgba(26, 79, 139, 0.95) 0%, /* Berubah ke brand-color saat hover */
                rgba(15, 23, 42, 0.4) 70%,
                transparent 100%
            );
        }

        .ad-card-item:hover .ad-title {
            transform: translateY(0);
        }

        .ad-card-item:hover .ad-action {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ==========================================================================
       RESPONSIVE MOBILE BREAKPOINTS (ANTI-TABRAKAN / PERFECTLY LEGIBLE)
       ========================================================================== */
    @media (max-width: 992px) {
        .premium-ads-section {
            padding: 50px 0;
        }

        .ads-grid {
            /* Ubah minmax agar fleksibel mengikuti sisa lebar layar HP */
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        /* Di HP, paksa animasi selesai tanpa perlu di-hover */
        .ad-title {
            transform: translateY(0);
            font-size: 1.15rem;
        }

        .ad-action {
            opacity: 1;
            transform: translateY(0);
            color: #bfdbfe;
        }

        /* Modifikasi gradasi background di HP biar teks selalu terbaca jelas */
        .ad-overlay {
            padding: 16px;
            background: linear-gradient(
                to top,
                rgba(15, 23, 42, 0.98) 0%,
                rgba(15, 23, 42, 0.6) 55%,
                rgba(0, 0, 0, 0.1) 100__%
            );
        }
    }

    @media (max-width: 480px) {
        .ads-custom-container {
            padding: 0 16px;
        }

        .ads-grid {
            grid-template-columns: 1fr; /* Paksa satu kolom penuh di HP kecil */
            gap: 16px;
        }

        .ad-overlay {
            padding: 14px;
        }

        .ad-title {
            font-size: 1.05rem;
        }
    }
</style>
