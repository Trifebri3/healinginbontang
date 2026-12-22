@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper" style="max-width: 860px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.fleets.index') }}" style="color: #64748b; font-size: 0.88rem; text-decoration: none; font-weight: 600;">&larr; Kembali ke Daftar Armada</a>
        <h2 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 8px 0 0;">Tambah Armada Kapal</h2>
    </div>

    @if(isset($errors) && $errors->any())
        <div style="background: #fef2f2; border: 1px solid #ef4444; border-radius: 10px; padding: 14px 18px; margin-bottom: 20px; color: #991b1b; font-size: 0.88rem;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 26px; box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);">
        <form action="{{ route('admin.fleets.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Nama Kapal <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="KM Healing Bontang" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Badge Jenis Kapal</label>
                    <input type="text" name="badge" value="{{ old('badge') }}" placeholder="Kapal Wisata Hiburan" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Kapasitas</label>
                    <input type="text" name="capacity" value="{{ old('capacity') }}" placeholder="Kapasitas: 30 Orang" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Ringkasan Ukuran/Mesin</label>
                    <input type="text" name="summary" value="{{ old('summary') }}" placeholder="Panjang 16 Meter • Mesin Ganda" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Harga Charter Private</label>
                    <input type="text" name="charter_price_text" value="{{ old('charter_price_text') }}" placeholder="Mulai Rp 1.500.000 / trip" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Catatan Tambahan Harga</label>
                    <input type="text" name="charter_note" value="{{ old('charter_note') }}" placeholder="Atau gabung trip reguler tanpa minimal peserta." style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Deskripsi Kapal</label>
                <textarea name="description" rows="3" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">{{ old('description') }}</textarea>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Spesifikasi Kapal <small style="color:#64748b;font-weight:400;">(1 poin per baris)</small></label>
                <textarea name="specs" data-plain="true" rows="4" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">{{ old('specs') }}</textarea>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Fasilitas Kapal <small style="color:#64748b;font-weight:400;">(1 poin per baris)</small></label>
                <textarea name="facilities" data-plain="true" rows="4" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">{{ old('facilities') }}</textarea>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Standar Keselamatan <small style="color:#64748b;font-weight:400;">(1 poin per baris)</small></label>
                <textarea name="safety" data-plain="true" rows="4" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">{{ old('safety') }}</textarea>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Foto Kapal (JPG/PNG/WebP, Maks 2MB)</label>
                <input type="file" name="image" accept="image/*" style="width: 100%; padding: 8px; border: 1px dashed #cbd5e1; border-radius: 8px;">
            </div>

            <div style="display: flex; align-items: center; gap: 24px; margin-bottom: 24px;">
                <div>
                    <label style="font-size: 0.84rem; font-weight: 700; color: #334155; margin-right: 8px;">Urutan:</label>
                    <input type="number" name="order" value="{{ old('order', 0) }}" style="width: 80px; padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
                </div>
                <label style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" checked style="width: 18px; height: 18px;">
                    Aktif (tampil di beranda)
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <a href="{{ route('admin.fleets.index') }}" style="padding: 10px 18px; background: #f1f5f9; color: #475569; border-radius: 8px; font-weight: 700; text-decoration: none;">Batal</a>
                <button type="submit" style="padding: 10px 22px; background: #0284c7; color: #ffffff; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Simpan Armada</button>
            </div>
        </form>
    </div>
</div>
@endsection
