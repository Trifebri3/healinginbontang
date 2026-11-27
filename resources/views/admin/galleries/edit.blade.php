@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Edit Galeri</h2>
        <p class="subtitle">Perbarui informasi foto galeri <strong>{{ $gallery->title }}</strong>.</p>
    </div>

    <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-body-content">
                        <div class="form-group mb-4">
                            <label class="custom-label">Judul Foto <span class="required">*</span></label>
                            <input type="text" name="title" class="custom-input"
                                   value="{{ old('title', $gallery->title) }}" required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="custom-label">Judul Foto (English) (Opsional)</label>
                            <input type="text" name="title_en" class="custom-input"
                                   value="{{ old('title_en', $gallery->title_en) }}">
                            @error('title_en') <span class="error-message">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label class="custom-label">Deskripsi (Opsional)</label>
                            <textarea name="description" class="custom-input" rows="3">{{ old('description', $gallery->description) }}</textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label class="custom-label">Deskripsi (English) (Opsional)</label>
                            <textarea name="description_en" class="custom-input" rows="3">{{ old('description_en', $gallery->description_en) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Tipe Tampilan <span class="required">*</span></label>
                                <select name="type" class="custom-input" required>
                                    <option value="normal" {{ old('type', $gallery->type) == 'normal' ? 'selected' : '' }}>Normal (1x1)</option>
                                    <option value="large" {{ old('type', $gallery->type) == 'large' ? 'selected' : '' }}>Large (2x2) - Ukuran Besar</option>
                                    <option value="wide" {{ old('type', $gallery->type) == 'wide' ? 'selected' : '' }}>Wide (2x1) - Lebar</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Urutan Tampilan</label>
                                <input type="number" name="order" class="custom-input"
                                       value="{{ old('order', $gallery->order) }}">
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="custom-label">Status</label>
                            <select name="is_active" class="custom-input">
                                <option value="1" {{ old('is_active', $gallery->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active', $gallery->is_active) == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-header-simple">Foto Saat Ini</div>
                    <div class="card-body-content text-center">
                        <div class="image-preview-container">
                            @if($gallery->image)
                                <img src="{{ asset('storage/' . $gallery->image) }}" id="preview-img" class="img-preview">
                                <div class="no-image d-none" id="no-image">
                                    <p>Ganti Foto</p>
                                </div>
                            @else
                                <img src="" id="preview-img" class="img-preview d-none">
                                <div class="no-image" id="no-image">
                                    <p>Pilih Foto</p>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="image" id="image-input" class="file-input" accept="image/*">
                        <label for="image-input" class="btn-outline-custom">Ganti Gambar</label>
                        <small class="helper-text">Kosongkan jika tidak ingin mengubah gambar.</small>
                    </div>
                </div>

                <div class="action-card">
                    <button type="submit" class="btn-save-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.galleries.index') }}" class="btn-cancel">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
.custom-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
.card-header-simple { background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 16px 24px; font-weight: 700; }
.card-body-content { padding: 24px; }
.custom-label { display: block; font-weight: 700; color: #1e293b; margin-bottom: 8px; font-size: 13px; }
.required { color: #ef4444; margin-left: 4px; }
.custom-input { width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; transition: all 0.3s; outline: none; }
.custom-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
.error-message { display: block; font-size: 11px; color: #ef4444; margin-top: 6px; }
.helper-text { display: block; font-size: 11px; color: #94a3b8; margin-top: 6px; }
.image-preview-container { border: 2px dashed #e2e8f0; border-radius: 12px; padding: 20px; text-align: center; background: #f8fafc; min-height: 240px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s; }
.image-preview-container:hover { border-color: #3b82f6; background: #eff6ff; }
.img-preview { max-width: 100%; max-height: 200px; object-fit: cover; border-radius: 8px; }
.no-image-icon { width: 64px; height: 64px; margin: 0 auto 12px; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='1.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z' /%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: center; background-size: contain; opacity: 0.5; }
.file-input { display: none; }
.btn-outline-custom { display: block; width: 100%; padding: 10px; background: white; border: 2px solid #3b82f6; color: #3b82f6; border-radius: 8px; font-weight: 600; cursor: pointer; text-align: center; margin-top: 12px; transition: all 0.3s; }
.btn-outline-custom:hover { background: #3b82f6; color: white; transform: translateY(-2px); }
.action-card { background: white; border-radius: 12px; padding: 24px; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
.btn-save-primary { width: 100%; padding: 14px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.3s; }
.btn-save-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16,185,129,0.3); }
.btn-cancel { display: block; text-align: center; padding: 10px; color: #64748b; text-decoration: none; font-weight: 600; margin-top: 12px; border-radius: 8px; transition: all 0.3s; }
.btn-cancel:hover { color: #ef4444; background: #fef2f2; transform: translateX(5px); }
.row { display: flex; flex-wrap: wrap; margin: -12px; }
[class*="col-"] { padding: 12px; }
.col-lg-8 { flex: 0 0 66.666667%; max-width: 66.666667%; }
.col-lg-4 { flex: 0 0 33.333333%; max-width: 33.333333%; }
.col-md-6 { flex: 0 0 50%; max-width: 50%; }
.d-none { display: none; }
.d-block { display: block; }
.text-center { text-align: center; }
.mb-4 { margin-bottom: 16px; }
.mt-2 { margin-top: 8px; }
@media (max-width: 768px) { .col-lg-8, .col-lg-4, .col-md-6 { flex: 0 0 100%; max-width: 100%; } .admin-about-wrapper { padding: 16px; } }
</style>

<script>
document.getElementById('image-input').onchange = function(evt) {
    const [file] = this.files;
    if (file) {
        const preview = document.getElementById('preview-img');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
        const noImage = document.getElementById('no-image');
        if(noImage) noImage.classList.add('d-none');
    }
};
</script>
@endsection
