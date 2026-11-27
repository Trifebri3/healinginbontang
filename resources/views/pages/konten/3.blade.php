<!-- Section 3: Digital Integration & Gamification -->
<section id="digital-ecosystem" class="tech-section">
    <div class="tech-container">

        <!-- Header Section -->
        <div class="tech-intro" data-aos="fade-up">
            <span class="tech-label">{{ __('Future Tech Integration') }}</span>
            <h2 class="font-playfair">{!! __('Asisten Digital Untuk <br><span class="text-gradient">Wisata Berkelanjutan</span>') !!}</h2>
            <p class="tech-sub-intro">{{ __('Kami menggabungkan kecerdasan buatan dan gamifikasi untuk memastikan setiap langkah Anda memiliki makna dan dampak nyata.') }}</p>
        </div>

        <div class="tech-grid">

            <!-- BIOTAG Innovation -->
            <div class="tech-card" data-aos="fade-right">
                <div class="tech-card-content">
                    <span class="product-tag">{{ __('Innovation 01') }}</span>
                    <h3 class="font-playfair">BioTag</h3>
                    <p>{{ __('Identitas digital bagi ekosistem. Melalui platform ini, setiap elemen alam yang Anda temui terhubung dengan data edukatif yang mendalam, memungkinkan interaksi yang lebih bermakna antara manusia dan biodiversitas.') }}</p>
                    <a href="#digital-ecosystem" class="tech-link">{{ __('Eksplorasi BioTag') }}</a>
                </div>
                <div class="tech-visual">
                    <!-- Placeholder untuk ilustrasi/icon -->
                    <div class="visual-circle"></div>
                </div>
            </div>

            <!-- Smart Eco-Tourism (The AI Assistant) -->
            <div class="tech-card inverted" data-aos="fade-left">
                <div class="tech-visual">
                    <div class="visual-square"></div>
                </div>
                <div class="tech-card-content">
                    <span class="product-tag">{{ __('Innovation 02') }}</span>
                    <h3 class="font-playfair">Smart Eco-Tourism</h3>
                    <p>{!! __('Sebuah program komputer berbasis web yang berfungsi sebagai asisten wisata cerdas. Didukung oleh <strong>Artificial Intelligence</strong>, platform ini menyusun rencana perjalanan (itinerary) otomatis yang personal namun tetap berpegang pada prinsip konservasi.') !!}</p>
                </div>
            </div>

        </div>

        <!-- Features Bento Grid -->
        <div class="features-bento">
            <div class="bento-item" data-aos="zoom-in">
                <h4>{{ __('Gamifikasi Eco-Living') }}</h4>
                <p>{{ __('Ubah aksi lingkungan Anda menjadi tantangan seru. Selesaikan misi hijau di lokasi wisata untuk membangun habit baru yang berkelanjutan.') }}</p>
            </div>
            <div class="bento-item accent" data-aos="zoom-in" data-aos-delay="100">
                <h4>{{ __('Peta Interaktif & Inklusif') }}</h4>
                <p>{{ __('Navigasi cerdas yang dirancang ramah bagi semua kalangan, termasuk penyandang disabilitas. Wisata tanpa hambatan bagi siapa pun.') }}</p>
            </div>
            <div class="bento-item" data-aos="zoom-in" data-aos-delay="200">
                <h4>{{ __('Peluncuran Global') }}</h4>
                <p>{{ __('Karya cipta ini akan diperkenalkan secara bertahap ke seluruh dunia sebagai standar baru dalam panduan wisata digital yang bertanggung jawab.') }}</p>
            </div>
        </div>

    </div>
</section>

<style>
    .tech-section {
        padding: 120px 8%;
        background-color: var(--bg-color);
        overflow: hidden;
    }

    .tech-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .tech-intro {
        text-align: center;
        margin-bottom: 80px;
    }

    .tech-label {
        color: var(--primary-eco);
        font-weight: 800;
        letter-spacing: 4px;
        text-transform: uppercase;
        font-size: 0.8rem;
    }

    .text-gradient {
        background: linear-gradient(90deg, var(--primary-eco), #c6ff00);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .tech-sub-intro {
        max-width: 700px;
        margin: 20px auto 0;
        opacity: 0.7;
        line-height: 1.8;
    }

    /* Tech Cards */
    .tech-grid {
        display: flex;
        flex-direction: column;
        gap: 40px;
        margin-bottom: 60px;
    }

    .tech-card {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        background: var(--card-bg);
        border-radius: 40px;
        overflow: hidden;
        border: 1px solid rgba(0, 105, 92, 0.05);
        transition: 0.4s;
    }

    .tech-card.inverted {
        grid-template-columns: 0.8fr 1.2fr;
    }

    .tech-card:hover {
        border-color: var(--accent-lime);
        box-shadow: 0 30px 60px rgba(0,0,0,0.05);
    }

    .tech-card-content {
        padding: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .product-tag {
        font-weight: 700;
        color: var(--accent-lime);
        font-size: 0.7rem;
        text-transform: uppercase;
        margin-bottom: 15px;
    }

    .tech-card h3 {
        font-size: 2.2rem;
        margin-bottom: 20px;
        color: var(--primary-eco);
    }

    .tech-card p {
        line-height: 1.8;
        opacity: 0.8;
        margin-bottom: 30px;
    }

    .tech-link {
        text-decoration: none;
        color: var(--primary-eco);
        font-weight: 800;
        border-bottom: 2px solid var(--accent-lime);
        align-self: flex-start;
    }

    .tech-visual {
        background: rgba(0, 105, 92, 0.03);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 300px;
    }

    /* Bento Grid */
    .features-bento {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .bento-item {
        padding: 40px;
        background: var(--card-bg);
        border-radius: 30px;
        border: 1px solid rgba(0, 105, 92, 0.05);
    }

    .bento-item.accent {
        background: var(--primary-eco);
        color: white;
    }

    .bento-item h4 {
        font-size: 1.2rem;
        margin-bottom: 15px;
    }

    .bento-item p {
        font-size: 0.9rem;
        line-height: 1.6;
        opacity: 0.8;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .tech-card, .tech-card.inverted {
            grid-template-columns: 1fr;
        }
        .features-bento {
            grid-template-columns: 1fr;
        }
        .tech-card-content {
            padding: 40px;
        }
    }
</style>
