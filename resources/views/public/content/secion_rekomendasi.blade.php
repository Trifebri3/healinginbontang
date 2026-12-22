@php
    $heroSetting = \App\Models\HeroSetting::first();
    $rawWa = $heroSetting->wa_link ?? '6281252118668';
    $waClean = preg_replace('/[^0-9]/', '', $rawWa);
    $waNumber = !empty($waClean) ? $waClean : '6281252118668';

    $rekomSetting = \App\Models\RecommendationSetting::first();
    $rekomGroups = [
        [
            'key' => 'penginapan',
            'label' => __('Penginapan'),
            'items' => \App\Models\Recommendation::active()->category('penginapan')->get(),
        ],
        [
            'key' => 'kuliner',
            'label' => __('Kuliner'),
            'items' => \App\Models\Recommendation::active()->category('kuliner')->get(),
        ],
        [
            'key' => 'oleh-oleh',
            'label' => __('Oleh-Oleh'),
            'items' => \App\Models\Recommendation::active()->category('oleh-oleh')->get(),
        ],
    ];
    $hasAnyRekom = collect($rekomGroups)->contains(fn ($g) => $g['items']->isNotEmpty());
@endphp

@if($hasAnyRekom)

<style>
    /* --- Rekomendasi: All Categories & Prices Directly Visible (No Tabs/Detail Clicks) --- */
    .rekomendasi-section {
        padding: 52px 8%;
        background-color: #ffffff;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    .container-rekomendasi {
        max-width: 1120px;
        margin: 0 auto;
    }

    .rekom-header {
        text-align: center;
        margin-bottom: 28px;
    }

    .rekom-badge {
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 4px;
        display: inline-block;
    }

    .rekom-title {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.4rem, 2.8vw, 2.1rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.25;
        letter-spacing: -0.4px;
    }

    .rekom-title span {
        color: #0284c7;
    }

    .rekom-subtitle {
        color: #64748b;
        font-size: 0.9rem;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.45;
    }

    .rekom-group-block {
        margin-bottom: 30px;
    }

    .rekom-group-block:last-child {
        margin-bottom: 0;
    }

    .rekom-group-heading {
        font-family: 'Inter', sans-serif;
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 14px 0;
        padding-bottom: 8px;
        border-bottom: 2px solid #e0f2fe;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .rekom-group-heading span {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #0284c7;
        display: inline-block;
    }

    /* Grid of Cards */
    .rekom-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
        gap: 16px;
    }

    .rekom-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.05);
    }

    .rekom-img-wrap {
        width: 100%;
        height: 150px;
        overflow: hidden;
        background: #f1f5f9;
        position: relative;
        display: block;
    }

    .rekom-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .rekom-pill-sub {
        position: absolute;
        top: 8px;
        left: 8px;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(4px);
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
    }

    .rekom-card-body {
        padding: 14px 16px 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 7px;
    }

    .rekom-card-title {
        font-family: 'Inter', sans-serif;
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        line-height: 1.3;
    }

    .rekom-price-chip {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        color: #0369a1;
        font-size: 0.78rem;
        font-weight: 800;
        padding: 3px 9px;
        border-radius: 6px;
    }

    .rekom-card-desc {
        font-size: 0.82rem;
        color: #475569;
        margin: 0;
        line-height: 1.48;
    }

    .rekom-card-extra {
        font-size: 0.78rem;
        color: #64748b;
        margin: 0;
        line-height: 1.45;
    }

    .rekom-meta-list {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-top: 2px;
        margin-bottom: 6px;
    }

    .rekom-meta-row {
        font-size: 0.75rem;
        color: #0284c7;
        font-weight: 600;
        display: flex;
        align-items: flex-start;
        gap: 5px;
        line-height: 1.35;
    }

    .rekom-meta-row svg {
        flex-shrink: 0;
        margin-top: 2px;
    }

    .btn-rekom-wa {
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 12px;
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
        border-radius: 9px;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-rekom-wa:hover {
        background: #16a34a;
        color: #ffffff;
        border-color: #16a34a;
    }

    @media (max-width: 640px) {
        .rekomendasi-section {
            padding: 36px 16px;
        }

        .rekom-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }
</style>

<section class="rekomendasi-section" id="rekomendasi">
    <div class="container-rekomendasi">
        {{-- Section Header --}}
        <div class="rekom-header">
            <span class="rekom-badge">{{ $rekomSetting->badge ?? __('Pusat Informasi Bontang') }}</span>
            <h2 class="rekom-title">
                @if($rekomSetting && !empty($rekomSetting->title))
                    {{ $rekomSetting->title }}
                @else
                    {{ __('Rekomendasi Terbaik di') }} <span>{{ __('Kota Bontang') }}</span>
                @endif
            </h2>
            <p class="rekom-subtitle">
                {{ $rekomSetting->subtitle ?? __('Referensi penginapan nyaman, kuliner khas lezat, dan sentra oleh-oleh ditampilkan langsung lengkap dengan lokasi dan estimasi harga.') }}
            </p>
        </div>

        {{-- All Categories Stacked Directly (No Tabs!) --}}
        @foreach($rekomGroups as $group)
            @if($group['items']->isNotEmpty())
                <div class="rekom-group-block" id="rekomendasi-{{ $group['key'] }}">
                    <h3 class="rekom-group-heading">
                        <span></span>
                        {{ $group['label'] }}
                    </h3>

                    <div class="rekom-grid">
                        @foreach($group['items'] as $item)
                            <article class="rekom-card">
                                <div class="rekom-img-wrap">
                                    <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/kapal.jpg') }}" alt="{{ $item->title }}" width="420" height="150" loading="lazy">
                                    @if($item->badge)
                                        <span class="rekom-pill-sub">{{ $item->badge }}</span>
                                    @endif
                                </div>
                                <div class="rekom-card-body">
                                    <h4 class="rekom-card-title">{{ $item->title }}</h4>

                                    @if(!empty($item->price_range))
                                        <div class="rekom-price-chip">{{ $item->price_range }}</div>
                                    @endif

                                    <div class="rekom-card-desc">{!! \App\Support\RichText::render($item->short_description) !!}</div>

                                    @if(!empty($item->content))
                                        <div class="rekom-card-extra">{!! \App\Support\RichText::render($item->content) !!}</div>
                                    @endif

                                    <div class="rekom-meta-list">
                                        @if(!empty($item->location))
                                            <div class="rekom-meta-row">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                                <span>{{ $item->location }}</span>
                                            </div>
                                        @endif
                                        @if(!empty($item->address) && $item->address !== $item->location)
                                            <div class="rekom-meta-row" style="color: #475569;">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="9" y1="9" x2="15" y2="9"></line><line x1="9" y1="13" x2="15" y2="13"></line></svg>
                                                <span>{{ $item->address }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Healing In Bontang, saya ingin booking / tanya ketersediaan ' . $item->title) }}" class="btn-rekom-wa" target="_blank" rel="noopener" onclick="try{navigator.sendBeacon('{{ route('track.click', ['type' => 'recommendation', 'id' => $item->id]) }}')}catch(e){};">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                                        <span>{{ __('Booking / Info via WhatsApp') }}</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</section>
@endif
