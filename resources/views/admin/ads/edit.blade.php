@extends('layouts.admin') {{-- Pastikan path ini benar --}}

@section('admin_content') {{-- Harus sama dengan @yield di layout --}}

<style>
    .form-container {
        max-width: 700px;
        margin: 40px auto;
        background: white;
        padding: 40px;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        font-family: 'Inter', sans-serif;
    }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: 700; margin-bottom: 8px; color: #1e293b; }

    .form-group input,
    .form-group select {
        width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 1rem;
    }

    /* Image Preview Styling */
    .current-image-wrapper {
        margin-bottom: 15px;
        padding: 15px;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px dashed #cbd5e1;
        text-align: center;
    }

    .current-image-wrapper img {
        max-width: 100%;
        max-height: 200px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .btn-update {
        width: 100%; padding: 15px; background: #3b82f6; color: white; border: none;
        border-radius: 12px; font-weight: 700; cursor: pointer; font-size: 1rem;
        transition: 0.3s;
    }

    .btn-update:hover { background: #1d4ed8; }

    .btn-cancel {
        display: block; text-align: center; margin-top: 15px; color: #64748b;
        text-decoration: none; font-weight: 500;
    }
</style>

<div class="form-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin: 0; color: #0f172a;">Edit Iklan</h2>
        <span style="font-size: 0.85rem; color: #64748b;">ID: #{{ $ad->id }}</span>
    </div>

    <form action="{{ route('admin.ads.update', $ad->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Penting: Laravel butuh ini untuk update data -->

        <div class="form-group">
            <label>Judul Iklan</label>
            <input type="text" name="title" value="{{ old('title', $ad->title) }}" required>
        </div>

        <div class="form-group">
            <label>Gambar Saat Ini</label>
            <div class="current-image-wrapper">
                <img src="{{ asset('storage/' . $ad->image) }}" alt="Current Ad">
                <p style="font-size: 0.75rem; color: #64748b; margin-top: 8px;">Abaikan jika tidak ingin mengganti gambar</p>
            </div>

            <label>Ganti Gambar (Opsional)</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <div class="form-group">
            <label>Link Tujuan (URL)</label>
            <input type="url" name="link" value="{{ old('link', $ad->link) }}" placeholder="https://example.com">
        </div>

        <div class="form-group">
            <label>Posisi Penempatan</label>
            <select name="position">
                <option value="home_top" {{ $ad->position == 'home_top' ? 'selected' : '' }}>Beranda Atas (Banner)</option>
                <option value="sidebar" {{ $ad->position == 'sidebar' ? 'selected' : '' }}>Samping (Sidebar)</option>
                <option value="footer" {{ $ad->position == 'footer' ? 'selected' : '' }}>Bawah (Footer)</option>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $ad->start_date ? $ad->start_date->format('Y-m-d') : '' }}">
            </div>
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ $ad->end_date ? $ad->end_date->format('Y-m-d') : '' }}">
            </div>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px; background: #f1f5f9; padding: 15px; border-radius: 12px;">
            <input type="checkbox" name="is_active" {{ $ad->is_active ? 'checked' : '' }} style="width: auto; transform: scale(1.2);">
            <label style="margin: 0; cursor: pointer;">Status Iklan Aktif</label>
        </div>

        <button type="submit" class="btn-update">Simpan Perubahan</button>
        <a href="{{ route('admin.ads.index') }}" class="btn-cancel">Kembali ke Daftar</a>
    </form>
</div>
@endsection
