@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper" style="max-width: 1100px; margin: 0 auto;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0;">Manajemen Armada Kapal</h2>
            <p style="color: #64748b; font-size: 0.9rem; margin: 4px 0 0;">Kelola kapal wisata, kapasitas, harga charter, spesifikasi, fasilitas, dan standar keselamatan yang tampil langsung di beranda.</p>
        </div>
        <a href="{{ route('admin.fleets.create') }}" style="display: inline-flex; align-items: center; gap: 6px; background: #0284c7; color: #ffffff; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.88rem; text-decoration: none;">
            + Tambah Armada
        </a>
    </div>

    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #10b981; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; color: #065f46; font-size: 0.9rem; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    @php
        $totalFleetClicks = $fleets->sum('booking_clicks');
        $topFleet = $fleets->sortByDesc('booking_clicks')->first();
    @endphp
    @include('admin.partials.content_stats_bar', ['cards' => [
        ['label' => 'Total Armada', 'value' => number_format($fleets->count()), 'sub' => 'Kapal terdaftar', 'color' => '#0284c7'],
        ['label' => 'Total Klik Booking WA', 'value' => number_format($totalFleetClicks), 'sub' => 'Minat charter kapal', 'color' => '#10b981'],
        ['label' => 'Armada Paling Favorit', 'value' => $topFleet->name ?? '-', 'sub' => $topFleet ? number_format($topFleet->booking_clicks) . ' klik WA' : 'Belum ada data', 'color' => '#f59e0b', 'highlight' => true, 'small_value' => true],
    ]])

    <div style="background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; overflow-x: auto; box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);">
        <table style="width: 100%; border-collapse: collapse; min-width: 720px;">
            <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <tr>
                    <th style="padding: 14px 18px; text-align: left; font-size: 0.78rem; color: #475569; text-transform: uppercase;">Kapal</th>
                    <th style="padding: 14px 18px; text-align: left; font-size: 0.78rem; color: #475569; text-transform: uppercase;">Kapasitas</th>
                    <th style="padding: 14px 18px; text-align: left; font-size: 0.78rem; color: #475569; text-transform: uppercase;">Harga Charter</th>
                    <th style="padding: 14px 18px; text-align: center; font-size: 0.78rem; color: #475569; text-transform: uppercase;">Klik WA</th>
                    <th style="padding: 14px 18px; text-align: center; font-size: 0.78rem; color: #475569; text-transform: uppercase;">Urutan</th>
                    <th style="padding: 14px 18px; text-align: center; font-size: 0.78rem; color: #475569; text-transform: uppercase;">Status</th>
                    <th style="padding: 14px 18px; text-align: center; font-size: 0.78rem; color: #475569; text-transform: uppercase;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fleets as $fleet)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 18px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="{{ $fleet->image ? asset('storage/' . $fleet->image) : asset('images/kapal.jpg') }}" alt="{{ $fleet->name }}" style="width: 68px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div>
                                    <div style="font-weight: 700; color: #0f172a; font-size: 0.92rem;">{{ $fleet->name }}</div>
                                    <div style="font-size: 0.78rem; color: #64748b;">{{ $fleet->badge }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 14px 18px; font-size: 0.86rem; color: #334155;">{{ $fleet->capacity ?? '-' }}</td>
                        <td style="padding: 14px 18px; font-size: 0.86rem; font-weight: 700; color: #047857;">{{ $fleet->charter_price_text ?? '-' }}</td>
                        <td style="padding: 14px 18px; text-align: center;">
                            <span style="display:inline-block;padding:4px 9px;border-radius:99px;background:#ecfdf5;color:#047857;font-weight:800;font-size:0.78rem;">{{ number_format($fleet->booking_clicks ?? 0) }}</span>
                        </td>
                        <td style="padding: 14px 18px; text-align: center; font-size: 0.86rem; color: #475569;">{{ $fleet->order }}</td>
                        <td style="padding: 14px 18px; text-align: center;">
                            <span style="display: inline-block; padding: 4px 10px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; {{ $fleet->is_active ? 'background: #dcfce7; color: #15803d;' : 'background: #fee2e2; color: #b91c1c;' }}">
                                {{ $fleet->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td style="padding: 14px 18px; text-align: center;">
                            <div style="display: inline-flex; gap: 6px;">
                                <a href="{{ route('admin.fleets.edit', $fleet->id) }}" style="padding: 6px 12px; background: #e0f2fe; color: #0284c7; border-radius: 6px; font-size: 0.8rem; font-weight: 700; text-decoration: none;">Edit</a>
                                <form action="{{ route('admin.fleets.destroy', $fleet->id) }}" method="POST" onsubmit="return confirm('Hapus armada ini?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="padding: 6px 12px; background: #fee2e2; color: #b91c1c; border: none; border-radius: 6px; font-size: 0.8rem; font-weight: 700; cursor: pointer;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 36px; text-align: center; color: #64748b;">Belum ada data armada kapal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
