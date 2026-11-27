@php
    $heroSetting = \App\Models\HeroSetting::first();
    $rawWa = $heroSetting->wa_link ?? '6281252118668';
    $waClean = preg_replace('/[^0-9]/', '', $rawWa);
    $waNumber = !empty($waClean) ? $waClean : '6281252118668';
@endphp

<style>
    /* --- Rekomendasi Penginapan, Kuliner & Oleh-Oleh: Seamless Tabbed --- */
    .rekomendasi-section {
        padding: 48px 8%;
        background-color: #ffffff;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    .container-rekomendasi {
        max-width: 900px;
        margin: 0 auto;
    }

    .rekom-header {
        text-align: center;
        margin-bottom: 22px;
    }

    .rekom-badge {
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 4px;
        display: inline-block;
    }

    .rekom-title {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.4rem, 2.8vw, 2.1rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.25;
        letter-spacing: -0.4px;
    }

    .rekom-title span {
        color: #0284c7;
    }

    .rekom-subtitle {
        color: #64748b;
        font-size: 0.9rem;
        max-width: 580px;
        margin: 0 auto;
        line-height: 1.45;
    }

    /* Tabs Bar */
    .rekom-tabs-nav {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-bottom: 20px;
        background: #f8fafc;
        padding: 4px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        max-width: 440px;
        margin-left: auto;
        margin-right: auto;
    }

    .rekom-tab-btn {
        flex: 1;
        background: none;
        border: none;
        padding: 8px 12px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #64748b;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
    }

    .rekom-tab-btn.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    /* Grid of 3 Cards per Category */
    .rekom-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .rekom-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
    }

    .rekom-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px -4px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }

    .rekom-img-wrap {
        width: 100%;
        height: 120px;
        overflow: hidden;
        background: #f1f5f9;
        position: relative;
    }

    .rekom-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .rekom-pill-sub {
        position: absolute;
        top: 8px;
        left: 8px;
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(4px);
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
    }

    .rekom-card-body {
        padding: 12px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .rekom-card-title {
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 4px 0;
        line-height: 1.3;
    }

    .rekom-card-desc {
        font-size: 0.78rem;
        color: #64748b;
        margin: 0 0 8px 0;
        line-height: 1.4;
        flex: 1;
    }

    .rekom-meta-row {
        font-size: 0.75rem;
        color: #0284c7;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .btn-rekom-wa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        padding: 8px 12px;
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-rekom-wa:hover {
        background: #16a34a;
        color: #ffffff;
        border-color: #16a34a;
    }

    .btn-rekom-wa svg {
        flex-shrink: 0;
    }

    @media (max-width: 640px) {
        .rekomendasi-section {
            padding: 36px 16px;
        }

        .rekom-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .rekom-card {
            flex-direction: row;
        }

        .rekom-img-wrap {
            width: 110px;
            height: auto;
            flex-shrink: 0;
        }

        .rekom-card-body {
            padding: 10px;
        }

        .rekom-card-desc {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    }
</style>

<section class="rekomendasi-section" id="rekomendasi">
    <div class="container-rekomendasi">
        {{-- Section Header --}}
        <div class="rekom-header" data-aos="fade-up">
            <span class="rekom-badge">{{ __('Pusat Informasi Bontang') }}</span>
            <h2 class="rekom-title">{{ __('Rekomendasi Terbaik di') }} <span>{{ __('Kota Bontang') }}</span></h2>
            <p class="rekom-subtitle">{{ __('Temukan referensi penginapan nyaman, kuliner khas lezat, dan sentra oleh-oleh untuk melengkapi liburan Anda.') }}</p>
        </div>

        {{-- 3 Tab Switcher --}}
        <div class="rekom-tabs-nav" data-aos="fade-up" data-aos-delay="40">
            <button type="button" class="rekom-tab-btn active" onclick="switchRekomTab('penginapan', this)">{{ __('Penginapan') }}</button>
            <button type="button" class="rekom-tab-btn" onclick="switchRekomTab('kuliner', this)">{{ __('Kuliner') }}</button>
            <button type="button" class="rekom-tab-btn" onclick="switchRekomTab('oleh-oleh', this)">{{ __('Oleh-Oleh') }}</button>
        </div>

        {{-- Panel 1: Penginapan --}}
        <div id="rekom-panel-penginapan" class="rekom-panel-box">
            <div class="rekom-grid">
                {{-- 1. Hotel Grand Equator --}}
                <div class="rekom-card">
                    <div class="rekom-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Hotel Grand Equator Bontang" loading="lazy">
                        <span class="rekom-pill-sub">Hotel Berbintang</span>
                    </div>
                    <div class="rekom-card-body">
                        <h3 class="rekom-card-title">Hotel Grand Equator</h3>
                        <p class="rekom-card-desc">Fasilitas lengkap, pemandangan bukit asri, dan kolam renang di kawasan tenang Bontang.</p>
                        <div class="rekom-meta-row">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Jl. Pupuk Raya, Bontang</span>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20rekomendasi%20penginapan%20Hotel%20Grand%20Equator%20yuk" class="btn-rekom-wa" target="_blank" rel="noopener">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                            <span>{{ __('Info lebih detail di WA') }}</span>
                        </a>
                    </div>
                </div>

                {{-- 2. Homestay Kampung Malahing --}}
                <div class="rekom-card">
                    <div class="rekom-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Homestay Kampung Malahing" loading="lazy">
                        <span class="rekom-pill-sub">Homestay Terapung</span>
                    </div>
                    <div class="rekom-card-body">
                        <h3 class="rekom-card-title">Homestay Malahing</h3>
                        <p class="rekom-card-desc">Sensasi menginap di perkampungan atas air dengan suasana malam laut yang tenang dan ramah.</p>
                        <div class="rekom-meta-row">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Perkampungan Atas Air Malahing</span>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20rekomendasi%20penginapan%20Homestay%20Malahing%20yuk" class="btn-rekom-wa" target="_blank" rel="noopener">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                            <span>{{ __('Info lebih detail di WA') }}</span>
                        </a>
                    </div>
                </div>

                {{-- 3. Hotel Bintang Sintuk --}}
                <div class="rekom-card">
                    <div class="rekom-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Hotel Bintang Sintuk" loading="lazy">
                        <span class="rekom-pill-sub">Hotel & Lapangan Golf</span>
                    </div>
                    <div class="rekom-card-body">
                        <h3 class="rekom-card-title">Hotel Bintang Sintuk</h3>
                        <p class="rekom-card-desc">Akses mudah, dekat kawasan industri dan pusat kota dengan lingkungan yang teduh dan nyaman.</p>
                        <div class="rekom-meta-row">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Jl. Urea, Loktuan, Bontang</span>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20rekomendasi%20penginapan%20Hotel%20Bintang%20Sintuk%20yuk" class="btn-rekom-wa" target="_blank" rel="noopener">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                            <span>{{ __('Info lebih detail di WA') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel 2: Kuliner --}}
        <div id="rekom-panel-kuliner" class="rekom-panel-box" style="display: none;">
            <div class="rekom-grid">
                {{-- 1. Gammi Bawis Bontang Kuala --}}
                <div class="rekom-card">
                    <div class="rekom-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Gami Bawis Khas Bontang" loading="lazy">
                        <span class="rekom-pill-sub">Kuliner Legendaris</span>
                    </div>
                    <div class="rekom-card-body">
                        <h3 class="rekom-card-title">Gami Bawis Khas Bontang</h3>
                        <p class="rekom-card-desc">Ikan bawis segar dimasak di atas cobek tanah liat panas dengan sambal gami tomat khas Bontang.</p>
                        <div class="rekom-meta-row">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Sentra Kuliner Bontang Kuala</span>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20rekomendasi%20kuliner%20Gami%20Bawis%20yuk" class="btn-rekom-wa" target="_blank" rel="noopener">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                            <span>{{ __('Info lebih detail di WA') }}</span>
                        </a>
                    </div>
                </div>

                {{-- 2. Seafood Tanjung Limau --}}
                <div class="rekom-card">
                    <div class="rekom-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Seafood Segar Tanjung Limau" loading="lazy">
                        <span class="rekom-pill-sub">Seafood Segar</span>
                    </div>
                    <div class="rekom-card-body">
                        <h3 class="rekom-card-title">Seafood Tanjung Limau</h3>
                        <p class="rekom-card-desc">Aneka kepiting, udang, dan ikan bakar segar hasil tangkapan nelayan lokal harian.</p>
                        <div class="rekom-meta-row">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Pesisir Tanjung Limau</span>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20rekomendasi%20kuliner%20Seafood%20Tanjung%20Limau%20yuk" class="btn-rekom-wa" target="_blank" rel="noopener">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                            <span>{{ __('Info lebih detail di WA') }}</span>
                        </a>
                    </div>
                </div>

                {{-- 3. Cafe & Resto Pesisir --}}
                <div class="rekom-card">
                    <div class="rekom-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Cafe & Tempat Nongkrong Santai" loading="lazy">
                        <span class="rekom-pill-sub">Nongkrong & Sunset</span>
                    </div>
                    <div class="rekom-card-body">
                        <h3 class="rekom-card-title">Cafe Pesisir Bontang</h3>
                        <p class="rekom-card-desc">Tempat santai menikmati kopi dan camilan sore sambil memandangi matahari terbenam di teluk Bontang.</p>
                        <div class="rekom-meta-row">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Kawasan Pesisir Bontang</span>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20rekomendasi%20kuliner%20Cafe%20Pesisir%20yuk" class="btn-rekom-wa" target="_blank" rel="noopener">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                            <span>{{ __('Info lebih detail di WA') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel 3: Oleh-Oleh --}}
        <div id="rekom-panel-oleh-oleh" class="rekom-panel-box" style="display: none;">
            <div class="rekom-grid">
                {{-- 1. Amplang Khas Bontang --}}
                <div class="rekom-card">
                    <div class="rekom-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Amplang Ikan Khas Bontang" loading="lazy">
                        <span class="rekom-pill-sub">Oleh-Oleh Khas</span>
                    </div>
                    <div class="rekom-card-body">
                        <h3 class="rekom-card-title">Amplang Ikan Tenggiri</h3>
                        <p class="rekom-card-desc">Kerupuk kuku macan dan amplang gurih renyah dibuat dari daging ikan tenggiri segar berkualitas.</p>
                        <div class="rekom-meta-row">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Sentra Oleh-Oleh Bontang Kuala</span>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20rekomendasi%20oleh-oleh%20Amplang%20Ikan%20yuk" class="btn-rekom-wa" target="_blank" rel="noopener">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                            <span>{{ __('Info lebih detail di WA') }}</span>
                        </a>
                    </div>
                </div>

                {{-- 2. Olahan Rumput Laut Malahing --}}
                <div class="rekom-card">
                    <div class="rekom-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Olahan Rumput Laut Malahing" loading="lazy">
                        <span class="rekom-pill-sub">Produk UMKM Pesisir</span>
                    </div>
                    <div class="rekom-card-body">
                        <h3 class="rekom-card-title">Olahan Rumput Laut</h3>
                        <p class="rekom-card-desc">Sirup, dodol, dan keripik rumput laut hasil budidaya mandiri warga perkampungan terapung Malahing.</p>
                        <div class="rekom-meta-row">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Galeri UMKM Malahing</span>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20rekomendasi%20oleh-oleh%20Rumput%20Laut%20Malahing%20yuk" class="btn-rekom-wa" target="_blank" rel="noopener">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                            <span>{{ __('Info lebih detail di WA') }}</span>
                        </a>
                    </div>
                </div>

                {{-- 3. Souvenir & Kerajinan Khas --}}
                <div class="rekom-card">
                    <div class="rekom-img-wrap">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Souvenir & Kerajinan Tangan" loading="lazy">
                        <span class="rekom-pill-sub">Cinderamata Wisata</span>
                    </div>
                    <div class="rekom-card-body">
                        <h3 class="rekom-card-title">Souvenir & Cinderamata</h3>
                        <p class="rekom-card-desc">Kaos wisata Bontang, gantungan kunci bahari, kerajinan manik, dan kain batik khas pesisir Bontang.</p>
                        <div class="rekom-meta-row">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Pasar Senggol & Pusat Kota</span>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Healing%20In%20Bontang%2C%20info%20lebih%20detail%20rekomendasi%20oleh-oleh%20Souvenir%20Bontang%20yuk" class="btn-rekom-wa" target="_blank" rel="noopener">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                            <span>{{ __('Info lebih detail di WA') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function switchRekomTab(tab, btn) {
        document.querySelectorAll('.rekom-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        document.getElementById('rekom-panel-penginapan').style.display = tab === 'penginapan' ? 'block' : 'none';
        document.getElementById('rekom-panel-kuliner').style.display = tab === 'kuliner' ? 'block' : 'none';
        document.getElementById('rekom-panel-oleh-oleh').style.display = tab === 'oleh-oleh' ? 'block' : 'none';
    }
</script>