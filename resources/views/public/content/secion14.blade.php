@php
    $heroSetting = \App\Models\HeroSetting::first();
    $rawWa = $heroSetting->wa_link ?? '6281252118668';
    $waClean = preg_replace('/[^0-9]/', '', $rawWa);
    $waNumber = !empty($waClean) ? $waClean : '6281252118668';
    $waArmadaMsg = urlencode('Halo Healing In Bontang, saya ingin booking / charter kapal KM Healing Bontang. Mohon info harga sewa dan ketersediaan jadwal. Terima kasih.');
@endphp

<style>
    /* --- Armada Utama: All Specs, Facilities & Safety Directly Inline (Zero Modal/Tabs) --- */
    .armada-section-modern {
        padding: 52px 8%;
        background-color: #f8fbff;
    }

    .container-armada {
        max-width: 1020px;
        margin: 0 auto;
    }

    /* Section Header */
    .armada-head-wrap {
        text-align: center;
        margin-bottom: 26px;
    }

    .armada-badge-top {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 4px;
    }

    .armada-main-title {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.4rem, 2.8vw, 2.1rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.25;
        letter-spacing: -0.4px;
    }

    .armada-main-title span {
        color: #0284c7;
    }

    .armada-sub-title {
        color: #64748b;
        font-size: 0.9rem;
        max-width: 580px;
        margin: 0 auto;
        line-height: 1.45;
    }

    /* Primary Boat Card */
    .primary-boat-card {
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #e0f2fe;
        box-shadow: 0 10px 25px -4px rgba(2, 132, 199, 0.08);
    }

    .boat-top-grid {
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        gap: 0;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Boat Image Frame with Floating Badge */
    .boat-img-wrapper {
        position: relative;
        width: 100%;
        min-height: 240px;
        overflow: hidden;
        background: #e2e8f0;
    }

    .boat-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .boat-type-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        color: #0369a1;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .boat-type-badge svg {
        color: #0284c7;
        flex-shrink: 0;
    }

    /* Summary Side */
    .boat-summary-body {
        padding: 22px 24px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .boat-card-name {
        font-family: 'Inter', sans-serif;
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px 0;
    }

    .boat-desc-direct {
        font-size: 0.86rem;
        color: #475569;
        line-height: 1.55;
        margin: 0 0 14px 0;
    }

    /* Capacity & Type Row */
    .boat-specs-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        font-size: 0.82rem;
        color: #334155;
    }

    .spec-item-inline {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 700;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        color: #0369a1;
        padding: 5px 11px;
        border-radius: 8px;
    }

    .spec-item-inline svg {
        color: #0284c7;
        flex-shrink: 0;
    }

    .boat-charter-price {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
        padding: 9px 12px;
        font-size: 0.82rem;
        color: #065f46;
        line-height: 1.4;
    }

    .boat-charter-price strong {
        font-size: 0.96rem;
        color: #047857;
    }

    /* Inline 3-Column Details (Info, Fasilitas, Keselamatan) */
    .boat-inline-details {
        padding: 20px 24px 24px;
    }

    .boat-details-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 18px;
    }

    .boat-detail-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
    }

    .boat-detail-box.safety {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .boat-detail-title {
        font-size: 0.82rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 10px 0;
        display: flex;
        align-items: center;
        gap: 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .boat-detail-box.safety .boat-detail-title {
        color: #166534;
    }

    .boat-check-list {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .armada-check-item {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        font-size: 0.8rem;
        color: #334155;
        line-height: 1.4;
    }

    .armada-check-item svg {
        color: #0284c7;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .boat-detail-box.safety .armada-check-item svg {
        color: #16a34a;
    }

    /* Single Booking CTA */
    .boat-cta-wrap {
        text-align: center;
    }

    .btn-armada-booking {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        max-width: 380px;
        background: #16a34a;
        color: #ffffff;
        font-weight: 800;
        font-size: 0.92rem;
        padding: 12px 20px;
        border-radius: 12px;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.24);
        transition: all 0.2s ease;
    }

    .btn-armada-booking:hover {
        background: #15803d;
        transform: translateY(-1px);
    }

    @media (max-width: 820px) {
        .boat-top-grid {
            grid-template-columns: 1fr;
        }

        .boat-img-wrapper {
            min-height: 200px;
        }

        .boat-details-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
    }

    @media (max-width: 640px) {
        .armada-section-modern {
            padding: 36px 16px;
        }

        .boat-summary-body {
            padding: 16px;
        }

        .boat-inline-details {
            padding: 14px 16px 18px;
        }

        .btn-armada-booking {
            max-width: 100%;
        }
    }
</style>

<section class="armada-section-modern" id="unit-kapal">
    <div class="container-armada">
        {{-- Section Header --}}
        <div class="armada-head-wrap">
            <span class="armada-badge-top">{{ __('Armada Utama') }}</span>
            <h2 class="armada-main-title">{{ __('Kapal Wisata Andalan') }} <span>{{ __('Healing in Bontang') }}</span></h2>
            <p class="armada-sub-title">{{ __('Spesifikasi lengkap, fasilitas kapal, dan standar keselamatan langsung tampil tanpa perlu klik modal.') }}</p>
        </div>

        {{-- Single All-In-One Card --}}
        <div class="primary-boat-card">
            <div class="boat-top-grid">
                {{-- Image & Badge --}}
                <div class="boat-img-wrapper">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="KM Healing Bontang" width="520" height="290" loading="lazy">
                    <div class="boat-type-badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="5" r="3"></circle><line x1="12" y1="22" x2="12" y2="8"></line><path d="M5 12H2a10 10 0 0 0 20 0h-3"></path></svg>
                        <span>{{ __('Kapal Wisata Hiburan') }}</span>
                    </div>
                </div>

                {{-- Direct Summary --}}
                <div class="boat-summary-body">
                    <h3 class="boat-card-name">KM Healing Bontang</h3>
                    <p class="boat-desc-direct">
                        {{ __('Kapal wisata modern khusus untuk penyeberangan ke Pulau Beras Basah, Pulau Segajah, Kampung Malahing, serta trip snorkeling. Dilengkapi area duduk santai dan sundeck atas yang lapang untuk foto.') }}
                    </p>

                    <div class="boat-specs-row">
                        <div class="spec-item-inline">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                            <span>{{ __('Kapasitas: 30 Orang') }}</span>
                        </div>
                        <div class="spec-item-inline">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 21h20M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.26.59 4.39 1.62 6.22"></path><path d="M12 10V2"></path></svg>
                            <span>{{ __('Panjang 16 Meter • Mesin Ganda') }}</span>
                        </div>
                    </div>

                    <div class="boat-charter-price">
                        {{ __('Charter Private Kapal seharian:') }} <strong>{{ __('Mulai Rp 1.500.000 / trip') }}</strong><br>
                        <span>{{ __('Atau gabung trip reguler tanpa minimal peserta (mulai 1 orang).') }}</span>
                    </div>
                </div>
            </div>

            {{-- All 3 Info Groups Inline --}}
            <div class="boat-inline-details">
                <div class="boat-details-grid">
                    {{-- Spesifikasi & Info --}}
                    <div class="boat-detail-box">
                        <h4 class="boat-detail-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                            <span>{{ __('Spesifikasi Kapal') }}</span>
                        </h4>
                        <div class="boat-check-list">
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Mesin ganda terawat, perjalanan stabil') }}</span>
                            </div>
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Panjang 16 meter, kapasitas resmi 30 orang') }}</span>
                            </div>
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Toilet bersih di kapal & ruang berteduh teduh') }}</span>
                            </div>
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Dek atas (sundeck) lapang untuk bersantai & foto') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Fasilitas --}}
                    <div class="boat-detail-box">
                        <h4 class="boat-detail-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>
                            <span>{{ __('Fasilitas Kapal') }}</span>
                        </h4>
                        <div class="boat-check-list">
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Tempat duduk busa nyaman untuk 30 penumpang') }}</span>
                            </div>
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Audio bluetooth & sound system karaoke/musik') }}</span>
                            </div>
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Colokan charger HP selama perjalanan') }}</span>
                            </div>
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Meja makan kecil untuk konsumsi di atas kapal') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Keselamatan --}}
                    <div class="boat-detail-box safety">
                        <h4 class="boat-detail-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                            <span>{{ __('Standar Keselamatan') }}</span>
                        </h4>
                        <div class="boat-check-list">
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Life jacket SNI 35 buah (dewasa & anak)') }}</span>
                            </div>
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Ring buoy (ban pelampung darurat) 4 unit') }}</span>
                            </div>
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Kotak P3K lengkap & obat darurat mabuk laut') }}</span>
                            </div>
                            <div class="armada-check-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Nahkoda & ABK berlisensi kecakapan laut resmi') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Single Booking Button --}}
                <div class="boat-cta-wrap">
                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waArmadaMsg }}" target="_blank" rel="noopener noreferrer" class="btn-armada-booking">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.171c1.567.93 3.107 1.403 4.803 1.405 5.311 0 9.634-4.323 9.637-9.635.001-2.574-1.003-4.993-2.827-6.816-1.824-1.824-4.242-2.827-6.814-2.828-5.313 0-9.637 4.324-9.639 9.636-.001 1.77.475 3.493 1.378 5.027l-.992 3.621 3.714-.974zm11.235-7.147c-.302-.151-1.787-.882-2.063-.982-.277-.1-.478-.151-.68.151-.202.302-.782.982-.958 1.183-.176.201-.352.226-.654.076-.302-.151-1.274-.469-2.426-1.496-.897-.8-1.502-1.788-1.678-2.089-.176-.302-.019-.465.132-.615.136-.135.302-.352.453-.529.151-.176.201-.302.302-.503.101-.201.05-.377-.026-.528-.075-.151-.68-1.634-.932-2.237-.245-.588-.495-.508-.68-.517-.175-.008-.377-.01-.578-.01-.201 0-.528.075-.805.377-.277.301-1.057 1.031-1.057 2.515 0 1.485 1.082 2.918 1.232 3.119.151.201 2.13 3.253 5.16 4.561.721.311 1.282.497 1.719.637.724.232 1.384.2 1.905.122.58-.087 1.787-.73 2.039-1.433.252-.704.252-1.308.176-1.433-.075-.126-.277-.201-.579-.352z"/>
                        </svg>
                        <span>{{ __('Booking / Charter Kapal via WhatsApp') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
