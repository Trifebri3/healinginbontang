<style>
    /* --- FAQ Section --- */
    .faq-section {
        padding: 100px 8%;
        background-color: #f8fbff;
    }

    .faq-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 60px;
    }

    .faq-header .section-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 15px;
    }

    .text-blue { color: #3b82f6; }

    .faq-header .section-sub {
        color: #64748b;
        font-size: 1.1rem;
        line-height: 1.6;
    }

    .faq-container {
        max-width: 900px;
        margin: 0 auto;
    }

    /* --- Accordion Item --- */
    .faq-item {
        background: #ffffff;
        border-radius: 16px;
        margin-bottom: 20px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: 0.3s;
    }

    .faq-item:hover {
        border-color: #3b82f6;
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.08);
    }

    .faq-question {
        width: 100%;
        padding: 25px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: none;
        border: none;
        cursor: pointer;
        text-align: left;
        outline: none;
    }

    .faq-question span {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        padding-right: 20px;
        transition: 0.3s;
    }

    .icon-plus {
        color: #3b82f6;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        flex-shrink: 0;
    }

    /* --- Accordion Answer --- */
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease-out, padding 0.4s ease;
        background: #ffffff;
    }

    .faq-answer p {
        padding: 0 30px 30px;
        color: #64748b;
        line-height: 1.8;
        font-size: 1rem;
        margin: 0;
    }

    /* --- Active State --- */
    .faq-item.active {
        border-color: #1a4f8b;
        box-shadow: 0 15px 35px rgba(26, 79, 139, 0.1);
    }

    .faq-item.active .faq-question span {
        color: #1a4f8b;
    }

    .faq-item.active .icon-plus {
        transform: rotate(45deg);
        color: #1a4f8b;
    }

    .faq-item.active .faq-answer {
        max-height: 300px;
    }

    /* --- CTA Footer Section (NEW) --- */
    .faq-footer {
        text-align: center;
        margin-top: 50px;
        padding: 40px;
        background: #ffffff;
        border-radius: 24px;
        border: 2px dashed #e2e8f0;
    }

    .faq-footer p {
        color: #64748b;
        margin-bottom: 25px;
        font-size: 1.1rem;
    }

    .btn-faq-contact {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 18px 35px;
        background-color: #0f172a;
        color: white;
        text-decoration: none;
        border-radius: 100px;
        font-weight: 700;
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.1);
    }

    .btn-faq-contact:hover {
        background-color: #3b82f6;
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(59, 130, 246, 0.3);
    }

    @media (max-width: 768px) {
        .faq-section { padding: 80px 5%; }
        .faq-header .section-title { font-size: 2rem; }
        .faq-question { padding: 20px; }
        .faq-question span { font-size: 1rem; }
        .faq-footer { padding: 30px 20px; }
    }
</style>
<section class="faq-section">
    <div class="container">
        <!-- Header -->
        <div class="faq-header" data-aos="fade-up">
            <h2 class="section-title">{!! __('Sering <span class="text-blue">Ditanyakan</span>') !!}</h2>
            <p class="section-sub">{{ __('Temukan jawaban cepat untuk pertanyaan yang paling sering diajukan pelanggan kami.') }}</p>
        </div>

        <!-- FAQ List -->
        <div class="faq-container">
            <!-- Item 1 -->
            <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                <button class="faq-question">
                    <span>{{ __('Apa saja paket wisata yang tersedia?') }}</span>
                    <svg class="icon-plus" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
                <div class="faq-answer">
                    <p>{{ __('Kami menawarkan paket snorkeling, penyeberangan pulau, dan jalan-jalan budaya di Kampung Malahing dengan layanan guide lokal berpengalaman.') }}</p>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="faq-item" data-aos="fade-up" data-aos-delay="150">
                <button class="faq-question">
                    <span>{{ __('Bagaimana cara melakukan pemesanan?') }}</span>
                    <svg class="icon-plus" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
                <div class="faq-answer">
                    <p>{{ __('Cukup pilih paket favorit Anda, tentukan tanggal dan jumlah peserta, lakukan pembayaran DP minimal 50%, lalu konfirmasi kepada tim kami via WhatsApp.') }}</p>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                <button class="faq-question">
                    <span>{{ __('Apakah ada diskon untuk anak-anak?') }}</span>
                    <svg class="icon-plus" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
                <div class="faq-answer">
                    <p>{{ __('Tentu! Anak usia di bawah 6 tahun berhak mendapatkan diskon spesial sebesar 50% dari harga paket standar kami.') }}</p>
                </div>
            </div>

            <!-- Item 4 -->
            <div class="faq-item" data-aos="fade-up" data-aos-delay="250">
                <button class="faq-question">
                    <span>{{ __('Apa yang harus dibawa saat wisata?') }}</span>
                    <svg class="icon-plus" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
                <div class="faq-answer">
                    <p>{{ __('Kami menyarankan membawa baju ganti, handuk pribadi, sunscreen untuk perlindungan kulit, obat-obatan pribadi, dan kamera untuk mengabadikan momen.') }}</p>
                </div>
            </div>

            <!-- Item 5 -->
            <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                <button class="faq-question">
                    <span>{{ __('Bagaimana jika cuaca buruk pada hari keberangkatan?') }}</span>
                    <svg class="icon-plus" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
                <div class="faq-answer">
                    <p>{{ __('Keamanan Anda adalah prioritas kami. Jika cuaca tidak memungkinkan, kami akan segera menginformasikan jadwal ulang (reschedule) atau opsi penyesuaian lainnya.') }}</p>
                </div>
            </div>

            <!-- Item 6 -->
            <div class="faq-item" data-aos="fade-up" data-aos-delay="350">
                <button class="faq-question">
                    <span>{{ __('Apakah ada minimal peserta untuk paket snorkeling?') }}</span>
                    <svg class="icon-plus" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
                <div class="faq-answer">
                    <p>{{ __('Kabar baik! Tidak ada minimal peserta untuk paket snorkeling. Kami tetap siap melayani perjalanan Anda meski hanya satu orang peserta.') }}</p>
                </div>
            </div>
            <div class="faq-footer" data-aos="fade-up">
                <p>{{ __('Pertanyaan Anda tidak ada di daftar di atas?') }}</p>
                <a href="https://wa.me/6281252118668" class="btn-faq-contact">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                    {{ __('Masih Bingung? Tanya Sekarang') }}
                </a>
            </div>
        </div>
    </div>
</section>
<script>
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const item = question.parentElement;

            // Tutup item lain yang sedang terbuka (Optional, hapus jika ingin bisa buka banyak sekaligus)
            document.querySelectorAll('.faq-item').forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });

            // Toggle item yang diklik
            item.classList.toggle('active');
        });
    });
</script>
