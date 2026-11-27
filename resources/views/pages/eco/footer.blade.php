<style>
    /* --- Footer Modern Eco-Ecosystem --- */
    .footer-main {
        background: radial-gradient(circle at top right, #0d2b26, #051412); /* Gradien biar ngga flat */
        padding: 100px 8% 40px;
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        position: relative;
        overflow: hidden;
    }

    /* Elemen Dekoratif Nyentrik */
    .footer-main::before {
        content: "";
        position: absolute;
        top: -50px;
        left: -50px;
        width: 200px;
        height: 200px;
        background: #c6ff00;
        filter: blur(120px);
        opacity: 0.1;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 2fr 0.8fr 0.8fr 1.5fr; /* Layout asimetris biar unik */
        gap: 50px;
        position: relative;
        z-index: 2;
    }

    /* Brand Section */
    .footer-brand .brand-logo {
        width: 200px;
        margin-bottom: 25px;
        filter: brightness(0) invert(1); /* Jika logo hitam, otomatis jadi putih */
    }

    .footer-brand p {
        color: #a0aec0;
        line-height: 1.8;
        font-size: 0.95rem;
        max-width: 320px;
    }

    .footer-title {
        font-size: 1.1rem;
        font-weight: 800;
        margin-bottom: 30px;
        color: #c6ff00; /* Warna aksen Lime yang segar */
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }

    .footer-links {
        list-style: none;
        padding: 0;
    }

    .footer-links li {
        margin-bottom: 15px;
    }

    .footer-links a {
        color: #cbd5e0;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-block;
    }

    .footer-links a:hover {
        color: #c6ff00;
        transform: translateX(8px); /* Efek geser saat hover */
    }

    /* --- Ecosystem Card: Nyentrik & Bold --- */
    .eco-label {
        font-size: 0.75rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: rgba(255, 255, 255, 0.4);
        margin-bottom: 20px;
        display: block;
    }

    .eco-card {
        background: rgba(255, 255, 255, 0.03);
        padding: 25px;
        border-radius: 24px;
        border: 1px dashed rgba(198, 255, 0, 0.2); /* Border putus-putus unik */
        transition: all 0.5s ease;
        position: relative;
    }

    .eco-card:hover {
        background: rgba(198, 255, 0, 0.05);
        border: 1px solid #c6ff00;
        transform: scale(1.02) rotate(1deg); /* Sedikit miring pas hover, nyentrik! */
    }

    .eco-powered {
        font-size: 0.65rem;
        font-weight: 700;
        color: #c6ff00;
        margin-bottom: 15px;
        text-transform: uppercase;
    }

    .eco-logo-flex {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .eco-img {
        height: 30px;
        filter: grayscale(1) brightness(2); /* Estetik monokrom */
        transition: 0.3s;
    }

    .eco-card:hover .eco-img {
        filter: grayscale(0) brightness(1); /* Berwarna saat card dihover */
    }

    .footer-bottom {
        margin-top: 80px;
        padding-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        color: #718096;
    }

    /* Custom Scrollbar atau highlight kalau perlu */
    ::selection { background: #c6ff00; color: #000; }

    @media (max-width: 1100px) {
        .footer-grid { grid-template-columns: 1fr 1fr; gap: 40px; }
    }

    @media (max-width: 768px) {
        .footer-main { padding: 60px 5% 30px; }
        .footer-grid { grid-template-columns: 1fr; text-align: center; }
        .footer-brand p { margin: 0 auto; }
        .footer-bottom { flex-direction: column; gap: 20px; text-align: center; }
        .eco-logo-flex { justify-content: center; }
        .footer-links a:hover { transform: translateY(-3px); }
    }
</style>

<footer class="footer-main">
    <div class="footer-grid">

        <!-- Brand Info -->
        <div class="footer-brand" data-aos="fade-up">
            <img src="{{ asset('images/eco.png') }}" alt="Eco Tourism" class="brand-logo">
            <p>{!! __('Destinasi wisata masa depan yang memadukan petualangan liar dengan konservasi mangrove yang cerdas. <strong>#SafeTheNature</strong>') !!}</p>
        </div>

        <!-- Links 1 -->
        <div class="footer-nav" data-aos="fade-up" data-aos-delay="100">
            <h4 class="footer-title">{{ __('Jelajah') }}</h4>
            <ul class="footer-links">
                <li><a href="#">{{ __('Paket Edukasi') }}</a></li>
                <li><a href="#">{{ __('Wisata Mangrove') }}</a></li>
                <li><a href="#">{{ __('Open Trip') }}</a></li>
                <li><a href="#">{{ __('Merchandise') }}</a></li>
            </ul>
        </div>

        <!-- Links 2 -->
        <div class="footer-nav" data-aos="fade-up" data-aos-delay="200">
            <h4 class="footer-title">{{ __('Tentang') }}</h4>
            <ul class="footer-links">
                <li><a href="#">{{ __('Visi Kami') }}</a></li>
                <li><a href="#">{{ __('Tim Lokal') }}</a></li>
                <li><a href="#">{{ __('Kontak Kami') }}</a></li>
                <li><a href="#">FAQ</a></li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 <strong>Eco-Tourism Bontang</strong>. {{ __('Menjaga Alam, Menjaga Masa Depan.') }}</p>
        <p>Healing in Bontang Team</p>
    </div>
</footer>
