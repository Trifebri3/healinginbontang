@php
    $destinations = \App\Models\PopularDestination::where('is_active', true)
                    ->orderBy('order', 'asc')
                    ->take(3)
                    ->get();
@endphp

<style>
    /* --- Destinasi: Seamless, Compact, No Emojis --- */
    .desti-section-compact {
        padding: 50px 8%;
        background-color: #ffffff;
    }

    .container-custom {
        max-width: 900px;
        margin: 0 auto;
    }

    .desti-header-row {
        text-align: center;
        margin-bottom: 24px;
    }

    .desti-pill-tag {
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 4px;
        display: inline-block;
    }

    .desti-heading {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.4rem, 2.8vw, 2rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 4px 0;
    }

    .desti-heading span {
        color: #0284c7;
    }

    .desti-sub {
        color: #64748b;
        font-size: 0.88rem;
        margin: 0;
    }

    /* Stack 3 Destinasi Compact */
    .desti-list-stack {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 24px;
    }

    .desti-row-card {
        position: relative;
        width: 100%;
        height: 125px;
        border-radius: 14px;
        overflow: hidden;
        display: block;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .desti-row-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -4px rgba(15, 23, 42, 0.12);
    }

    .desti-bg-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .desti-gradient-cover {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.15) 0%, rgba(15, 23, 42, 0.82) 100%);
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        padding: 14px 18px;
        color: #ffffff;
    }

    .desti-text-side {
        max-width: 82%;
    }

    .desti-text-side h3 {
        font-family: 'Inter', sans-serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 2px 0;
    }

    .desti-text-side p {
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.88);
        line-height: 1.35;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .desti-arrow-pill {
        padding: 6px 12px;
        border-radius: 50px;
        background: #ffffff;
        color: #0369a1;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        flex-shrink: 0;
        white-space: nowrap;
        transition: all 0.2s;
    }

    .desti-row-card:hover .desti-arrow-pill {
        background: #0284c7;
        color: #ffffff;
    }

    .btn-desti-katalog {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        max-width: 320px;
        padding: 11px 20px;
        background: #0284c7;
        color: #ffffff;
        font-size: 0.9rem;
        font-weight: 700;
        border-radius: 12px;
        text-decoration: none;
        margin: 0 auto;
        transition: background 0.2s;
    }

    .btn-desti-katalog:hover {
        background: #0369a1;
    }

    @media (max-width: 640px) {
        .desti-section-compact {
            padding: 40px 16px;
        }

        .desti-row-card {
            height: 110px;
        }

        .desti-gradient-cover {
            padding: 10px 14px;
        }

        .desti-text-side h3 {
            font-size: 0.95rem;
        }

        .desti-text-side p {
            font-size: 0.72rem;
        }
    }
</style>

<section class="desti-section-compact" id="destinasi">
    <div class="container-custom">
        <div class="desti-header-row">
            <span class="desti-pill-tag">{{ __('Destinasi Pilihan') }}</span>
            <h2 class="desti-heading">{{ __('Jelajahi Keindahan') }} <span>{{ __('Bontang') }}</span></h2>
            <p class="desti-sub">{{ __('Destinasi wisata bahari terbaik dengan panorama laut yang asri.') }}</p>
        </div>

        <div class="desti-list-stack">
            @forelse($destinations as $dest)
                @php
                    $destImg = $dest->image ? asset('storage/' . $dest->image) : asset('images/kapal.jpg');
                    $waDestMsg = urlencode("Halo Healing In Bontang, info lebih detail tentang destinasi {$dest->name} yuk");
                @endphp
                <a href="https://wa.me/6281252118668?text={{ $waDestMsg }}" class="desti-row-card" target="_blank" rel="noopener noreferrer">
                    <img src="{{ $destImg }}" alt="{{ $dest->name }}" class="desti-bg-img" width="600" height="125" loading="lazy">
                    <div class="desti-gradient-cover">
                        <div class="desti-text-side">
                            <h3>{{ $dest->name }}</h3>
                            <p>{{ $dest->description ?? __('Pesona keindahan laut khas Kota Bontang.') }}</p>
                        </div>
                        <div class="desti-arrow-pill" aria-hidden="true">
                            <span>Tanya di WA</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </div>
                    </div>
                </a>
            @empty
                <a href="https://wa.me/6281252118668?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20tentang%20destinasi%20Pulau%20Beras%20Basah%20yuk" class="desti-row-card" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="Pulau Beras Basah" class="desti-bg-img" width="600" height="125" loading="lazy">
                    <div class="desti-gradient-cover">
                        <div class="desti-text-side">
                            <h3>Pulau Beras Basah</h3>
                            <p>Ikon wisata bahari Bontang dengan mercusuar megah, pasir putih bersih, dan spot snorkeling jernih.</p>
                        </div>
                        <div class="desti-arrow-pill">
                            <span>Tanya di WA</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </div>
                    </div>
                </a>
                <a href="https://wa.me/6281252118668?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20tentang%20destinasi%20Pulau%20Segajah%20yuk" class="desti-row-card" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="Pulau Segajah" class="desti-bg-img" width="600" height="125" loading="lazy">
                    <div class="desti-gradient-cover">
                        <div class="desti-text-side">
                            <h3>Pulau Segajah</h3>
                            <p>Fenomena pulau pasir timbul eksotis yang hanya muncul saat air laut surut di tengah perairan Bontang.</p>
                        </div>
                        <div class="desti-arrow-pill">
                            <span>Tanya di WA</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </div>
                    </div>
                </a>
                <a href="https://wa.me/6281252118668?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20tentang%20destinasi%20Pondok%20Pasilan%20yuk" class="desti-row-card" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('images/kapal.jpg') }}" alt="Pondok Pasilan" class="desti-bg-img" width="600" height="125" loading="lazy">
                    <div class="desti-gradient-cover">
                        <div class="desti-text-side">
                            <h3>Pondok Pasilan</h3>
                            <p>Destinasi santai tepi laut dengan gazebo pesisir, angin sejuk, dan suasana kuliner tradisional yang asri.</p>
                        </div>
                        <div class="desti-arrow-pill">
                            <span>Tanya di WA</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </div>
                    </div>
                </a>
            @endforelse
        </div>

        <div style="text-align: center;">
            <a href="{{ route('packages.index') }}" class="btn-desti-katalog">
                <span>{{ __('Lihat Semua Destinasi') }}</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
        </div>
    </div>
</section>
