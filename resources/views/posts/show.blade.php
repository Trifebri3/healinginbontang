@extends('public.layouts.app')

@section('title', $post->title . ' | Healing in Bontang')
@section('meta_description', Str::limit(strip_tags($post->excerpt), 150))
@section('meta_keywords', $post->category . ', Bontang, ' . (isset($post->meta_json['tags']) ? implode(', ', $post->meta_json['tags']) : ''))
@section('og_title', $post->title)
@section('og_description', Str::limit(strip_tags($post->excerpt), 150))
@section('og_image', asset('storage/' . $post->image))

@section('content')
<section class="article-section">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb-nav">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('packages.index') }}">{{ __('Home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('posts.index') }}">{{ __('Artikel') }}</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($post->title, 50) }}</li>
            </ol>
        </nav>

        <!-- Article Header -->
        <article class="article-container">
            <header class="article-header">
                <div class="article-category-badge">{{ __($post->category) }}</div>
                <h1 class="article-title-detail">{{ $post->title }}</h1>
                <div class="article-meta-detail">
                    <div class="meta-item">
                        <span class="meta-icon date-icon"></span>
                        <span>{{ $post->published_at->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-icon time-icon"></span>
                        <span>{{ $post->read_time }} {{ __('menit baca') }}</span>
                    </div>
                    @if($post->meta_json && isset($post->meta_json['author']))
                    <div class="meta-item">
                        <span class="meta-icon author-icon"></span>
                        <span>{{ $post->meta_json['author'] }}</span>
                    </div>
                    @endif
                </div>
            </header>

            <!-- Featured Image -->
            <div class="article-featured-image">
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" width="800" height="450">
            </div>

            <!-- Article Content -->
            <div class="article-body">
                <div class="article-excerpt-detail">
                    {!! \App\Support\RichText::render($post->excerpt) !!}
                </div>
                <div class="article-full-content">
                    {!! \App\Support\RichText::render($post->content) !!}
                </div>
            </div>

            <!-- Social Share Bar -->
            <div class="article-share">
                <span class="share-label">{{ __('Bagikan Artikel:') }}</span>
                <div class="share-buttons">
                    <!-- WhatsApp -->
                    <a href="https://api.whatsapp.com/send?text={{ rawurlencode($post->title . ' - ' . url()->current()) }}" 
                       target="_blank" class="share-btn share-whatsapp" title="Share on WhatsApp">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.5-5.729-1.448L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.963C16.488 2.01 14.04 1.01 11.993 1.01c-5.446 0-9.871 4.372-9.875 9.802-.001 1.745.463 3.447 1.347 4.951l-.988 3.606 3.73-.975zm13.125-9.395c-.297-.148-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414-.074-.124-.272-.198-.57-.347z"/></svg>
                        <span>WhatsApp</span>
                    </a>
                    <!-- Facebook -->
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                       target="_blank" class="share-btn share-facebook" title="Share on Facebook">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1V12h3l-.5 3h-2.5v6.8c4.56-.93 8-4.96 8-9.8z"/></svg>
                        <span>Facebook</span>
                    </a>
                    <!-- Twitter / X -->
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(url()->current()) }}" 
                       target="_blank" class="share-btn share-twitter" title="Share on X">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        <span>Twitter</span>
                    </a>
                    <!-- Copy Link -->
                    <button class="share-btn share-copy" id="btn-copy-link" data-url="{{ url()->current() }}" title="Copy Link">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-copy"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        <span id="copy-text">{{ __('Salin Link') }}</span>
                    </button>
                </div>
            </div>

            <!-- Article Footer - Tags -->
            @if($post->meta_json && isset($post->meta_json['tags']))
            <div class="article-tags">
                <span class="tags-label">Tags:</span>
                <div class="tags-list">
                    @foreach($post->meta_json['tags'] as $tag)
                    <a href="{{ route('posts.index', ['search' => $tag]) }}" class="tag-item">{{ $tag }}</a>
                    @endforeach
                </div>
            </div>
            @endif
        </article>

        <!-- Related Articles -->
        @if($relatedPosts->count() > 0)
        <section class="related-articles">
            <h2 class="related-title">{{ __('Artikel Terkait') }}</h2>
            <div class="related-grid">
                @foreach($relatedPosts as $related)
                <div class="related-card">
                    <a href="{{ route('posts.show', $related->slug) }}" class="related-link">
                        <div class="related-image">
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" width="300" height="180" loading="lazy">
                        </div>
                        <div class="related-content">
                            <h3 class="related-post-title">{{ Str::limit($related->title, 50) }}</h3>
                            <p class="related-excerpt">{{ Str::limit($related->excerpt, 80) }}</p>
                            <span class="related-read-more">{{ __('Baca Artikel') }}</span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Back Button -->
        <div class="back-button-wrapper">
            <a href="{{ route('posts.index') }}" class="back-button">{{ __('Kembali ke Daftar Artikel') }}</a>
        </div>
    </div>
</section>

<style>
.article-full-content img { max-width: 100%; height: auto; border-radius: 12px; margin: 16px 0; display: block; }
.article-full-content h1, .article-full-content h2, .article-full-content h3 { margin: 22px 0 10px; font-weight: 800; color: #0f172a; line-height: 1.3; }
.article-full-content ul, .article-full-content ol { padding-left: 24px; margin: 12px 0; }
.article-full-content blockquote { border-left: 4px solid #0284c7; background: #f0f9ff; padding: 12px 18px; border-radius: 8px; margin: 16px 0; color: #0369a1; }
.article-full-content table { width: 100%; border-collapse: collapse; margin: 16px 0; overflow-x: auto; display: block; }
.article-full-content th, .article-full-content td { border: 1px solid #e2e8f0; padding: 8px 12px; text-align: left; }
.article-full-content iframe { width: 100%; max-width: 100%; aspect-ratio: 16/9; border-radius: 12px; margin: 16px 0; }
.article-full-content a { color: #0284c7; text-decoration: underline; }
/* ============================================
   VARIABLES
============================================ */
:root {
    --primary: #3b82f6;
    --primary-dark: #2563eb;
    --primary-light: #eff6ff;
    --gray-dark: #1e293b;
    --gray: #64748b;
    --gray-light: #94a3b8;
    --border: #e2e8f0;
    --light: #f8fafc;
    --white: #ffffff;
    --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --radius: 12px;
    --radius-lg: 16px;
    --transition: all 0.3s ease;
}

/* ============================================
   SECTION STYLES
============================================ */
.article-section {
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
   BREADCRUMB
============================================ */
.breadcrumb-nav {
    margin-bottom: 32px;
}

.breadcrumb {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    list-style: none;
    padding: 0;
}

.breadcrumb-item {
    font-size: 14px;
}

.breadcrumb-item a {
    color: var(--primary);
    text-decoration: none;
}

.breadcrumb-item a:hover {
    text-decoration: underline;
}

.breadcrumb-item.active {
    color: var(--gray);
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "/";
    margin-right: 8px;
    color: var(--gray-light);
}

/* ============================================
   ARTICLE CONTAINER
============================================ */
.article-container {
    background: var(--white);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    margin-bottom: 48px;
}

.article-header {
    padding: 40px 48px 24px;
    text-align: center;
}

.article-category-badge {
    display: inline-block;
    background: var(--primary-light);
    color: var(--primary);
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
}

.article-title-detail {
    font-size: 32px;
    font-weight: 800;
    color: var(--gray-dark);
    line-height: 1.3;
    margin-bottom: 20px;
}

.article-meta-detail {
    display: flex;
    justify-content: center;
    gap: 24px;
    flex-wrap: wrap;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: var(--gray);
}

.meta-icon {
    width: 18px;
    height: 18px;
    display: inline-block;
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
}

.date-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Crect x='3' y='4' width='18' height='18' rx='2' ry='2'%3E%3C/rect%3E%3Cline x1='16' y1='2' x2='16' y2='6'%3E%3C/line%3E%3Cline x1='8' y1='2' x2='8' y2='6'%3E%3C/line%3E%3Cline x1='3' y1='10' x2='21' y2='10'%3E%3C/line%3E%3C/svg%3E");
}

.time-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Ccircle cx='12' cy='12' r='10'%3E%3C/circle%3E%3Cpolyline points='12 6 12 12 16 14'%3E%3C/polyline%3E%3C/svg%3E");
}

.author-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Cpath d='M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2'%3E%3C/path%3E%3Ccircle cx='12' cy='7' r='4'%3E%3C/circle%3E%3C/svg%3E");
}

/* Featured Image */
.article-featured-image {
    margin: 0 48px;
    border-radius: var(--radius);
    overflow: hidden;
}

.article-featured-image img {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
}

/* Article Body */
.article-body {
    padding: 40px 48px;
}

.article-excerpt-detail {
    font-size: 18px;
    line-height: 1.6;
    color: var(--gray);
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid var(--border);
    font-style: italic;
}

.article-full-content {
    font-size: 16px;
    line-height: 1.8;
    color: var(--gray-dark);
}

.article-full-content p {
    margin-bottom: 20px;
}

/* Article Tags */
.article-tags {
    padding: 24px 48px 40px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.tags-label {
    font-weight: 700;
    color: var(--gray-dark);
    font-size: 14px;
}

.tags-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.tag-item {
    display: inline-block;
    background: var(--light);
    color: var(--primary);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    text-decoration: none;
    transition: var(--transition);
}

.tag-item:hover {
    background: var(--primary);
    color: var(--white);
}

/* ============================================
   RELATED ARTICLES
============================================ */
.related-articles {
    margin-bottom: 48px;
}

.related-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--gray-dark);
    margin-bottom: 24px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--primary);
    display: inline-block;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 24px;
}

.related-card {
    background: var(--white);
    border-radius: var(--radius);
    overflow: hidden;
    transition: var(--transition);
    box-shadow: var(--shadow);
}

.related-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}

.related-link {
    text-decoration: none;
    display: block;
}

.related-image {
    height: 160px;
    overflow: hidden;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.related-card:hover .related-image img {
    transform: scale(1.05);
}

.related-content {
    padding: 16px;
}

.related-post-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--gray-dark);
    margin-bottom: 8px;
    line-height: 1.4;
}

.related-excerpt {
    font-size: 13px;
    color: var(--gray);
    line-height: 1.5;
    margin-bottom: 12px;
}

.related-read-more {
    font-size: 12px;
    font-weight: 600;
    color: var(--primary);
}

/* ============================================
   BACK BUTTON
============================================ */
.back-button-wrapper {
    text-align: center;
    margin-top: 20px;
}

.back-button {
    display: inline-block;
    padding: 12px 24px;
    background: var(--white);
    border: 2px solid var(--primary);
    color: var(--primary);
    text-decoration: none;
    border-radius: var(--radius);
    font-weight: 600;
    transition: var(--transition);
}

.back-button:hover {
    background: var(--primary);
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

/* ============================================
   SOCIAL SHARE BAR
============================================ */
.article-share {
    padding: 24px 48px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    background: #fafafb;
}

.share-label {
    font-weight: 700;
    color: var(--gray-dark);
    font-size: 14px;
}

.share-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.share-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: var(--transition);
    border: 1px solid #cbd5e1;
    background: white;
    color: #475569;
}

.share-btn svg {
    flex-shrink: 0;
}

.share-whatsapp:hover {
    background: #e8f5e9;
    color: #2e7d32;
    border-color: #a5d6a7;
}

.share-facebook:hover {
    background: #e8f4fd;
    color: #1565c0;
    border-color: #90caf9;
}

.share-twitter:hover {
    background: #f1f5f9;
    color: #0f172a;
    border-color: #cbd5e1;
}

.share-copy:hover {
    background: #f0fdf4;
    color: #166534;
    border-color: #bbf7d0;
}

/* ============================================
   RESPONSIVE DESIGN
============================================ */
@media (max-width: 768px) {
    .container {
        padding: 0 16px;
    }

    .article-section {
        padding: 30px 0;
    }

    .article-container {
        border-radius: 12px;
        margin-bottom: 32px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .article-header {
        padding: 24px 20px 16px;
        text-align: left;
    }

    .article-title-detail {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .article-meta-detail {
        justify-content: flex-start;
        gap: 12px;
    }

    .meta-item {
        font-size: 12px;
    }

    .article-featured-image {
        margin: 0;
        border-radius: 0;
    }

    .article-body {
        padding: 20px 16px;
    }

    .article-excerpt-detail {
        font-size: 15px;
        padding-bottom: 16px;
        margin-bottom: 16px;
    }

    .article-full-content {
        font-size: 15px;
        line-height: 1.7;
    }

    .article-share {
        padding: 20px 16px;
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .share-buttons {
        width: 100%;
        gap: 8px;
    }

    .share-btn {
        flex: 1;
        justify-content: center;
        padding: 8px 12px;
        font-size: 11px;
    }

    .article-tags {
        padding: 20px 16px 24px;
    }

    .related-grid {
        grid-template-columns: 1fr;
    }

    .related-title {
        font-size: 20px;
    }
}

@media (max-width: 480px) {
    .article-title-detail {
        font-size: 18px;
    }

    .article-meta-detail {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnCopy = document.getElementById('btn-copy-link');
    if (btnCopy) {
        btnCopy.addEventListener('click', function() {
            const url = this.getAttribute('data-url');
            navigator.clipboard.writeText(url).then(() => {
                const textSpan = document.getElementById('copy-text');
                const originalText = textSpan.innerText;
                textSpan.innerText = "{{ __('Link disalin!') }}";
                btnCopy.style.backgroundColor = '#dcfce7';
                btnCopy.style.borderColor = '#86efac';
                setTimeout(() => {
                    textSpan.innerText = originalText;
                    btnCopy.style.backgroundColor = '';
                    btnCopy.style.borderColor = '';
                }, 2000);
            }).catch(err => {
                console.error('Failed to copy text: ', err);
            });
        });
    }
});
</script>

<!-- Schema.org BlogPosting & BreadcrumbList -->
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "BlogPosting",
      "@id": "{{ url()->current() }}#article",
      "headline": "{{ $post->title }}",
      "description": "{{ strip_tags($post->excerpt ?? '') }}",
      "image": "{{ asset('storage/' . $post->image) }}",
      "datePublished": "{{ $post->published_at ? $post->published_at->toIso8601String() : now()->toIso8601String() }}",
      "dateModified": "{{ $post->updated_at ? $post->updated_at->toIso8601String() : now()->toIso8601String() }}",
      "author": {
        "@@type": "Organization",
        "name": "{{ isset($post->meta_json['author']) ? $post->meta_json['author'] : 'Healing in Bontang' }}",
        "url": "{{ url('/') }}"
      },
      "publisher": {
        "@@type": "Organization",
        "name": "Healing in Bontang",
        "logo": {
          "@@type": "ImageObject",
          "url": "{{ asset('images/logo.png') }}"
        }
      },
      "mainEntityOfPage": {
        "@@type": "WebPage",
        "@id": "{{ url()->current() }}"
      }
    },
    {
      "@@type": "BreadcrumbList",
      "@id": "{{ url()->current() }}#breadcrumb",
      "itemListElement": [
        {
          "@@type": "ListItem",
          "position": 1,
          "name": "Beranda",
          "item": "{{ url('/') }}"
        },
        {
          "@@type": "ListItem",
          "position": 2,
          "name": "Artikel Wisata",
          "item": "{{ route('posts.index') }}"
        },
        {
          "@@type": "ListItem",
          "position": 3,
          "name": "{{ Str::limit($post->title, 40) }}",
          "item": "{{ url()->current() }}"
        }
      ]
    }
  ]
}
</script>
@endsection
