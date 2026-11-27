@extends('public.layouts.app')

@section('title', __('Destinasi Wisata Bahari Bontang') . ' | Healing in Bontang')
@section('meta_description', __('Jelajahi destinasi wisata bahari terbaik di Kota Bontang: Pulau Beras Basah, Pulau Segajah, Kampung Malahing, dan spot eksotis lainnya bersama Healing in Bontang.'))
@section('og_title', __('Destinasi Wisata Populer Kota Bontang'))
@section('og_description', __('Jelajahi destinasi wisata bahari terbaik di Kota Bontang: Pulau Beras Basah, Pulau Segajah, Kampung Malahing, dan spot eksotis lainnya.'))

@section('content')
<section class="destinations-page-section">
    <div class="destinations-container">
        <div class="page-header" data-aos="fade-up">
            <h1 class="page-title">{{ __('Destinasi Populer Bontang') }}</h1>
            <p class="page-subtitle">{{ __('Temukan destinasi wisata terbaik yang wajib Anda kunjungi di Kota Bontang') }}</p>
        </div>

        <div class="search-section" data-aos="fade-up" data-aos-delay="100">
            <form action="{{ route('destinations.index') }}" method="GET" class="search-form">
                <div class="search-wrapper">
                    <div class="search-input-box">
                        <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input type="text" name="search" class="search-input"
                               placeholder="{{ __('Cari destinasi...') }}" value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="search-btn">
                        <span>{{ __('Cari Destinasi') }}</span>
                    </button>
                </div>
            </form>
        </div>

        @if($destinations->count() > 0)
        <div class="destinations-grid">
            @foreach($destinations as $destination)
            <div class="destination-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                <a href="{{ route('destinations.show', $destination->slug) }}" class="destination-link">
                    <div class="destination-image">
                        <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" loading="lazy" onerror="this.src='https://placehold.co/600x400/f1f5f9/64748b?text=No+Image'">
                        <div class="destination-overlay">
                            <span class="view-detail">{{ __('Lihat Detail') }}</span>
                        </div>
                    </div>
                    <div class="destination-info">
                        <h3 class="destination-name">{{ $destination->name }}</h3>
                        <p class="destination-description">{{ Str::limit($destination->description, 80) }}</p>
                        <div class="destination-footer">
                            <div class="read-more-wrapper">
                                <span class="read-more">{{ __('Jelajahi') }}</span>
                                <svg class="arrow-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <div class="pagination-wrapper">
            {{ $destinations->appends(request()->query())->links() }}
        </div>
        @else
        <div class="empty-state">
            <div class="empty-state-icon"></div>
            <h3 class="empty-state-title">{{ __('Belum Ada Destinasi') }}</h3>
            <p class="empty-state-text">{{ __('Belum ada destinasi aktif.') }}</p>
            <a href="{{ route('destinations.index') }}" class="empty-state-btn">{{ __('Refresh Halaman') }}</a>
        </div>
        @endif
    </div>
</section>

<style>
/* --- Global Container & Section Layout --- */
.destinations-page-section {
    padding: 70px 24px;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    min-height: calc(100vh - 200px);
}

.destinations-container {
    max-width: 1200px;
    margin: 0 auto;
    width: 100%;
}

.page-header {
    text-align: center;
    margin-bottom: 40px;
}

.page-title {
    font-size: clamp(1.8rem, 4vw, 2.5rem);
    font-weight: 800;
    background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 12px;
    line-height: 1.3;
}

.page-subtitle {
    font-size: clamp(0.9rem, 1.5vw, 1rem);
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
}

/* --- Premium Search Bar Layout --- */
.search-section {
    max-width: 540px;
    margin: 0 auto 50px;
}

.search-wrapper {
    display: flex;
    align-items: center;
    background: #ffffff;
    padding: 6px;
    border-radius: 50px;
    box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.06);
    border: 1px solid #e2e8f0;
}

.search-input-box {
    display: flex;
    align-items: center;
    flex: 1;
    padding-left: 18px;
}

