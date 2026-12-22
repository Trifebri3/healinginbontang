<style>
    /* =========================================================================
       MODAL & BOTTOM SHEET (ALL-IN-ONE POPUP, NO TABS, ZERO EMOJIS)
       ========================================================================= */
    .sheet-backdrop-minimal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(4px);
        z-index: 9999;
        display: none;
        align-items: flex-end;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.25s ease;
    }

    .sheet-backdrop-minimal.active {
        display: flex;
        opacity: 1;
    }

    .sheet-box-inner {
        background: #ffffff;
        width: 100%;
        max-width: 640px;
        max-height: 90vh;
        border-radius: 24px 24px 0 0;
        overflow: hidden;
        position: relative;
        display: flex;
        flex-direction: column;
        box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.25);
        animation: slideUpPopup 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes slideUpPopup {
        from { transform: translateY(30px); opacity: 0.8; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* Modal Top Drag Pill & Header */
    .sheet-top-handle-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px 10px;
        border-bottom: 1px solid #f1f5f9;
        background: #ffffff;
        position: sticky;
        top: 0;
        z-index: 20;
    }

    .sheet-handle-pill {
        width: 36px;
        height: 4px;
        background: #cbd5e1;
        border-radius: 4px;
        margin: 0 auto;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        top: 8px;
    }

    .sheet-badge-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #0284c7;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .sheet-close-minimal {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f1f5f9;
        border: none;
        color: #475569;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s, color 0.2s;
    }

    .sheet-close-minimal:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .sheet-body-content {
        padding: 16px 20px 95px;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* Main Visual Banner */
    .sheet-banner-wrap {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        max-height: 230px;
        border-radius: 16px;
        overflow: hidden;
        background: #e2e8f0;
        margin-bottom: 16px;
    }

    .sheet-banner-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .sheet-banner-badges {
        position: absolute;
        top: 12px;
        left: 12px;
        display: flex;
        gap: 6px;
    }

    .sheet-promo-chip {
        background: #0284c7;
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 50px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .sheet-rating-chip {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(4px);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .sheet-title-h2 {
        font-family: 'Inter', sans-serif;
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px 0;
        line-height: 1.3;
    }

    .sheet-meta-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        font-size: 0.82rem;
        color: #475569;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .sheet-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-weight: 600;
    }

    .sheet-meta-pill svg {
        color: #0284c7;
    }

    /* Section Subheadings */
    .sheet-section-title {
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a;
        margin: 20px 0 10px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sheet-section-title svg {
        color: #0284c7;
    }

    /* Highlights: Clean Vector SVGs (Zero Emojis) */
    .highlight-2x2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 18px;
    }

    .hl-item {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #1e293b;
    }

    .hl-svg {
        width: 18px;
        height: 18px;
        color: #0284c7;
        flex-shrink: 0;
    }

    /* Description Box */
    .sheet-desc-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 18px;
    }

    .sheet-desc-card p {
        color: #334155;
        font-size: 0.88rem;
        line-height: 1.55;
        margin: 0;
    }

    /* Timeline Itinerary */
    .sheet-timeline {
        position: relative;
        padding-left: 20px;
        margin-bottom: 20px;
    }

    .sheet-timeline::before {
        content: "";
        position: absolute;
        left: 6px;
        top: 6px;
        bottom: 6px;
        width: 2px;
        background: #e2e8f0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 14px;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -20px;
        top: 4px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #ffffff;
        border: 3px solid #0284c7;
    }

    .timeline-time {
        font-size: 0.78rem;
        font-weight: 700;
        color: #0284c7;
        display: block;
        margin-bottom: 2px;
    }

    .timeline-text {
        font-size: 0.85rem;
        color: #334155;
        line-height: 1.45;
        margin: 0;
    }

    .timeline-text strong {
        color: #0f172a;
    }

    /* Facilities Split Grid */
    .facilities-split-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 20px;
    }

    .fac-box {
        border-radius: 14px;
        padding: 14px;
    }

    .fac-box-include {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .fac-box-exclude {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .fac-box-title {
        font-size: 0.82rem;
        font-weight: 800;
        margin: 0 0 10px 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .fac-box-include .fac-box-title {
        color: #166534;
    }

    .fac-box-exclude .fac-box-title {
        color: #64748b;
    }

    .fac-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .fac-list li {
        font-size: 0.78rem;
        color: #334155;
        display: flex;
        align-items: flex-start;
        gap: 6px;
        line-height: 1.35;
    }

    .fac-list svg {
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* Safety & Policy Notice */
    .sheet-notice-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 14px;
        padding: 12px 14px;
        margin-bottom: 20px;
    }

    .sheet-notice-box p {
        font-size: 0.8rem;
        color: #1e40af;
        line-height: 1.45;
        margin: 0;
    }

    /* FAQ Box */
    .sheet-faq-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }

    .sheet-faq-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 14px;
    }

    .sheet-faq-item h4,
    .sheet-faq-item h5 {
        font-size: 0.82rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 3px 0;
    }

    .sheet-faq-item p {
        font-size: 0.78rem;
        color: #64748b;
        margin: 0;
        line-height: 1.4;
    }

    /* Full Detail Link */
    .sheet-full-link-wrap {
        text-align: center;
        margin-top: 10px;
        padding-top: 14px;
        border-top: 1px dashed #e2e8f0;
    }

    .sheet-full-link {
        font-size: 0.82rem;
        font-weight: 700;
        color: #0284c7;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .sheet-full-link:hover {
        text-decoration: underline;
    }

    /* Fixed Sheet Footer */
    .sheet-footer-fixed {
        position: sticky;
        bottom: 0;
        width: 100%;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        z-index: 30;
        box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.05);
    }

    .sheet-price-col {
        display: flex;
        flex-direction: column;
    }

    .btn-sheet-submit {
        background: #25d366;
        color: #ffffff;
        font-weight: 800;
        font-size: 0.92rem;
        padding: 11px 22px;
        border-radius: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.28);
        transition: background 0.2s, transform 0.15s;
    }

    .btn-sheet-submit:hover {
        background: #1ebd56;
        transform: translateY(-1px);
    }

    @media (max-width: 640px) {
        .facilities-split-grid {
            grid-template-columns: 1fr;
        }

        .highlight-2x2 {
            grid-template-columns: 1fr;
        }

        .sheet-box-inner {
            max-height: 92vh;
        }

        .sheet-body-content {
            padding: 14px 16px 90px;
        }
    }

    @media (min-width: 641px) {
        .sheet-backdrop-minimal {
            align-items: center;
            padding: 20px;
        }

        .sheet-box-inner {
            border-radius: 20px;
            margin: auto;
            max-height: 88vh;
        }

        .sheet-handle-pill {
            display: none;
        }
    }
