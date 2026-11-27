@extends('public.layouts.app')

@section('title', __('Jelajahi Artikel Wisata Bontang') . ' | Healing in Bontang')
@section('meta_description', __('Temukan informasi terkini tentang destinasi wisata, kuliner, dan tips perjalanan di Bontang.'))

@section('content')
<section class="blog-section">
    <div class="container">
        <!-- Header Section -->
        <div class="blog-header">
            <div class="blog-header-left">
                <h1 class="blog-title">{{ __('Jelajahi Artikel Wisata Bontang') }}</h1>
                <p class="blog-subtitle">{{ __('Temukan informasi terkini tentang destinasi wisata, kuliner, dan tips perjalanan di Bontang.') }}</p>
            </div>
        </div>

        <!-- Filter & Search Section -->
        <div class="filter-section">
            <form action="{{ route('posts.index') }}" method="GET" class="filter-form">
                <div class="filter-search">
                    <input type="text" name="search" class="search-input"
                           placeholder="{{ __('Cari artikel...') }}" value="{{ request('search') }}">
                    <button type="submit" class="search-button">{{ __('Cari') }}</button>
                </div>

                <div class="filter-categories">
                    <a href="{{ route('posts.index') }}" class="category-filter {{ !request('category') ? 'active' : '' }}">{{ __('Semua') }}</a>
                    <a href="{{ route('posts.index', ['category' => 'Wisata Alam']) }}"
                       class="category-filter {{ request('category') == 'Wisata Alam' ? 'active' : '' }}">{{ __('Wisata Alam') }}</a>
                    <a href="{{ route('posts.index', ['category' => 'Kuliner']) }}"
                       class="category-filter {{ request('category') == 'Kuliner' ? 'active' : '' }}">{{ __('Kuliner') }}</a>
                    <a href="{{ route('posts.index', ['category' => 'Budaya']) }}"
                       class="category-filter {{ request('category') == 'Budaya' ? 'active' : '' }}">{{ __('Budaya') }}</a>
                    <a href="{{ route('posts.index', ['category' => 'Event']) }}"
                       class="category-filter {{ request('category') == 'Event' ? 'active' : '' }}">{{ __('Event') }}</a>
                    <a href="{{ route('posts.index', ['category' => 'Tips']) }}"
                       class="category-filter {{ request('category') == 'Tips' ? 'active' : '' }}">{{ __('Tips Perjalanan') }}</a>
                </div>
            </form>
        </div>

        <!-- Articles Grid -->
        @if($posts->count() > 0)
        <div class="articles-grid">
            @foreach($posts as $post)
            <article class="article-card">
                <a href="{{ route('posts.show', $post->slug) }}" class="article-link">
                    <div class="article-image">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                        <span class="article-category">{{ __($post->category) }}</span>
                    </div>
                    <div class="article-content">
                        <div class="article-meta">
                            <span class="article-date">{{ $post->published_at->format('d M Y') }}</span>
                            <span class="article-read-time">{{ $post->read_time }} {{ __('menit baca') }}</span>
                        </div>
                        <h3 class="article-title">{{ Str::limit($post->title, 60) }}</h3>
                        <p class="article-excerpt">{{ Str::limit($post->excerpt, 100) }}</p>
                        <div class="article-footer">
                            <span class="read-more">{{ __('Baca Selengkapnya') }}</span>
                        </div>
                    </div>
                </a>
            </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $posts->appends(request()->query())->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-state-icon"></div>
            <h3 class="empty-state-title">{{ __('Belum Ada Artikel') }}</h3>
            <p class="empty-state-text">{{ __('Maaf, artikel yang Anda cari belum tersedia. Silakan coba kata kunci lain.') }}</p>
            <a href="{{ route('posts.index') }}" class="empty-state-button">{{ __('Lihat Semua Artikel') }}</a>
        </div>
        @endif
    </div>
</section>

<style>
/* ============================================
   VARIABLES
============================================ */
:root {
    --primary: #3b82f6;
    --primary-dark: #2563eb;
    --primary-light: #eff6ff;
    --success: #10b981;
    --gray-dark: #1e293b;
    --gray: #64748b;
    --gray-light: #94a3b8;
    --border: #e2e8f0;
    --light: #f8fafc;
    --white: #ffffff;
    --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --radius: 12px;
    --radius-lg: 16px;
    --transition: all 0.3s ease;
}

/* ============================================
   SECTION STYLES
============================================ */
.blog-section {
    padding: 60px 0;
    background: linear-gradient(135deg, var(--light) 0%, var(--white) 100%);
    min-height: calc(100vh - 200px);
}

.container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ============================================
   HEADER STYLES
============================================ */
.blog-header {
    text-align: center;
    margin-bottom: 48px;
}