.search-icon {
    color: #94a3b8;
    margin-right: 8px;
    flex-shrink: 0;
}

.search-input {
    width: 100%;
    padding: 12px 10px;
    border: none;
    outline: none;
    font-size: 14px;
    font-weight: 500;
    color: #1e293b;
    background: transparent;
}

.search-btn {
    padding: 13px 26px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    white-space: nowrap;
}

.search-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

/* --- Grid & Destination Card Style --- */
.destinations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}

.destination-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    transition: transform 0.4s cubic-bezier(0.25, 1, 0.5, 1),
                box-shadow 0.4s cubic-bezier(0.25, 1, 0.5, 1);
    box-shadow: 0 4px 15px -3px rgba(15, 23, 42, 0.05);
    border: 1px solid #f1f5f9;
}

.destination-link {
    text-decoration: none;
    display: block;
}

.destination-image {
    position: relative;
    height: 230px;
    overflow: hidden;
    background: #e2e8f0;
}

.destination-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
}

.destination-overlay {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.destination-info {
    padding: 24px;
}

.destination-name {
    font-size: 19px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 10px;
    line-height: 1.4;
    transition: color 0.3s ease;
}

.destination-description {
    font-size: 14px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 18px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.destination-footer {
    padding-top: 14px;
    border-top: 1px solid #f1f5f9;
}

.read-more-wrapper {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.read-more {
    font-size: 13.5px;
    font-weight: 700;
    color: #3b82f6;
}

.arrow-icon {
    color: #3b82f6;
    transition: transform 0.3s ease;
}

/* --- Desktop Specific Hover Effects --- */
@media (min-width: 769px) {
    .destination-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.12);
    }

    .destination-card:hover .destination-name {
        color: #3b82f6;
    }

    .destination-card:hover .destination-image img {
        transform: scale(1.06);
    }

    .destination-card:hover .destination-overlay {
        opacity: 1;
    }

    .view-detail {
        padding: 10px 24px;
        background: white;
        color: #1e293b;
        border-radius: 30px;
        font-weight: 600;
        font-size: 13.5px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .destination-card:hover .arrow-icon {
        transform: translateX(4px);
    }
}

/* --- Empty & Pagination Styling --- */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: #f1f5f9;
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
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 8px;
}

.empty-state-text {
    color: #64748b;
    margin-bottom: 20px;
    font-size: 14px;
}

.empty-state-btn {
    display: inline-block;
    padding: 10px 24px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
    font-size: 14px;
}

/* ==========================================================================
   OPTIMASI RESPONSIVE MOBILE VIEW (ANTI-PECAH & RAPI)
   ========================================================================== */
@media (max-width: 768px) {
    .destinations-page-section {
        padding: 40px 16px; /* Menggunakan padding konstan, bukan persentase */
    }

    .page-header {
        margin-bottom: 24px;
    }

    .search-section {
        margin-bottom: 35px;
    }

    /* Menjaga bentuk search bar horizontal melengkung tetap rapi di HP */
    .search-wrapper {
        border-radius: 16px;
        padding: 5px;
        gap: 4px;
        background: #ffffff;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.05);
    }

    .search-input-box {
        padding-left: 12px;
    }

    .search-input {
        padding: 10px 4px;
        font-size: 14px;
    }

    .search-btn {
        padding: 10px 16px;
        border-radius: 12px;
        font-size: 13px;
    }

    /* Grid Sistem Mobile 1 Kolom Sempurna */
    .destinations-grid {
        grid-template-columns: 1fr;
        gap: 16px;
        margin-bottom: 35px;
    }

    .destination-image {
        height: 195px; /* Tinggi disesuaikan agar proporsional di layar portrait */
    }

    /* Matikan overlay penutup gambar bawaan desktop agar tidak mengganggu sentuhan jari */
    .destination-overlay {
        display: none;
    }

    .destination-info {
        padding: 16px;
    }

    .destination-name {
        font-size: 17px;
        margin-bottom: 6px;
    }

    .destination-description {
        font-size: 13px;
        margin-bottom: 12px;
    }
}
</style>
@endsection