</style>

{{-- =========================================================================
     BOTTOM SHEET / MODAL POPUP (ALL-IN-ONE LENGKAP TANPA TAB, ZERO EMOJIS)
     ========================================================================= --}}
<div class="sheet-backdrop-minimal" id="pkgSheet" onclick="closePkgSheetBackdrop(event)" role="dialog" aria-modal="true" aria-labelledby="sheet-name">
    <div class="sheet-box-inner">
        {{-- Top Bar with Handle & Close Button --}}
        <div class="sheet-top-handle-bar">
            <div class="sheet-handle-pill"></div>
            <div class="sheet-badge-label">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                <span>{{ __('Detail Paket Wisata Bahari') }}</span>
            </div>
            <button type="button" class="sheet-close-minimal" onclick="closePkgSheet()" aria-label="Tutup Detail Paket">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        {{-- Scrollable All-In-One Content Body --}}
        <div class="sheet-body-content">
            {{-- Visual Image Banner --}}
            <div class="sheet-banner-wrap">
                <img src="" id="sheet-thumb" alt="Paket Wisata Bontang" width="480" height="230" loading="lazy">
                <div class="sheet-banner-badges">
                    <span class="sheet-promo-chip" id="sheet-badge-text">{{ __('Pilihan Utama') }}</span>
                    <span class="sheet-rating-chip">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="#f59e0b" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span id="sheet-rating-val">4.9 (128 Ulasan)</span>
                    </span>
                </div>
            </div>

            {{-- Title & Meta Chips --}}
            <h2 class="sheet-title-h2" id="sheet-name">Nama Paket</h2>
            <div class="sheet-meta-bar">
                <span class="sheet-meta-pill">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    <span id="sheet-dur">1 Hari</span>
                </span>
                <span>•</span>
                <span class="sheet-meta-pill">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                    <span>{{ __('Tanpa Minimal Peserta (Mulai 1 Orang)') }}</span>
                </span>
                <span>•</span>
                <span class="sheet-meta-pill">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <span>Kota Bontang</span>
                </span>
            </div>

            {{-- 1. 4 Highlight Utama Wisata --}}
            <div class="highlight-2x2">
                <div class="hl-item">
                    <svg class="hl-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
                    </svg>
                    <span>{{ __('Spot Snorkeling Terbaik') }}</span>
                </div>
                <div class="hl-item">
                    <svg class="hl-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <polyline points="16 11 18 13 22 9"></polyline>
                    </svg>
                    <span>{{ __('Pemandu Lokal Berlisensi') }}</span>
                </div>
                <div class="hl-item">
                    <svg class="hl-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <span>{{ __('Pelampung SNI & Alat Snorkel') }}</span>
                </div>
                <div class="hl-item">
                    <svg class="hl-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                        <circle cx="12" cy="13" r="4"></circle>
                    </svg>
                    <span>{{ __('Dokumentasi Trip Lengkap') }}</span>
                </div>
            </div>

            {{-- 2. Deskripsi Pengalaman Wisata --}}
            <h3 class="sheet-section-title">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                <span>{{ __('Deskripsi Paket Wisata') }}</span>
            </h3>
            <div class="sheet-desc-card">
                <p id="sheet-desc-text">
                    {{ __('Nikmati pengalaman wisata bahari terbaik di perairan jernih Kota Bontang. Jelajahi gugusan pulau memikat seperti Pulau Beras Basah dan Pulau Segajah dengan pendampingan tim lokal yang berpengalaman, memastikan perjalanan aman, nyaman, dan berkesan.') }}
                </p>
            </div>

            {{-- 3. Rencana Perjalanan (Itinerary Lengkap - Terbuka Langsung) --}}
            <h3 class="sheet-section-title">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span>{{ __('Rencana Perjalanan (Itinerary)') }}</span>
            </h3>
            <div class="sheet-timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <span class="timeline-time">08.00 - 08.30 WITA</span>
                    <p class="timeline-text"><strong>Titik Kumpul & Pengarahan Keselamatan:</strong> Bertemu di Dermaga Tanjung Laut Bontang, pembagian pelampung (life jacket) SNI, dan briefing keselamatan laut oleh nahkoda.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <span class="timeline-time">08.30 - 09.30 WITA</span>
                    <p class="timeline-text"><strong>Penyeberangan Kapal Wisata:</strong> Berlayar santai menuju destinasi wisata dengan kapal terawat, menikmati semilir angin pesisir dan pemandangan laut Bontang.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <span class="timeline-time">09.30 - 12.00 WITA</span>
                    <p class="timeline-text"><strong>Snorkeling & Eksplorasi Bawah Laut:</strong> Menyelam di spot terumbu karang jernih, melihat biota laut dan ikan hias dengan pendampingan langsung instruktur serta sesi foto underwater.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <span class="timeline-time">12.00 - 13.30 WITA</span>
                    <p class="timeline-text"><strong>Santap Siang & Santai di Pantai:</strong> Istirahat, makan siang, foto-foto di hamparan pasir putih, dan menikmati keindahan panorama laut pulau.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <span class="timeline-time">13.30 - 15.00 WITA</span>
                    <p class="timeline-text"><strong>Perjalanan Kembali ke Dermaga:</strong> Berlayar kembali menuju dermaga utama Kota Bontang dengan aman, nyaman, dan membawa kenangan liburan seru.</p>
                </div>
            </div>

            {{-- 4. Fasilitas Termasuk & Tidak Termasuk --}}
            <h3 class="sheet-section-title">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                <span>{{ __('Fasilitas Paket') }}</span>
            </h3>
            <div class="facilities-split-grid">
                <div class="fac-box fac-box-include">
                    <div class="fac-box-title">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>{{ __('Termasuk dalam Paket') }}</span>
                    </div>
                    <ul class="fac-list">
                        <li>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Sewa Kapal Wisata PP & Bahan Bakar</span>
                        </li>
                        <li>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Pelampung (Life Jacket) SNI Lengkap</span>
                        </li>
                        <li>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Peralatan Snorkeling (Masker & Snorkel)</span>
                        </li>
                        <li>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Pemandu Wisata & Nahkoda Lokal Berlisensi</span>
                        </li>
                        <li>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Kotak P3K Laut & Standar Keamanan</span>
                        </li>
                        <li>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Dokumentasi Foto Selama Trip</span>
                        </li>
                    </ul>
                </div>

                <div class="fac-box fac-box-exclude">
                    <div class="fac-box-title">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        <span>{{ __('Tidak Termasuk') }}</span>
                    </div>
                    <ul class="fac-list">
                        <li>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            <span>Pengeluaran dan belanja pribadi</span>
                        </li>
                        <li>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            <span>Transportasi dari luar kota ke pelabuhan Bontang</span>
                        </li>
                        <li>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            <span>Tips sukarela untuk pemandu/crew</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- 5. Standar Keselamatan & Syarat Ketentuan --}}
            <h3 class="sheet-section-title">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                <span>{{ __('Keselamatan & Ketentuan') }}</span>
            </h3>
            <div class="sheet-notice-box">
                <p>
                    <strong>Standar Keamanan Laut:</strong> Seluruh peserta wajib menggunakan pelampung selama perjalanan kapal dan aktivitas snorkeling. Trip ini aman untuk pemula, keluarga, dan anak-anak. Jika kondisi cuaca atau gelombang laut tidak memungkinkan, jadwal dapat diatur ulang (reschedule) secara fleksibel demi keselamatan bersama.
                </p>
            </div>

            {{-- 6. Pertanyaan Umum (FAQ) --}}
            <h3 class="sheet-section-title">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                <span>{{ __('Pertanyaan Umum (FAQ)') }}</span>
            </h3>
            <div class="sheet-faq-group">
                <div class="sheet-faq-item">
                    <h4>Apakah aman bagi yang belum bisa berenang?</h4>
                    <p>Sangat aman. Setiap peserta dilengkapi pelampung bersertifikasi SNI dan akan didampingi pemandu langsung saat berada di air.</p>
                </div>
                <div class="sheet-faq-item">
                    <h4>Bagaimana cara memesan paket ini?</h4>
                    <p>Cukup klik tombol Booking via WhatsApp di bawah untuk berkonsultasi tanggal keberangkatan, ketersediaan kuota, serta konfirmasi pemesanan mudah tanpa ribet.</p>
                </div>
            </div>

            {{-- 7. Link Halaman Detail Penuh --}}
            <div class="sheet-full-link-wrap">
                <a href="{{ route('packages.index') }}" id="sheet-full-link" class="sheet-full-link">
                    <span>{{ __('Buka Halaman Detail Penuh') }}</span>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                </a>
            </div>
        </div>

        {{-- Sticky Footer Bar --}}
        <div class="sheet-footer-fixed">
            <div class="sheet-price-col">
                <span style="font-size: 0.72rem; color: #94a3b8; text-decoration: line-through; display: none;" id="sheet-old"></span>
                <span style="font-size: 1.25rem; font-weight: 800; color: #0284c7;" id="sheet-price-tag">Rp 0</span>
            </div>
            <a href="https://wa.me/6281252118668" id="sheet-wa-link" target="_blank" rel="noopener noreferrer" class="btn-sheet-submit" onclick="if(typeof gtag==='function'){gtag('event', 'generate_lead', {'event_category': 'Booking', 'event_label': 'WhatsApp Sheet Bottom'});}">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.171c1.567.93 3.107 1.403 4.803 1.405 5.311 0 9.634-4.323 9.637-9.635.001-2.574-1.003-4.993-2.827-6.816-1.824-1.824-4.242-2.827-6.814-2.828-5.313 0-9.637 4.324-9.639 9.636-.001 1.77.475 3.493 1.378 5.027l-.992 3.621 3.714-.974zm11.235-7.147c-.302-.151-1.787-.882-2.063-.982-.277-.1-.478-.151-.68.151-.202.302-.782.982-.958 1.183-.176.201-.352.226-.654.076-.302-.151-1.274-.469-2.426-1.496-.897-.8-1.502-1.788-1.678-2.089-.176-.302-.019-.465.132-.615.136-.135.302-.352.453-.529.151-.176.201-.302.302-.503.101-.201.05-.377-.026-.528-.075-.151-.68-1.634-.932-2.237-.245-.588-.495-.508-.68-.517-.175-.008-.377-.01-.578-.01-.201 0-.528.075-.805.377-.277.301-1.057 1.031-1.057 2.515 0 1.485 1.082 2.918 1.232 3.119.151.201 2.13 3.253 5.16 4.561.721.311 1.282.497 1.719.637.724.232 1.384.2 1.905.122.58-.087 1.787-.73 2.039-1.433.252-.704.252-1.308.176-1.433-.075-.126-.277-.201-.579-.352z"/>
                </svg>
                <span>{{ __('Booking Sekarang') }}</span>
            </a>
        </div>
    </div>
