@extends('public.layouts.app')

@section('title', __('Rekomendasi Penginapan, Kuliner & Oleh-Oleh Bontang') . ' | Healing in Bontang')
@section('meta_description', __('Panduan referensi penginapan nyaman, kuliner legendaris khas Bontang, dan pusat oleh-oleh terbaik di Kota Bontang.'))

@section('content')
<section class="rekom-page-section" style="padding: 40px 8% 60px; background: #f8fafc; min-height: 80vh;">
    <div style="max-width: 1100px; margin: 0 auto;">
        {{-- Breadcrumb --}}
        <div style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: #64748b; margin-bottom: 20px;">
            <a href="{{ url('/') }}" style="color: #64748b; text-decoration: none;">{{ __('Home') }}</a>
            <span>/</span>
            <span style="color: #0284c7; font-weight: 700;">{{ __('Rekomendasi Bontang') }}</span>
        </div>

        {{-- Page Header --}}
        <div style="text-align: center; margin-bottom: 30px;">
            <span style="display: inline-block; font-size: 0.75rem; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase; color: #0284c7; margin-bottom: 6px;">
                {{ $setting->badge ?? __('Pusat Informasi Bontang') }}
            </span>
            <h1 style="font-family: 'Inter', sans-serif; font-size: clamp(1.6rem, 3vw, 2.4rem); font-weight: 800; color: #0f172a; margin: 0 0 10px; letter-spacing: -0.4px;">
                {{ $setting->title ?? __('Rekomendasi Terbaik di Kota Bontang') }}
            </h1>
            <p style="color: #64748b; font-size: 0.95rem; max-width: 650px; margin: 0 auto; line-height: 1.5;">
                {{ $setting->subtitle ?? __('Temukan referensi penginapan nyaman, kuliner khas lezat, dan sentra oleh-oleh untuk melengkapi liburan Anda.') }}
            </p>
        </div>

        {{-- Filter & Search Bar --}}
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 14px; margin-bottom: 30px; background: #ffffff; padding: 14px 18px; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);">
            {{-- Category Buttons --}}
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <a href="{{ route('recommendations.index') }}" style="padding: 7px 16px; border-radius: 50px; font-size: 0.82rem; font-weight: 700; text-decoration: none; transition: 0.2s; {{ $activeCategory == 'all' ? 'background: #0284c7; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                    {{ __('Semua') }}
                </a>
                <a href="{{ route('recommendations.index', ['category' => 'penginapan']) }}" style="padding: 7px 16px; border-radius: 50px; font-size: 0.82rem; font-weight: 700; text-decoration: none; transition: 0.2s; {{ $activeCategory == 'penginapan' ? 'background: #0284c7; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                    {{ __('Penginapan') }}
                </a>
                <a href="{{ route('recommendations.index', ['category' => 'kuliner']) }}" style="padding: 7px 16px; border-radius: 50px; font-size: 0.82rem; font-weight: 700; text-decoration: none; transition: 0.2s; {{ $activeCategory == 'kuliner' ? 'background: #0284c7; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                    {{ __('Kuliner') }}
                </a>
                <a href="{{ route('recommendations.index', ['category' => 'oleh-oleh']) }}" style="padding: 7px 16px; border-radius: 50px; font-size: 0.82rem; font-weight: 700; text-decoration: none; transition: 0.2s; {{ $activeCategory == 'oleh-oleh' ? 'background: #0284c7; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                    {{ __('Oleh-Oleh') }}
                </a>
            </div>

            {{-- Search Form --}}
            <form action="{{ route('recommendations.index') }}" method="GET" style="display: flex; gap: 6px; width: 100%; max-width: 320px;">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Cari nama, lokasi...') }}" style="flex: 1; padding: 8px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 0.85rem; outline: none;">
                <button type="submit" style="padding: 8px 16px; background: #0284c7; color: #ffffff; border: none; border-radius: 10px; font-size: 0.85rem; font-weight: 700; cursor: pointer;">
                    {{ __('Cari') }}
                </button>
            </form>
        </div>

        {{-- Grid Recommendations --}}
        @if($recommendations->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; margin-bottom: 35px;">
                @foreach($recommendations as $item)
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04); transition: transform 0.2s, box-shadow 0.2s;">
                        <a href="{{ route('recommendations.show', $item->slug) }}" style="position: relative; width: 100%; height: 180px; overflow: hidden; background: #e2e8f0; display: block;">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/kapal.jpg') }}" alt="{{ $item->title }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;" loading="lazy">
                            @if($item->badge)
                                <span style="position: absolute; top: 12px; left: 12px; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(4px); color: #ffffff; font-size: 0.72rem; font-weight: 700; padding: 4px 10px; border-radius: 6px;">
                                    {{ $item->badge }}
                                </span>
                            @endif
                            <span style="position: absolute; bottom: 10px; right: 10px; background: #0284c7; color: #ffffff; font-size: 0.68rem; font-weight: 800; padding: 3px 8px; border-radius: 4px; text-transform: uppercase;">
                                {{ ucfirst($item->category) }}
                            </span>
                        </a>

                        <div style="padding: 16px; display: flex; flex-direction: column; flex: 1;">
                            <h2 style="font-family: 'Inter', sans-serif; font-size: 1.1rem; font-weight: 800; margin: 0 0 6px; line-height: 1.35; color: #0f172a;">
                                {{ $item->title }}
                            </h2>
                            @if(!empty($item->price_range))
                                <div style="display: inline-flex; align-self: flex-start; background: #f0f9ff; border: 1px solid #bae6fd; color: #0369a1; font-size: 0.78rem; font-weight: 800; padding: 3px 9px; border-radius: 6px; margin-bottom: 8px;">
                                    {{ $item->price_range }}
                                </div>
                            @endif
                            <p style="font-size: 0.82rem; color: #475569; line-height: 1.48; margin: 0 0 8px; flex: 1;">
                                {{ $item->short_description }}
                            </p>
                            @if(!empty($item->content))
                                <p style="font-size: 0.78rem; color: #64748b; line-height: 1.45; margin: 0 0 10px;">
                                    {{ strip_tags($item->content) }}
                                </p>
                            @endif

                            @if($item->location)
                                <div style="display: flex; align-items: center; gap: 5px; font-size: 0.76rem; color: #0284c7; font-weight: 600; margin-bottom: 14px;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    <span>{{ $item->location }}</span>
                                </div>
                            @endif

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: auto;">
                                <a href="{{ route('recommendations.show', $item->slug) }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 5px; padding: 9px 12px; background: #f8fafc; color: #0369a1; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 0.8rem; font-weight: 700; text-decoration: none; transition: 0.2s;">
                                    <span>{{ __('Lihat Detail') }}</span>
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </a>
                                @php
                                    $heroSetting = \App\Models\HeroSetting::first();
                                    $waNumber = $heroSetting && !empty($heroSetting->wa_link) ? preg_replace('/[^0-9]/', '', $heroSetting->wa_link) : '6281252118668';
                                @endphp
                                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Healing In Bontang, info lebih detail rekomendasi ' . $item->title . ' yuk') }}" target="_blank" rel="noopener" style="display: inline-flex; align-items: center; justify-content: center; gap: 5px; padding: 9px 12px; background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; border-radius: 10px; font-size: 0.8rem; font-weight: 700; text-decoration: none; transition: 0.2s;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-11.7 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                                    <span>{{ __('Tanya WA') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div style="margin-top: 20px;">
                {{ $recommendations->withQueryString()->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 60px 20px; background: #ffffff; border-radius: 18px; border: 1px dashed #cbd5e1;">
                <p style="color: #64748b; font-size: 1rem; margin-bottom: 14px;">{{ __('Tidak ada rekomendasi yang sesuai dengan pencarian Anda.') }}</p>
                <a href="{{ route('recommendations.index') }}" style="display: inline-block; padding: 8px 20px; background: #0284c7; color: #ffffff; border-radius: 8px; font-size: 0.85rem; font-weight: 700; text-decoration: none;">
                    {{ __('Reset Filter') }}
                </a>
            </div>
        @endif
    </div>
</section>
@endsection
