@extends('layouts.admin')

@section('admin_content')
<style>
    /* ============================================
       VARIABEL & RESET
    ============================================ */
    :root {
        --primary: #3b82f6;
        --primary-dark: #2563eb;
        --primary-light: #eff6ff;
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --dark: #1f2937;
        --gray: #6b7280;
        --light-gray: #f3f4f6;
        --border: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        --radius-md: 12px;
        --radius-sm: 8px;
        --transition: all 0.3s ease;
    }

    /* ============================================
       MAIN WRAPPER
    ============================================ */
    .admin-about-wrapper {
        padding: 24px 32px;
        background: linear-gradient(135deg, #f5f7fa 0%, #f9fafb 100%);
        min-height: calc(100vh - 70px);
    }

    /* Header Section */
    .header-section {
        margin-bottom: 32px;
        animation: fadeInDown 0.6s ease;
    }

    .header-section .title {
        font-size: 28px;
        font-weight: 800;
        background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .header-section .subtitle {
        color: var(--gray);
        font-size: 14px;
        margin: 0;
    }

    /* ============================================
       CUSTOM CARD
    ============================================ */
    .custom-card {
        background: white;
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: var(--transition);
        animation: fadeInUp 0.6s ease;
    }

    .custom-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-xl) !important;
    }

    .card-header-simple {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 16px 24px;
        font-weight: 700;
        font-size: 16px;
        letter-spacing: 0.5px;
    }

    .card-body-content {
        padding: 24px;
    }

    /* ============================================
       FORM ELEMENTS
    ============================================ */
    .form-floating-group {
        position: relative;
    }

    .custom-label {
        display: block;
        font-weight: 700;
        font-size: 13px;
        color: var(--dark);
        margin-bottom: 8px;
        letter-spacing: 0.3px;
        transition: var(--transition);
    }

    .custom-input {
        width: 100%;
        padding: 12px 16px;
        font-size: 14px;
        border: 2px solid var(--border);
        border-radius: var(--radius-sm);
        transition: var(--transition);
        background: white;
        color: var(--dark);
        outline: none;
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

    .custom-input[type="number"] {
        -moz-appearance: textfield;
    }

    .custom-input[type="number"]::-webkit-inner-spin-button,
    .custom-input[type="number"]::-webkit-outer-spin-button {
        opacity: 0.5;
    }

    /* Validation Styles */
    .custom-input.is-valid {
        border-color: var(--success);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2310b981' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 36px;
    }

    .custom-input.is-invalid {
        border-color: var(--danger);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23ef4444' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'%3E%3C/circle%3E%3Cline x1='12' y1='8' x2='12' y2='12'%3E%3C/line%3E%3Cline x1='12' y1='16' x2='12.01' y2='16'%3E%3C/line%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 36px;
    }

    .error-message {
        color: var(--danger);
        font-size: 11px;
        margin-top: 6px;
        display: block;
        animation: shake 0.3s ease;
    }

    /* ============================================
       IMAGE UPLOAD & PREVIEW
    ============================================ */
    .image-preview-container {
        border: 2px dashed var(--border);
        border-radius: var(--radius-md);
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: var(--transition);
        background: var(--light-gray);
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .image-preview-container:hover {
        border-color: var(--primary);
        background: var(--primary-light);
        transform: scale(1.02);
    }

    .image-preview-container.drag-over {
        border-color: var(--success);
        background: #ecfdf5;
        transform: scale(1.05);
    }

    .img-preview {
        max-width: 100%;
        max-height: 250px;
        object-fit: cover;
        border-radius: var(--radius-sm);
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

    .no-image .icon {
        font-size: 48px;
        display: block;
        margin-bottom: 12px;
        opacity: 0.6;
    }

    .no-image p {
        margin: 0;
        font-size: 13px;
    }

    .file-input {
        display: none;
    }

    .btn-outline-custom {
        display: inline-block;
        padding: 10px 20px;
        background: white;
        border: 2px solid var(--primary);
        color: var(--primary);
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: var(--transition);
        text-align: center;
        margin-top: 12px;
    }

    .btn-outline-custom:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /* ============================================
       CHECKBOX PIN STYLING
    ============================================ */
    .pin-checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
        background: var(--primary-light);
        padding: 15px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--primary);
        cursor: pointer;
        transition: var(--transition);
    }

    .pin-checkbox-wrapper:hover {
        background: #dbeafe;
    }

    .pin-checkbox-wrapper input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .pin-checkbox-wrapper label {
        margin: 0;
        cursor: pointer;
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 14px;
    }

    .sort-input-group {
        position: relative;
    }

    .sort-input-group span {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 12px;
        color: var(--gray);
        pointer-events: none;
    }

    /* ============================================
       ACTION BUTTONS
    ============================================ */
    .action-card {
        background: white;
        border-radius: var(--radius-md);
        padding: 20px;
        text-align: center;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        animation: fadeInUp 0.6s ease 0.2s both;
    }

    .action-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-xl);
    }

    .btn-save-primary {
        width: 100%;
        padding: 14px 24px;
        background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        color: white;
        border: none;
        border-radius: var(--radius-sm);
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
        border: 2px solid white;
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
        border-radius: var(--radius-sm);
    }

    .btn-cancel:hover {
        color: var(--danger);
        background: #fef2f2;
        transform: translateX(5px);
    }

    /* ============================================
       PRICE PREVIEW
    ============================================ */
    .price-preview {
        font-size: 12px;
        color: var(--gray);
        margin-top: 4px;
        padding-left: 4px;
    }

    .price-preview span {
        font-weight: 600;
        color: var(--primary);
    }

    /* ============================================
       ROW & COLUMN SYSTEM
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

    /* ============================================
       UTILITIES
    ============================================ */
    .d-none {
        display: none !important;
    }

    .mb-3 {
        margin-bottom: 16px;
    }

    .mb-4 {
        margin-bottom: 24px;
    }

    .mt-2 {
        margin-top: 8px;
    }

    .mt-4 {
        margin-top: 24px;
    }

    .text-center {
        text-align: center;
    }

    .shadow-sm {
        box-shadow: var(--shadow-sm);
    }

    /* ============================================
       RESPONSIVE DESIGN
    ============================================ */
    @media (max-width: 992px) {
        .admin-about-wrapper {
            padding: 16px 20px;
        }

        .header-section .title {
            font-size: 24px;
        }
    }

    @media (max-width: 768px) {
        .admin-about-wrapper {
            padding: 12px 16px;
        }

        .card-body-content {
            padding: 16px;
        }

        .btn-save-primary {
            padding: 12px 20px;
            font-size: 14px;
        }

        .col-lg-8, .col-lg-4, .col-md-6 {
            flex: 0 0 100%;
            max-width: 100%;
        }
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

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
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

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
</style>

<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Tambah Paket Wisata Baru</h2>
        <p class="subtitle">Buat penawaran paket perjalanan yang menarik bagi wisatawan.</p>
    </div>

    <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data" id="packageForm">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-body-content">
                        <!-- Language Tabs -->
                        <ul class="form-tabs">
                            <li class="tab-item active" data-tab="package-id">Bahasa Indonesia</li>
                            <li class="tab-item" data-tab="package-en">English (EN)</li>
                        </ul>

                        <div id="package-id" class="tab-content active">
                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Nama Paket Wisata (ID) <span class="required" style="color:#ef4444;">*</span></label>
                                <input type="text" name="name" class="custom-input @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Explore Mangrove Bontang" required>
                                @error('name') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Durasi Perjalanan (ID) <span class="required" style="color:#ef4444;">*</span></label>
                                <input type="text" name="duration" class="custom-input @error('duration') is-invalid @enderror" value="{{ old('duration') }}" placeholder="Contoh: 2 Hari 1 Malam" required>
                                @error('duration') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div id="package-en" class="tab-content">
                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Nama Paket Wisata (EN)</label>
                                <input type="text" name="name_en" class="custom-input @error('name_en') is-invalid @enderror" value="{{ old('name_en') }}" placeholder="Example: Explore Mangrove Bontang">
                                @error('name_en') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Durasi Perjalanan (EN)</label>
                                <input type="text" name="duration_en" class="custom-input @error('duration_en') is-invalid @enderror" value="{{ old('duration_en') }}" placeholder="Example: 2 Days 1 Night">
                                @error('duration_en') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Promo Badge (Opsional)</label>
                                <input type="text" name="promo_badge" class="custom-input" value="{{ old('promo_badge') }}" placeholder="Contoh: Best Seller / Hemat 20%">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Rating (1–5)</label>
                                <input type="number" name="rating" min="1" max="5" class="custom-input" value="{{ old('rating', 5) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Titik Kumpul (Meeting Point)</label>
                                <input type="text" name="meeting_point" class="custom-input" value="{{ old('meeting_point', 'Dermaga Tanjung Laut') }}">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Label Peserta</label>
                                <input type="text" name="participant_note" class="custom-input" value="{{ old('participant_note', 'Tanpa Minimal Peserta') }}">
                            </div>
                        </div>

                        <div class="form-floating-group mb-4">
                            <label class="custom-label">Catatan Singkat Harga</label>
                            <input type="text" name="price_note" class="custom-input" value="{{ old('price_note', 'Bisa 1 orang • Diskon anak <6 thn') }}">
                        </div>

                        <div class="form-floating-group mb-4">
                            <label class="custom-label">Deskripsi Paket</label>
                            <textarea name="description" rows="3" class="custom-input" placeholder="Jelaskan keunggulan paket secara singkat...">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-floating-group mb-4">
                            <label class="custom-label">Fasilitas Termasuk <small style="color:#64748b;font-weight:400;">(1 item per baris)</small></label>
                            <textarea name="includes" data-plain="true" rows="5" class="custom-input" placeholder="Sewa kapal wisata PP & bahan bakar&#10;Pelampung SNI dewasa & anak">{{ old('includes') }}</textarea>
                        </div>

                        <div class="form-floating-group mb-4">
                            <label class="custom-label">Alur Perjalanan / Itinerary <small style="color:#64748b;font-weight:400;">(format per baris: 08.00–08.30 | Keterangan)</small></label>
                            <textarea name="itinerary" data-plain="true" rows="5" class="custom-input" placeholder="08.00–08.30 | Kumpul di Dermaga Tanjung Laut">{{ old('itinerary') }}</textarea>
                        </div>

                        <div class="form-floating-group mb-4">
                            <label class="custom-label">Belum Termasuk</label>
                            <textarea name="excludes" rows="2" class="custom-input" placeholder="belanja pribadi, transportasi luar kota, & tips crew.">{{ old('excludes') }}</textarea>
                        </div>

                        <div class="form-floating-group mb-4">
                            <label class="custom-label">Ketentuan Tambahan</label>
                            <textarea name="terms" rows="2" class="custom-input" placeholder="DP fleksibel via WhatsApp • Aman bagi pemula • Reschedule fleksibel bila cuaca buruk.">{{ old('terms') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Harga Coret (Lama)</label>
                                <input type="number" name="old_price" class="custom-input" value="{{ old('old_price') }}" placeholder="Rp 0">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Harga Sekarang</label>
                                <input type="number" name="current_price" class="custom-input @error('current_price') is-invalid @enderror" value="{{ old('current_price') }}" placeholder="Rp 0" required>
                                @error('current_price') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Urutan Tampil</label>
                                <div class="sort-input-group">
                                    <input type="number" name="sort_order" class="custom-input" value="{{ old('sort_order', 0) }}" placeholder="0">
                                    <span>Angka kecil = Tampil awal</span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="custom-label">Prioritas Utama</label>
                                <div class="pin-checkbox-wrapper" id="pinWrapper">
                                    <input type="checkbox" name="is_pinned" id="is_pinned" value="1" {{ old('is_pinned') ? 'checked' : '' }}>
                                    <label for="is_pinned">Pin ke Paling Atas</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="custom-card shadow-sm">
                    <div class="card-header-simple">Thumbnail Paket</div>
                    <div class="card-body-content text-center">
                        <div class="image-preview-container mb-3" id="drop-area">
                            <img src="" id="preview-img" class="img-preview d-none">
                            <div class="no-image" id="no-image">
                                <span class="icon">🖼️</span>
                                <p>Tarik gambar ke sini atau klik tombol di bawah</p>
                            </div>
                        </div>
                        <input type="file" name="image" id="image-input" class="file-input" accept="image/*" required>
                        <label for="image-input" class="btn-outline-custom">Unggah Gambar</label>
                        @error('image') <span class="error-message">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="action-card mt-4">
                    <button type="submit" class="btn-save-primary" id="submitBtn">
                        <span>Terbitkan Paket</span>
                    </button>
                    <a href="{{ route('admin.packages.index') }}" class="btn-cancel mt-2">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Image Preview
    const imageInput = document.getElementById('image-input');
    const previewImg = document.getElementById('preview-img');
    const noImage = document.getElementById('no-image');

    if (imageInput) {
        imageInput.onchange = function(evt) {
            const [file] = this.files;
            if (file) {
                previewImg.src = URL.createObjectURL(file);
                previewImg.classList.remove('d-none');
                noImage.classList.add('d-none');
            }
        };
    }

    // Loading State saat Submit
    const form = document.getElementById('packageForm');
    const btn = document.getElementById('submitBtn');

    if (form && btn) {
        form.onsubmit = function() {
            btn.classList.add('loading');
            btn.querySelector('span').innerText = 'Memproses...';
        };
    }

    // Drag and Drop Image
    const dropArea = document.getElementById('drop-area');

    if (dropArea && imageInput) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.add('drag-over'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.remove('drag-over'), false);
        });

        dropArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            imageInput.files = files;
            
            const [file] = files;
            if (file) {
                previewImg.src = URL.createObjectURL(file);
                previewImg.classList.remove('d-none');
                noImage.classList.add('d-none');
            }
        }
    }
</script>
@endsection