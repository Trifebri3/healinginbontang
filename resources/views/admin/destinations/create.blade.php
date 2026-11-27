@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Tambah Destinasi Populer</h2>
        <p class="subtitle">Tambahkan destinasi wisata unggulan untuk ditampilkan di halaman beranda.</p>
    </div>

    <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-lg-8">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-body-content">
                        <!-- Language Tabs -->
                        <ul class="form-tabs">
                            <li class="tab-item active" data-tab="destination-id">Bahasa Indonesia</li>
                            <li class="tab-item" data-tab="destination-en">English (EN)</li>
                        </ul>

                        <div id="destination-id" class="tab-content active">
                            <div class="form-group mb-4">
                                <label class="custom-label">Nama Destinasi (ID) <span class="required">*</span></label>
                                <input type="text" name="name" class="custom-input"
                                       value="{{ old('name') }}"
                                       placeholder="Contoh: Pantai Bontang Kuala" required>
                                @error('name') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Deskripsi (ID) <span class="required">*</span></label>
                                <textarea name="description" class="custom-input" rows="4"
                                          placeholder="Jelaskan keunikan destinasi ini..." required>{{ old('description') }}</textarea>
                                <small class="helper-text">Maksimal 500 karakter</small>
                                @error('description') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div id="destination-en" class="tab-content">
                            <div class="form-group mb-4">
                                <label class="custom-label">Nama Destinasi (EN)</label>
                                <input type="text" name="name_en" class="custom-input"
                                       value="{{ old('name_en') }}"
                                       placeholder="Example: Bontang Kuala Beach">
                                @error('name_en') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Deskripsi (EN)</label>
                                <textarea name="description_en" class="custom-input" rows="4"
                                          placeholder="Explain destination uniqueness in English...">{{ old('description_en') }}</textarea>
                                <small class="helper-text">Maksimal 500 karakter</small>
                                @error('description_en') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Urutan Tampilan</label>
                                <input type="number" name="order" class="custom-input"
                                       value="{{ old('order', 0) }}" placeholder="0">
                                <small class="helper-text">Semakin kecil angka, semakin atas tampilannya.</small>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Status</label>
                                <select name="is_active" class="custom-input">
                                    <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-header-simple">Gambar Destinasi</div>
                    <div class="card-body-content text-center">
                        <div class="image-preview-container" id="drop-area">
                            <img src="" id="preview-img" class="img-preview d-none">
                            <div class="no-image" id="no-image">
                                <div class="no-image-icon"></div>
                                <p>Pilih Gambar Destinasi</p>
                                <small>Format: JPG, PNG, WebP | Max: 2MB</small>
                            </div>
                        </div>
                        <input type="file" name="image" id="image-input" class="file-input" accept="image/*" required>
                        <label for="image-input" class="btn-outline-custom">Pilih Gambar</label>
                        @error('image') <span class="error-message mt-2 d-block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="action-card">
                    <button type="submit" class="btn-save-primary">Simpan Destinasi</button>
                    <a href="{{ route('admin.destinations.index') }}" class="btn-cancel">Batal</a>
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
.custom-input { width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; transition: all 0.3s; outline: none; font-family: inherit; }
.custom-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
.custom-input:hover:not(:focus) { border-color: #2563eb; background: #eff6ff; }
textarea.custom-input { resize: vertical; min-height: 100px; }
.error-message { display: block; font-size: 11px; color: #ef4444; margin-top: 6px; }
.helper-text { display: block; font-size: 11px; color: #94a3b8; margin-top: 6px; }
.image-preview-container { border: 2px dashed #e2e8f0; border-radius: 12px; padding: 20px; text-align: center; background: #f8fafc; min-height: 240px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s; }
.image-preview-container:hover { border-color: #3b82f6; background: #eff6ff; }
.img-preview { max-width: 100%; max-height: 200px; object-fit: cover; border-radius: 8px; }
.no-image-icon { width: 64px; height: 64px; margin: 0 auto 12px; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='1.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z' /%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: center; background-size: contain; opacity: 0.5; }
.no-image p { margin: 0 0 4px; font-weight: 500; }
.no-image small { font-size: 11px; color: #94a3b8; }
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
        document.getElementById('no-image').classList.add('d-none');
    }
};
</script>
@endsection
