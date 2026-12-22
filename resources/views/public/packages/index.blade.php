@extends('public.layouts.app')

@section('title', __('Paket Wisata Bontang & Snorkeling Bahari') . ' | Healing in Bontang')
@section('meta_description', __('Temukan berbagai pilihan paket perjalanan terbaik di Kota Bontang: Snorkeling, Island Hopping, Pulau Beras Basah, dan Family Gathering.'))

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <!-- Header Section -->
        <div class="row mb-5 align-items-center">
            <div class="col-md-6" data-aos="fade-right">
                <h1 class="fw-bold text-dark mb-2">{{ __('Paket Wisata Bahari Bontang') }}</h1>
                <p class="text-muted mb-0">{{ __('Temukan berbagai pilihan paket perjalanan dan snorkeling terbaik untuk liburan Anda.') }}</p>
            </div>
            <div class="col-md-6 mt-3 mt-md-0" data-aos="fade-left">
                <form action="{{ route('packages.index') }}" method="GET" class="d-flex gap-2 filter-form">
                    <input type="text" name="search" class="form-control" placeholder="{{ __('Cari destinasi...') }}" value="{{ request('search') }}">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="" {{ request('sort') == '' ? 'selected' : '' }}>{{ __('Urutan Rekomendasi') }}</option>
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>{{ __('Terbaru') }}</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>{{ __('Harga Termurah') }}</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>{{ __('Harga Termahal') }}</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Packages Grid -->
        <div class="row g-4">
            @forelse($packages as $index => $item)
            <div class="col-md-6 col-lg-4">
                <div class="tour-card {{ $item->is_pinned ? 'is-pinned' : '' }}" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                    
                    @if($item->is_pinned)
                        <div class="pinned-indicator" title="Prioritas Utama">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M16 12V4H17V2H7V4H8V12L6 14V16H11V22H13V16H18V14L16 12Z"/>
                            </svg>
                        </div>
                    @endif

                    <div class="tour-card-image">
                        <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->name }}" loading="lazy">
                        @if($item->promo_badge)
                            <span class="tour-badge">{{ $item->promo_badge }}</span>
                        @endif
                    </div>
                    <div class="tour-card-body">
                        <div class="tour-meta">
                            <span class="tour-duration">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                {{ $item->duration }}
                            </span>
                            @if($item->rating)
                            <span class="tour-rating">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="#eab308"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                <span>{{ $item->rating }}</span>
                            </span>
                            @endif
                        </div>
                        <h3 class="tour-title">{{ $item->name }}</h3>

                        <div style="display:inline-flex;align-items:center;gap:5px;background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;font-size:11px;font-weight:700;padding:3px 9px;border-radius:6px;margin-bottom:10px;width:fit-content;">
                            <span>{{ $item->participant_note ?? __('Tanpa Minimal Peserta') }}</span>
                        </div>

                        <div class="tour-price">
                            @if($item->old_price)
                                <span class="tour-price-old">Rp {{ number_format($item->old_price, 0, ',', '.') }}</span>
                            @endif
                            <div class="d-flex align-items-baseline gap-1">
                                <span class="tour-price-current">Rp {{ number_format($item->current_price, 0, ',', '.') }}</span>
                                <small class="text-muted">{{ __('/orang') }}</small>
                            </div>
                        </div>

                        @if(!empty($item->includes_list))
                            <ul style="list-style:none;padding:10px 12px;margin:0 0 12px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;font-size:12px;color:#334155;display:flex;flex-direction:column;gap:4px;">
                                @foreach($item->includes_list as $inc)
                                    <li>&#10003; {{ $inc }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if(!empty($item->meeting_point) || !empty($item->excludes))
                            <div style="font-size:11px;color:#64748b;margin:0 0 12px;line-height:1.4;">
                                @if(!empty($item->meeting_point))
                                    <div><strong>{{ __('Titik Kumpul:') }}</strong> {{ $item->meeting_point }}</div>
                                @endif
                                @if(!empty($item->excludes))
                                    <div><strong>{{ __('Belum termasuk:') }}</strong> {!! \App\Support\RichText::render($item->excludes) !!}</div>
                                @endif
                            </div>
                        @endif
                        
                        <div class="tour-actions mt-3" style="grid-template-columns: 1fr;">
                            <a href="https://wa.me/6281252118668?text={{ urlencode(__('Halo Healing In Bontang, saya ingin booking paket wisata ' . $item->name . ' (Rp ' . number_format($item->current_price, 0, ',', '.') . '/orang). Mohon info ketersediaan jadwal.')) }}" target="_blank" rel="noopener noreferrer" class="tour-button-fill" style="background:#16a34a;">
                                {{ __('Booking via WhatsApp') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12" data-aos="fade-up">
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h3 class="empty-state-title">{{ __('Hasil Tidak Ditemukan') }}</h3>
                    <p class="empty-state-text">{{ __('Mohon maaf, paket wisata yang Anda cari tidak tersedia saat ini.') }}</p>
                    <a href="{{ route('packages.index') }}" class="btn-refresh mt-3">{{ __('Lihat Semua Paket') }}</a>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($packages->hasPages())
        <div class="pagination-wrapper" data-aos="fade-up">
            {{ $packages->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</section>

<style>
/* ============================================
   VARIABLES & RESET
============================================ */
:root {
    --primary: #1a4f8b;
    --primary-hover: #14437a;
    --primary-light: #e8f0f9;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --dark: #1e293b;
    --gray: #64748b;
    --gray-light: #94a3b8;
    --border: #e2e8f0;
    --light: #f8fafc;
    --white: #ffffff;
    --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    --radius: 12px;
    --radius-lg: 16px;
    --transition: all 0.3s ease;
}

/* ============================================
   CONTAINER FIX - MARGIN SAMPING
============================================ */
.container {
    width: 100%;
    max-width: 1280px;
    margin-right: auto;
    margin-left: auto;
    padding-right: 24px;
    padding-left: 24px;
}

/* Tambahan untuk mobile agar tidak mepet */
@media (max-width: 768px) {
    .container {
        padding-right: 20px;
        padding-left: 20px;
    }
}

@media (max-width: 576px) {
    .container {
        padding-right: 16px;
        padding-left: 16px;
    }
}

/* ============================================
   SECTION STYLES
============================================ */
.bg-light {
    background-color: var(--light) !important;
}

section {
    padding: 60px 0;
}

@media (max-width: 768px) {
    section {
        padding: 40px 0;
    }
}

@media (max-width: 576px) {
    section {
        padding: 32px 0;
    }
}

/* ============================================
   TOUR CARD COMPONENT
============================================ */
.tour-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: var(--transition);
    box-shadow: var(--shadow);
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    border: 1px solid var(--border);
}

.tour-card.is-pinned {
    border-color: var(--primary);
    box-shadow: 0 4px 20px rgba(26, 79, 139, 0.08);
}

.tour-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
}

/* Card Image */
.tour-card-image {
    position: relative;
    overflow: hidden;
    height: 220px;
    background: var(--light);
}

.tour-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.tour-card:hover .tour-card-image img {
    transform: scale(1.08);
}

/* Pin Indicator */
.pinned-indicator {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 5;
    background: var(--primary);
    color: white;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

/* Promo Badge */
.tour-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: var(--danger);
    color: var(--white);
    padding: 6px 14px;
    font-size: 12px;
    font-weight: 700;
    border-radius: 20px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    z-index: 1;
}

/* Card Body */
.tour-card-body {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

@media (max-width: 576px) {
    .tour-card-body {
        padding: 16px;
    }
}

/* Meta Info */
.tour-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.tour-duration {
    font-size: 13px;
    color: var(--primary);
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}

.tour-rating {
    font-size: 13px;
    color: var(--warning);
    font-weight: 600;
}

.text-warning {
    color: var(--warning);
}

/* Title */
.tour-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 16px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 50px;
}

@media (max-width: 576px) {
    .tour-title {
        font-size: 16px;
        min-height: 44px;
    }
}

/* Price Section */
.tour-price {
    margin-top: auto;
    margin-bottom: 16px;
}

.tour-price-old {
    font-size: 13px;
    color: var(--gray-light);
    text-decoration: line-through;
    display: block;
}

.tour-price-current {
    font-size: 22px;
    font-weight: 800;
    color: var(--success);
    line-height: 1.2;
}

@media (max-width: 576px) {
    .tour-price-current {
        font-size: 18px;
    }
}

/* Action Buttons */
.tour-actions {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 10px;
}

.tour-button-outline {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
    border: 1.5px solid var(--border);
    background: transparent;
    color: var(--gray);
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    border-radius: 30px;
    transition: var(--transition);
}

.tour-button-outline:hover {
    background: var(--light);
    color: var(--primary);
    border-color: var(--primary);
}

.tour-button-fill {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
    background: var(--primary);
    color: var(--white);
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    border-radius: 30px;
    transition: var(--transition);
}

.tour-button-fill:hover {
    background: var(--primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(26, 79, 139, 0.2);
}

@media (max-width: 576px) {
    .tour-actions {
        grid-template-columns: 1fr;
    }
    
    .tour-button-outline,
    .tour-button-fill {
        padding: 8px;
        font-size: 13px;
    }
}

/* ============================================
   FORM ELEMENTS
============================================ */
.form-control,
.form-select {
    border-radius: 10px;
    border: 1.5px solid var(--border);
    padding: 10px 16px;
    font-size: 14px;
    transition: var(--transition);
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(26, 79, 139, 0.1);
    outline: none;
}

@media (max-width: 576px) {
    .filter-form {
        flex-direction: column;
        gap: 12px !important;
    }
    
    .form-control,
    .form-select {
        width: 100%;
    }
}

/* ============================================
   EMPTY STATE
============================================ */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: var(--white);
    border-radius: var(--radius-lg);
}

.empty-state-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, var(--primary-light) 0%, var(--light) 100%);
    border-radius: 50%;
    color: var(--gray-light);
}

