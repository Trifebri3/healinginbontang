@extends('public.layouts.app')

@section('content')
<section class="gallery-detail-section">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb-nav">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('packages.index') }}">{{ __('Beranda') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('galleries.index') }}">{{ __('Galeri') }}</a></li>
                <li class="breadcrumb-item active">{{ $gallery->title }}</li>
            </ol>
        </nav>

        <!-- Gallery Detail -->
        <div class="gallery-detail">
            <div class="gallery-detail-image">
                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}">
            </div>

            <div class="gallery-detail-info">
                <h1 class="gallery-detail-title">{{ $gallery->title }}</h1>

                <div class="gallery-detail-meta">
                    <span class="meta-badge type-{{ $gallery->type }}">
                        {{ $gallery->type_label }}
                    </span>
                </div>

                @if($gallery->description)
                <div class="gallery-detail-description">
                    <h3>{{ __('Deskripsi') }}</h3>
                    <p>{{ $gallery->description }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Related Galleries -->
        @if($relatedGalleries->count() > 0)
        <div class="related-galleries">
            <h2 class="related-title">{{ __('Foto Lainnya') }}</h2>
            <div class="related-grid">
                @foreach($relatedGalleries as $related)
                <div class="related-item">
                    <a href="{{ route('galleries.show', $related->id) }}">
                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}">
                        <div class="related-overlay">
                            <span>{{ $related->title }}</span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Back Button -->
        <div class="back-button">
            <a href="{{ route('galleries.index') }}" class="btn-back">{{ __('Kembali ke Galeri') }}</a>
        </div>
    </div>
</section>

<style>
.gallery-detail-section {
    padding: 60px 8%;
    background: #f8fafc;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.breadcrumb-nav {
    margin-bottom: 32px;
}

.breadcrumb {
    display: flex;
    gap: 8px;
    list-style: none;
    padding: 0;
}

.breadcrumb-item a {
    color: #3b82f6;
    text-decoration: none;
}

.breadcrumb-item.active {
    color: #64748b;
}

.gallery-detail {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    margin-bottom: 48px;
}

.gallery-detail-image {
    max-height: 600px;
    overflow: hidden;
}

.gallery-detail-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    background: #f1f5f9;
}

.gallery-detail-info {
    padding: 32px;
}

.gallery-detail-title {
    font-size: 32px;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 16px;
}

.gallery-detail-meta {
    margin-bottom: 24px;
}

.meta-badge {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
}

.gallery-detail-description h3 {
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 12px;
}

.gallery-detail-description p {
    font-size: 16px;
    line-height: 1.7;
    color: #64748b;
}

.related-galleries {
    margin-bottom: 48px;
}

.related-title {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 24px;
    padding-bottom: 12px;
    border-bottom: 2px solid #3b82f6;
    display: inline-block;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
}

.related-item {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    aspect-ratio: 1 / 1;
}

.related-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.related-item:hover img {
    transform: scale(1.05);
}

.related-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    display: flex;
    align-items: flex-end;
    padding: 16px;
    opacity: 0;
    transition: opacity 0.3s;
}

.related-item:hover .related-overlay {
    opacity: 1;
}

.related-overlay span {
    color: white;
    font-weight: 600;
    font-size: 14px;
}

.back-button {
    text-align: center;
}

.btn-back {
    display: inline-block;
    padding: 12px 28px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 40px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59,130,246,0.3);
}

@media (max-width: 768px) {
    .gallery-detail-section {
        padding: 40px 5%;
    }
    .gallery-detail-title {
        font-size: 24px;
    }
    .related-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    }
}
</style>
@endsection
