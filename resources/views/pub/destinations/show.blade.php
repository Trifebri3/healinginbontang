@extends('public.layouts.app')

@section('title', $destination->name . ' Bontang - Info & Paket Wisata | Healing in Bontang')
@section('meta_description', Str::limit(strip_tags($destination->description), 150))
@section('og_title', $destination->name . ' - Wisata Bahari Bontang | Healing in Bontang')
@section('og_description', Str::limit(strip_tags($destination->description), 150))
@section('og_image', asset('storage/' . $destination->image))

@section('content')
<section class="destination-detail-section">
    <div class="detail-container">
        <nav class="breadcrumb-nav" data-aos="fade-up">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('Beranda') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('destinations.index') }}">{{ __('Destinasi') }}</a></li>
                <li class="breadcrumb-item active">{{ $destination->name }}</li>
            </ol>
        </nav>

        <div class="detail-main-layout">
            <div class="detail-content-area" data-aos="fade-up" data-aos-delay="50">
                <div class="destination-detail-card">
                    <div class="destination-detail-image">
                        <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" width="1200" height="675" onerror="this.src='https://placehold.co/1200x675/f1f5f9/64748b?text=Image+Not+Found'">
                    </div>

                    <div class="destination-detail-content">
                        <h1 class="destination-detail-title">{{ $destination->name }}</h1>

                        <div class="destination-detail-description">
                            {!! \App\Support\RichText::render($destination->description) !!}
                        </div>

                        <div class="destination-info-box">
                            <div class="info-item">
                                <span class="info-label">{{ __('Lokasi') }}</span>
                                <span class="info-value">{{ __('Bontang, Kalimantan Timur') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">{{ __('Status') }}</span>
                                <span class="info-value-badge">{{ __('Destinasi Populer') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="detail-sidebar-area">
                <div class="sidebar-card cta-card" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="sidebar-title cta-title">{{ __('Mulai Petualangan Anda') }}</h3>
                    <p class="cta-text">{{ __('Jelajahi keindahan Bontang bersama kami. Dapatkan pengalaman liburan tak terlupakan.') }}</p>
                    <a href="{{ route('packages.index') }}" class="cta-button">
                        <span>{{ __('Lihat Paket Wisata') }}</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>

                <div class="sidebar-card list-card" data-aos="fade-up" data-aos-delay="150">
                    <h3 class="sidebar-title">{{ __('Destinasi Populer Lainnya') }}</h3>
                    <div class="popular-vertical-list">
                        @foreach($popularDestinations as $popular)
                        <a href="{{ route('destinations.show', $popular->slug) }}" class="popular-item-link">
                            <div class="popular-img-box">
                                <img src="{{ asset('storage/' . $popular->image) }}" alt="{{ $popular->name }}" width="80" height="80" loading="lazy" onerror="this.src='https://placehold.co/150x150/f1f5f9/64748b?text=No+Img'">
                            </div>
                            <div class="popular-txt-box">
                                <h4 class="popular-card-name">{{ $popular->name }}</h4>
                                <p class="popular-card-desc">{{ Str::limit($popular->description, 50) }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        @if($relatedDestinations->count() > 0)
        <div class="related-destinations-section" data-aos="fade-up">
            <h2 class="related-section-title">{{ __('Destinasi Terkait') }}</h2>
            <div class="related-custom-grid">
                @foreach($relatedDestinations as $related)
                <div class="related-card-item">
                    <a href="{{ route('destinations.show', $related->slug) }}" class="related-card-link">
                        <div class="related-img-holder">
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" width="400" height="260" loading="lazy" onerror="this.src='https://placehold.co/600x450/f1f5f9/64748b?text=No+Image'">
                            <div class="related-card-overlay">
                                <h4>{{ $related->name }}</h4>
                                <span class="related-link-action">{{ __('Lihat Detail') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="back-action-row" data-aos="fade-up">
            <a href="{{ route('destinations.index') }}" class="btn-back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                <span>{{ __('Kembali ke Daftar Destinasi') }}</span>
            </a>
        </div>
    </div>
</section>

<style>
/* --- Core Section CSS Baseline --- */
.destination-detail-section {
    padding: 60px 24px;
    background: #f8fafc;
    min-height: calc(100vh - 120px);
}

.detail-container {
    max-width: 1200px;
    margin: 0 auto;
    width: 100%;
}

/* --- Breadcrumb Module --- */
.breadcrumb-nav {
    margin-bottom: 28px;
}

.breadcrumb {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin: 0;
    font-size: 14px;
}

.breadcrumb-item a {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "/";
    padding-right: 8px;
    color: #94a3b8;
}

.breadcrumb-item.active {
    color: #64748b;
    font-weight: 500;
}

/* --- Flexible Main Column Layout (Desktop First) --- */
.detail-main-layout {
    display: flex;
    gap: 30px;
    align-items: flex-start;
}

.detail-content-area {
    flex: 0 0 calc(68% - 15px);
    width: calc(68% - 15px);
}

.detail-sidebar-area {
    flex: 0 0 calc(32% - 15px);
    width: calc(32% - 15px);
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* --- Main Card Layout --- */
.destination-detail-card {
    background: #ffffff;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.04);
    border: 1px solid #f1f5f9;
}

.destination-detail-image {
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    background: #e2e8f0;
}

.destination-detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.destination-detail-content {
    padding: 32px;
}

.destination-detail-title {
    font-size: clamp(1.5rem, 3vw, 2rem);
    font-weight: 800;
    color: #1e293b;
    margin: 0 0 16px;
    line-height: 1.3;
}

.destination-detail-description p {
    font-size: 15.5px;
    line-height: 1.8;
    color: #475569;
    margin: 0;
}

/* --- Specification Info Module --- */
.destination-info-box {
    background: #f8fafc;
    border-radius: 16px;
    padding: 20px 24px;
    margin-top: 30px;
    border: 1px solid #f1f5f9;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #e2e8f0;
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 700;
    color: #64748b;
    font-size: 14px;
}

.info-value {
    color: #1e293b;
    font-weight: 600;
    font-size: 14px;
}

.info-value-badge {
    background: #dbeafe;
    color: #1e40af;
    padding: 4px 12px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
}

/* --- Card Base Sidebar --- */
.sidebar-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 10px 25px -10px rgba(15, 23, 42, 0.04);
    border: 1px solid #f1f5f9;
}

.sidebar-title {
    font-size: 16px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #3b82f6;
    display: inline-block;
}

/* --- Popular Module List --- */
.popular-vertical-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.popular-item-link {
    display: flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
    padding: 6px;
    border-radius: 14px;
    transition: background 0.3s, transform 0.3s;
}

.popular-item-link:hover {
    background: #f8fafc;
    transform: translateX(4px);
}

.popular-img-box {
    width: 64px;
    height: 64px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
    background: #e2e8f0;
}

.popular-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.popular-txt-box {
    flex: 1;
}

.popular-card-name {
    font-size: 14px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 4px;
    line-height: 1.4;
}

.popular-card-desc {
    font-size: 12px;
    color: #64748b;
    margin: 0;
    line-height: 1.4;
}

/* --- Premium Widget Call To Action --- */
.cta-card {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    border: none;
}

.cta-title {
    color: #ffffff !important;
    border-bottom-color: rgba(255, 255, 255, 0.3) !important;
}

.cta-text {
    font-size: 14px;
    line-height: 1.6;
    color: #bfdbfe;
    margin: 0 0 20px;
}

.cta-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 14px;
    background: #ffffff;
    color: #2563eb;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 700;
    font-size: 14px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.cta-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

/* --- Related Custom Module --- */
.related-destinations-section {
    margin-top: 50px;
    padding-top: 40px;
    border-top: 1px solid #e2e8f0;
}

.related-section-title {
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 24px;
}

.related-custom-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 24px;
}

.related-card-item {
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
}

.related-card-link {
    display: block;
    text-decoration: none;
}

.related-img-holder {
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 3;
    background: #e2e8f0;
    overflow: hidden;
}

.related-img-holder img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.related-card-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.2) 70%, transparent 100%);
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 20px;
    transition: background 0.3s;
}

.related-card-overlay h4 {
    color: #ffffff;
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 4px;
}

.related-link-action {
    color: #93c5fd;
    font-size: 12px;
    font-weight: 600;
}

/* Desktop Hover Only Rules */
@media (min-width: 769px) {
    .related-card-item:hover img {
        transform: scale(1.06);
    }
    .related-card-overlay {
        opacity: 0.85;
    }
    .related-card-item:hover .related-card-overlay {
        opacity: 1;
        background: linear-gradient(to top, rgba(37, 99, 235, 0.95) 0%, rgba(15, 23, 42, 0.3) 100%);
    }
}

/* --- Back Action Row Layout --- */
.back-action-row {
    text-align: center;
    margin-top: 50px;
}

.btn-back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 28px;
    background: #e2e8f0;
    color: #475569;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s;
}

.btn-back-link:hover {
    background: #cbd5e1;
    color: #1e293b;
}

/* ==========================================================================
   PERBAIKAN TOTAL LAYOUT HP (RESPONSIVE BREAKPOINT)
   ========================================================================== */
@media (max-width: 992px) {
    .destination-detail-section {
        padding: 30px 16px; /* Padding konstan yang ramah space smartphone */
    }

    .detail-main-layout {
        flex-direction: column; /* Ubah grid menyamping menjadi baris vertikal tunggal */
        gap: 20px;
    }

    .detail-content-area,
    .detail-sidebar-area {
        width: 100%;
        flex: 0 0 100%;
    }

    /* SISTEM RE-ORDERING: Pindahkan Box Widget CTA ke Paling Atas di Layar HP */
    .detail-sidebar-area {
        order: 2; /* Taruh sidebar di bawah content utama */
    }

    .cta-card {
        order: -1; /* Trik CSS Order: Memaksa Widget CTA Naik ke Atas Daftar Destinasi Populer */
    }

    .destination-detail-content {
        padding: 20px; /* Perkecil padding kontainer teks di HP */
    }

    .destination-info-box {
        padding: 12px 16px;
        margin-top: 20px;
    }

    /* Atur Grid Relasi Wisata jadi 1 baris kolom penuh */
    .related-custom-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .related-img-holder {
        aspect-ratio: 16 / 10; /* Rasio gambar disesuaikan agar tidak kepanjangan */
    }

    .related-card-overlay {
        opacity: 1 !important; /* Paksa teks destinasi terkait langsung muncul tanpa hover */
    }

    .back-action-row {
        margin-top: 35px;
    }

    .btn-back-link {
        width: 100%; /* Tombol kembali dibuat full-width agar mudah di-tap jempol */
        justify-content: center;
    }
}
</style>

<!-- Schema.org TouristDestination & BreadcrumbList -->
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "TouristDestination",
      "@id": "{{ url()->current() }}#destination",
      "name": "{{ $destination->name }}",
      "description": "{{ strip_tags($destination->description ?? '') }}",
      "image": "{{ asset('storage/' . $destination->image) }}",
      "address": {
        "@@type": "PostalAddress",
        "addressLocality": "Bontang",
        "addressRegion": "Kalimantan Timur",
        "addressCountry": "ID"
      },
      "geo": {
        "@@type": "GeoCoordinates",
        "latitude": 0.1333,
        "longitude": 117.5000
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
          "name": "Destinasi",
          "item": "{{ route('destinations.index') }}"
        },
        {
          "@@type": "ListItem",
          "position": 3,
          "name": "{{ $destination->name }}",
          "item": "{{ url()->current() }}"
        }
      ]
    }
  ]
}
</script>
@endsection
