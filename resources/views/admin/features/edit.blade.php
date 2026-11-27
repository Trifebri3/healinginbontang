@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Edit Fitur Utama</h2>
        <p class="subtitle">Perbarui informasi layanan atau keunggulan <strong>{{ $feature->title }}</strong>.</p>
    </div>

    <form action="{{ route('admin.features.update', $feature->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-body-content">
                        <!-- Language Tabs -->
                        <ul class="form-tabs">
                            <li class="tab-item active" data-tab="feature-id">Bahasa Indonesia</li>
                            <li class="tab-item" data-tab="feature-en">English (EN)</li>
                        </ul>

                        <div id="feature-id" class="tab-content active">
                            <div class="form-group mb-4">
                                <label class="custom-label">
                                    Judul Fitur (ID)
                                    <span class="required">*</span>
                                </label>
                                <input type="text" name="title" class="custom-input"
                                       value="{{ old('title', $feature->getRawOriginal('title') ?? $feature->title) }}"
                                       placeholder="Misal: Pemandu Profesional" required>
                                @error('title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">
                                    Deskripsi Singkat (ID)
                                    <span class="required">*</span>
                                </label>
                                <textarea name="description" class="custom-input" rows="4" required>{{ old('description', $feature->getRawOriginal('description') ?? $feature->description) }}</textarea>
                                @error('description')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div id="feature-en" class="tab-content">
                            <div class="form-group mb-4">
                                <label class="custom-label">Judul Fitur (EN)</label>
                                <input type="text" name="title_en" class="custom-input"
                                       value="{{ old('title_en', $feature->title_en) }}"
                                       placeholder="Example: Professional Guide">
                                @error('title_en')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label class="custom-label">Deskripsi Singkat (EN)</label>
                                <textarea name="description_en" class="custom-input" rows="4" placeholder="Explain feature benefits in English...">{{ old('description_en', $feature->description_en) }}</textarea>
                                @error('description_en')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Ikon -->
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">
                                    Ikon (Class/SVG)
                                    <span class="required">*</span>
                                </label>
                                <input type="text" name="icon" class="custom-input"
                                       value="{{ old('icon', $feature->icon) }}"
                                       placeholder="Misal: fa-solid fa-map" required>
                                <small class="helper-text">
                                    Gunakan class FontAwesome atau kode ikon lainnya.
                                </small>
                                @error('icon')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                            <!-- Urutan -->
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Urutan Tampilan</label>
                                <input type="number" name="order" class="custom-input"
                                       value="{{ old('order', $feature->order) }}">
                                <small class="helper-text">
                                    Semakin kecil angka, semakin atas tampilannya.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Edit Image -->
            <div class="col-lg-4">
                <div class="custom-card shadow-sm">
                    <div class="card-header-simple">
                        Foto Fitur
                    </div>
                    <div class="card-body-content text-center">
                        <div class="image-preview-container" id="drop-area">
                            @if($feature->image)
                                <img src="{{ asset('storage/' . $feature->image) }}"
                                     id="preview-img"
                                     class="img-preview"
                                     alt="{{ $feature->title }}">
                                <div class="no-image d-none" id="no-image">
                                    <div class="no-image-icon"></div>
                                    <p>Ganti Foto Fitur</p>
                                    <small>Format: JPG, PNG, JPEG</small>
                                </div>
                            @else
                                <img src="" id="preview-img" class="img-preview d-none" alt="">
                                <div class="no-image" id="no-image">
                                    <div class="no-image-icon"></div>
                                    <p>Pilih Foto Fitur</p>
                                    <small>Format: JPG, PNG, JPEG</small>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="image" id="image-input" class="file-input" accept="image/*">
                        <label for="image-input" class="btn-outline-custom">
                            Ganti Gambar
                        </label>
                        <small class="info-text">Kosongkan jika tidak ingin mengubah gambar.</small>
                        @error('image')
                            <span class="error-message mt-2 d-block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="action-card mt-4">
                    <button type="submit" class="btn-save-primary">
                        <span>Simpan Perubahan</span>
                    </button>
                    <a href="{{ route('admin.features.index') }}" class="btn-cancel">
                        Batal & Kembali
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
/* ============================================
   VARIABLES
============================================ */
:root {
    --primary: #3b82f6;
    --primary-dark: #2563eb;
    --primary-light: #eff6ff;
    --success: #10b981;
    --success-dark: #059669;
    --warning: #f59e0b;
    --danger: #ef4444;
    --danger-light: #fef2f2;
    --dark: #1e293b;
    --gray: #64748b;
    --gray-light: #94a3b8;
    --border: #e2e8f0;
    --light: #f8fafc;
    --white: #ffffff;
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --radius: 10px;
    --radius-lg: 15px;
    --transition: all 0.3s ease;
}

/* ============================================
   MAIN WRAPPER
============================================ */
.admin-about-wrapper {
    padding: 28px 32px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    min-height: calc(100vh - 70px);
}

/* ============================================
   HEADER SECTION
============================================ */
.header-section {
    margin-bottom: 32px;
    animation: fadeInDown 0.5s ease;
}

.header-section .title {
    font-size: 28px;
    font-weight: 800;
    background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0 0 8px 0;
    letter-spacing: -0.5px;
}

.header-section .subtitle {
    color: var(--gray);
    font-size: 14px;
    margin: 0;
}

.header-section .subtitle strong {
    color: var(--primary);
    font-weight: 700;
    background: var(--primary-light);
    padding: 2px 8px;
    border-radius: 20px;
    display: inline-block;
}

/* ============================================
   CUSTOM CARD
============================================ */
.custom-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    overflow: hidden;
    transition: var(--transition);
}

