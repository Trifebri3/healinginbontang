@php
    $site = \App\Models\SiteSetting::current();
    $testimonials = \App\Models\Testimonial::where('is_active', true)->latest()->take(3)->get();
@endphp

<style>
    /* --- Testimoni Pelanggan: Super Seamless, Compact, No Emojis --- */
    .testi-section-compact {
        padding: 48px 8%;
        background-color: #f8fafc;
    }

    .container-testi {
        max-width: 900px;
        margin: 0 auto;
    }

    .testi-head-wrap {
        text-align: center;
        margin-bottom: 22px;
    }

    .testi-badge-top {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 4px;
    }

    .testi-main-title {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.4rem, 2.8vw, 2.1rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.25;
        letter-spacing: -0.4px;
    }

    .testi-main-title span {
        color: #0284c7;
    }

    .testi-sub-title {
        color: #64748b;
        font-size: 0.9rem;
        max-width: 520px;
        margin: 0 auto;
        line-height: 1.45;
    }

    /* Grid 3 Kartu Testimoni Ringkas */
    .testi-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .testi-item-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .testi-item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -4px rgba(15, 23, 42, 0.08);
    }

    .testi-stars-row {
        display: flex;
        gap: 3px;
        margin-bottom: 8px;
    }

    .testi-stars-row svg {
        fill: #f59e0b;
        width: 14px;
        height: 14px;
    }

    .testi-quote-body {
        font-size: 0.82rem;
        color: #334155;
        line-height: 1.5;
        margin: 0 0 12px 0;
        flex: 1;
        font-style: italic;
    }

    .testi-author-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-top: 10px;
        border-top: 1px solid #f1f5f9;
    }

    .testi-avatar-img {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        background: #e2e8f0;
        flex-shrink: 0;
    }

    .testi-author-info h3,
    .testi-author-info h4 {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        line-height: 1.2;
    }

    .testi-author-info span {
        font-size: 0.72rem;
        color: #64748b;
    }

    @media (max-width: 640px) {
        .testi-section-compact {
            padding: 36px 16px;
        }

        .testi-cards-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .testi-item-card {
            padding: 14px;
        }
    }
</style>

<section class="testi-section-compact" id="testimoni">
    <div class="container-testi">
        <div class="testi-head-wrap" data-aos="fade-up">
            <span class="testi-badge-top">{{ $site->testi_eyebrow ?? __('Testimoni Pelanggan') }}</span>
            <h2 class="testi-main-title">{{ $site->testi_title ?? __('Pengalaman Nyata Wisatawan') }}</h2>
            <p class="testi-sub-title">{{ $site->testi_subtitle ?? __('Cerita asli dari mereka yang telah menjelajahi keindahan laut Bontang bersama kami.') }}</p>
        </div>

        <div class="testi-cards-grid">
            @forelse($testimonials as $testi)
                <div class="testi-item-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 60 }}">
                    <div>
                        <div class="testi-stars-row">
                            @for ($i = 0; $i < ($testi->rating ?? 5); $i++)
                                <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            @endfor
                        </div>
                        <p class="testi-quote-body">"{{ $testi->message }}"</p>
                    </div>
                    <div class="testi-author-row">
                        <img src="{{ $testi->photo ? asset('storage/' . $testi->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($testi->name) . '&background=0284c7&color=fff' }}" alt="{{ $testi->name }}" class="testi-avatar-img" width="36" height="36" loading="lazy">
                        <div class="testi-author-info">
                            <h3>{{ $testi->name }}</h3>
                            <span>{{ $testi->location ?? 'Wisatawan' }}</span>
                        </div>
                    </div>
                </div>
            @empty
                {{-- Fallback 3 testimoni representatif --}}
                <div class="testi-item-card" data-aos="fade-up">
                    <div>
                        <div class="testi-stars-row">
                            @for ($i = 0; $i < 5; $i++)
                                <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            @endfor
                        </div>
                        <p class="testi-quote-body">"Trip ke Beras Basah sangat seru dan nyaman. Tourguide ramah, kapal bersih, dan dokumentasi underwater-nya luar biasa jernih!"</p>
                    </div>
                    <div class="testi-author-row">
                        <img src="https://ui-avatars.com/api/?name=Rian+Hidayat&background=0284c7&color=fff" alt="Rian Hidayat" class="testi-avatar-img" width="36" height="36" loading="lazy">
                        <div class="testi-author-info">
                            <h3>Rian Hidayat</h3>
                            <span>Samarinda • Family Trip</span>
                        </div>
                    </div>
                </div>

                <div class="testi-item-card" data-aos="fade-up" data-aos-delay="80">
                    <div>
                        <div class="testi-stars-row">
                            @for ($i = 0; $i < 5; $i++)
                                <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            @endfor
                        </div>
                        <p class="testi-quote-body">"Pelayanan ramah dan profesional. Penyeberangan aman, life jacket lengkap untuk anak-anak, dan penjelasannya sangat informatif."</p>
                    </div>
                    <div class="testi-author-row">
                        <img src="https://ui-avatars.com/api/?name=Siti+Rahma&background=0284c7&color=fff" alt="Siti Rahma" class="testi-avatar-img" width="36" height="36" loading="lazy">
                        <div class="testi-author-info">
                            <h3>Siti Rahma</h3>
                            <span>Balikpapan • Rombongan</span>
                        </div>
                    </div>
                </div>

                <div class="testi-item-card" data-aos="fade-up" data-aos-delay="160">
                    <div>
                        <div class="testi-stars-row">
                            @for ($i = 0; $i < 5; $i++)
                                <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            @endfor
                        </div>
                        <p class="testi-quote-body">"Snorkeling spot di Segajah keren banget! Tim sabar mengajari kami yang pemula. Sangat recommended untuk healing akhir pekan."</p>
                    </div>
                    <div class="testi-author-row">
                        <img src="https://ui-avatars.com/api/?name=Dimas+Pratama&background=0284c7&color=fff" alt="Dimas Pratama" class="testi-avatar-img" width="36" height="36" loading="lazy">
                        <div class="testi-author-info">
                            <h3>Dimas Pratama</h3>
                            <span>Bontang • Solo Traveler</span>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
