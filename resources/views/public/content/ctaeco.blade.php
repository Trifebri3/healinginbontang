<style>
    /* --- Main Content Eco-Section --- */
    .eco-content-section {
        padding: 80px 8%;
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .eco-content-container {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 60px;
        align-items: center;
        max-width: 1200px;
    }

    /* Logo & Image Branding */
    .eco-visual {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .eco-logo-display {
        width: 100%;
        max-width: 450px;
        height: auto;
        filter: drop-shadow(0 10px 20px rgba(0, 105, 92, 0.1));
        transition: transform 0.5s ease;
    }

    .eco-logo-display:hover {
        transform: scale(1.03);
    }

    /* Text Content */
    .eco-text-content {
        padding: 20px;
    }

    .eco-badge {
        color: #00695c;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.9rem;
        margin-bottom: 15px;
        display: block;
    }

    .eco-main-title {
        font-size: 2.8rem;
        color: #1a1a1a;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 25px;
    }

    .eco-highlight {
        color: #00695c;
    }

    .eco-lead {
        font-size: 1.1rem;
        color: #555;
        line-height: 1.8;
        margin-bottom: 35px;
    }

    /* CTA Button Luxury Eco */
    .btn-read-more {
        display: inline-flex;
        align-items: center;
        gap: 15px;
        background-color: #00695c;
        color: #ffffff;
        padding: 18px 40px;
        border-radius: 15px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.05rem;
        box-shadow: 0 10px 25px rgba(0, 105, 92, 0.2);
        transition: all 0.3s ease;
    }

    .btn-read-more:hover {
        background-color: #004d40;
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 105, 92, 0.3);
    }

    .arrow-icon {
        transition: transform 0.3s ease;
    }

    .btn-read-more:hover .arrow-icon {
        transform: translateX(8px);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .eco-content-container {
            grid-template-columns: 1fr;
            text-align: center;
        }
        .eco-visual { order: 1; }
        .eco-text-content { order: 2; }
        .eco-main-title { font-size: 2.2rem; }
    }
</style>
<section class="eco-content-section">
    <div class="eco-content-container">

        <!-- Kolom Visual: Tempat Logo eco.png -->
        <div class="eco-visual" data-aos="fade-right">
            <img src="images/eco.png" alt="Eco Tourism Logo" class="eco-logo-display">
        </div>

        <!-- Kolom Teks & CTA -->
        <div class="eco-text-content" data-aos="fade-left">
            <span class="eco-badge">Sustainable Travel Guide</span>
            <h2 class="eco-main-title">Mengenal Lebih Dekat <br><span class="eco-highlight">Eco-Tourism</span> Bontang</h2>

            <p class="eco-lead">
                Eco-tourism bukan sekadar perjalanan biasa. Ini adalah komitmen untuk menjaga kelestarian alam sambil memberikan dampak positif bagi masyarakat lokal. Pelajari bagaimana sistem pengelolaan pariwisata berkelanjutan kami bekerja untuk melindungi ekosistem masa depan.
            </p>

            <div class="eco-action">
                <a href="{{ route('eco.tourism') }}" class="btn-read-more">
                    Baca Selengkapnya
                    <svg class="arrow-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        </div>

    </div>
</section>
