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
    }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: 700; margin-bottom: 8px; color: #1e293b; }
    .form-group input, .form-group select {
        width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;
    }
    .btn-save {
        width: 100%; padding: 15px; background: #1a4f8b; color: white; border: none;
        border-radius: 12px; font-weight: 700; cursor: pointer;
    }
</style>

<div class="form-container">
    <h2 style="margin-bottom: 25px;">Upload Iklan Baru</h2>

    <form action="{{ route('admin.ads.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Judul Iklan</label>
            <input type="text" name="title" placeholder="Contoh: Promo Ramadhan" required>
        </div>

        <div class="form-group">
            <label>Pilih Gambar Iklan</label>
            <input type="file" name="image" accept="image/*" required>
            <small style="color: #94a3b8">Rekomendasi: 1200x400px (Banner) atau 400x400px (Sidebar)</small>
        </div>

        <div class="form-group">
            <label>Link Tujuan (URL)</label>
            <input type="url" name="link" placeholder="https://example.com">
        </div>

        <div class="form-group">
            <label>Posisi Penempatan</label>
            <select name="position">
                <option value="home_top">Beranda Atas (Banner)</option>
                <option value="sidebar">Samping (Sidebar)</option>
                <option value="footer">Bawah (Footer)</option>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="start_date">
            </div>
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="end_date">
            </div>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
            <input type="checkbox" name="is_active" checked style="width: auto;">
            <label style="margin: 0;">Aktifkan Iklan Sekarang</label>
        </div>

        <button type="submit" class="btn-save">Terbitkan Iklan</button>
        <a href="{{ route('admin.ads.index') }}" style="display: block; text-align: center; margin-top: 15px; color: #64748b; text-decoration: none;">Batal</a>
    </form>
</div>

@endsection
