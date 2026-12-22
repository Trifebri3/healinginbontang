@php
    // Mengambil satu promo yang aktif dan item terkait
    $promo = \App\Models\Promo::with('items')
                ->where('is_active', true)
                ->where('end_date', '>', now())
                ->latest()
                ->first();
@endphp
<style>
    /* --- Promo Section Base --- */
    .promo-section {
        padding: 100px 8%;
        background: radial-gradient(circle at top right, #f8fafc, #e2e8f0);
        overflow: hidden;
    }

    .promo-container {
        max-width: 1300px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 60px;
        align-items: center;
    }

    /* --- Left Content: Banner --- */
    .promo-label {
        display: inline-block;
        padding: 6px 16px;
        background: #3b82f6;
        color: white;
        text-transform: uppercase;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        border-radius: 50px;
        margin-bottom: 25px;
    }

    .promo-title {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
        margin-bottom: 20px;
    }

    .promo-title .highlight {
        color: #3b82f6;
        position: relative;
    }

    .promo-description {
        color: #64748b;
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 40px;
        max-width: 550px;
    }

    /* Timer Style */
    .countdown-wrapper {
        margin-bottom: 45px;
    }

    .countdown-text {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 15px;
        font-size: 0.9rem;
        text-transform: uppercase;
    }

    .timer {
        display: flex;
        gap: 20px;
    }

    .timer-box {
        background: #ffffff;
        padding: 15px;
        min-width: 80px;
        text-align: center;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        border: 1px solid rgba(59, 130, 246, 0.1);
    }

    .timer-box span {
        display: block;
        font-size: 1.8rem;
        font-weight: 800;
        color: #1a4f8b;
    }

    .timer-box small {
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 10px;
    }

    .btn-promo-main {
        display: inline-block;
        padding: 18px 40px;
        background: #1a4f8b;
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 700;
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 15px 30px rgba(26, 79, 139, 0.3);
    }

    .btn-promo-main:hover {
        transform: translateY(-5px);
        background: #1e293b;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.4);
    }

    /* --- Right Content: Ticket Cards --- */
    .promo-cards-stack {
        display: flex;
        flex-direction: column;
        gap: 25px;
        position: relative;
    }

    .ticket-card {
        display: flex;
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.1);
        position: relative;
        border: 1px solid #f1f5f9;
    }

    /* Efek Gerigi Tiket */
    .ticket-side {
        width: 30px;
        background: #1a4f8b;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
    }

    .ticket-side::after {
        content: "";
        position: absolute;
        left: -15px;
        top: 50%;
        transform: translateY(-50%);
        width: 30px;
        height: 30px;
        background: #f8fafc; /* Harus sama dengan bg section */
        border-radius: 50%;
    }

    .ticket-content {
        padding: 30px;
        flex-grow: 1;
    }

    /* Main Ticket Pricing */
    .category {
        font-size: 12px;
        font-weight: 800;
        color: #3b82f6;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: block;
        margin-bottom: 10px;
    }

    .old-price-tag {
        text-decoration: line-through;
        color: #94a3b8;
        font-size: 1.1rem;
        margin-right: 10px;
    }

    .new-price-tag {
        font-size: 2.2rem;
        font-weight: 800;
        color: #0f172a;
    }

    .new-price-tag small {
        font-size: 1rem;
        color: #64748b;
    }

    /* Child Promo Variant */
    .child-promo {
        border: 2px dashed #cbd5e1;
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(10px);
    }

    .child-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .child-badge {
        background: #fef3c7;
        color: #d97706;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
    }

    .discount-percent {
        color: #ef4444;
        font-weight: 800;
        font-size: 1.1rem;
    }

    .child-pricing {
        display: flex;
        align-items: center;
        gap: 20px;
        background: #f8fafc;
        padding: 15px;
        border-radius: 12px;
    }

    .p-item span {
        display: block;
        font-size: 11px;
        color: #64748b;
        text-transform: uppercase;
    }

    .p-item strong {
        color: #1a4f8b;
        font-size: 1.1rem;
    }

    .p-divider {
        width: 1px;
        height: 30px;
        background: #e2e8f0;
    }

    /* --- Responsive --- */
    @media (max-width: 1024px) {
        .promo-container {
            grid-template-columns: 1fr;
            text-align: center;
        }
        .promo-description { margin: 0 auto 40px; }
        .timer { justify-content: center; }
        .promo-cards-stack { max-width: 500px; margin: 0 auto; }
    }

    @media (max-width: 480px) {
        .ticket-card { flex-direction: column; }
        .ticket-side { width: 100%; height: 20px; }
        .ticket-side::after { top: -15px; left: 50%; transform: translateX(-50%); }
    }