.custom-card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-2px);
}

.card-header-simple {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: var(--white);
    padding: 16px 24px;
    font-weight: 700;
    font-size: 16px;
    letter-spacing: 0.5px;
}

.card-body-content {
    padding: 28px;
}

/* ============================================
   FORM ELEMENTS
============================================ */
.form-group {
    margin-bottom: 24px;
}

.custom-label {
    display: block;
    font-weight: 700;
    font-size: 13px;
    color: var(--dark);
    margin-bottom: 8px;
    letter-spacing: 0.3px;
}

.required {
    color: var(--danger);
    margin-left: 4px;
}

.custom-input {
    width: 100%;
    padding: 12px 16px;
    font-size: 14px;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    transition: var(--transition);
    background: var(--white);
    color: var(--dark);
    outline: none;
    font-family: inherit;
}

.custom-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    transform: translateY(-1px);
}

.custom-input:hover:not(:focus) {
    border-color: var(--primary-dark);
    background: var(--primary-light);
}

textarea.custom-input {
    resize: vertical;
    min-height: 100px;
}

.helper-text {
    display: block;
    font-size: 11px;
    color: var(--gray-light);
    margin-top: 6px;
}

.info-text {
    display: block;
    font-size: 11px;
    color: var(--gray-light);
    margin-top: 8px;
}

.error-message {
    display: block;
    font-size: 11px;
    color: var(--danger);
    margin-top: 6px;
    animation: shake 0.3s ease;
}

/* ============================================
   IMAGE UPLOAD
============================================ */
.image-preview-container {
    border: 2px dashed var(--border);
    border-radius: var(--radius-lg);
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
    background: var(--light);
    min-height: 240px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.image-preview-container:hover {
    border-color: var(--primary);
    background: var(--primary-light);
}

.image-preview-container.drag-over {
    border-color: var(--success);
    background: #ecfdf5;
}

.img-preview {
    max-width: 100%;
    max-height: 180px;
    object-fit: cover;
    border-radius: var(--radius);
    transition: var(--transition);
}

.img-preview:not(.d-none) {
    display: block;
    animation: zoomIn 0.4s ease;
}

.no-image {
    text-align: center;
    color: var(--gray);
}

.no-image-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 12px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='1.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z' /%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
    background-size: contain;
    opacity: 0.5;
}

.no-image p {
    margin: 0 0 4px 0;
    font-size: 14px;
    font-weight: 500;
}

.no-image small {
    font-size: 11px;
    color: var(--gray-light);
}

.file-input {
    display: none;
}

.btn-outline-custom {
    display: inline-block;
    width: 100%;
    padding: 10px 20px;
    background: var(--white);
    border: 2px solid var(--primary);
    color: var(--primary);
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: var(--transition);
    text-align: center;
    margin-top: 12px;
}

.btn-outline-custom:hover {
    background: var(--primary);
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

/* ============================================
   ACTION BUTTONS
============================================ */
.action-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    padding: 24px;
    text-align: center;
    box-shadow: var(--shadow-md);
    transition: var(--transition);
}

.action-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-save-primary {
    width: 100%;
    padding: 14px 24px;
    background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
    color: var(--white);
    border: none;
    border-radius: var(--radius);
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    position: relative;
    overflow: hidden;
}

.btn-save-primary::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn-save-primary:hover::before {
    width: 300px;
    height: 300px;
}

.btn-save-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
}

.btn-save-primary:active {
    transform: translateY(0);
}

.btn-save-primary.loading {
    pointer-events: none;
    opacity: 0.7;
}

.btn-save-primary.loading span {
    visibility: hidden;
}

.btn-save-primary.loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    border: 2px solid var(--white);
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 0.6s linear infinite;
}

