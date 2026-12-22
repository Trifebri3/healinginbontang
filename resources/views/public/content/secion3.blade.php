@php
    $heroSetting = \App\Models\HeroSetting::first();
    $rawWa = $heroSetting->wa_link ?? '6281252118668';
    $waClean = preg_replace('/[^0-9]/', '', $rawWa);
    $waNumber = !empty($waClean) ? $waClean : '6281252118668';

    $packages = \App\Models\TravelPackage::ordered()->get();
@endphp

<style>
    /* --- Paket Wisata: Direct Pricing & All Info Inline (No Modal Click Needed) --- */
    .paket-section-compact {
        padding: 56px 8%;
        background-color: #f8fafc;
    }

    .container-custom-pkg {
        max-width: 1180px;
        margin: 0 auto;
    }

    .paket-header-bar {
        text-align: center;
        margin-bottom: 32px;
    }

    .paket-eyebrow {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 6px;
    }

    .paket-header-bar h2 {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.5rem, 3vw, 2.25rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px 0;
        line-height: 1.25;
    }

    .paket-header-bar h2 span {
        color: #0284c7;
    }

    .paket-header-bar p {
        color: #64748b;
        font-size: 0.94rem;
        margin: 0 auto;
        max-width: 620px;
        line-height: 1.5;
    }

    .paket-no-min-banner {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        padding: 7px 16px;
        border-radius: 50px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        font-size: 0.82rem;
        font-weight: 700;
    }

    /* Grid Paket: 2 Kolom Desktop lebar agar fasilitas & harga lega, 1 Kolom Mobile */
    .packages-direct-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
        gap: 24px;
    }

    .pkg-card-direct {
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 6px 20px -6px rgba(15, 23, 42, 0.06);
        display: flex;
        flex-direction: column;
        transition: border-color 0.25s, box-shadow 0.25s;
    }

    .pkg-card-direct:hover {
        border-color: #93c5fd;
        box-shadow: 0 12px 28px -8px rgba(2, 132, 199, 0.14);
    }

    /* Thumbnail */
    .pkg-img-box {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        overflow: hidden;
        background: #e2e8f0;
    }

    .pkg-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .pkg-pill-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: #0284c7;
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 11px;
        border-radius: 50px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
    }

    .pkg-rating-chip {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(4px);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .star-svg {
        width: 12px;
        height: 12px;
        fill: #f59e0b;
    }

    /* Body */
    .pkg-body-direct {
        padding: 18px 20px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 14px;
    }

    .pkg-top-info {
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 12px;
    }

    .pkg-meta-chips {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    .pkg-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.74rem;
        font-weight: 600;
        color: #475569;
        background: #f1f5f9;
        padding: 3px 9px;
        border-radius: 6px;
    }

    .pkg-meta-chip svg {
        color: #0284c7;
        flex-shrink: 0;
    }

    .pkg-meta-chip.no-min {
        background: #ecfdf5;
        color: #047857;
    }

    .pkg-meta-chip.no-min svg {
        color: #059669;
    }

    .pkg-title-text {
        font-family: 'Inter', sans-serif;
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 10px 0;
        line-height: 1.3;
    }

    .pkg-price-box {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 12px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
    }

    .pkg-strike-price {
        font-size: 0.78rem;
        color: #94a3b8;
        text-decoration: line-through;
        display: block;
        line-height: 1.2;
    }

    .pkg-active-price {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0369a1;
        line-height: 1.15;
    }

    .pkg-active-price small {
        font-size: 0.82rem;
        font-weight: 600;
        color: #475569;
    }

    .pkg-price-note {
        font-size: 0.74rem;
        font-weight: 700;
        color: #047857;
    }

    .pkg-desc-inline {
        font-size: 0.84rem;
        color: #475569;
        line-height: 1.5;
        margin: 0;
    }

    /* Inline Facilities */
    .pkg-inline-block {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
    }

    .pkg-inline-block.include {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .pkg-block-heading {
        font-size: 0.8rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px 0;
        display: flex;
        align-items: center;
        gap: 6px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .pkg-inline-block.include .pkg-block-heading {
        color: #166534;
    }

    .pkg-checklist {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: 1fr;
        gap: 5px;
    }

    .pkg-checklist li {
        font-size: 0.8rem;
        color: #334155;
        display: flex;
        align-items: flex-start;
        gap: 7px;
        line-height: 1.38;
    }

    .pkg-checklist li svg {
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* Inline Itinerary Compact */
    .pkg-itinerary-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .pkg-itinerary-list li {
        font-size: 0.78rem;
        color: #334155;
        line-height: 1.4;
        display: grid;
        grid-template-columns: 82px 1fr;
        gap: 8px;
    }

    .pkg-itin-time {
        font-weight: 700;
        color: #0284c7;
        font-variant-numeric: tabular-nums;
    }

    .pkg-exclude-note {
        font-size: 0.76rem;
        color: #64748b;
        line-height: 1.45;
        margin: 0;
        padding: 8px 12px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
    }

    .pkg-exclude-note strong {
        color: #334155;
    }

    /* Single Booking Action */
    .pkg-booking-footer {
        margin-top: auto;
        padding-top: 4px;
    }

    .btn-direct-booking {
        width: 100%;
        padding: 13px 16px;
        background: #16a34a;
        color: #ffffff;
        font-weight: 800;
        font-size: 0.94rem;
        border-radius: 12px;
        text-align: center;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.24);
        transition: background 0.2s, transform 0.15s;
    }

    .btn-direct-booking:hover {
        background: #15803d;
        transform: translateY(-1px);
    }

    .pkg-safety-line {
        margin-top: 8px;
        text-align: center;
        font-size: 0.73rem;
        color: #64748b;
        line-height: 1.35;
    }

    @media (max-width: 640px) {
        .paket-section-compact {
            padding: 40px 16px;
        }

        .packages-direct-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .pkg-body-direct {
            padding: 16px;
        }

        .pkg-itinerary-list li {
            grid-template-columns: 74px 1fr;
            font-size: 0.76rem;
        }
    }
</style>

<section class="paket-section-compact" id="paket">
    <div class="container-custom-pkg">
        {{-- Section Header --}}
        <div class="paket-header-bar">
            <span class="paket-eyebrow">{{ __('Harga & Fasilitas Lengkap') }}</span>
            <h2>{{ __('Paket Wisata') }} <span>{{ __('Healing in Bontang') }}</span></h2>
            <p>{{ __('Semua harga, fasilitas, jadwal perjalanan, dan info penting langsung tampil di bawah tanpa perlu klik sana-sini. Klik tombol hanya saat siap booking.') }}</p>
            <div class="paket-no-min-banner">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span>{{ __('Tidak Ada Minimal Peserta — Berangkat Mulai 1 Orang Maupun Rombongan!') }}</span>
            </div>
        </div>

        {{-- Packages Grid (All Info Inline) --}}
        <div class="packages-direct-grid">
            @forelse($packages as $index => $item)
                @php
                    $imgUrl = $item->image ? asset('storage/' . $item->image) : asset('images/kapal.jpg');
                    $formattedPrice = number_format($item->current_price, 0, ',', '.');
                    $formattedOldPrice = $item->old_price ? number_format($item->old_price, 0, ',', '.') : null;
                    $waText = urlencode("Halo Healing In Bontang, saya ingin booking paket wisata {$item->name} (Rp {$formattedPrice}/orang). Mohon info ketersediaan jadwal. Terima kasih.");
                @endphp
                <article class="pkg-card-direct">
                    <div class="pkg-img-box">
                        <img src="{{ $imgUrl }}" alt="{{ $item->name }}" width="520" height="292" loading="lazy">
                        @if($item->promo_badge)
                            <span class="pkg-pill-badge">{{ $item->promo_badge }}</span>
                        @elseif($index === 0)
                            <span class="pkg-pill-badge">{{ __('Pilihan Utama') }}</span>
                        @endif
                        <span class="pkg-rating-chip">
                            <svg class="star-svg" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>{{ $item->rating ?? '4.9' }}</span>
                        </span>
                    </div>

                    <div class="pkg-body-direct">
                        {{-- Title, Meta & Price --}}
                        <div class="pkg-top-info">
                            <div class="pkg-meta-chips">
                                <span class="pkg-meta-chip">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    {{ $item->duration ?? '1 Hari' }}
                                </span>
                                <span class="pkg-meta-chip no-min">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                                    {{ __('Tanpa Minimal Peserta') }}
                                </span>
                                <span class="pkg-meta-chip">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    {{ __('Dermaga Tanjung Laut') }}
                                </span>
                            </div>

                            <h3 class="pkg-title-text">{{ $item->name }}</h3>

                            <div class="pkg-price-box">
                                <div>
                                    @if($formattedOldPrice)
                                        <span class="pkg-strike-price">Rp {{ $formattedOldPrice }}</span>
                                    @endif
                                    <div class="pkg-active-price">
                                        Rp {{ $formattedPrice }}<small>{{ __('/orang') }}</small>
                                    </div>
                                </div>
                                <span class="pkg-price-note">{{ __('Bisa 1 orang • Diskon anak <6 thn') }}</span>
                            </div>
                        </div>

                        {{-- Deskripsi Langsung --}}
                        <p class="pkg-desc-inline">
                            {{ !empty($item->description) ? $item->description : __('Nikmati pengalaman wisata bahari terbaik di perairan jernih Kota Bontang bersama pemandu lokal berlisensi, aman untuk pemula, keluarga, maupun rombongan.') }}
                        </p>

                        {{-- Fasilitas Termasuk (Langsung Tampil) --}}
                        <div class="pkg-inline-block include">
                            <h4 class="pkg-block-heading">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>{{ __('Fasilitas Termasuk') }}</span>
                            </h4>
                            <ul class="pkg-checklist">
                                <li>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>{{ __('Sewa kapal wisata PP & bahan bakar') }}</span>
                                </li>
                                <li>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>{{ __('Pelampung (life jacket) SNI dewasa & anak') }}</span>
                                </li>
                                <li>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>{{ __('Peralatan snorkeling (masker & snorkel)') }}</span>
                                </li>
                                <li>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>{{ __('Pemandu wisata & nahkoda berlisensi resmi') }}</span>
                                </li>
                                <li>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>{{ __('Kotak P3K laut & standar keamanan BPBD') }}</span>
                                </li>
                                <li>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>{{ __('Dokumentasi foto selama perjalanan') }}</span>
                                </li>
                            </ul>
                        </div>

                        {{-- Itinerary Ringkas (Langsung Tampil) --}}
                        <div class="pkg-inline-block">
                            <h4 class="pkg-block-heading">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                <span>{{ __('Alur Perjalanan') }}</span>
                            </h4>
                            <ul class="pkg-itinerary-list">
                                <li><span class="pkg-itin-time">08.00–08.30</span><span>{{ __('Kumpul di Dermaga Tanjung Laut & briefing keselamatan') }}</span></li>
                                <li><span class="pkg-itin-time">08.30–09.30</span><span>{{ __('Berlayar menuju destinasi wisata bahari') }}</span></li>
                                <li><span class="pkg-itin-time">09.30–12.00</span><span>{{ __('Snorkeling, eksplorasi pulau & sesi foto underwater') }}</span></li>
                                <li><span class="pkg-itin-time">12.00–13.30</span><span>{{ __('Istirahat, makan siang & santai di pantai') }}</span></li>
                                <li><span class="pkg-itin-time">13.30–15.00</span><span>{{ __('Kembali ke Dermaga Tanjung Laut') }}</span></li>
                            </ul>
                        </div>

                        {{-- Tidak Termasuk & Ketentuan --}}
                        <p class="pkg-exclude-note">
                            <strong>{{ __('Belum termasuk:') }}</strong> {{ __('belanja pribadi, transportasi luar kota ke pelabuhan Bontang, & tips sukarela crew.') }}<br>
                            <strong>{{ __('Ketentuan:') }}</strong> {{ __('DP fleksibel via WhatsApp • Aman bagi yang tidak bisa berenang • Reschedule fleksibel bila cuaca buruk.') }}
                        </p>

                        {{-- Single Primary Button: Booking Only --}}
                        <div class="pkg-booking-footer">
                            <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn-direct-booking"
                               onclick="if(typeof gtag==='function'){gtag('event','generate_lead',{'event_category':'Booking','event_label':'Package Direct Card {{ $item->name }}'});}">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.171c1.567.93 3.107 1.403 4.803 1.405 5.311 0 9.634-4.323 9.637-9.635.001-2.574-1.003-4.993-2.827-6.816-1.824-1.824-4.242-2.827-6.814-2.828-5.313 0-9.637 4.324-9.639 9.636-.001 1.77.475 3.493 1.378 5.027l-.992 3.621 3.714-.974zm11.235-7.147c-.302-.151-1.787-.882-2.063-.982-.277-.1-.478-.151-.68.151-.202.302-.782.982-.958 1.183-.176.201-.352.226-.654.076-.302-.151-1.274-.469-2.426-1.496-.897-.8-1.502-1.788-1.678-2.089-.176-.302-.019-.465.132-.615.136-.135.302-.352.453-.529.151-.176.201-.302.302-.503.101-.201.05-.377-.026-.528-.075-.151-.68-1.634-.932-2.237-.245-.588-.495-.508-.68-.517-.175-.008-.377-.01-.578-.01-.201 0-.528.075-.805.377-.277.301-1.057 1.031-1.057 2.515 0 1.485 1.082 2.918 1.232 3.119.151.201 2.13 3.253 5.16 4.561.721.311 1.282.497 1.719.637.724.232 1.384.2 1.905.122.58-.087 1.787-.73 2.039-1.433.252-.704.252-1.308.176-1.433-.075-.126-.277-.201-.579-.352z"/>
                                </svg>
                                <span>{{ __('Booking Paket Ini via WhatsApp') }}</span>
                            </a>
                            <div class="pkg-safety-line">{{ __('Klik tombol hanya jika ingin langsung reservasi / tanya jadwal kosong') }}</div>
                        </div>
                    </div>
                </article>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 30px; color: #64748b;">
                    {{ __('Belum ada paket wisata aktif.') }}
                </div>
            @endforelse
        </div>
    </div>
</section>
