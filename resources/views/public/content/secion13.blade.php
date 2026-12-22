@php
    $heroSetting = \App\Models\HeroSetting::first();
    $site = \App\Models\SiteSetting::current();
    $rawWa = $heroSetting->wa_link ?? '6281252118668';
    $waClean = preg_replace('/[^0-9]/', '', $rawWa);
    $waContact = !empty($waClean) ? $waClean : '6281252118668';
@endphp

<style>
    /* --- CTA Closing: Super Seamless, Compact, No Emojis --- */
    .cta-closing-seamless {
        padding: 42px 8%;
        background-color: #ffffff;
    }

    .cta-card-compact {
        position: relative;
        background: linear-gradient(135deg, #0369a1 0%, #0284c7 100%);
        border-radius: 18px;
        padding: 36px 28px;
        text-align: center;
        overflow: hidden;
        box-shadow: 0 12px 30px -6px rgba(2, 132, 199, 0.28);
        max-width: 860px;
        margin: 0 auto;
    }

    /* Subtle Decorative Circles */
    .cta-circ-bg1, .cta-circ-bg2 {
        position: absolute;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        pointer-events: none;
    }

    .cta-circ-bg1 {
        width: 220px;
        height: 220px;
        top: -70px;
        left: -70px;
    }

    .cta-circ-bg2 {
        width: 160px;
        height: 160px;
        bottom: -40px;
        right: -40px;
    }

    .cta-content-inner {
        position: relative;
        z-index: 2;
        max-width: 600px;
        margin: 0 auto;
    }

    .cta-headline-main {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.4rem, 2.6vw, 1.95rem);
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 10px 0;
        line-height: 1.25;
        letter-spacing: -0.3px;
    }

    .cta-subtext-main {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.92);
        line-height: 1.5;
        margin: 0 0 22px 0;
    }

    /* WhatsApp Button Compact Style */
    .btn-wa-compact {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #ffffff;
        color: #0369a1;
        padding: 12px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.92rem;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
    }

    .btn-wa-compact svg {
        color: #10b981;
        flex-shrink: 0;
    }

    .btn-wa-compact:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
        background: #f8fafc;
        color: #0284c7;
    }

    @media (max-width: 640px) {
        .cta-closing-seamless {
            padding: 30px 16px;
        }

        .cta-card-compact {
            padding: 24px 18px;
            border-radius: 14px;
        }

        .cta-headline-main {
            font-size: 1.3rem;
        }

        .cta-subtext-main {
            font-size: 0.85rem;
            margin-bottom: 18px;
        }

        .btn-wa-compact {
            width: 100%;
            padding: 12px 18px;
        }
    }
</style>

<section class="cta-closing-seamless" id="kontak">
    <div class="cta-card-compact" data-aos="zoom-in">
        <div class="cta-circ-bg1"></div>
        <div class="cta-circ-bg2"></div>

        <div class="cta-content-inner">
            <h2 class="cta-headline-main">{{ $site->cta_title ?? __('Jangan Ragu untuk Hubungi Kami di WhatsApp Ya!') }}</h2>
            <div class="cta-subtext-main">
                {!! \App\Support\RichText::render($site->cta_subtitle ?? __('Kami siap membantu memberikan informasi dan menemani perjalanan wisata Anda di Kota Bontang. Tim kami siap merencanakan liburan terbaik Anda.')) !!}
            </div>

            <a href="https://wa.me/{{ $waContact }}?text={{ urlencode(__('Halo Healing In Bontang, saya ingin konsultasi paket wisata')) }}" class="btn-wa-compact" target="_blank" rel="noopener">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path>
                </svg>
                <span>{{ $site->cta_button_text ?? __('Pesan Sekarang / Chat Admin') }}</span>
            </a>
        </div>
    </div>
</section>