@extends('layouts.admin') {{-- Pastikan path ini benar --}}

@section('admin_content') {{-- Harus sama dengan @yield di layout --}}
<style>
    /* --- Admin Global & Table Styling --- */
    .admin-container {
        padding: 40px 5%;
        background: #f8fafc;
        min-height: 100vh;
        font-family: 'Inter', system-ui, sans-serif;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .admin-title {
        font-size: 1.8rem;
        font-weight: 800;
        color: #0f172a;
    }

    /* Button Styling */
    .btn-add {
        padding: 12px 24px;
        background: #1a4f8b;
        color: white;
        text-decoration: none;
        border-radius: 12px;
        font-weight: 700;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add:hover {
        background: #3b82f6;
        transform: translateY(-2px);
    }

    /* Table Card */
    .table-wrapper {
        background: white;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        border: 1px solid #f1f5f9;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    thead th {
        padding: 15px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        border-bottom: 1px solid #f1f5f9;
    }

    tbody td {
        padding: 20px 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc;
        color: #334155;
        font-size: 0.95rem;
    }

    /* Image Preview in Table */
    .ad-img-preview {
        width: 120px;
        height: 70px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }

    /* Status Badge */
    .badge {
        padding: 6px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .badge-success { background: #dcfce7; color: #166534; }
    .badge-danger { background: #fee2e2; color: #991b1b; }

    /* Action Buttons */
    .action-btns {
        display: flex;
        gap: 10px;
    }

    .btn-edit {
        color: #3b82f6;
        background: #eff6ff;
        padding: 8px;
        border-radius: 8px;
        transition: 0.2s;
    }

    .btn-delete {
        color: #ef4444;
        background: #fef2f2;
        padding: 8px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
    }

    .btn-edit:hover { background: #3b82f6; color: white; }
    .btn-delete:hover { background: #ef4444; color: white; }

</style>

<div class="admin-container">
    <div class="admin-header">
        <h1 class="admin-title">Management Iklan & Banner</h1>
        <a href="{{ route('admin.ads.create') }}" class="btn-add">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Iklan Baru
        </a>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul Iklan</th>
                    <th>Posisi</th>
                    <th>Status</th>
                    <th>Masa Aktif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ads as $ad)
                <tr>
                    <td>
                        <img src="{{ asset('storage/' . $ad->image) }}" class="ad-img-preview" alt="Ad">
                    </td>
                    <td>
                        <strong>{{ $ad->title }}</strong><br>
                        <small style="color: #94a3b8">{{ $ad->link ?? 'No Link' }}</small>
                    </td>
                    <td>
                        <span style="text-transform: capitalize">{{ str_replace('_', ' ', $ad->position) }}</span>
                    </td>
                    <td>
                        @if($ad->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Non-Aktif</span>
                        @endif
                    </td>
                    <td>
                        <small>
                            S: {{ $ad->start_date ? $ad->start_date->format('d/m/y') : '-' }}<br>
                            E: {{ $ad->end_date ? $ad->end_date->format('d/m/y') : 'Selamanya' }}
                        </small>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('admin.ads.edit', $ad->id) }}" class="btn-edit" title="Edit">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('admin.ads.destroy', $ad->id) }}" method="POST" onsubmit="return confirm('Hapus iklan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete" title="Hapus">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
