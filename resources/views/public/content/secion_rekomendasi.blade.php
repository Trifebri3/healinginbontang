@php
    $heroSetting = \App\Models\HeroSetting::first();
    $rawWa = $heroSetting->wa_link ?? '6281252118668';
    $waClean = preg_replace('/[^0-9]/', '', $rawWa);
    $waNumber = !empty($waClean) ? $waClean : '6281252118668';

    $rekomSetting = \App\Models\RecommendationSetting::first();
    $penginapans = \App\Models\Recommendation::active()->category('penginapan')->take(3)->get();
    $kuliners = \App\Models\Recommendation::active()->category('kuliner')->take(3)->get();
    $olehOlehs = \App\Models\Recommendation::active()->category('oleh-oleh')->take(3)->get();
@endphp

<style>
    /* --- Rekomendasi Penginapan, Kuliner & Oleh-Oleh: Seamless Tabbed --- */
    .rekomendasi-section {
        padding: 48px 8%;
        background-color: #ffffff;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    .container-rekomendasi {
        max-width: 900px;
        margin: 0 auto;
    }

    .rekom-header {
        text-align: center;
        margin-bottom: 22px;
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
        max-width: 580px;
        margin: 0 auto;
        line-height: 1.45;
    }

    /* Tabs Bar */
    .rekom-tabs-nav {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-bottom: 20px;
        background: #f8fafc;
        padding: 4px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        max-width: 440px;
        margin-left: auto;
        margin-right: auto;
    }

    .rekom-tab-btn {
        flex: 1;
        background: none;
        border: none;
        padding: 8px 12px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #64748b;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
    }

    .rekom-tab-btn.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    /* Grid of 3 Cards per Category */
    .rekom-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .rekom-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
    }

    .rekom-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px -4px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }

    .rekom-img-wrap {
        width: 100%;
        height: 130px;
        overflow: hidden;
        background: #f1f5f9;
        position: relative;
        display: block;
    }

    .rekom-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .rekom-card:hover .rekom-img-wrap img {
        transform: scale(1.05);
    }

    .rekom-pill-sub {
        position: absolute;
        top: 8px;
        left: 8px;
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(4px);
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
    }

    .rekom-card-body {
        padding: 14px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .rekom-card-title {
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 4px 0;
        line-height: 1.3;
    }

    .rekom-card-title a {
        color: #0f172a;
        text-decoration: none;
        transition: color 0.2s;
    }

    .rekom-card-title a:hover {
        color: #0284c7;
    }

    .rekom-card-desc {
        font-size: 0.78rem;
        color: #64748b;
        margin: 0 0 8px 0;
        line-height: 1.4;
        flex: 1;
    }

    .rekom-meta-row {
        font-size: 0.73rem;
        color: #0284c7;
        font-weight: 600;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .rekom-actions-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        margin-top: auto;
    }

    .btn-rekom-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 7px 10px;
        background: #f8fafc;
        color: #0369a1;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.74rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-rekom-detail:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    .btn-rekom-wa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 7px 10px;
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        font-size: 0.74rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-rekom-wa:hover {
        background: #16a34a;
        color: #ffffff;
        border-color: #16a34a;
    }

    /* Bottom Button to View Full Catalog Page */
    .rekom-bottom-cta {
        margin-top: 24px;
        text-align: center;
    }

    .btn-rekom-catalog {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 22px;
        background: #0284c7;
        color: #ffffff;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
    }

    .btn-rekom-catalog:hover {
        background: #0369a1;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(2, 132, 199, 0.3);
    }

    @media (max-width: 640px) {
        .rekomendasi-section {
            padding: 36px 16px;
        }

        .rekom-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .rekom-img-wrap {
            height: 150px;
        }
    }
</style>

<section class="rekomendasi-section" id="rekomendasi">
    <div class="container-rekomendasi">
        {{-- Section Header --}}
        <div class="rekom-header" data-aos="fade-up">
            <span class="rekom-badge">{{ $rekomSetting->badge ?? __('Pusat Informasi Bontang') }}</span>
            <h2 class="rekom-title">
                @if($rekomSetting && !empty($rekomSetting->title))
                    {{ $rekomSetting->title }}
                @else
                    {{ __('Rekomendasi Terbaik di') }} <span>{{ __('Kota Bontang') }}</span>
                @endif
            </h2>
            <p class="rekom-subtitle">
                {{ $rekomSetting->subtitle ?? __('Temukan referensi penginapan nyaman, kuliner khas lezat, dan sentra oleh-oleh untuk melengkapi liburan Anda.') }}
            </p>
        </div>

        {{-- 3 Tab Switcher --}}
        <div class="rekom-tabs-nav" data-aos="fade-up" data-aos-delay="40">
            <button type="button" class="rekom-tab-btn active" onclick="switchRekomTab('penginapan', this)">{{ __('Penginapan') }}</button>
            <button type="button" class="rekom-tab-btn" onclick="switchRekomTab('kuliner', this)">{{ __('Kuliner') }}</button>
            <button type="button" class="rekom-tab-btn" onclick="switchRekomTab('oleh-oleh', this)">{{ __('Oleh-Oleh') }}</button>
        </div>

        {{-- Panel 1: Penginapan --}}
        <div id="rekom-panel-penginapan" class="rekom-panel-box">
            <div class="rekom-grid">
                @forelse($penginapans as $item)
                    <div class="rekom-card" data-aos="fade-up">
                        <a href="{{ route('recommendations.show', $item->slug) }}" class="rekom-img-wrap">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/kapal.jpg') }}" alt="{{ $item->title }}" loading="lazy">
                            @if($item->badge)
                                <span class="rekom-pill-sub">{{ $item->badge }}</span>
                            @endif
                        </a>
                        <div class="rekom-card-body">
                            <h3 class="rekom-card-title">
                                <a href="{{ route('recommendations.show', $item->slug) }}">{{ $item->title }}</a>
                            </h3>
                            <p class="rekom-card-desc">{{ $item->short_description }}</p>
                            @if($item->location)
                                <div class="rekom-meta-row">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    <span>{{ $item->location }}</span>
                                </div>
                            @endif
                            <div class="rekom-actions-row">
                                <a href="{{ route('recommendations.show', $item->slug) }}" class="btn-rekom-detail">
                                    <span>{{ __('Detail') }}</span>
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </a>
                                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Healing In Bontang, info lebih detail rekomendasi ' . $item->title . ' yuk') }}" class="btn-rekom-wa" target="_blank" rel="noopener">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                                    <span>{{ __('Tanya WA') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="text-align: center; color: #64748b; grid-column: 1 / -1;">{{ __('Belum ada rekomendasi penginapan.') }}</p>
                @endforelse
            </div>
        </div>

        {{-- Panel 2: Kuliner --}}
        <div id="rekom-panel-kuliner" class="rekom-panel-box" style="display: none;">
            <div class="rekom-grid">
                @forelse($kuliners as $item)
                    <div class="rekom-card" data-aos="fade-up">
                        <a href="{{ route('recommendations.show', $item->slug) }}" class="rekom-img-wrap">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/kapal.jpg') }}" alt="{{ $item->title }}" loading="lazy">
                            @if($item->badge)
                                <span class="rekom-pill-sub">{{ $item->badge }}</span>
                            @endif
                        </a>
                        <div class="rekom-card-body">
                            <h3 class="rekom-card-title">
                                <a href="{{ route('recommendations.show', $item->slug) }}">{{ $item->title }}</a>
                            </h3>
                            <p class="rekom-card-desc">{{ $item->short_description }}</p>
                            @if($item->location)
                                <div class="rekom-meta-row">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    <span>{{ $item->location }}</span>
                                </div>
                            @endif
                            <div class="rekom-actions-row">
                                <a href="{{ route('recommendations.show', $item->slug) }}" class="btn-rekom-detail">
                                    <span>{{ __('Detail') }}</span>
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </a>
                                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Healing In Bontang, info lebih detail rekomendasi kuliner ' . $item->title . ' yuk') }}" class="btn-rekom-wa" target="_blank" rel="noopener">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                                    <span>{{ __('Tanya WA') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="text-align: center; color: #64748b; grid-column: 1 / -1;">{{ __('Belum ada rekomendasi kuliner.') }}</p>
                @endforelse
            </div>
        </div>

        {{-- Panel 3: Oleh-Oleh --}}
        <div id="rekom-panel-oleh-oleh" class="rekom-panel-box" style="display: none;">
            <div class="rekom-grid">
                @forelse($olehOlehs as $item)
                    <div class="rekom-card" data-aos="fade-up">
                        <a href="{{ route('recommendations.show', $item->slug) }}" class="rekom-img-wrap">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/kapal.jpg') }}" alt="{{ $item->title }}" loading="lazy">
                            @if($item->badge)
                                <span class="rekom-pill-sub">{{ $item->badge }}</span>
                            @endif
                        </a>
                        <div class="rekom-card-body">
                            <h3 class="rekom-card-title">
                                <a href="{{ route('recommendations.show', $item->slug) }}">{{ $item->title }}</a>
                            </h3>
                            <p class="rekom-card-desc">{{ $item->short_description }}</p>
                            @if($item->location)
                                <div class="rekom-meta-row">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    <span>{{ $item->location }}</span>
                                </div>
                            @endif
                            <div class="rekom-actions-row">
                                <a href="{{ route('recommendations.show', $item->slug) }}" class="btn-rekom-detail">
                                    <span>{{ __('Detail') }}</span>
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </a>
                                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Healing In Bontang, info lebih detail rekomendasi oleh-oleh ' . $item->title . ' yuk') }}" class="btn-rekom-wa" target="_blank" rel="noopener">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                                    <span>{{ __('Tanya WA') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="text-align: center; color: #64748b; grid-column: 1 / -1;">{{ __('Belum ada rekomendasi oleh-oleh.') }}</p>
                @endforelse
            </div>
        </div>

        {{-- Bottom CTA Button to Dedicated Catalog Page --}}
        <div class="rekom-bottom-cta" data-aos="fade-up">
            <a href="{{ route('recommendations.index') }}" class="btn-rekom-catalog">
                <span>{{ __('Jelajahi Semua Rekomendasi Bontang') }}</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
    </div>
</section>

<script>
    function switchRekomTab(tab, btn) {
        document.querySelectorAll('.rekom-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        document.getElementById('rekom-panel-penginapan').style.display = tab === 'penginapan' ? 'block' : 'none';
        document.getElementById('rekom-panel-kuliner').style.display = tab === 'kuliner' ? 'block' : 'none';
        document.getElementById('rekom-panel-oleh-oleh').style.display = tab === 'oleh-oleh' ? 'block' : 'none';
    }
</script>
