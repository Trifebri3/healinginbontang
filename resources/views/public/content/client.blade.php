@php
    $clients = \App\Models\Client::where('is_active', true)->orderBy('sort_order', 'asc')->get();
@endphp

@if($clients->count() > 0)
<section class="client-section">
    <div class="container-fluid px-0">
        <div class="client-header" data-aos="fade-up">
            <span class="sub-title">Partnership</span>
            <h2 class="main-title">Client Kami</h2>
            <div class="title-line"></div>
        </div>

        <div class="marquee-wrapper">
            <div class="marquee-content">
                {{-- Track 1 (Utama) --}}
                <div class="marquee-track">
                    @foreach($clients as $client)
                        <div class="client-item">
                            <a href="{{ $client->website_link ?? '#' }}" target="_blank" rel="noopener noreferrer" title="{{ $client->name }}">
                                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" class="client-logo" loading="lazy">
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Track 2 (Duplikat untuk Seamless Loop) --}}
                <div class="marquee-track" aria-hidden="true">
                    @foreach($clients as $client)
                        <div class="client-item">
                            <a href="{{ $client->website_link ?? '#' }}" target="_blank" rel="noopener noreferrer" title="{{ $client->name }}">
                                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" class="client-logo" loading="lazy">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<style>
    /* Client Section Styles */
    .client-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        overflow: hidden;
        position: relative;
    }

    .client-header {
        text-align: center;
        margin-bottom: 50px;
        padding: 0 20px;
    }

    .sub-title {
        color: #3b82f6;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 4px;
        font-size: 0.75rem;
        display: block;
        margin-bottom: 8px;
    }

    .main-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #020617;
        letter-spacing: -1px;
        margin-bottom: 0;
    }

    .title-line {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #3b82f6, #60a5fa);
        margin: 16px auto 0;
        border-radius: 3px;
    }

    /* Marquee Container */
    .marquee-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
        padding: 20px 0;
        display: flex;
    }

    /* Efek Fade Out Transparan Modern di Pinggir Kiri & Kanan */
    .marquee-wrapper::before,
    .marquee-wrapper::after {
        content: "";
        position: absolute;
        top: 0;
        width: 15%; /* Menggunakan persentase agar adaptif di HP */
        max-width: 150px;
        height: 100%;
        z-index: 2;
        pointer-events: none;
    }

    .marquee-wrapper::before {
        left: 0;
        background: linear-gradient(to right, #ffffff, transparent);
    }

    .marquee-wrapper::after {
        right: 0;
        background: linear-gradient(to left, #ffffff, transparent);
    }

    /* Marquee Content - Wadah Flex Utama */
    .marquee-content {
        display: flex;
        width: max-content;
        animation: marqueeScroll 25s linear infinite;
        will-change: transform;
    }

    /* Pause saat hover (Hanya aktif di desktop/mouse) */
    @media (hover: hover) {
        .marquee-wrapper:hover .marquee-content {
            animation-play-state: paused;
        }
    }

    /* Track Styles */
    .marquee-track {
        display: flex;
        align-items: center;
        justify-content: space-around;
        gap: 60px; /* Jarak antar logo di Desktop */
        padding: 0 30px;
    }

    /* Client Item Styles */
    .client-item {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        filter: grayscale(100%);
        opacity: 0.5;
    }

    .client-item:hover {
        filter: grayscale(0%);
        opacity: 1;
        transform: scale(1.08);
    }

    .client-logo {
        height: 50px; /* Tinggi logo desktop */
        width: auto;
        max-width: 160px;
        object-fit: contain;
        display: block;
    }

    /* Keyframes Animasi Murni */
    @keyframes marqueeScroll {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%); /* Menarik tepat setengah total lebar (1 track) */
        }
    }

    /* ==========================================================================
       RESPONSIVE BREAKPOINTS (OPTIMASI HP & TABLET)
       ========================================================================== */

    @media (max-width: 992px) {
        .client-section { padding: 60px 0; }
        .main-title { font-size: 2rem; }
        .marquee-track { gap: 45px; padding: 0 22px; }
        .client-logo { height: 42px; max-width: 130px; }
    }

    @media (max-width: 768px) {
        .client-section { padding: 50px 0; }
        .main-title { font-size: 1.8rem; }
        .sub-title { font-size: 0.7rem; letter-spacing: 3px; }
        .marquee-track { gap: 35px; padding: 0 17px; }
        .client-logo { height: 35px; max-width: 110px; }
        .marquee-wrapper::before, .marquee-wrapper::after { width: 10%; }
    }

    /* Khusus Smartphone Layar Kecil (Potrait) */
    @media (max-width: 480px) {
        .client-section { padding: 40px 0; }
        .main-title { font-size: 1.5rem; }
        .title-line { margin: 12px auto 0; }

        /* Merapatkan jarak antar logo di HP agar tidak terlalu lowong */
        .marquee-track {
            gap: 25px;
            padding: 0 12px;
        }

        /* Mengecilkan proporsi logo di HP agar rapi dan tidak memakan space */
        .client-logo {
            height: 28px;
            max-width: 90px;
        }

        /* Kurangi efek blur pinggir agar logo di tengah terlihat lebih luas */
        .marquee-wrapper::before, .marquee-wrapper::after { width: 8%; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const marqueeContent = document.querySelector('.marquee-content');
    const tracks = document.querySelectorAll('.marquee-track');

    if (!marqueeContent || tracks.length === 0) return;

    function adjustMarquee() {
        const firstTrack = tracks[0];
        const containerWidth = document.querySelector('.marquee-wrapper').offsetWidth;
        const logoCount = firstTrack.querySelectorAll('.client-item').length;

        // JIKA JUMLAH LOGO SEDIKIT (Kurang dari lebar layar HP/Desktop)
        // Kita gandakan secara aman agar efek loop-nya tidak patah/kosong
        if (firstTrack.offsetWidth < containerWidth && tracks.length < 3) {
            const clone = firstTrack.cloneNode(true);
            marqueeContent.appendChild(clone);
        }

        // KONTROL KECEPATAN ADAPTIF
        // Menyesuaikan durasi berdasarkan jumlah logo: 1.5 detik per logo.
        // Diberi batas minimal 15 detik (cepat) dan maksimal 45 detik (lambat).
        let duration = Math.max(15, Math.min(45, logoCount * 1.5));

        // Di layar HP (lebar kecil), buat sedikit lebih cepat agar pergerakan terasa smooth
        if (window.innerWidth < 576) {
            duration = Math.max(12, duration * 0.8);
        }

        marqueeContent.style.animationDuration = duration + 's';
    }

    // Jalankan saat load awal
    adjustMarquee();

    // Jalankan ulang kalkulasi hanya saat orientasi HP berubah atau window di-resize
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(adjustMarquee, 200);
    });

    // Optimasi Sentuhan HP (Touch Event): Berhenti jalan saat ditekan jari
    const wrapper = document.querySelector('.marquee-wrapper');
    if (wrapper) {
        wrapper.addEventListener('touchstart', () => {
            marqueeContent.style.animationPlayState = 'paused';
        }, { passive: true });

        wrapper.addEventListener('touchend', () => {
            marqueeContent.style.animationPlayState = 'running';
        }, { passive: true });
    }
});
</script>