</style>


<section class="promo-section" id="promo">
    <div class="promo-container">
        @if($promo)
            <!-- Sisi Kiri: Konten Banner -->
            <div class="promo-banner" data-aos="fade-right">
                <div class="promo-label">{{ $promo->label }}</div>
                <h2 class="promo-title">
                    {!! str_replace('Bontang', '<span class="highlight">Bontang</span>', $promo->title) !!}
                </h2>
                <div class="promo-description">{!! \App\Support\RichText::render($promo->description) !!}</div>

                <div class="countdown-wrapper">
                    <p class="countdown-text">{{ __('Berakhir dalam:') }}</p>
                    <div class="timer" id="promo-timer" data-end="{{ $promo->end_date->format('Y-m-d H:i:s') }}">
                        <div class="timer-box">
                            <span id="days">00</span>
                            <small>{{ __('Hari') }}</small>
                        </div>
                        <div class="timer-box">
                            <span id="hours">00</span>
                            <small>{{ __('Jam') }}</small>
                        </div>
                        <div class="timer-box">
                            <span id="minutes">00</span>
                            <small>{{ __('Menit') }}</small>
                        </div>
                    </div>
                </div>

                <a href="{{ $promo->wa_link }}" class="btn-promo-main">{{ __('Ambil Promo Sekarang') }}</a>
            </div>

            <!-- Sisi Kanan: Tiket-Tiket -->
            <div class="promo-cards-stack" data-aos="fade-left">
                @foreach($promo->items as $item)
                    @if($item->type == 'main')
                        <!-- Desain Tiket Utama -->
                        <div class="ticket-card main-promo">
                            <div class="ticket-side"></div>
                            <div class="ticket-content">
                                <span class="category">{{ $item->category }}</span>
                                <div class="price-stack">
                                    @if($item->old_price)
                                        <span class="old-price-tag">Rp {{ number_format($item->old_price, 0, ',', '.') }}</span>
                                    @endif
                                    <div class="new-price-tag">
                                        Rp {{ number_format($item->new_price, 0, ',', '.') }}<small>/pax</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Desain Tiket Anak / Spesial -->
                        <div class="ticket-card child-promo">
                            <div class="ticket-side" style="background: #3b82f6;"></div>
                            <div class="ticket-content">
                                <div class="child-header">
                                    <span class="child-badge">{{ $item->badge_text }}</span>
                                    <span class="discount-percent">{{ $item->discount_label }}</span>
                                </div>
                                <div style="font-size: 13px; color: #94a3b8; margin-bottom: 12px;">{!! \App\Support\RichText::render($item->short_desc) !!}</div>
<div class="child-pricing">
    @if(!empty($item->pricing_details) && is_iterable($item->pricing_details))
        @foreach($item->pricing_details as $detail)
            <div class="p-item">
                <span>{{ __($detail['label'] ?? 'Harga') }}</span>
                <strong>Rp {{ number_format($detail['price'] ?? 0, 0, ',', '.') }}</strong>
            </div>
            @if(!$loop->last) <div class="p-divider"></div> @endif
        @endforeach
    @else
        <div class="p-item">
            <span>{{ __('Harga tidak tersedia') }}</span>
        </div>
    @endif
</div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <!-- Tampilan jika tidak ada promo -->
            <div style="text-align: center; width: 100%; grid-column: span 2;">
                <p>{{ __('Belum ada promo yang tersedia.') }}</p>
            </div>
        @endif
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const timerElement = document.getElementById('promo-timer');
        if (!timerElement) return;

        const targetDate = new Date(timerElement.getAttribute('data-end')).getTime();

        const countdown = setInterval(function() {
            const now = new Date().getTime();
            const diff = targetDate - now;

            if (diff <= 0) {
                clearInterval(countdown);
                document.getElementById('promo').style.display = 'none'; // Sembunyikan jika waktu habis
                return;
            }

            const d = Math.floor(diff / (1000 * 60 * 60 * 24));
            const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

            document.getElementById('days').innerText = d.toString().padStart(2, '0');
            document.getElementById('hours').innerText = h.toString().padStart(2, '0');
            document.getElementById('minutes').innerText = m.toString().padStart(2, '0');
        }, 1000);
    });
</script>
