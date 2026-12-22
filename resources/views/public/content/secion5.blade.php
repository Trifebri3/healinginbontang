@php
    $site = \App\Models\SiteSetting::current();
    $posts = \App\Models\Post::where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
@endphp

<style>
    /* --- Inspirasi Perjalanan: Super Seamless, Compact, No Emojis --- */
    .artikel-section-modern {
        padding: 48px 8%;
        background-color: #f8fafc;
    }

    .container-artikel {
        max-width: 800px;
        margin: 0 auto;
    }

    /* Section Header */
    .artikel-head-wrap {
        text-align: center;
        margin-bottom: 22px;
    }

    .artikel-badge-top {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 4px;
    }

    .artikel-main-title {
        font-family: 'Inter', sans-serif;
        font-size: clamp(1.4rem, 2.8vw, 2.1rem);
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        line-height: 1.25;
        letter-spacing: -0.4px;
    }

    .artikel-main-title span {
        color: #0284c7;
    }

    .artikel-sub-title {
        color: #64748b;
        font-size: 0.9rem;
        max-width: 520px;
        margin: 0 auto;
        line-height: 1.45;
    }

    /* Stack of 3 Article Cards */
    .artikel-stack {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 22px;
    }

    .article-item-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .article-item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px -4px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }

    .article-thumb-box {
        width: 105px;
        height: 78px;
        border-radius: 10px;
        overflow: hidden;
        flex-shrink: 0;
        background: #f1f5f9;
    }

    .article-thumb-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .article-info-col {
        flex: 1;
        min-width: 0;
    }

    .article-meta-tags {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 4px;
    }

    .category-pill-sm {
        background: #f0f9ff;
        color: #0284c7;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
    }

    .article-date-row {
        color: #94a3b8;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .article-headline {
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .article-arrow-cta {
        color: #94a3b8;
        padding-right: 6px;
        flex-shrink: 0;
        transition: transform 0.2s, color 0.2s;
    }

    .article-item-card:hover .article-arrow-cta {
        transform: translateX(3px);
        color: #0284c7;
    }

    /* Bottom Button */
    .artikel-cta-wrap {
        text-align: center;
    }

    .btn-artikel-all {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        max-width: 320px;
        padding: 12px 20px;
        background: #0284c7;
        color: #ffffff;
        font-size: 0.92rem;
        font-weight: 700;
        border-radius: 12px;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.22);
        transition: all 0.25s ease;
    }

    .btn-artikel-all:hover {
        background: #0369a1;
        transform: translateY(-1px);
    }

    @media (max-width: 640px) {
        .artikel-section-modern {
            padding: 36px 16px;
        }

        .article-thumb-box {
            width: 85px;
            height: 68px;
        }

        .article-headline {
            font-size: 0.88rem;
        }

        .btn-artikel-all {
            max-width: 100%;
        }
    }
</style>

<section class="artikel-section-modern" id="artikel">
    <div class="container-artikel">
        {{-- Section Header --}}
        <div class="artikel-head-wrap" data-aos="fade-up">
            <span class="artikel-badge-top">{{ $site->artikel_eyebrow ?? __('Berita & Edukasi') }}</span>
            <h2 class="artikel-main-title">{{ $site->artikel_title ?? __('Inspirasi Perjalanan') }}</h2>
            <p class="artikel-sub-title">{{ $site->artikel_subtitle ?? __('Tips, panduan, dan cerita seru seputar wisata Bontang.') }}</p>
        </div>

        {{-- Stack of Top 3 Articles --}}
        <div class="artikel-stack">
            @forelse($posts as $index => $post)
                @php
                    $postImg = $post->image ? asset('storage/' . $post->image) : asset('images/kapal.jpg');
                    $postDate = $post->published_at ? $post->published_at->format('d M Y') : date('d M Y');
                    $category = $post->category ?? __('Tips Wisata');
                @endphp
                <a href="{{ route('posts.show', $post->slug) }}" class="article-item-card" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 60 }}">
                    <div class="article-thumb-box">
                        <img src="{{ $postImg }}" alt="{{ $post->title }}" loading="lazy">
                    </div>
                    <div class="article-info-col">
                        <div class="article-meta-tags">
                            <span class="category-pill-sm">{{ $category }}</span>
                            <span class="article-date-row">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line></svg>
                                <span>{{ $postDate }}</span>
                            </span>
                        </div>
                        <h3 class="article-headline">{{ $post->title }}</h3>
                    </div>
                    <div class="article-arrow-cta" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </div>
                </a>
            @empty
                {{-- Fallback 3 artikel jika kosong di database --}}
                <a href="{{ route('posts.index') }}" class="article-item-card" data-aos="fade-up">
                    <div class="article-thumb-box">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Tips Snorkeling" loading="lazy">
                    </div>
                    <div class="article-info-col">
                        <div class="article-meta-tags">
                            <span class="category-pill-sm">Tips Wisata</span>
                            <span class="article-date-row">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line></svg>
                                <span>12 Sep 2026</span>
                            </span>
                        </div>
                        <h3 class="article-headline">Tips Snorkeling Aman dan Nyaman di Perairan Bontang</h3>
                    </div>
                    <div class="article-arrow-cta" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </div>
                </a>
                <a href="{{ route('posts.index') }}" class="article-item-card" data-aos="fade-up" data-aos-delay="80">
                    <div class="article-thumb-box">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Mengenal Pulau Segajah" loading="lazy">
                    </div>
                    <div class="article-info-col">
                        <div class="article-meta-tags">
                            <span class="category-pill-sm">Destinasi</span>
                            <span class="article-date-row">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line></svg>
                                <span>09 Sep 2026</span>
                            </span>
                        </div>
                        <h3 class="article-headline">Mengenal Pulau Segajah, Permata Laut Bontang yang Unik</h3>
                    </div>
                    <div class="article-arrow-cta" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </div>
                </a>
                <a href="{{ route('posts.index') }}" class="article-item-card" data-aos="fade-up" data-aos-delay="160">
                    <div class="article-thumb-box">
                        <img src="{{ asset('images/kapal.jpg') }}" alt="Panduan Memilih Paket" loading="lazy">
                    </div>
                    <div class="article-info-col">
                        <div class="article-meta-tags">
                            <span class="category-pill-sm">Panduan</span>
                            <span class="article-date-row">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line></svg>
                                <span>05 Sep 2026</span>
                            </span>
                        </div>
                        <h3 class="article-headline">Panduan Lengkap Memilih Paket Wisata Bahari Keluarga</h3>
                    </div>
                    <div class="article-arrow-cta" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </div>
                </a>
            @endforelse
        </div>

        {{-- Bottom CTA Button --}}
        <div class="artikel-cta-wrap" data-aos="zoom-in">
            <a href="{{ route('posts.index') }}" class="btn-artikel-all">
                <span>{{ __('Lihat Semua Artikel') }}</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    </div>
</section>