</div>

<script>
    function openPkgSheet(data, imgUrl, price, oldPrice, fullUrl) {
        document.getElementById('sheet-name').innerText = data.name;
        document.getElementById('sheet-thumb').src = imgUrl;
        document.getElementById('sheet-price-tag').innerText = 'Rp ' + price + ' /orang';

        if (oldPrice) {
            document.getElementById('sheet-old').innerText = 'Rp ' + oldPrice;
            document.getElementById('sheet-old').style.display = 'block';
        } else {
            document.getElementById('sheet-old').style.display = 'none';
        }

        if (data.duration) {
            document.getElementById('sheet-dur').innerText = data.duration;
        }

        if (data.rating) {
            document.getElementById('sheet-rating-val').innerText = data.rating + ' (Rekomendasi)';
        }

        if (data.promo_badge) {
            document.getElementById('sheet-badge-text').innerText = data.promo_badge;
            document.getElementById('sheet-badge-text').style.display = 'inline-block';
        } else {
            document.getElementById('sheet-badge-text').innerText = "{{ __('Pilihan Utama') }}";
        }

        if (data.description && data.description.trim().length > 0) {
            document.getElementById('sheet-desc-text').innerText = data.description;
        } else {
            document.getElementById('sheet-desc-text').innerText = "{{ __('Nikmati pengalaman wisata bahari terbaik di perairan jernih Kota Bontang. Jelajahi gugusan pulau memikat seperti Pulau Beras Basah dan Pulau Segajah dengan pendampingan tim lokal yang berpengalaman, memastikan perjalanan aman, nyaman, dan berkesan.') }}";
        }

        if (fullUrl) {
            document.getElementById('sheet-full-link').href = fullUrl;
            document.getElementById('sheet-full-link').style.display = 'inline-flex';
        } else {
            document.getElementById('sheet-full-link').style.display = 'none';
        }

        // WhatsApp auto-message sesuai standar Master Brief Kak Ino
        const text = encodeURIComponent(`Halo Healing In Bontang, saya ingin memesan paket wisata ${data.name}. Mohon informasi ketersediaan dan proses pemesanannya. Terima kasih.`);
        document.getElementById('sheet-wa-link').href = `https://wa.me/6281252118668?text=${text}`;

        document.getElementById('pkgSheet').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closePkgSheet() {
        document.getElementById('pkgSheet').classList.remove('active');
        document.body.style.overflow = '';
    }

    function closePkgSheetBackdrop(e) {
        if (e.target === document.getElementById('pkgSheet')) {
            closePkgSheet();
        }
    }

    // Support close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const sheet = document.getElementById('pkgSheet');
            if (sheet && sheet.classList.contains('active')) {
                closePkgSheet();
            }
        }
    });
</script>