.empty-state-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 8px;
}

.empty-state-text {
    color: var(--gray);
    font-size: 14px;
    margin: 0;
}

.btn-refresh {
    display: inline-block;
    background: var(--primary);
    color: var(--white);
    padding: 10px 24px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: var(--transition);
}

.btn-refresh:hover {
    background: var(--primary-hover);
    transform: translateY(-2px);
}

/* ============================================
   PAGINATION
============================================ */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 48px;
}

.pagination {
    display: flex;
    gap: 8px;
    padding-left: 0;
    list-style: none;
    flex-wrap: wrap;
    justify-content: center;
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
    font-size: 14px;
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

@media (max-width: 576px) {
    .pagination-wrapper {
        margin-top: 32px;
    }
    
    .pagination {
        gap: 5px;
    }
    
    .pagination .page-link {
        min-width: 34px;
        height: 34px;
        font-size: 12px;
        padding: 0 8px;
    }
}

/* ============================================
   GRID SYSTEM - DIPERBAIKI
============================================ */
.row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -12px;
    margin-left: -12px;
}

[class*="col-"] {
    padding-right: 12px;
    padding-left: 12px;
}

.col-md-6 {
    flex: 0 0 50%;
    max-width: 50%;
}

.col-lg-4 {
    flex: 0 0 33.333333%;
    max-width: 33.333333%;
}

