<style>
    /* --- Armada Utama: Super Seamless, Compact, No Emojis --- */
    .armada-section-modern {
        padding: 48px 8%;
        background-color: #f8fbff;
    }

    .container-armada {
        max-width: 760px;
        margin: 0 auto;
    }

    /* Section Header */
    .armada-head-wrap {
        text-align: center;
        margin-bottom: 22px;
    }

    .armada-badge-top {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 4px;
    }

    .armada-main-title {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.4rem, 2.8vw, 2.1rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.25;
        letter-spacing: -0.4px;
    }

    .armada-main-title span {
        color: #0284c7;
    }

    .armada-sub-title {
        color: #64748b;
        font-size: 0.9rem;
        max-width: 540px;
        margin: 0 auto;
        line-height: 1.45;
    }

    /* Primary Boat Card */
    .primary-boat-card {
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #e0f2fe;
        box-shadow: 0 10px 25px -4px rgba(2, 132, 199, 0.07);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .primary-boat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 32px -6px rgba(2, 132, 199, 0.12);
    }

    /* Boat Image Frame with Floating Badge */
    .boat-img-wrapper {
        position: relative;
        width: 100%;
        height: 220px;
        overflow: hidden;
        background: #e2e8f0;
    }

    .boat-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .primary-boat-card:hover .boat-img-wrapper img {
        transform: scale(1.03);
    }

    .boat-type-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        color: #0369a1;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .boat-type-badge svg {
        color: #0284c7;
        flex-shrink: 0;
    }

    /* Boat Card Body */
    .boat-card-body {
        padding: 20px 22px;
    }

    .boat-card-name {
        font-family: 'Inter', sans-serif;
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 10px 0;
    }

    /* Capacity & Type Row */
    .boat-specs-row {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 16px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.88rem;
        color: #475569;
    }

    .spec-item-inline {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
    }

    .spec-item-inline svg {
        color: #0284c7;
        flex-shrink: 0;
    }

    /* 3 Feature Boxes */
    .boat-features-triple {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 18px;
    }

    .boat-feat-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 8px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        transition: all 0.2s ease;
    }

    .boat-feat-box:hover {
        background: #f0f9ff;
        border-color: #bae6fd;
    }

    .boat-feat-icon-wrap {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #0284c7;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .boat-feat-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.2;
    }

    .boat-feat-sub {
        font-size: 0.68rem;
        color: #64748b;
    }

    /* CTA Button Detail Armada */
    .btn-armada-detail {
        width: 100%;
        background: #0284c7;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.92rem;
        padding: 12px 18px;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.22);
        transition: all 0.2s ease;
    }

    .btn-armada-detail:hover {
        background: #0369a1;
        transform: translateY(-1px);
    }

    /* Dots Indicator */
    .armada-dots {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 14px;
    }

    .armada-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #cbd5e1;
        transition: all 0.3s;
    }

    .armada-dot.active {
        width: 18px;
        border-radius: 8px;
        background: #0284c7;
    }

    /* Modal / Bottom Sheet Detail Armada */
    .armada-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .armada-modal-backdrop.active {
        display: flex;
    }

    .armada-modal-card {
        background: #ffffff;
        width: 100%;
        max-width: 520px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        position: relative;
    }

    .armada-modal-header {
        position: relative;
        padding: 18px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .armada-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f1f5f9;
        border: none;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
    }

    .armada-modal-close:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .armada-modal-body {
        padding: 18px 20px;
        max-height: 65vh;
        overflow-y: auto;
    }

    .armada-tabs-row {
        display: flex;
        border-bottom: 1.5px solid #e2e8f0;
        gap: 8px;
        margin-bottom: 14px;
    }

    .armada-tab-btn {
        background: none;
        border: none;
        padding: 8px 12px;
        font-weight: 700;
        font-size: 0.85rem;
        color: #64748b;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        margin-bottom: -1.5px;
    }

    .armada-tab-btn.active {
        color: #0284c7;
        border-bottom-color: #0284c7;
    }

    .armada-check-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 0.86rem;
        color: #334155;
        line-height: 1.45;
    }

    .armada-check-item svg {
        color: #0284c7;
        flex-shrink: 0;
        margin-top: 2px;
    }

    @media (max-width: 640px) {
        .armada-section-modern {
            padding: 36px 16px;
        }

        .boat-img-wrapper {
            height: 180px;
        }

        .boat-card-body {
            padding: 16px;
        }

        .boat-features-triple {
            gap: 6px;
        }

        .boat-feat-label {
            font-size: 0.72rem;
        }

        .boat-feat-sub {
            font-size: 0.64rem;
        }

        .boat-specs-row {
            flex-direction: row;
            justify-content: flex-start;
            gap: 16px;
        }
    }
