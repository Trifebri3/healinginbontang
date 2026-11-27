@php
    $packages = \App\Models\TravelPackage::ordered()->take(6)->get();
@endphp

<style>
    /* --- Paket Wisata: Seamless, Compact, No Emojis --- */
    .paket-section-compact {
        padding: 55px 8%;
        background-color: #f8fafc;
    }

    .container-custom {
        max-width: 1140px;
        margin: 0 auto;
    }

    .paket-header-bar {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 30px;
        gap: 16px;
    }

    .paket-header-bar h2 {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.5rem, 3vw, 2.2rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.25;
    }

    .paket-header-bar h2 span {
        color: #0284c7;
    }

    .paket-header-bar p {
        color: #64748b;
        font-size: 0.92rem;
        margin: 0;
    }

    .link-katalog {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #0284c7;
        font-weight: 700;
        font-size: 0.88rem;
        text-decoration: none;
        white-space: nowrap;
    }

    .link-katalog:hover {
        color: #0369a1;
    }

    /* Grid Paket: 3 Kolom Desktop, 1 Kolom Mobile */
    .packages-compact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 20px;
    }

    .pkg-card-flat {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
        display: flex;
        flex-direction: column;
    }

    .pkg-card-flat:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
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
        top: 10px;
        left: 10px;
        background: #0284c7;
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 50px;
    }

    /* Body */
    .pkg-body-flat {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .pkg-meta-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 0.78rem;
        color: #64748b;
    }

    .pkg-duration-row {
        display: flex;
        align-items: center;
        gap: 4px;
        font-weight: 500;
    }

    .pkg-rating-row {
        display: flex;
        align-items: center;
        gap: 4px;
        color: #0f172a;
        font-weight: 700;
    }

    .star-svg {
        width: 13px;
        height: 13px;
        fill: #f59e0b;
    }

    .pkg-title-text {
        font-family: 'Inter', sans-serif;
        font-size: 1.08rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 12px 0;
        line-height: 1.35;
    }

    .pkg-price-area {
        margin-top: auto;
        margin-bottom: 14px;
    }

    .pkg-strike-price {
        font-size: 0.75rem;
        color: #94a3b8;
        text-decoration: line-through;
    }

    .pkg-active-price {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0284c7;
    }

    .pkg-active-price small {
        font-size: 0.8rem;
        font-weight: 500;
        color: #64748b;
    }

    /* Actions */
    .pkg-actions-row {
        display: grid;
        grid-template-columns: 1fr 1.6fr;
        gap: 8px;
    }

    .btn-flat-detail {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-weight: 600;
        font-size: 0.85rem;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-flat-detail:hover {
        background: #f1f5f9;
    }

    .btn-flat-booking {
        padding: 9px 12px;
        background: #0284c7;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        border-radius: 10px;
        text-align: center;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-flat-booking:hover {
        background: #0369a1;
    }
</style>

<section class="paket-section-compact" id="paket">
    <div class="container-custom">
        {{-- Section Header --}}
        <div class="paket-header-bar">
            <div>
                <h2>{{ __('Paket Wisata') }} <span>{{ __('Unggulan') }}</span></h2>
                <p>{{ __('Pilihan petualangan bahari terbaik dan terpopuler di Kota Bontang.') }}</p>
            </div>
            <a href="{{ route('packages.index') }}" class="link-katalog">
                <span>{{ __('Lihat Semua') }}</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
        </div>

        {{-- Packages Grid --}}
        <div class="packages-compact-grid">
            @forelse($packages as $index => $item)
                @php
                    $imgUrl = $item->image ? asset('storage/' . $item->image) : asset('images/kapal.jpg');
                    $formattedPrice = number_format($item->current_price, 0, ',', '.');
                    $formattedOldPrice = $item->old_price ? number_format($item->old_price, 0, ',', '.') : null;
                    $waText = urlencode("Halo Healing In Bontang, saya ingin memesan paket wisata {$item->name}. Mohon informasi ketersediaan dan proses pemesanannya. Terima kasih.");
                @endphp
                <div class="pkg-card-flat">
                    <div class="pkg-img-box">
                        <img src="{{ $imgUrl }}" alt="{{ $item->name }}" width="400" height="225" loading="lazy">
                        @if($item->promo_badge)
                            <span class="pkg-pill-badge">{{ $item->promo_badge }}</span>
                        @elseif($index === 0)
                            <span class="pkg-pill-badge">{{ __('Pilihan Utama') }}</span>
                        @endif
                    </div>

                    <div class="pkg-body-flat">
                        <div class="pkg-meta-top">
                            <span class="pkg-duration-row">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                {{ $item->duration ?? '1 Hari' }}
                            </span>
                            <span class="pkg-rating-row">
                                <svg class="star-svg" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                <span>{{ $item->rating ?? '4.9' }}</span>
                            </span>
                        </div>

                        <h3 class="pkg-title-text">{{ $item->name }}</h3>

                        <div class="pkg-price-area">
                            @if($formattedOldPrice)
                                <div class="pkg-strike-price">Rp {{ $formattedOldPrice }}</div>
                            @endif
                            <div class="pkg-active-price">
                                Rp {{ $formattedPrice }}<small>{{ __('/orang') }}</small>
                            </div>
                        </div>

                        <div class="pkg-actions-row">
                            <button type="button"
                                    class="btn-flat-detail"
                                    onclick='openPkgSheet(@json($item), "{{ $imgUrl }}", "{{ $formattedPrice }}", "{{ $formattedOldPrice }}", "{{ route("packages.show", $item->slug) }}")'>
                                {{ __('Detail') }}
                            </button>
                            <a href="https://wa.me/6281252118668?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="btn-flat-booking" onclick="if(typeof gtag==='function'){gtag('event','generate_lead',{'event_category':'Booking','event_label':'Package Card {{ $item->name }}'});}">
                                {{ __('Booking') }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 30px; color: #64748b;">
                    {{ __('Belum ada paket wisata aktif.') }}
                </div>
            @endforelse
        </div>
    </div>
</section>

@include('public.components.package_detail_sheet')
