@php
    $site = \App\Models\SiteSetting::current();
    $destinations = \App\Models\PopularDestination::where('is_active', true)
                    ->orderBy('order', 'asc')
                    ->get();
@endphp

<style>
    /* --- Destinasi: All Info Inline, No Forced Clicks --- */
    .desti-section-compact {
        padding: 50px 8%;
        background-color: #ffffff;
    }

    .container-desti {
        max-width: 1120px;
        margin: 0 auto;
    }

    .desti-header-row {
        text-align: center;
        margin-bottom: 26px;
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
        font-size: clamp(1.4rem, 2.8vw, 2.1rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
    }

    .desti-heading span {
        color: #0284c7;
    }

    .desti-sub {
        color: #64748b;
        font-size: 0.9rem;
        margin: 0 auto;
        max-width: 560px;
    }

    /* Responsive Grid: Full Description Directly Visible */
    .desti-inline-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
        gap: 18px;
    }

    .desti-info-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.05);
    }

    .desti-card-img-wrap {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        overflow: hidden;
        background: #e2e8f0;
    }

    .desti-card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .desti-card-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        flex: 1;
    }

    .desti-card-body h3 {
        font-family: 'Inter', sans-serif;
        font-size: 1.08rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        line-height: 1.3;
    }

    .desti-card-body p {
        font-size: 0.84rem;
        color: #475569;
        line-height: 1.5;
        margin: 0;
    }

    @media (max-width: 640px) {
        .desti-section-compact {
            padding: 38px 16px;
        }

        .desti-inline-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }
    }
</style>

<section class="desti-section-compact" id="destinasi">
    <div class="container-desti">
        <div class="desti-header-row">
            <span class="desti-pill-tag">{{ $site->desti_eyebrow ?? __('Destinasi Pilihan') }}</span>
            <h2 class="desti-heading">{{ $site->desti_title ?? __('Jelajahi Keindahan Bontang') }}</h2>
            <p class="desti-sub">{{ $site->desti_subtitle ?? __('Seluruh destinasi bahari unggulan Kota Bontang yang dapat dikunjungi bersama kami.') }}</p>
        </div>

        <div class="desti-inline-grid">
            @forelse($destinations as $dest)
                @php
                    $destImg = $dest->image ? asset('storage/' . $dest->image) : asset('images/kapal.jpg');
                @endphp
                <article class="desti-info-card">
                    <div class="desti-card-img-wrap">
                        <img src="{{ $destImg }}" alt="{{ $dest->name }}" width="480" height="270" loading="lazy">
                    </div>
                    <div class="desti-card-body">
                        <h3>{{ $dest->name }}</h3>
                        <div style="font-size:0.84rem;color:#475569;line-height:1.5;">{!! \App\Support\RichText::render($dest->description ?? __('Pesona keindahan laut khas Kota Bontang.')) !!}</div>
                    </div>
                </article>
            @empty
                <article class="desti-info-card">
                    <div class="desti-card-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Pulau Beras Basah" width="480" height="270" loading="lazy">
                    </div>
                    <div class="desti-card-body">
                        <h3>Pulau Beras Basah</h3>
                        <p>Ikon wisata bahari Bontang dengan mercusuar megah, pasir putih bersih, dan spot snorkeling jernih.</p>
                    </div>
                </article>
                <article class="desti-info-card">
                    <div class="desti-card-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Pulau Segajah" width="480" height="270" loading="lazy">
                    </div>
                    <div class="desti-card-body">
                        <h3>Pulau Segajah</h3>
                        <p>Fenomena pulau pasir timbul eksotis yang hanya muncul saat air laut surut di tengah perairan Bontang.</p>
                    </div>
                </article>
                <article class="desti-info-card">
                    <div class="desti-card-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Pondok Pasilan" width="480" height="270" loading="lazy">
                    </div>
                    <div class="desti-card-body">
                        <h3>Pondok Pasilan</h3>
                        <p>Destinasi santai tepi laut dengan gazebo pesisir, angin sejuk, dan suasana kuliner tradisional yang asri.</p>
                    </div>
                </article>
            @endforelse
        </div>
    </div>
</section>
