<!-- Section 1: The New Paradigm of Eco-Tourism -->
<section id="education-core" class="edu-section">
    <div class="edu-container">

        <div class="edu-grid">
            <!-- Sisi Kiri: Judul Besar & Bold -->
            <div class="edu-header-content" data-aos="fade-right">
                <span class="edu-label">{{ __('Paradigma Baru') }}</span>
                <h2 class="edu-main-title font-playfair">
                    {{ __('Lebih Dari Sekadar') }} <br>
                    <span class="text-outline">{{ __('Ekowisata Biasa.') }}</span>
                </h2>
            </div>

            <!-- Sisi Kanan: Penjelasan Mendalam -->
            <div class="edu-body-content" data-aos="fade-left" data-aos-delay="200">
                <div class="edu-description">
                    <p class="highlight-text">
                        {{ __('Eco-Tourism Healing in Bontang bukan sekadar kunjungan ke alam terbuka. Ini adalah perjalanan transformasi perilaku (habit-forming travel).') }}
                    </p>
                    <p class="main-paragraph">
                        {{ __('Kami membedakan diri dari ekowisata konvensional dengan menitikberatkan pada pembentukan kebiasaan baru. Di sini, pengunjung tidak diposisikan sebagai konsumen pemandangan, melainkan sebagai agen pemulihan lingkungan.') }}
                    </p>
                    <p class="main-paragraph">
                        {{ __('Tujuan kami adalah menghapus jejak "pengunjung tidak bertanggung jawab" dan menggantinya dengan tujuan yang berdampak nyata bagi ekosistem lokal Bontang dan keberlanjutan hidup masyarakat sekitar.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Tiga Pilar Komitmen (Responsive Cards) -->
        <div class="edu-pilar-grid">
            <div class="pilar-card" data-aos="zoom-in" data-aos-delay="300">
                <div class="pilar-number">01</div>
                <h3>{{ __('Habit Transformation') }}</h3>
                <p>{{ __('Membentuk kebiasaan sadar lingkungan yang dibawa pulang ke rumah, bukan hanya dilakukan saat di lokasi wisata.') }}</p>
            </div>

            <div class="pilar-card" data-aos="zoom-in" data-aos-delay="400">
                <div class="pilar-number">02</div>
                <h3>{{ __('Active Contribution') }}</h3>
                <p>{{ __('Setiap langkah perjalanan dirancang untuk memberikan dampak positif langsung, baik melalui konservasi maupun pemberdayaan ekonomi lokal.') }}</p>
            </div>

            <div class="pilar-card" data-aos="zoom-in" data-aos-delay="500">
                <div class="pilar-number">03</div>
                <h3>{{ __('Intentional Travel') }}</h3>
                <p>{{ __('Berwisata dengan tujuan yang jelas. Memahami apa yang dilihat, menghargai apa yang disentuh, dan menjaga apa yang dikunjungi.') }}</p>
            </div>
        </div>

    </div>
</section>

<style>
    .edu-section {
        padding: 120px 8%;
        background-color: var(--bg-color);
        position: relative;
    }

    .edu-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .edu-grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 60px;
        align-items: start;
        margin-bottom: 80px;
    }

    .edu-label {
        display: block;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 4px;
        color: var(--primary-eco);
        margin-bottom: 20px;
        font-size: 0.8rem;
    }

    .edu-main-title {
        font-size: clamp(2.5rem, 5vw, 4rem);
        line-height: 1;
        color: var(--text-color);
    }

    .text-outline {
        -webkit-text-stroke: 1px var(--primary-eco);
        color: transparent;
    }

    .edu-description .highlight-text {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--primary-eco);
        line-height: 1.4;
        margin-bottom: 30px;
    }

    .edu-description .main-paragraph {
        font-size: 1rem;
        line-height: 1.8;
        color: var(--text-color);
        opacity: 0.8;
        margin-bottom: 20px;
    }

    /* Pilar Cards Styling */
    .edu-pilar-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
    }

    .pilar-card {
        padding: 40px;
        background: var(--card-bg);
        border: 1px solid rgba(0, 105, 92, 0.1);
        border-radius: 24px;
        transition: 0.4s;
    }

    .pilar-card:hover {
        border-color: var(--accent-lime);
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
    }

    .pilar-number {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        font-weight: 900;
        color: var(--accent-lime);
        margin-bottom: 20px;
        line-height: 1;
    }

    .pilar-card h3 {
        font-size: 1.4rem;
        margin-bottom: 15px;
        color: var(--primary-eco);
    }

    .pilar-card p {
        font-size: 0.95rem;
        line-height: 1.6;
        opacity: 0.7;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .edu-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }
    }

    @media (max-width: 768px) {
        .edu-section {
            padding: 80px 5%;
        }
        .edu-main-title {
            font-size: 2.8rem;
        }
        .pilar-card {
            padding: 30px;
        }
    }
</style>
