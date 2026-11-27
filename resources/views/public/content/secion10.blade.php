<style>
    /* --- How It Works Section --- */
    .how-it-works {
        padding: 100px 8%;
        background-color: #f8fafc;
        position: relative;
    }

    .how-header {
        text-align: center;
        margin-bottom: 80px;
    }

    /* Step Wrapper & Connecting Line */
    .step-wrapper {
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Garis penghubung antar langkah (hanya muncul di desktop) */
    .step-line {
        position: absolute;
        top: 45px;
        left: 50px;
        right: 50px;
        height: 2px;
        background: repeating-linear-gradient(to right, #3b82f6 0, #3b82f6 10px, transparent 10px, transparent 20px);
        z-index: 1;
        opacity: 0.3;
    }

    /* Grid Layout */
    .step-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 30px;
        position: relative;
        z-index: 2;
    }

    /* Step Item Styling */
    .step-item {
        text-align: center;
        transition: transform 0.3s ease;
    }

    .step-item:hover {
        transform: translateY(-10px);
    }

    /* Icon Box & Numbering */
    .step-icon-box {
        width: 90px;
        height: 90px;
        background: #ffffff;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        position: relative;
        color: #1a4f8b;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        border: 1px solid rgba(59, 130, 246, 0.1);
        transition: all 0.3s ease;
    }

    .step-item:hover .step-icon-box {
        background: #1a4f8b;
        color: #ffffff;
        box-shadow: 0 15px 35px rgba(26, 79, 139, 0.3);
    }

    .step-number {
        position: absolute;
        top: -10px;
        right: -10px;
        width: 32px;
        height: 32px;
        background: #3b82f6;
        color: white;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #f8fafc;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
    }

    /* Typography */
    .step-item h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 12px;
    }

    .step-item p {
        font-size: 0.95rem;
        color: #64748b;
        line-height: 1.6;
    }

    /* Responsive adjustments */
    @media (max-width: 1024px) {
        .step-grid {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 50px;
        }
        .step-line { display: none; }
    }

    @media (max-width: 640px) {
        .how-it-works { padding: 80px 5%; }
        .step-grid { grid-template-columns: 1fr; }
        .step-icon-box { width: 80px; height: 80px; }
    }
</style>
<section class="how-it-works">
    <div class="container">
        <div class="how-header" data-aos="fade-up">
            <h2 class="section-title">Langkah Mudah <span class="text-blue">Memesan</span></h2>
            <p class="section-sub">Ikuti alur sederhana ini untuk mengamankan perjalanan healing Kakak.</p>
        </div>

        <div class="step-wrapper">
            <!-- Decorative Line -->
            <div class="step-line"></div>

            <div class="step-grid">
                <!-- Step 01 -->
                <div class="step-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-icon-box">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        <span class="step-number">01</span>
                    </div>
                    <h3>Pilih Paket</h3>
                    <p>Tentukan paket wisata yang ingin Kakak ambil sesuai keinginan hati.</p>
                </div>

                <!-- Step 02 -->
                <div class="step-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-icon-box">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <span class="step-number">02</span>
                    </div>
                    <h3>Atur Jadwal</h3>
                    <p>Berikan tanggal keberangkatan dan jumlah peserta yang akan ikut serta.</p>
                </div>

                <!-- Step 03 -->
                <div class="step-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-icon-box">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        <span class="step-number">03</span>
                    </div>
                    <h3>DP Pembayaran</h3>
                    <p>Pembayaran DP minimal 50% untuk validasi pesanan Kakak secara instan.</p>
                </div>

                <!-- Step 04 -->
                <div class="step-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="step-icon-box">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span class="step-number">04</span>
                    </div>
                    <h3>Pelunasan</h3>
                    <p>Lakukan pelunasan sisa pembayaran maksimal H-1 sebelum waktu keberangkatan.</p>
                </div>

                <!-- Step 05 -->
                <div class="step-item" data-aos="fade-up" data-aos-delay="500">
                    <div class="step-icon-box">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        <span class="step-number">05</span>
                    </div>
                    <h3>Konfirmasi</h3>
                    <p>Kirim bukti bayar dan slot perjalanan Kakak resmi terjamin aman bersama kami.</p>
                </div>
            </div>
        </div>
    </div>
</section>