.blog-title {
    font-size: 36px;
    font-weight: 800;
    background: linear-gradient(135deg, var(--gray-dark) 0%, var(--primary) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 16px;
    letter-spacing: -0.5px;
}

.blog-subtitle {
    font-size: 16px;
    color: var(--gray);
    max-width: 600px;
    margin: 0 auto;
}

/* ============================================
   FILTER SECTION
============================================ */
.filter-section {
    background: var(--white);
    border-radius: var(--radius-lg);
    padding: 24px;
    margin-bottom: 40px;
    box-shadow: var(--shadow);
}

.filter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    align-items: center;
    justify-content: space-between;
}

.filter-search {
    display: flex;
    gap: 12px;
    flex: 1;
    min-width: 250px;
}

.search-input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    font-size: 14px;
    transition: var(--transition);
    outline: none;
}

.search-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-button {
    padding: 12px 24px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: var(--white);
    border: none;
    border-radius: var(--radius);
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.search-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.filter-categories {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.category-filter {
    padding: 8px 20px;
    background: var(--light);
    color: var(--gray);
    text-decoration: none;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    transition: var(--transition);
}

.category-filter:hover {
    background: var(--primary-light);
    color: var(--primary);
}

.category-filter.active {
    background: var(--primary);
    color: var(--white);
}

/* ============================================
   ARTICLES GRID
============================================ */
.articles-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
    gap: 32px;
    margin-bottom: 48px;
}

.article-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: var(--transition);
    box-shadow: var(--shadow);
}

.article-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg);
}

.article-link {
    text-decoration: none;
    display: block;
}

.article-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.article-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.article-card:hover .article-image img {
    transform: scale(1.08);
}

.article-category {
    position: absolute;
    top: 16px;
    left: 16px;
    background: var(--primary);
    color: var(--white);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.article-content {
    padding: 20px;
}

.article-meta {
    display: flex;
    gap: 16px;
    margin-bottom: 12px;
}

.article-date,
.article-read-time {
    font-size: 12px;
    color: var(--gray-light);
}

.article-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--gray-dark);
    margin-bottom: 12px;
    line-height: 1.4;
}

.article-excerpt {
    font-size: 14px;
    color: var(--gray);
    line-height: 1.6;
    margin-bottom: 16px;
}

.article-footer {
    padding-top: 12px;
    border-top: 1px solid var(--border);
}

.read-more {
    font-size: 13px;
    font-weight: 600;
    color: var(--primary);
    transition: var(--transition);
}

.article-card:hover .read-more {
    transform: translateX(8px);
    display: inline-block;
}

/* ============================================
   PAGINATION
============================================ */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}

.pagination {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.pagination .page-item {
    display: inline-block;
}

.pagination .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 12px;
    background: var(--white);
    border: 1px solid var(--border);
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    border-radius: 8px;
    transition: var(--transition);
}

.pagination .page-link:hover {
    background: var(--primary-light);
    border-color: var(--primary);
}

.pagination .active .page-link {
    background: var(--primary);
    border-color: var(--primary);
    color: var(--white);
}

.pagination .disabled .page-link {
    color: var(--gray-light);
    pointer-events: none;
}

/* ============================================
   EMPTY STATE
============================================ */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: var(--white);
    border-radius: var(--radius-lg);
}

.empty-state-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 24px;
    background: linear-gradient(135deg, var(--light) 0%, var(--border) 100%);
    border-radius: 50%;
    position: relative;
}

.empty-state-icon::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 40px;
    height: 40px;
    border: 3px solid #94a3b8;
    border-radius: 8px;
    opacity: 0.5;
}

.empty-state-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--gray-dark);
    margin-bottom: 12px;
}

.empty-state-text {
    color: var(--gray);
    margin-bottom: 24px;
}

.empty-state-button {
    display: inline-block;
    padding: 12px 24px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: var(--white);
    text-decoration: none;
    border-radius: var(--radius);
    font-weight: 600;
    transition: var(--transition);
}

.empty-state-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

/* ============================================
   RESPONSIVE DESIGN
============================================ */
@media (max-width: 768px) {
    .blog-section {
        padding: 40px 0;
    }

    .blog-title {
        font-size: 28px;
    }

    .blog-subtitle {
        font-size: 14px;
    }

    .filter-form {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-search {
        width: 100%;
    }

    .filter-categories {
        justify-content: center;
    }

    .articles-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .article-image {
        height: 200px;
    }

    .article-title {
        font-size: 16px;
    }

    .empty-state-title {
        font-size: 20px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 16px;
    }

    .blog-title {
        font-size: 24px;
    }

    .category-filter {
        padding: 6px 14px;
        font-size: 12px;
    }

    .search-button {
        padding: 10px 18px;
    }
}
</style>
@endsection
