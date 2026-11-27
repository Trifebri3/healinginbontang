@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper" style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.recommendations.index') }}" style="color: #64748b; font-size: 0.88rem; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-weight: 600; margin-bottom: 8px;">
            &larr; Kembali ke Daftar Rekomendasi
        </a>
        <h2 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0;">Edit Rekomendasi</h2>
        <p style="color: #64748b; font-size: 0.88rem; margin: 4px 0 0 0;">Perbarui informasi rekomendasi <strong>{{ $item->title }}</strong>.</p>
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
        <form action="{{ route('admin.recommendations.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                {{-- Kategori --}}
                <div>
                    <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Kategori <span style="color: #ef4444;">*</span></label>
                    <select name="category" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
                        <option value="penginapan" {{ old('category', $item->category) == 'penginapan' ? 'selected' : '' }}>Penginapan</option>
                        <option value="kuliner" {{ old('category', $item->category) == 'kuliner' ? 'selected' : '' }}>Kuliner</option>
                        <option value="oleh-oleh" {{ old('category', $item->category) == 'oleh-oleh' ? 'selected' : '' }}>Oleh-Oleh</option>
                    </select>
                </div>

                {{-- Badge / Label --}}
                <div>
                    <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Badge / Label</label>
                    <input type="text" name="badge" value="{{ old('badge', $item->badge) }}" placeholder="Contoh: Hotel Berbintang, Kuliner Khas" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
                </div>
            </div>

            {{-- Judul / Nama --}}
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Nama Rekomendasi <span style="color: #ef4444;">*</span></label>
                <input type="text" name="title" value="{{ old('title', $item->title) }}" required placeholder="Contoh: Hotel Grand Equator" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                {{-- Lokasi / Area --}}
                <div>
                    <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Lokasi / Wilayah</label>
                    <input type="text" name="location" value="{{ old('location', $item->location) }}" placeholder="Contoh: Jl. Pupuk Raya, Bontang" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
                </div>

                {{-- Estimasi Biaya / Harga --}}
                <div>
                    <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Estimasi Harga / Biaya</label>
                    <input type="text" name="price_range" value="{{ old('price_range', $item->price_range) }}" placeholder="Contoh: Rp 350.000 - Rp 700.000" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
                </div>
            </div>

            {{-- Deskripsi Singkat (Tampil di Card) --}}
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Deskripsi Singkat (Tampil di Card Beranda) <span style="color: #ef4444;">*</span></label>
                <textarea name="short_description" rows="3" required placeholder="Jelaskan ringkas keunggulan rekomendasi ini (1-2 kalimat)..." style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">{{ old('short_description', $item->short_description) }}</textarea>
            </div>

            {{-- Konten Lengkap (Tampil di Halaman Detail) --}}
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Konten / Cerita Lengkap (Tampil di Halaman Baru Detail)</label>
                <textarea name="content" rows="6" placeholder="Ceritakan ulasan lengkap fasilitas, keunikan, tips berkunjung, menu andalan, dll..." style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">{{ old('content', $item->content) }}</textarea>
            </div>

            {{-- Upload Foto & Preview --}}
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Foto / Gambar (Maks 2MB, JPG/PNG/WebP)</label>
                @if($item->image)
                    <div style="margin-bottom: 10px; display: flex; align-items: center; gap: 12px;">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" style="width: 90px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <span style="font-size: 0.8rem; color: #64748b;">Foto saat ini. Pilih file baru di bawah untuk mengganti.</span>
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" style="width: 100%; padding: 8px; border: 1px dashed #cbd5e1; border-radius: 8px; font-size: 0.85rem;">
            </div>

            {{-- Urutan & Status Aktif --}}
            <div style="display: flex; align-items: center; gap: 24px; margin-bottom: 24px; padding-top: 10px; border-top: 1px solid #f1f5f9;">
                <div>
                    <label style="font-size: 0.84rem; font-weight: 700; color: #334155; margin-right: 8px;">Urutan Tampil:</label>
                    <input type="number" name="order" value="{{ old('order', $item->order) }}" style="width: 70px; padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
                </div>
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.88rem; font-weight: 700; color: #1e293b;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: #0284c7;">
                    Status Aktif
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <a href="{{ route('admin.recommendations.index') }}" style="padding: 10px 18px; background: #f1f5f9; color: #475569; border-radius: 8px; font-size: 0.88rem; font-weight: 700; text-decoration: none;">
                    Batal
                </a>
                <button type="submit" style="padding: 10px 22px; background: #0284c7; color: #ffffff; border: none; border-radius: 8px; font-size: 0.88rem; font-weight: 700; cursor: pointer;">
                    Perbarui Rekomendasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
