@extends('public.layouts.app')

@section('title', $item->title . ' - Rekomendasi ' . ucfirst($item->category) . ' Bontang | Healing in Bontang')
@section('meta_description', Str::limit(strip_tags($item->short_description), 155))

@section('content')
<article class="rekom-detail-section" style="padding: 40px 8% 70px; background: #f8fafc; min-height: 85vh;">
    <div style="max-width: 960px; margin: 0 auto;">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 0.85rem; color: #64748b; margin-bottom: 24px;">
            <a href="{{ url('/') }}" style="color: #64748b; text-decoration: none;">{{ __('Home') }}</a>
            <span>/</span>
            <a href="{{ route('recommendations.index') }}" style="color: #64748b; text-decoration: none;">{{ __('Rekomendasi') }}</a>
            <span>/</span>
            <a href="{{ route('recommendations.index', ['category' => $item->category]) }}" style="color: #64748b; text-decoration: none; text-transform: capitalize;">{{ $item->category }}</a>
            <span>/</span>
            <span style="color: #0284c7; font-weight: 700;">{{ $item->title }}</span>
        </nav>

        {{-- Main Container Card --}}
        <div style="background: #ffffff; border-radius: 20px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05); margin-bottom: 40px;">
            {{-- Hero Image --}}
            <div style="position: relative; width: 100%; height: clamp(240px, 40vw, 420px); background: #0f172a; overflow: hidden;">
                <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/kapal.jpg') }}" alt="{{ $item->title }}" style="width: 100%; height: 100%; object-fit: cover;" fetchpriority="high">
                <div style="position: absolute; inset: 0; background: linear-gradient(180deg, transparent 40%, rgba(15, 23, 42, 0.85) 100%);"></div>
                <div style="position: absolute; bottom: 20px; left: 24px; right: 24px; color: #ffffff;">
                    @if($item->badge)
                        <span style="display: inline-block; background: #0284c7; color: #ffffff; font-size: 0.75rem; font-weight: 800; padding: 4px 12px; border-radius: 50px; text-transform: uppercase; margin-bottom: 8px;">
                            {{ $item->badge }}
                        </span>
                    @endif
                    <h1 style="font-family: 'Inter', sans-serif; font-size: clamp(1.5rem, 3.2vw, 2.3rem); font-weight: 800; line-height: 1.25; margin: 0; color: #ffffff;">
                        {{ $item->title }}
                    </h1>
                </div>
            </div>

            {{-- Body Content --}}
            <div style="padding: 28px;">
                {{-- Quick Info Badges Row --}}
                <div style="display: flex; flex-wrap: wrap; gap: 14px; padding-bottom: 20px; margin-bottom: 24px; border-bottom: 1px solid #f1f5f9; font-size: 0.86rem; color: #475569;">
                    @if($item->location)
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span><strong>{{ __('Lokasi:') }}</strong> {{ $item->location }}</span>
                        </div>
                    @endif

                    @if($item->price_range)
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                            <span><strong>{{ __('Estimasi Biaya:') }}</strong> {{ $item->price_range }}</span>
                        </div>
                    @endif

                    <div style="display: flex; align-items: center; gap: 6px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        <span><strong>{{ __('Kategori:') }}</strong> {{ ucfirst($item->category) }}</span>
                    </div>
                </div>

                {{-- Short Intro --}}
                <div style="background: #f0f9ff; border-left: 4px solid #0284c7; padding: 14px 18px; border-radius: 8px; margin-bottom: 24px; font-size: 0.95rem; color: #0369a1; line-height: 1.6;">
                    {!! \App\Support\RichText::render($item->short_description) !!}
                </div>

                {{-- Full Description / Content --}}
                <div class="rich-render-box" style="font-size: 0.96rem; line-height: 1.75; color: #334155; margin-bottom: 30px;">
                    @if($item->content)
                        {!! \App\Support\RichText::render($item->content) !!}
                    @else
                        {!! \App\Support\RichText::render($item->short_description) !!}
                    @endif
                </div>

                {{-- CTA Box WhatsApp --}}
                <div style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border: 1.5px solid #86efac; border-radius: 16px; padding: 22px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;">
                    <div>
                        <h2 style="font-size: 1.1rem; font-weight: 800; color: #166534; margin: 0 0 4px;">
                            {{ __('Ingin Rekomendasi Lebih Lengkap?') }}
                        </h2>
                        <p style="font-size: 0.85rem; color: #15803d; margin: 0;">
                            {{ __('Tanyakan langsung pada tim Healing in Bontang untuk rekomendasi rute, reservasi, dan tips lokal terbaik.') }}
                        </p>
                    </div>
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Healing In Bontang, saya tertarik dengan rekomendasi ' . $item->title . '. Boleh minta info lebih detail?') }}" target="_blank" rel="noopener" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #16a34a; color: #ffffff; border-radius: 12px; font-weight: 700; font-size: 0.9rem; text-decoration: none; box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25); transition: background 0.2s;">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.171c1.567.93 3.107 1.403 4.803 1.405 5.311 0 9.634-4.323 9.637-9.635.001-2.574-1.003-4.993-2.827-6.816-1.824-1.824-4.242-2.827-6.814-2.828-5.313 0-9.637 4.324-9.639 9.636-.001 1.77.475 3.493 1.378 5.027l-.992 3.621 3.714-.974zm11.235-7.147c-.302-.151-1.787-.882-2.063-.982-.277-.1-.478-.151-.68.151-.202.302-.782.982-.958 1.183-.176.201-.352.226-.654.076-.302-.151-1.274-.469-2.426-1.496-.897-.8-1.502-1.788-1.678-2.089-.176-.302-.019-.465.132-.615.136-.135.302-.352.453-.529.151-.176.201-.302.302-.503.101-.201.05-.377-.026-.528-.075-.151-.68-1.634-.932-2.237-.245-.588-.495-.508-.68-.517-.175-.008-.377-.01-.578-.01-.201 0-.528.075-.805.377-.277.301-1.057 1.031-1.057 2.515 0 1.485 1.082 2.918 1.232 3.119.151.201 2.13 3.253 5.16 4.561.721.311 1.282.497 1.719.637.724.232 1.384.2 1.905.122.58-.087 1.787-.73 2.039-1.433.252-.704.252-1.308.176-1.433-.075-.126-.277-.201-.579-.352z"/></svg>
                        <span>{{ __('Tanya via WhatsApp') }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Related Recommendations --}}
        @if($related->count() > 0)
            <div>
                <h3 style="font-family: 'Inter', sans-serif; font-size: 1.25rem; font-weight: 800; color: #0f172a; margin-bottom: 18px;">
                    {{ __('Rekomendasi Lainnya di Kategori Ini') }}
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px;">
                    @foreach($related as $rel)
                        <a href="{{ route('recommendations.show', $rel->slug) }}" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; text-decoration: none; display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s;">
                            <div style="width: 100%; height: 140px; background: #e2e8f0; overflow: hidden;">
                                <img src="{{ $rel->image ? asset('storage/' . $rel->image) : asset('images/kapal.jpg') }}" alt="{{ $rel->title }}" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy">
                            </div>
                            <div style="padding: 14px;">
                                <span style="font-size: 0.68rem; font-weight: 800; color: #0284c7; text-transform: uppercase;">{{ $rel->badge }}</span>
                                <h4 style="font-size: 0.95rem; font-weight: 800; color: #0f172a; margin: 4px 0 6px;">{{ $rel->title }}</h4>
                                <p style="font-size: 0.78rem; color: #64748b; line-height: 1.4; margin: 0;">{{ Str::limit($rel->short_description, 80) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</article>
@endsection