.btn-cancel {
    display: block;
    text-align: center;
    padding: 10px 20px;
    color: var(--gray);
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: var(--transition);
    border-radius: var(--radius);
    margin-top: 12px;
}

.btn-cancel:hover {
    color: var(--danger);
    background: var(--danger-light);
    transform: translateX(5px);
}

/* ============================================
   RESPONSIVE DESIGN
============================================ */
@media (max-width: 991px) {
    .admin-about-wrapper {
        padding: 20px 24px;
    }

    .header-section .title {
        font-size: 24px;
    }

    .card-body-content {
        padding: 20px;
    }
}

@media (max-width: 768px) {
    .admin-about-wrapper {
        padding: 16px 20px;
    }

    .row {
        flex-direction: column;
    }

    .col-lg-8,
    .col-lg-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    .custom-card {
        margin-bottom: 20px;
    }

    .header-section .title {
        font-size: 22px;
    }

    .header-section .subtitle {
        font-size: 13px;
    }
}

@media (max-width: 576px) {
    .admin-about-wrapper {
        padding: 12px 16px;
    }

    .card-body-content {
        padding: 16px;
    }

    .custom-label {
        font-size: 12px;
    }

    .custom-input {
        padding: 10px 14px;
        font-size: 13px;
    }

    .btn-save-primary {
        padding: 12px 20px;
        font-size: 14px;
    }

    .image-preview-container {
        min-height: 200px;
    }
}

/* ============================================
   GRID SYSTEM
============================================ */
.row {
    display: flex;
    flex-wrap: wrap;
    margin: -12px;
}

[class*="col-"] {
    padding: 12px;
}

.col-lg-8 {
    flex: 0 0 66.666667%;
    max-width: 66.666667%;
}

.col-lg-4 {
    flex: 0 0 33.333333%;
    max-width: 33.333333%;
}

.col-md-6 {
    flex: 0 0 50%;
    max-width: 50%;
}

@media (max-width: 768px) {
    .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

/* ============================================
   UTILITY CLASSES
============================================ */
.d-none {
    display: none !important;
}

.d-block {
    display: block !important;
}

.text-center {
    text-align: center;
}

.mb-2 {
    margin-bottom: 8px;
}

.mb-3 {
    margin-bottom: 12px;
}

.mb-4 {
    margin-bottom: 16px;
}

.mt-2 {
    margin-top: 8px;
}

.mt-3 {
    margin-top: 12px;
}

.mt-4 {
    margin-top: 16px;
}

.shadow-sm {
    box-shadow: var(--shadow-sm);
}

/* ============================================
   ANIMATIONS
============================================ */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes zoomIn {
    from {
        opacity: 0;
        transform: scale(0.8);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image Preview
    const imageInput = document.getElementById('image-input');
    const previewImg = document.getElementById('preview-img');
    const noImage = document.getElementById('no-image');
    const dropArea = document.getElementById('drop-area');

    if (imageInput) {
        imageInput.onchange = function(evt) {
            const [file] = this.files;
            if (file) {
                // Validasi tipe file
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!validTypes.includes(file.type)) {
                    alert('Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.');
                    this.value = '';
                    return;
                }

                // Validasi ukuran file (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 2MB.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('d-none');
                    if (noImage) noImage.classList.add('d-none');
                };
                reader.readAsDataURL(file);
            }
        };

        // Drag and drop functionality
        if (dropArea) {
            dropArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('drag-over');
            });

            dropArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('drag-over');
            });

            dropArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('drag-over');
                const file = e.dataTransfer.files[0];
                if (file && file.type.startsWith('image/')) {
                    imageInput.files = e.dataTransfer.files;
                    const event = new Event('change');
                    imageInput.dispatchEvent(event);
                }
            });
        }
    }

    // Form submit with loading state
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('.btn-save-primary');

    if (form && submitBtn) {
        form.addEventListener('submit', function() {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
        });
    }

    // Character counter untuk description
    const descriptionTextarea = document.querySelector('textarea[name="description"]');
    if (descriptionTextarea) {
        const counter = document.createElement('small');
        counter.className = 'helper-text';
        counter.style.textAlign = 'right';
        counter.style.display = 'block';
        counter.style.marginTop = '4px';
        descriptionTextarea.parentNode.appendChild(counter);

        function updateCounter() {
            const length = descriptionTextarea.value.length;
            const max = 500;
            counter.textContent = length + ' / ' + max + ' karakter';
            if (length > max) {
                counter.style.color = 'var(--danger)';
            } else if (length > max * 0.8) {
                counter.style.color = 'var(--warning)';
            } else {
                counter.style.color = 'var(--gray-light)';
            }
        }

        descriptionTextarea.addEventListener('input', updateCounter);
        updateCounter();
    }
});
</script>
@endsection
