@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    {{-- Header Section --}}
    <div class="header-section" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div class="header-left">
            <h2 class="title" style="font-size: 1.6rem; font-weight: 800; color: #0f172a; margin: 0 0 4px;">Rekomendasi Terbaik</h2>
            <p class="subtitle" style="color: #64748b; font-size: 0.9rem; margin: 0;">Kelola referensi Penginapan, Kuliner, dan Oleh-Oleh khas Kota Bontang.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.recommendations.create') }}" class="btn-primary" style="display: inline-flex; align-items: center; gap: 6px; background: #0284c7; color: #ffffff; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.88rem; text-decoration: none;">
                <span>+</span> Tambah Rekomendasi
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #10b981; border-radius: 10px; padding: 14px 18px; margin-bottom: 22px; color: #065f46; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Section Toggle & Visibility Control Card --}}
    <div class="custom-card shadow-sm" style="background: #ffffff; border-radius: 14px; border: 1.5px solid {{ $setting->is_active ? '#bbf7d0' : '#fecaca' }}; padding: 20px; margin-bottom: 26px;">
        <form action="{{ route('admin.recommendations.setting') }}" method="POST" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;">
            @csrf
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                    <span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: {{ $setting->is_active ? '#16a34a' : '#dc2626' }};"></span>
                    <h3 style="margin: 0; font-size: 1.05rem; font-weight: 800; color: #0f172a;">
                        Status Section & Menu Rekomendasi:
                        <span style="color: {{ $setting->is_active ? '#16a34a' : '#dc2626' }};">
                            {{ $setting->is_active ? 'AKTIF (Tampil di Website & Navbar)' : 'NONAKTIF (Hilang dari Beranda & Menu)' }}
                        </span>
                    </h3>
                </div>
                <p style="margin: 0; font-size: 0.84rem; color: #64748b;">
                    Jika dinonaktifkan, seluruh section rekomendasi serta tombol link di menu navigasi Header & Footer akan otomatis disembunyikan.
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 14px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.9rem; font-weight: 700; color: #1e293b;">
                    <input type="checkbox" name="is_active" value="1" {{ $setting->is_active ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: #0284c7; cursor: pointer;">
                    Aktifkan Section
                </label>
                <button type="submit" style="background: #0f172a; color: #ffffff; border: none; padding: 8px 16px; border-radius: 8px; font-size: 0.84rem; font-weight: 700; cursor: pointer;">
                    Simpan Status
                </button>
            </div>
        </form>
    </div>

    {{-- Filter by Category --}}
    <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px;">
        <a href="{{ route('admin.recommendations.index') }}" style="padding: 6px 14px; border-radius: 8px; font-size: 0.82rem; font-weight: 700; text-decoration: none; {{ !request('category') ? 'background: #0284c7; color: #ffffff;' : 'background: #e2e8f0; color: #475569;' }}">
            Semua ({{ \App\Models\Recommendation::count() }})
        </a>
        <a href="{{ route('admin.recommendations.index', ['category' => 'penginapan']) }}" style="padding: 6px 14px; border-radius: 8px; font-size: 0.82rem; font-weight: 700; text-decoration: none; {{ request('category') == 'penginapan' ? 'background: #0284c7; color: #ffffff;' : 'background: #e2e8f0; color: #475569;' }}">
            Penginapan ({{ \App\Models\Recommendation::where('category', 'penginapan')->count() }})
        </a>
        <a href="{{ route('admin.recommendations.index', ['category' => 'kuliner']) }}" style="padding: 6px 14px; border-radius: 8px; font-size: 0.82rem; font-weight: 700; text-decoration: none; {{ request('category') == 'kuliner' ? 'background: #0284c7; color: #ffffff;' : 'background: #e2e8f0; color: #475569;' }}">
            Kuliner ({{ \App\Models\Recommendation::where('category', 'kuliner')->count() }})
        </a>
        <a href="{{ route('admin.recommendations.index', ['category' => 'oleh-oleh']) }}" style="padding: 6px 14px; border-radius: 8px; font-size: 0.82rem; font-weight: 700; text-decoration: none; {{ request('category') == 'oleh-oleh' ? 'background: #0284c7; color: #ffffff;' : 'background: #e2e8f0; color: #475569;' }}">
            Oleh-Oleh ({{ \App\Models\Recommendation::where('category', 'oleh-oleh')->count() }})
        </a>
    </div>

    @php
        $totalRekomViews = \App\Models\Recommendation::sum('views');
        $totalRekomClicks = \App\Models\Recommendation::sum('booking_clicks');
        $topRekom = \App\Models\Recommendation::orderByRaw('(booking_clicks * 3 + views) DESC')->first();
    @endphp
    @include('admin.partials.content_stats_bar', ['cards' => [
        ['label' => 'Total Dilihat (Views)', 'value' => number_format($totalRekomViews), 'sub' => 'Semua rekomendasi', 'color' => '#0284c7'],
        ['label' => 'Klik Tanya WA', 'value' => number_format($totalRekomClicks), 'sub' => 'Interaksi pengunjung', 'color' => '#10b981'],
        ['label' => 'Rekomendasi Favorit', 'value' => $topRekom->title ?? '-', 'sub' => $topRekom ? number_format($topRekom->views) . ' views • ' . number_format($topRekom->booking_clicks) . ' klik WA' : 'Belum ada data', 'color' => '#f59e0b', 'highlight' => true, 'small_value' => true],
    ]])

    {{-- Data Table --}}
    <div class="custom-card shadow-sm" style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; overflow: hidden;">
        <div class="table-responsive">
            <table class="custom-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.88rem;">
                <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #475569; font-weight: 700;">
                    <tr>
                        <th style="padding: 14px 18px; width: 60px;">No</th>
                        <th style="padding: 14px 18px;">Rekomendasi</th>
                        <th style="padding: 14px 18px; width: 130px;">Kategori</th>
                        <th style="padding: 14px 18px;">Lokasi / Estimasi</th>
                        <th style="padding: 14px 18px; width: 115px;">Statistik</th>
                        <th style="padding: 14px 18px; width: 90px; text-align: center;">Status</th>
                        <th style="padding: 14px 18px; width: 140px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recommendations as $index => $item)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 18px; color: #64748b;">{{ $recommendations->firstItem() + $index }}</td>
                        <td style="padding: 14px 18px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/kapal.jpg') }}" alt="{{ $item->title }}" style="width: 50px; height: 40px; border-radius: 8px; object-fit: cover; background: #e2e8f0;">
                                <div>
                                    <strong style="color: #0f172a; font-size: 0.92rem; display: block;">{{ $item->title }}</strong>
                                    <span style="font-size: 0.75rem; color: #0284c7; font-weight: 600;">{{ $item->badge }}</span>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 14px 18px;">
                            <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; {{ $item->category == 'penginapan' ? 'background: #e0f2fe; color: #0369a1;' : ($item->category == 'kuliner' ? 'background: #fef3c7; color: #92400e;' : 'background: #f3e8ff; color: #6b21a8;') }}">
                                {{ $item->category }}
                            </span>
                        </td>
                        <td style="padding: 14px 18px; color: #475569; font-size: 0.82rem;">
                            <div>{{ $item->location ?? '-' }}</div>
                            <small style="color: #16a34a; font-weight: 600;">{{ $item->price_range ?? '' }}</small>
                        </td>
                        <td style="padding: 14px 18px; font-size: 0.78rem; white-space: nowrap;">
                            <div style="font-weight: 800; color: #0369a1;">{{ number_format($item->views ?? 0) }} views</div>
                            <div style="font-weight: 700; color: #047857;">{{ number_format($item->booking_clicks ?? 0) }} klik WA</div>
                        </td>
                        <td style="padding: 14px 18px; text-align: center;">
                            <form action="{{ route('admin.recommendations.toggle', $item->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" style="display: inline-block; padding: 4px 10px; border: none; border-radius: 50px; font-size: 0.75rem; font-weight: 700; cursor: pointer; {{ $item->is_active ? 'background: #dcfce7; color: #15803d;' : 'background: #fee2e2; color: #b91c1c;' }}" title="Klik untuk ubah status">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td style="padding: 14px 18px; text-align: center;">
                            <div style="display: inline-flex; gap: 6px;">
                                <a href="{{ route('recommendations.show', $item->slug) }}" target="_blank" style="padding: 5px 9px; background: #f1f5f9; color: #0369a1; border-radius: 6px; font-size: 0.78rem; text-decoration: none; font-weight: 600;" title="Lihat di Web">
                                    Web
                                </a>
                                <a href="{{ route('admin.recommendations.edit', $item->id) }}" style="padding: 5px 9px; background: #e0f2fe; color: #0284c7; border-radius: 6px; font-size: 0.78rem; text-decoration: none; font-weight: 700;">
                                    Edit
                                </a>
                                <form action="{{ route('admin.recommendations.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus rekomendasi ini?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="padding: 5px 9px; background: #fee2e2; color: #ef4444; border: none; border-radius: 6px; font-size: 0.78rem; font-weight: 700; cursor: pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding: 30px; text-align: center; color: #94a3b8;">
                            Belum ada data rekomendasi. Silakan klik tombol "Tambah Rekomendasi".
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($recommendations->hasPages())
        <div style="padding: 16px; border-top: 1px solid #e2e8f0;">
            {{ $recommendations->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
