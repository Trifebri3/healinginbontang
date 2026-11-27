@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Edit Artikel</h2>
        <p class="subtitle">Perbarui konten artikel <strong>{{ $post->title }}</strong>.</p>
    </div>

    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-body-content">
                        <!-- Language Tabs -->
                        <ul class="form-tabs">
                            <li class="tab-item active" data-tab="tab-id">Bahasa Indonesia</li>
                            <li class="tab-item" data-tab="tab-en">English (EN)</li>
                        </ul>

                        <!-- Indonesian Fields -->
                        <div id="tab-id" class="tab-content active">
                            <div class="form-group mb-4">
                                <label class="custom-label">Judul Artikel (ID) <span class="required">*</span></label>
                                <input type="text" name="title" class="custom-input"
                                       value="{{ old('title', $post->getRawOriginal('title')) }}" required>
                                @error('title') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Ringkasan / Excerpt (ID) <span class="required">*</span></label>
                                <textarea name="excerpt" class="custom-input" rows="3" required>{{ old('excerpt', $post->getRawOriginal('excerpt')) }}</textarea>
                                <small class="helper-text">Maksimal 500 karakter</small>
                                @error('excerpt') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Konten Artikel (ID) <span class="required">*</span></label>
                                <textarea name="content" id="editor-id" class="custom-input" rows="12" required>{{ old('content', $post->getRawOriginal('content')) }}</textarea>
                                @error('content') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- English Fields -->
                        <div id="tab-en" class="tab-content">
                            <div class="form-group mb-4">
                                <label class="custom-label">Judul Artikel (EN)</label>
                                <input type="text" name="title_en" class="custom-input"
                                       value="{{ old('title_en', $post->title_en) }}">
                                @error('title_en') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Ringkasan / Excerpt (EN)</label>
                                <textarea name="excerpt_en" class="custom-input" rows="3">{{ old('excerpt_en', $post->excerpt_en) }}</textarea>
                                <small class="helper-text">Maksimal 500 karakter</small>
                                @error('excerpt_en') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Konten Artikel (EN)</label>
                                <textarea name="content_en" id="editor-en" class="custom-input" rows="12">{{ old('content_en', $post->content_en) }}</textarea>
                                @error('content_en') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 28px 0;">

                        <!-- Metadata Fields (Shared) -->
                        <div class="row">
<div class="col-md-6 mb-4">
    <label class="custom-label">Kategori <span class="required">*</span></label>
    <select name="category" class="custom-input" required>
        <option value="">Pilih Kategori</option>
        <option value="Wisata" {{ old('category') == 'Wisata' ? 'selected' : '' }}>Wisata</option>
        <option value="Kuliner" {{ old('category') == 'Kuliner' ? 'selected' : '' }}>Kuliner</option>
        <option value="Budaya" {{ old('category') == 'Budaya' ? 'selected' : '' }}>Budaya</option>
        <option value="Event" {{ old('category') == 'Event' ? 'selected' : '' }}>Event</option>
        <option value="Tips" {{ old('category') == 'Tips' ? 'selected' : '' }}>Tips Perjalanan</option>
        <option value="Insight" {{ old('category') == 'Insight' ? 'selected' : '' }}>Insight</option>
        <option value="Tokoh" {{ old('category') == 'Tokoh' ? 'selected' : '' }}>Tokoh</option>
    </select>
    @error('category')
        <span class="error-message">{{ $message }}</span>
    @enderror
</div>

                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Tanggal Terbit <span class="required">*</span></label>
                                <input type="date" name="published_at" class="custom-input"
                                       value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d') : '') }}" required>
                                @error('published_at') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Waktu Baca (menit)</label>
                                <input type="number" name="read_time" class="custom-input"
                                       value="{{ old('read_time', $post->read_time) }}" placeholder="Estimasi waktu baca">
                                @error('read_time') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Tags (pisahkan dengan koma)</label>
                                <input type="text" name="tags" class="custom-input"
                                       value="{{ old('tags', is_array($post->meta_json['tags'] ?? null) ? implode(',', $post->meta_json['tags']) : ($post->meta_json['tags'] ?? '')) }}" placeholder="contoh: pantai, liburan, keluarga">
                                @error('tags') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-header-simple">Gambar Thumbnail</div>
                    <div class="card-body-content text-center">
                        <div class="image-preview-container">
                            @if($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" id="preview-img" class="img-preview">
                                <div class="no-image d-none" id="no-image">
                                    <p>Ganti Gambar</p>
                                </div>
                            @else
                                <img src="" id="preview-img" class="img-preview d-none">
                                <div class="no-image" id="no-image">
                                    <p>Pilih Gambar</p>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="image" id="image-input" class="file-input" accept="image/*">
                        <label for="image-input" class="btn-outline-custom">Ganti Gambar</label>
                        <small class="helper-text">Kosongkan jika tidak ingin mengubah gambar.</small>
                        @error('image') <span class="error-message mt-2 d-block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="action-card">
                    <button type="submit" class="btn-save-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.posts.index') }}" class="btn-cancel">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
/* Style sama dengan create feature, tambahan untuk editor */
.custom-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
.card-header-simple { background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 16px 24px; font-weight: 700; }
.card-body-content { padding: 24px; }
.custom-label { display: block; font-weight: 700; color: #1e293b; margin-bottom: 8px; font-size: 13px; }
.required { color: #ef4444; margin-left: 4px; }
.custom-input { width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; transition: all 0.3s; outline: none; }
.custom-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
.custom-input:hover { border-color: #2563eb; }
.error-message { display: block; font-size: 11px; color: #ef4444; margin-top: 6px; }
.helper-text { display: block; font-size: 11px; color: #94a3b8; margin-top: 6px; }
.image-preview-container { border: 2px dashed #e2e8f0; border-radius: 12px; padding: 20px; text-align: center; background: #f8fafc; min-height: 220px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s; }
.image-preview-container:hover { border-color: #3b82f6; background: #eff6ff; }
.img-preview { max-width: 100%; max-height: 180px; object-fit: cover; border-radius: 8px; }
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

/* Language Tabs style */
.form-tabs { display: flex; list-style: none; padding: 0; margin: 0 0 24px 0; border-bottom: 2px solid #e2e8f0; }
.tab-item { padding: 10px 20px; cursor: pointer; font-weight: 700; color: #64748b; border-bottom: 2px solid transparent; margin-bottom: -2px; transition: all 0.2s ease; font-size: 14px; }
.tab-item:hover { color: #3b82f6; }
.tab-item.active { color: #3b82f6; border-bottom: 2px solid #3b82f6; }
.tab-content { display: none; }
.tab-content.active { display: block; }

@media (max-width: 768px) { .col-lg-8, .col-lg-4, .col-md-6 { flex: 0 0 100%; max-width: 100%; } .admin-about-wrapper { padding: 16px; } }
</style>

<script>
// Image Preview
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

// Form Tabs Switching
document.querySelectorAll('.tab-item').forEach(item => {
    item.addEventListener('click', function() {
        const container = this.closest('.card-body-content');
        container.querySelectorAll('.tab-item').forEach(t => t.classList.remove('active'));
        container.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

        this.classList.add('active');
        const tabId = this.getAttribute('data-tab');
        container.querySelector('#' + tabId).classList.add('active');
    });
});
</script>
@endsection
