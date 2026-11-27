@if($destinations->count() > 0)
<section class="destinations-home-section">
    <div class="container">
        <!-- Section Header -->
        <div class="section-header" data-aos="fade-up">
            <div class="section-header-left">
                <span class="section-badge">Destinasi Unggulan</span>
                <h2 class="section-title">Destinasi <span class="text-blue">Populer</span></h2>
                <p class="section-subtitle">Tempat wisata favorit yang paling banyak dikunjungi wisatawan</p>
            </div>
            <div class="section-header-right">
                <a href="{{ route('destinations.index') }}" class="view-all-link">
                    Lihat Semua Destinasi
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Destinations Grid -->
        <div class="destinations-home-grid">
            @foreach($destinations as $index => $destination)
            <div class="destination-home-card" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                <div class="card-inner">
                    <div class="card-image">
                        <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" loading="lazy">
                        <div class="card-overlay">
                            <a href="{{ route('destinations.show', $destination->slug) }}" class="overlay-link">
                                <span>Lihat Detail</span>
                            </a>
                        </div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">{{ $destination->name }}</h3>
                        <p class="card-description">{{ Str::limit($destination->description, 80) }}</p>
                        <a href="{{ route('destinations.show', $destination->slug) }}" class="card-link">
                            Jelajahi
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
/* --- Destinations Home Section Styles --- */
.destinations-home-section {
    padding: 80px 8%;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
}

.container {
    max-width: 1280px;
    margin: 0 auto;
}

/* Section Header */
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 50px;
    flex-wrap: wrap;
    gap: 20px;
}

.section-badge {
    display: inline-block;
    background: #eff6ff;
    color: #3b82f6;
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 16px;
}

.section-title {
    font-size: 32px;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 12px;
}

.text-blue {
    color: #3b82f6;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.section-subtitle {
    font-size: 15px;
    color: #64748b;
    max-width: 500px;
}

.view-all-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: white;
    color: #3b82f6;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    border-radius: 40px;
    transition: all 0.3s;
    border: 1px solid #e2e8f0;
}

.view-all-link:hover {
    background: #3b82f6;
    color: white;
    gap: 12px;
    border-color: #3b82f6;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
}

/* Destinations Grid */
.destinations-home-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
}

/* Destination Card */
.destination-home-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

.destination-home-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.15);
}

.card-inner {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.card-image {
    position: relative;
    height: 240px;
    overflow: hidden;
}

.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.destination-home-card:hover .card-image img {
    transform: scale(1.08);
}

.card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.9), rgba(37, 99, 235, 0.9));
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s;
}

.destination-home-card:hover .card-overlay {
    opacity: 1;
}

.overlay-link {
    padding: 12px 24px;
    background: white;
    color: #3b82f6;
    text-decoration: none;
    border-radius: 40px;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s;
    transform: translateY(20px);
    transition: all 0.3s;
}

.destination-home-card:hover .overlay-link {
    transform: translateY(0);
}

.overlay-link:hover {
    background: #1e293b;
    color: white;
}

.card-content {
    padding: 24px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.card-title {
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 12px;
    line-height: 1.4;
}

.card-description {
    font-size: 14px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 20px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.card-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: #3b82f6;
    font-weight: 600;
    font-size: 13px;
    transition: all 0.3s;
    margin-top: auto;
}

.card-link:hover {
    gap: 12px;
    color: #2563eb;
}

.card-link svg {
    transition: transform 0.3s;
}

.card-link:hover svg {
    transform: translateX(4px);
}

/* Responsive Design */
@media (max-width: 1024px) {
    .destinations-home-section {
        padding: 60px 6%;
    }

    .section-title {
        font-size: 28px;
    }

    .destinations-home-grid {
        gap: 25px;
    }
}

@media (max-width: 768px) {
    .destinations-home-section {
        padding: 50px 5%;
    }

    .section-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .section-title {
        font-size: 26px;
    }

    .section-subtitle {
        font-size: 14px;
    }

    .view-all-link {
        width: 100%;
        justify-content: center;
    }

    .destinations-home-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .card-image {
        height: 200px;
    }

    .card-title {
        font-size: 16px;
    }

    .card-description {
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .destinations-home-section {
        padding: 40px 4%;
    }

    .section-title {
        font-size: 24px;
    }

    .section-badge {
        font-size: 11px;
    }

    .card-image {
        height: 180px;
    }

    .card-content {
        padding: 18px;
    }
}

/* Animation Delay Classes */
[data-aos="fade-up"] {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}

[data-aos="fade-up"].aos-animate {
    opacity: 1;
    transform: translateY(0);
}
</style>

@if(isset($aosEnabled) && $aosEnabled === false)
@else
<script>
document.addEventListener('DOMContentLoaded', function() {
    // AOS-like animation
    const animateElements = document.querySelectorAll('[data-aos="fade-up"]');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('aos-animate');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    animateElements.forEach(el => observer.observe(el));
});
</script>
@endif
@else
<!-- Empty state jika tidak ada destinasi -->
<section class="destinations-home-section">
    <div class="container">
        <div class="empty-destinations">
            <div class="empty-icon"></div>
            <h3 class="empty-title">Belum Ada Destinasi</h3>
            <p class="empty-text">Destinasi wisata akan segera ditambahkan. Pantau terus website kami.</p>
        </div>
    </div>
</section>

<style>
.empty-destinations {
    text-align: center;
    padding: 60px 20px;
    background: linear-gradient(135deg, #f8fafc, #ffffff);
    border-radius: 24px;
}

.empty-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 24px;
    background: linear-gradient(135deg, #e2e8f0, #f1f5f9);
    border-radius: 50%;
    position: relative;
}

.empty-icon::before {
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

.empty-title {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 12px;
}

.empty-text {
    color: #64748b;
    font-size: 14px;
}
</style>
@endif
