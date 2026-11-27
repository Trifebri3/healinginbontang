<style>
    /* --- About Us Detailed Section --- */
    .about-us-detailed {
        padding: 120px 8%;
        background-color: #ffffff;
        overflow: hidden;
    }

    .about-flex-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
        max-width: 1300px;
        margin: 0 auto;
    }

    /* --- Visuals: Asymmetric Image Grid --- */
    .about-visuals {
        position: relative;
        display: flex;
        align-items: center;
    }

    .main-image-frame {
        position: relative;
        width: 85%;
        z-index: 2;
    }

    .main-image-frame img {
        width: 100%;
        height: 550px;
        object-fit: cover;
        border-radius: 40px;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.15);
    }

    .secondary-image {
        position: absolute;
        bottom: -30px;
        right: -20px;
        width: 55%;
        z-index: 3;
    }

    .secondary-image img {
        width: 100%;
        height: 320px;
        object-fit: cover;
        border-radius: 30px;
        border: 10px solid #ffffff;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    /* --- Floating Badge --- */
    .experience-tag {
        position: absolute;
        top: 40px;
        left: -20px;
        background: #3b82f6;
        color: white;
        padding: 20px;
        border-radius: 24px;
        text-align: center;
        box-shadow: 0 15px 30px rgba(59, 130, 246, 0.3);
        z-index: 4;
    }

    .experience-tag span {
        display: block;
        font-weight: 800;
        font-size: 1.5rem;
    }

    .experience-tag small {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* --- Narration: Typography --- */
    .sub-label {
        color: #3b82f6;
        text-transform: uppercase;
        font-weight: 800;
        letter-spacing: 3px;
        font-size: 0.9rem;
        margin-bottom: 15px;
        display: block;
    }

    .section-title {
        font-size: clamp(2.5rem, 4vw, 3.5rem);
        line-height: 1.1;
        margin-bottom: 30px;
        color: #0f172a;
        font-weight: 900;
    }

    .brand-story {
        font-size: 1.15rem;
        color: #475569;
        line-height: 1.8;
        margin-bottom: 35px;
    }

    /* --- Highlight Features (Pengganti Visi Misi) --- */
    .feature-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 45px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        padding: 15px 20px;
        border-radius: 16px;
        transition: 0.3s;
    }

    .feature-item:hover {
        background: #eff6ff;
        transform: translateX(5px);
    }

    .feature-item svg {
        flex-shrink: 0;
        color: #3b82f6;
    }

    .feature-item span {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.95rem;
    }

    /* --- Button --- */
    .btn-wrap {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .btn-main {
        padding: 18px 40px;
        background: #0f172a;
        color: white;
        text-decoration: none;
        border-radius: 100px;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-main:hover {
        background: #3b82f6;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
    }

    /* --- Responsive --- */
    @media (max-width: 1024px) {
        .about-flex-layout { grid-template-columns: 1fr; gap: 80px; }
        .about-visuals { max-width: 550px; margin: 0 auto; }
        .about-narration { text-align: center; }
        .feature-list { justify-content: center; }
        .btn-wrap { justify-content: center; }
    }

    @media (max-width: 640px) {
        .feature-list { grid-template-columns: 1fr; }
        .main-image-frame img { height: 400px; }
        .secondary-image img { height: 220px; }
    }
</style>

<section class="about-us-detailed" id="tentang-kami">
    <div class="container">
        <div class="about-flex-layout">

            <!-- Visual Side: Foto Aktivitas/Tim -->
            <div class="about-visuals" data-aos="fade-right">
                <div class="main-image-frame">
                    <!-- Ganti dengan foto aktivitas utama -->
<img src="{{ asset('images/tim.png') }}" alt="Wisata Bahari Bontang">
                    <div class="experience-tag">
                        <span>100%</span>
                        <small>{{ __('Tim Lokal') }}</small>
                    </div>
                </div>
            </div>

            <!-- Content Side: Narasi -->
            <div class="about-narration" data-aos="fade-left">
                <span class="sub-label">{{ __('Tentang Kami') }}</span>
                <h2 class="section-title">Healing In <span style="color: #3b82f6;">Bontang</span></h2>

                <p class="brand-story">
                    {{ __('Healing in Bontang adalah agen trip yang menghadirkan berbagai pengalaman wisata di Bontang, mulai dari wisata bahari hingga eksplorasi destinasi unik lainnya. Kami menyediakan berbagai paket perjalanan yang dirancang untuk memberikan pengalaman yang aman, nyaman, dan berkesan.') }}
                    <br><br>
                    {{ __('Dengan menghadirkan destinasi terbaik serta didukung oleh tim yang berpengalaman, kami siap menjadi partner perjalanan Anda dalam menikmati keindahan dan ketenangan di Bontang. Kami percaya bahwa perjalanan menjadi cara sederhana untuk menikmati hidup dan menciptakan momen yang berkesan.') }}
                </p>

                <!-- Keunggulan (Pengganti Visi Misi agar lebih compact) -->
                <div class="feature-list">
                    <div class="feature-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>{{ __('Wisata Bahari Terbaik') }}</span>
                    </div>
                    <div class="feature-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>{{ __('Tim Berpengalaman') }}</span>
                    </div>
                    <div class="feature-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>{{ __('Aman & Nyaman') }}</span>
                    </div>
                    <div class="feature-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>{{ __('Moment Berkesan') }}</span>
                    </div>
                </div>

                <div class="btn-wrap">
                    <a href="#paket" class="btn-main">{{ __('Lihat Destinasi') }}</a>
                </div>
            </div>

        </div>
    </div>
</section>
