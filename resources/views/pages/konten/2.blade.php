<!-- Section 2: Visitor Manifesto - Actionable Habits -->
<section id="visitor-manifesto" class="manifesto-section">
    <div class="manifesto-container">

        <div class="manifesto-intro" data-aos="fade-up">
            <span class="manifesto-label">{{ __('Protokol Wisatawan') }}</span>
            <h2 class="font-playfair">{!! __('Langkah Nyata <br>Di Atas Tanah Pesisir') !!}</h2>
            <div class="manifesto-line"></div>
        </div>

        <div class="manifesto-grid">

            <!-- Langkah 1 -->
            <div class="manifesto-item" data-aos="fade-up" data-aos-delay="100">
                <div class="manifesto-icon-box">01</div>
                <div class="manifesto-text">
                    <h3>{{ __('Observasi Tanpa Intervensi') }}</h3>
                    <p>{{ __('Menikmati keindahan flora dan fauna dari jarak yang aman. Tidak menyentuh, tidak memberi makan, dan tidak memindahkan elemen alami apa pun dari tempat asalnya untuk menjaga keseimbangan rantai makanan lokal.') }}</p>
                </div>
            </div>

            <!-- Langkah 2 -->
            <div class="manifesto-item" data-aos="fade-up" data-aos-delay="200">
                <div class="manifesto-icon-box">02</div>
                <div class="manifesto-text">
                    <h3>{{ __('Prinsip Zero-Trace Consumption') }}</h3>
                    <p>{{ __('Bertanggung jawab penuh atas apa pun yang dibawa masuk ke area konservasi. Memastikan tidak ada residu plastik atau material non-organik yang tertinggal di jalur jelajah maupun perairan.') }}</p>
                </div>
            </div>

            <!-- Langkah 3 -->
            <div class="manifesto-item" data-aos="fade-up" data-aos-delay="300">
                <div class="manifesto-icon-box">03</div>
                <div class="manifesto-text">
                    <h3>{{ __('Hargai Kearifan Lokal') }}</h3>
                    <p>{{ __('Berinteraksi dengan masyarakat pesisir menggunakan etika kesantunan. Mendengarkan cerita mereka tentang cara menjaga alam adalah bagian dari edukasi yang tidak tertulis dalam buku mana pun.') }}</p>
                </div>
            </div>

            <!-- Langkah 4 -->
            <div class="manifesto-item" data-aos="fade-up" data-aos-delay="400">
                <div class="manifesto-icon-box">04</div>
                <div class="manifesto-text">
                    <h3>{{ __('Dokumentasi yang Edukatif') }}</h3>
                    <p>{{ __('Gunakan media sosial Anda untuk menyebarkan pesan konservasi, bukan sekadar pamer keindahan. Ceritakan proses pemulihan alam yang Anda lihat agar lebih banyak orang memahami pentingnya ekosistem mangrove.') }}</p>
                </div>
            </div>

        </div>

        <!-- Banner Penutup Section -->
        <div class="manifesto-quote" data-aos="zoom-in">
            <p>"{{ __('Kita tidak mewarisi bumi dari leluhur, kita meminjamnya dari masa depan. Perlakukan setiap jengkal alam di sini sebagai titipan yang harus dikembalikan dalam keadaan utuh.') }}"</p>
        </div>

    </div>
</section>

<style>
    .manifesto-section {
        padding: 100px 8%;
        background-color: var(--bg-color);
        color: var(--text-color);
    }

    .manifesto-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .manifesto-intro {
        text-align: center;
        margin-bottom: 80px;
    }

    .manifesto-label {
        font-weight: 800;
        letter-spacing: 5px;
        color: var(--primary-eco);
        text-transform: uppercase;
        font-size: 0.75rem;
        display: block;
        margin-bottom: 15px;
    }

    .manifesto-intro h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        line-height: 1.2;
    }

    .manifesto-line {
        width: 60px;
        height: 4px;
        background: var(--accent-lime);
        margin: 25px auto 0;
        border-radius: 2px;
    }

    .manifesto-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px 80px;
    }

    .manifesto-item {
        display: flex;
        gap: 25px;
        align-items: flex-start;
    }

    .manifesto-icon-box {
        flex-shrink: 0;
        width: 50px;
        height: 50px;
        background: var(--primary-eco);
        color: var(--accent-lime);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-family: 'Playfair Display', serif;
        font-weight: 900;
        font-size: 1.2rem;
        box-shadow: 4px 4px 0px var(--accent-lime); /* Efek Neo-Brutalism */
    }

    .manifesto-text h3 {
        font-size: 1.3rem;
        margin-bottom: 12px;
        font-weight: 700;
    }

    .manifesto-text p {
        font-size: 0.95rem;
        line-height: 1.7;
        opacity: 0.8;
    }

    .manifesto-quote {
        margin-top: 100px;
        padding: 60px;
        background: var(--primary-eco);
        border-radius: 40px;
        color: white;
        text-align: center;
        position: relative;
    }

    .manifesto-quote p {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 1.5rem;
        line-height: 1.5;
        max-width: 800px;
        margin: 0 auto;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .manifesto-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }
    }

    @media (max-width: 768px) {
        .manifesto-section {
            padding: 60px 5%;
        }
        .manifesto-quote {
            padding: 40px 20px;
            border-radius: 25px;
        }
        .manifesto-quote p {
            font-size: 1.2rem;
        }
    }
</style>