.col-12 {
    flex: 0 0 100%;
    max-width: 100%;
}

@media (max-width: 991px) {
    .col-lg-4 {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

@media (max-width: 768px) {
    .row {
        margin-right: -10px;
        margin-left: -10px;
    }
    
    [class*="col-"] {
        padding-right: 10px;
        padding-left: 10px;
    }
}

@media (max-width: 576px) {
    .col-md-6,
    .col-lg-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .row {
        margin-right: -8px;
        margin-left: -8px;
    }
    
    [class*="col-"] {
        padding-right: 8px;
        padding-left: 8px;
    }
}

/* ============================================
   UTILITY CLASSES
============================================ */
.text-dark {
    color: var(--dark) !important;
}

.text-muted {
    color: var(--gray) !important;
}

.text-primary {
    color: var(--primary) !important;
}

.text-warning {
    color: var(--warning) !important;
}

.fw-bold {
    font-weight: 700 !important;
}

.mb-0 {
    margin-bottom: 0 !important;
}

.mb-2 {
    margin-bottom: 8px !important;
}

.mb-5 {
    margin-bottom: 48px !important;
}

.mt-3 {
    margin-top: 16px !important;
}

.mt-md-0 {
    margin-top: 0 !important;
}

.g-4 {
    gap: 24px;
}

.d-flex {
    display: flex;
}

.gap-1 {
    gap: 4px;
}

.gap-2 {
    gap: 8px;
}

.align-items-baseline {
    align-items: baseline;
}

.align-items-center {
    align-items: center;
}

.justify-content-center {
    justify-content: center;
}

.text-center {
    text-align: center;
}

@media (max-width: 768px) {
    .mb-5 {
        margin-bottom: 32px;
    }
    
    .text-md-end {
        text-align: left;
    }
    
    .row .col-md-6:first-child {
        text-align: center;
        margin-bottom: 16px;
    }
}

@media (max-width: 576px) {
    .row .col-md-6:first-child h2 {
        font-size: 24px;
    }
}
</style>
@endsection