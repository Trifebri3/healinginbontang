@extends('public.layouts.app')

@section('content')
<section class="gallery-page-section">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header" data-aos="fade-up">
            <h1 class="page-title">{{ __('Galeri Foto Bontang') }}</h1>
            <p class="page-subtitle">{{ __('Kumpulan foto terbaik dari berbagai destinasi wisata di Kota Bontang') }}</p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section" data-aos="fade-up" data-aos-delay="100">
            <div class="filter-buttons">
                <a href="{{ route('galleries.index') }}" class="filter-btn {{ !request()->route('type') ? 'active' : '' }}">
                    {{ __('Semua') }}
                </a>
                <a href="{{ route('galleries.byType', 'normal') }}" class="filter-btn {{ request()->route('type') == 'normal' ? 'active' : '' }}">
                    {{ __('Normal') }}
                </a>
                <a href="{{ route('galleries.byType', 'wide') }}" class="filter-btn {{ request()->route('type') == 'wide' ? 'active' : '' }}">
                    {{ __('Wide') }}
                </a>
                <a href="{{ route('galleries.byType', 'large') }}" class="filter-btn {{ request()->route('type') == 'large' ? 'active' : '' }}">
                    {{ __('Large') }}
                </a>
            </div>

            <form action="{{ route('galleries.index') }}" method="GET" class="search-form">
                <input type="text" name="search" class="search-input"
                       placeholder="{{ __('Cari galeri...') }}" value="{{ request('search') }}">
                <button type="submit" class="search-btn">{{ __('Cari') }}</button>
            </form>
        </div>

        <!-- Gallery Grid -->
        @if($galleries->count() > 0)
        <div class="gallery-grid-page">
            @foreach($galleries as $gallery)
            <div class="gallery-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                <a href="{{ route('galleries.show', $gallery->id) }}" class="gallery-card-link">
                    <div class="gallery-card-image">
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" loading="lazy">
                        <div class="gallery-card-overlay">
                            <span class="view-detail">{{ __('Lihat Detail') }}</span>
                        </div>
                    </div>
                    <div class="gallery-card-info">
                        <h3 class="gallery-card-title">{{ $gallery->title }}</h3>
                        @if($gallery->description)
                            <p class="gallery-card-desc">{{ Str::limit($gallery->description, 80) }}</p>
                        @endif
                        <div class="gallery-card-meta">
                            <span class="gallery-type-badge type-{{ $gallery->type }}">
                                {{ $gallery->type_label }}
                            </span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $galleries->appends(request()->query())->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="empty-state-gallery">
            <div class="empty-state-icon"></div>
            <h3 class="empty-state-title">{{ __('Belum Ada Foto Galeri') }}</h3>
            <p class="empty-state-text">{{ __('Galeri foto akan segera hadir. Pantau terus website kami.') }}</p>
            <a href="{{ route('galleries.index') }}" class="empty-state-btn">{{ __('Refresh Halaman') }}</a>
        </div>
        @endif
    </div>
</section>

<style>
/* --- Gallery Page Styles --- */
.gallery-page-section {
    padding: 80px 8%;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    min-height: calc(100vh - 200px);
}

.container {
    max-width: 1280px;
    margin: 0 auto;
}

.page-header {
    text-align: center;
    margin-bottom: 48px;
}

.page-title {
    font-size: 36px;
    font-weight: 800;
    background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 12px;
}

.page-subtitle {
    font-size: 16px;
    color: #64748b;
}

.filter-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 48px;
    padding: 20px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.filter-buttons {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 8px 20px;
    background: #f1f5f9;
    color: #64748b;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s;
}

.filter-btn:hover,
.filter-btn.active {
    background: #3b82f6;
    color: white;
}

.search-form {
    display: flex;
    gap: 12px;
}

.search-input {
    padding: 10px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 30px;
    outline: none;
    transition: all 0.3s;
}

.search-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}

.search-btn {
    padding: 10px 24px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    border: none;
    border-radius: 30px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59,130,246,0.3);
}

.gallery-grid-page {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-bottom: 48px;
}

.gallery-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.gallery-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px -12px rgba(0,0,0,0.15);
}

.gallery-card-link {
    text-decoration: none;
    display: block;
}

.gallery-card-image {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.gallery-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.gallery-card:hover .gallery-card-image img {
    transform: scale(1.08);
}

.gallery-card-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s;
}

.gallery-card:hover .gallery-card-overlay {
    opacity: 1;
}

.view-detail {
    padding: 10px 24px;
    background: white;
    color: #3b82f6;
    border-radius: 30px;
    font-weight: 600;
    font-size: 14px;
}

.gallery-card-info {
    padding: 20px;
}

.gallery-card-title {
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 8px;
}

.gallery-card-desc {
    font-size: 14px;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 12px;
}

.gallery-type-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.type-normal {
    background: #e2e8f0;
    color: #64748b;
}

.type-wide {
    background: #fef3c7;
    color: #d97706;
}

.type-large {
    background: #dbeafe;
    color: #2563eb;
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
}

.empty-state-gallery {
    text-align: center;
    padding: 80px 20px;
}

.empty-state-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 24px;
    background: linear-gradient(135deg, #e2e8f0, #f1f5f9);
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
    color: #1e293b;
    margin-bottom: 12px;
}

.empty-state-text {
    color: #64748b;
    margin-bottom: 24px;
}

.empty-state-btn {
    display: inline-block;
    padding: 10px 24px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
}

@media (max-width: 768px) {
    .gallery-page-section {
        padding: 60px 5%;
    }
    .page-title {
        font-size: 28px;
    }
    .filter-section {
        flex-direction: column;
    }
    .filter-buttons {
        justify-content: center;
    }
    .gallery-grid-page {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