</style>

<section class="armada-section-modern" id="unit-kapal">
    <div class="container-armada">
        {{-- Section Header --}}
        <div class="armada-head-wrap" data-aos="fade-up">
            <span class="armada-badge-top">{{ __('Armada Utama') }}</span>
            <h2 class="armada-main-title">{{ __('Kapal Wisata Andalan') }} <span>{{ __('Healing in Bontang') }}</span></h2>
            <p class="armada-sub-title">{{ __('Armada yang nyaman, aman, dan siap mengantar Anda menjelajahi keindahan laut Bontang.') }}</p>
        </div>

        {{-- Single Compact Card --}}
        <div class="primary-boat-card" data-aos="fade-up" data-aos-delay="80">
            {{-- Image & Badge --}}
            <div class="boat-img-wrapper">
                <img src="{{ asset('images/kapal.jpg') }}" alt="KM Healing Bontang" width="760" height="220" loading="lazy">
                <div class="boat-type-badge">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="5" r="3"></circle><line x1="12" y1="22" x2="12" y2="8"></line><path d="M5 12H2a10 10 0 0 0 20 0h-3"></path></svg>
                    <span>{{ __('Kapal Wisata Hiburan') }}</span>
                </div>
            </div>

            {{-- Card Body --}}
            <div class="boat-card-body">
                <h3 class="boat-card-name">KM Healing Bontang</h3>

                {{-- Specs Row --}}
                <div class="boat-specs-row">
                    <div class="spec-item-inline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                        <span>{{ __('Kapasitas: 30 Orang') }}</span>
                    </div>
                    <div class="spec-item-inline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 21h20M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.26.59 4.39 1.62 6.22"></path><path d="M12 10V2"></path></svg>
                        <span>{{ __('Tipe: Kapal Wisata') }}</span>
                    </div>
                </div>

                {{-- 3 Features Boxes --}}
                <div class="boat-features-triple">
                    <div class="boat-feat-box">
                        <div class="boat-feat-icon-wrap">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 9V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v3"></path><path d="M3 16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v5z"></path><path d="M5 18v3"></path><path d="M19 18v3"></path></svg>
                        </div>
                        <span class="boat-feat-label">{{ __('Kabin Nyaman') }}</span>
                        <span class="boat-feat-sub">{{ __('Dek Terbuka') }}</span>
                    </div>
                    <div class="boat-feat-box">
                        <div class="boat-feat-icon-wrap">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="4"></circle><line x1="4.93" y1="4.93" x2="9.17" y2="9.17"></line><line x1="14.83" y1="14.83" x2="19.07" y2="19.07"></line><line x1="14.83" y1="9.17" x2="19.07" y2="4.93"></line><line x1="4.93" y1="19.07" x2="9.17" y2="14.83"></line></svg>
                        </div>
                        <span class="boat-feat-label">{{ __('Pelampung') }}</span>
                        <span class="boat-feat-sub">{{ __('Standar SNI') }}</span>
                    </div>
                    <div class="boat-feat-box">
                        <div class="boat-feat-icon-wrap">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path><path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path></svg>
                        </div>
                        <span class="boat-feat-label">{{ __('Sound System') }}</span>
                        <span class="boat-feat-sub">{{ __('Karaoke / Musik') }}</span>
                    </div>
                </div>

                {{-- Action Button --}}
                <button type="button" class="btn-armada-detail" onclick="openArmadaModal()">
                    <span>{{ __('Lihat Detail Armada') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </button>
            </div>
        </div>

        {{-- Dots Indicator --}}
        <div class="armada-dots">
            <span class="armada-dot active"></span>
            <span class="armada-dot"></span>
            <span class="armada-dot"></span>
        </div>
    </div>
</section>

{{-- Modal Detail Armada --}}
<div class="armada-modal-backdrop" id="armadaModal" onclick="closeArmadaModalOnBackdrop(event)">
    <div class="armada-modal-card">
        <div class="armada-modal-header">
            <img src="{{ asset('images/kapal.jpg') }}" style="width: 52px; height: 52px; border-radius: 12px; object-fit: cover;" alt="KM Healing">
            <div>
                <h3 style="margin: 0; font-size: 1.05rem; font-weight: 800; color: #0f172a;">KM Healing Bontang</h3>
                <span style="font-size: 0.8rem; color: #64748b;">Kapal Wisata • Kapasitas 30 Orang</span>
            </div>
            <button type="button" class="armada-modal-close" onclick="closeArmadaModal()" aria-label="Tutup modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <div class="armada-modal-body">
            <div class="armada-tabs-row">
                <button type="button" class="armada-tab-btn active" onclick="switchArmadaTab('info', this)">{{ __('Informasi') }}</button>
                <button type="button" class="armada-tab-btn" onclick="switchArmadaTab('fasilitas', this)">{{ __('Fasilitas') }}</button>
                <button type="button" class="armada-tab-btn" onclick="switchArmadaTab('safety', this)">{{ __('Keselamatan') }}</button>
            </div>

            <div id="armada-tab-info" class="armada-pane">
                <p style="color: #475569; font-size: 0.88rem; line-height: 1.55; margin-bottom: 12px;">
                    {{ __('Kapal wisata modern yang didesain khusus untuk melayani perjalanan penyeberangan ke Pulau Beras Basah, Bontang Kuala, serta trip snorkeling. Memiliki area duduk santai dan sundeck atas yang lapang untuk foto.') }}
                </p>
                <div style="background: #f0f9ff; padding: 10px 14px; border-radius: 10px; font-size: 0.82rem; color: #0369a1; border: 1px solid #bae6fd;">
                    <strong>Spesifikasi:</strong> Mesin ganda terawat, panjang 16 meter, toilet bersih di kapal, ruang berteduh teduh.
                </div>
            </div>

            <div id="armada-tab-fasilitas" class="armada-pane" style="display: none;">
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div class="armada-check-item">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Tempat duduk busa nyaman untuk 30 penumpang</span>
                    </div>
                    <div class="armada-check-item">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Audio bluetooth & sound system untuk hiburan</span>
                    </div>
                    <div class="armada-check-item">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Colokan charger HP selama perjalanan</span>
                    </div>
                    <div class="armada-check-item">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Meja makan kecil untuk konsumsi di atas kapal</span>
                    </div>
                </div>
            </div>

            <div id="armada-tab-safety" class="armada-pane" style="display: none;">
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div class="armada-check-item">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Life jacket (pelampung) standar SNI 35 buah (dewasa & anak)</span>
                    </div>
                    <div class="armada-check-item">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Ring buoy (ban pelampung darurat) 4 unit</span>
                    </div>
                    <div class="armada-check-item">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Kotak P3K lengkap & obat darurat mabuk laut</span>
                    </div>
                    <div class="armada-check-item">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Nahkoda & ABK berlisensi kecakapan laut resmi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openArmadaModal() {
        document.getElementById('armadaModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeArmadaModal() {
        document.getElementById('armadaModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    function closeArmadaModalOnBackdrop(e) {
        if (e.target === document.getElementById('armadaModal')) {
            closeArmadaModal();
        }
    }

    function switchArmadaTab(tab, btn) {
        document.querySelectorAll('.armada-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        document.getElementById('armada-tab-info').style.display = tab === 'info' ? 'block' : 'none';
        document.getElementById('armada-tab-fasilitas').style.display = tab === 'fasilitas' ? 'block' : 'none';
        document.getElementById('armada-tab-safety').style.display = tab === 'safety' ? 'block' : 'none';
    }
</script>