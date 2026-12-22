@php
    $heroSetting = \App\Models\HeroSetting::first();
    $site = \App\Models\SiteSetting::current();
    $footerWa = $heroSetting->wa_link ?? '6281252118668';
    $footerWaClean = preg_replace('/[^0-9]/', '', $footerWa);
    $footerWaNumber = !empty($footerWaClean) ? $footerWaClean : '6281252118668';
    $footerEmail = $site->email ?? 'healinginbontang@gmail.com';
    $footerPhone = $site->phone_display ?? ('+' . substr($footerWaNumber, 0, 2) . ' ' . substr($footerWaNumber, 2, 3) . '-' . substr($footerWaNumber, 5, 4) . '-' . substr($footerWaNumber, 9));
    $footerAddress = $site->address ?? __('Bontang, Kalimantan Timur');
    $footerTagline = $site->tagline ?? __('Menyediakan pengalaman wisata bahari terbaik dan tak terlupakan di Kota Bontang.');
    $igUrl = $site->instagram_url ?? 'https://www.instagram.com/healinginbontang';
    $tiktokUrl = $site->tiktok_url ?? 'https://www.tiktok.com/@healinginbontang';
    $fbUrl = $site->facebook_url ?? 'https://www.facebook.com/share/1DEk3UQwbk/';
@endphp

<style>
    /* --- Footer Styles --- */
    .main-footer {
        background-color: #0f172a; /* Navy pekat Luxury */
        color: #94a3b8;
        padding: 80px 8% 30px;
        font-family: 'Inter', sans-serif;
    }

    .container-footer {
        max-width: 1200px;
        margin: 0 auto;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 1.8fr 1fr 1.2fr;
        gap: 40px;
        margin-bottom: 40px;
    }

    /* Brand Section */
    .footer-logo-container {
        margin-bottom: 20px;
    }

    .footer-main-logo {
        height: 70px;
        width: auto;
        max-width: 180px;
        object-fit: contain;
    }

    .footer-logo {
        color: white;
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .text-blue-light { color: #3b82f6; }

    .footer-tagline {
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    /* Social Links */
    .social-links { display: flex; gap: 15px; }
    .social-item {
        color: white;
        background: rgba(255,255,255,0.05);
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .social-item:hover {
        background: #3b82f6;
        transform: translateY(-3px);
    }

    /* Titles & Lists */
    h3.footer-title,
    .footer-title {
        color: white;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 25px;
    }

    .footer-links ul { list-style: none; padding: 0; }
    .footer-links ul li { margin-bottom: 12px; }
    .footer-links ul li a {
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .footer-links ul li a:hover {
        color: #3b82f6;
        padding-left: 5px;
    }

    .footer-contact p {
        font-size: 14px;
        margin-bottom: 10px;
    }



    /* Bottom Section */
    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.05);
        padding-top: 30px;
        text-align: center;
        font-size: 13px;
    }

    /* --- Responsive Queries --- */
    @media (max-width: 1024px) {
        .footer-grid { grid-template-columns: 1fr 1fr; }
        .main-footer { padding: 60px 5% 30px; }
    }

    @media (max-width: 640px) {
        .footer-grid {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 50px;
        }
        .social-links { justify-content: center; }
        .footer-main-logo { height: 50px; }
    }
</style>

<footer class="main-footer">
    <div class="container-footer">
        <div class="footer-grid">
            <!-- Brand Section -->
            <div class="footer-brand" data-aos="fade-up">
                <div class="footer-logo-container">
                    <picture>
                        <source srcset="{{ asset('logofooter.webp') }}" type="image/webp">
                        <img src="{{ asset('logofooter.png') }}" alt="Healing in Bontang Logo" class="footer-main-logo" width="70" height="72" loading="lazy">
                    </picture>
                </div>
                <h2 class="footer-logo">{{ $site->site_name ?? 'Healing in Bontang' }}</h2>
                <div class="footer-tagline">{!! \App\Support\RichText::render($footerTagline) !!}</div>

<div class="social-links">
    <!-- Instagram -->
    <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" class="social-item" title="Instagram" aria-label="Instagram">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
    </a>
    <!-- TikTok -->
    <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener noreferrer" class="social-item" title="TikTok" aria-label="TikTok">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a4 4 0 0 0-4 4"/></svg>
    </a>
    <!-- Facebook -->
    <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" class="social-item" title="Facebook" aria-label="Facebook">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
    </a>
    <!-- WhatsApp -->
    <a href="https://wa.me/{{ $footerWaNumber }}" target="_blank" rel="noopener noreferrer" class="social-item" title="WhatsApp" aria-label="WhatsApp">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
    </a>
</div>
            </div>

            <!-- Navigation Section -->
            <div class="footer-links" data-aos="fade-up" data-aos-delay="100">
                <h3 class="footer-title">{{ __('Navigasi') }}</h3>
                <ul>
                    <li><a href="{{ url('/#home') }}">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('packages.index') }}">{{ __('Paket Wisata') }}</a></li>
                    <li><a href="{{ route('destinations.index') }}">{{ __('Destinasi Wisata') }}</a></li>
                    @php
                        $rekomSetting = \App\Models\RecommendationSetting::first();
                        $showRekom = (!$rekomSetting || $rekomSetting->is_active) && \App\Models\Recommendation::active()->exists();
                    @endphp
                    @if($showRekom)
                        <li><a href="{{ route('recommendations.index') }}">{{ __('Rekomendasi Bontang') }}</a></li>
                    @endif
                    <li><a href="{{ route('galleries.index') }}">{{ __('Galeri Foto') }}</a></li>
                    <li><a href="{{ route('posts.index') }}">{{ __('Artikel & Tips') }}</a></li>
                    <li><a href="{{ url('/#kontak') }}">{{ __('Kontak Kami') }}</a></li>
                </ul>
            </div>

<!-- Contact Section -->
<div class="footer-contact" data-aos="fade-up" data-aos-delay="200">
    <h3 class="footer-title">{{ __('Kontak Kami') }}</h3>
    <p>{{ $footerAddress }}</p>
    <p>
        WhatsApp:
        <a href="https://wa.me/{{ $footerWaNumber }}" target="_blank" rel="noopener noreferrer" style="color: #94a3b8; text-decoration: none; transition: 0.3s;">
            {{ $footerPhone }}
        </a>
    </p>
    <p>Email: <a href="mailto:{{ $footerEmail }}" style="color: #94a3b8; text-decoration: none;">{{ $footerEmail }}</a></p>
</div>


        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Healing in Bontang. All rights reserved.</p>
        </div>
    </div>
</footer>
