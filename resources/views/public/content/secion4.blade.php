<style>
    /* --- Mengapa Healing in Bontang: Super Seamless, Compact, No Emojis --- */
    .why-us-minimal {
        padding: 50px 8%;
        background-color: #ffffff;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    .container-custom {
        max-width: 1140px;
        margin: 0 auto;
    }

    .why-us-grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 36px;
        align-items: center;
    }

    /* Left Side: Compact Boat Image */
    .why-us-media {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 11;
        border-radius: 18px;
        overflow: hidden;
        background: #f1f5f9;
    }

    .why-us-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Right Side: Content & Points */
    .why-us-content {
        display: flex;
        flex-direction: column;
    }

    .why-us-badge {
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 6px;
    }

    .why-us-title {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.5rem, 3vw, 2.1rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px 0;
        line-height: 1.25;
        letter-spacing: -0.4px;
    }

    .why-us-title span {
        color: #0284c7;
    }

    .why-us-desc {
        font-size: 0.92rem;
        color: #64748b;
        margin: 0 0 20px 0;
        line-height: 1.5;
    }

    /* 4 Minimalist Points */
    .points-grid-2x2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .point-box {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .point-svg {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #f0f9ff;
        color: #0284c7;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .point-detail h3,
    .point-detail h4 {
        font-family: 'Inter', sans-serif;
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 2px 0;
    }

    .point-detail p {
        font-size: 0.78rem;
        color: #64748b;
        line-height: 1.4;
        margin: 0;
    }

    @media (max-width: 860px) {
        .why-us-minimal {
            padding: 40px 5%;
        }

        .why-us-grid {
            grid-template-columns: 1fr;
            gap: 22px;
        }

        .why-us-media {
            aspect-ratio: 16 / 9;
            max-height: 220px;
        }

        .points-grid-2x2 {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }
</style>

@php
    $site = \App\Models\SiteSetting::current();
    $whyImg = ($site && $site->why_image) ? asset('storage/' . $site->why_image) : asset('images/kapal.jpg');
@endphp
<section class="why-us-minimal" id="keunggulan">
    <div class="container-custom">
        <div class="why-us-grid">
            {{-- Left Side: Compact Boat Image (Dynamic from SiteSetting) --}}
            <div class="why-us-media">
                <img src="{{ $whyImg }}" alt="{{ $site->why_title ?? 'Kapal Wisata Healing in Bontang' }}" loading="lazy">
            </div>

            {{-- Right Side: Direct Content (Dynamic from SiteSetting) --}}
            <div class="why-us-content">
                <span class="why-us-badge">{{ $site->why_badge ?? __('Keunggulan Layanan') }}</span>
                <h2 class="why-us-title">
                    {{ $site->why_title ?? __('Mengapa Memilih Healing In Bontang?') }}
                </h2>
                <p class="why-us-desc">
                    {{ $site->why_subtitle ?? __('Kami siap memastikan perjalanan wisata Anda di Kota Bontang aman, menyenangkan, dan berkesan.') }}
                </p>

                {{-- Poin Keunggulan Dinamis dari Admin Panel --}}
                @php
                    $dbFeatures = \App\Models\Feature::orderBy('order', 'asc')->get();
                @endphp

                <div class="points-grid-2x2">
                    @if($dbFeatures->isNotEmpty())
                        @foreach($dbFeatures as $fIndex => $feat)
                            <div class="point-box">
                                <div class="point-svg" aria-hidden="true">
                                    @if(!empty($feat->icon) && str_contains($feat->icon, '<svg'))
                                        {!! $feat->icon !!}
                                    @elseif($fIndex == 0)
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                        </svg>
                                    @elseif($fIndex == 1)
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                        </svg>
                                    @elseif($fIndex == 2)
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path>
                                        </svg>
                                    @elseif($fIndex == 3)
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                            <polyline points="21 15 16 10 5 21"></polyline>
                                        </svg>
                                    @elseif($fIndex == 4)
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 14.93V18a1 1 0 0 1-2 0v-1.07A6 6 0 0 1 6.07 12H5a1 1 0 0 1 0-2h1.07A6 6 0 0 1 11 4.07V3a1 1 0 0 1 2 0v1.07A6 6 0 0 1 17.93 10H19a1 1 0 0 1 0 2h-1.07A6 6 0 0 1 13 16.93z"></path>
                                        </svg>
                                    @else
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                        </svg>
                                    @endif
                                </div>
                                <div class="point-detail">
                                    <h3>{{ $feat->title }}</h3>
                                    <div>{!! \App\Support\RichText::render($feat->description) !!}</div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        {{-- Fallback default 6 points --}}
                        <div class="point-box">
                            <div class="point-svg" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                </svg>
                            </div>
                            <div class="point-detail">
                                <h3>{{ __('Berpengalaman di Pariwisata') }}</h3>
                                <p>{{ __('Mengelola perjalanan wisata dan memperkenalkan potensi wisata Bontang.') }}</p>
                            </div>
                        </div>
                        <div class="point-box">
                            <div class="point-svg" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <div class="point-detail">
                                <h3>{{ __('Didukung Tim Lokal') }}</h3>
                                <p>{{ __('Puluhan tourguide lokal terlatih siap mendampingi liburan Anda.') }}</p>
                            </div>
                        </div>
                        <div class="point-box">
                            <div class="point-svg" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path>
                                </svg>
                            </div>
                            <div class="point-detail">
                                <h3>{{ __('Pemesanan Mudah') }}</h3>
                                <p>{{ __('Wisatawan dapat berkonsultasi dan memesan langsung via WhatsApp.') }}</p>
                            </div>
                        </div>
                        <div class="point-box">
                            <div class="point-svg" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                            </div>
                            <div class="point-detail">
                                <h3>{{ __('Pengalaman Berkesan') }}</h3>
                                <p>{{ __('Menghadirkan perjalanan bahari yang menyenangkan dan tak terlupakan.') }}</p>
                            </div>
                        </div>
                        <div class="point-box">
                            <div class="point-svg" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 14.93V18a1 1 0 0 1-2 0v-1.07A6 6 0 0 1 6.07 12H5a1 1 0 0 1 0-2h1.07A6 6 0 0 1 11 4.07V3a1 1 0 0 1 2 0v1.07A6 6 0 0 1 17.93 10H19a1 1 0 0 1 0 2h-1.07A6 6 0 0 1 13 16.93z"></path>
                                </svg>
                            </div>
                            <div class="point-detail">
                                <h3>{{ __('Dukung Wisata Lokal') }}</h3>
                                <p>{{ __('Mengenalkan destinasi dan memberdayakan masyarakat pesisir.') }}</p>
                            </div>
                        </div>
                        <div class="point-box">
                            <div class="point-svg" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                </svg>
                            </div>
                            <div class="point-detail">
                                <h3>{{ __('Utamakan Keselamatan') }}</h3>
                                <p>{{ __('Pelampung SNI, nahkoda berlisensi, dan standar keselamatan teruji.') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
