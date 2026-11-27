@extends('layouts.admin') {{-- Pastikan path ini benar --}}

@section('admin_content') {{-- Harus sama dengan @yield di layout --}}

<div class="admin-about-wrapper">
    <div class="header-section mb-4">
        <h2 class="title">Pengaturan Halaman About</h2>
        <p class="subtitle">Kelola cerita, visi, dan profil founder perusahaan Anda.</p>
    </div>

    @if(session('success'))
        <div class="alert custom-alert-success">
            <span class="icon">✨</span> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <!-- Sisi Kiri: Input Teks Utama -->
            <div class="col-lg-8">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-body-content">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-floating-group">
                                    <label class="custom-label">Nama Founder</label>
                                    <input type="text" name="founder_name" class="custom-input" value="{{ old('founder_name', $setting->founder_name) }}" placeholder="Contoh: John Doe">
                                </div>
                            </div>
                        </div>

                        <!-- Language Tabs -->
                        <ul class="form-tabs">
                            <li class="tab-item active" data-tab="about-id">Bahasa Indonesia</li>
                            <li class="tab-item" data-tab="about-en">English (EN)</li>
                        </ul>

                        <div id="about-id" class="tab-content active">
                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Heading Utama (ID)</label>
                                <input type="text" name="heading" class="custom-input" value="{{ old('heading', $setting->getRawOriginal('heading') ?? $setting->heading) }}" placeholder="Judul Halaman About">
                            </div>

                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Quote / Slogan (ID)</label>
                                <input type="text" name="quote" class="custom-input" value="{{ old('quote', $setting->getRawOriginal('quote') ?? $setting->quote) }}" placeholder="Masukkan kutipan inspiratif...">
                            </div>

                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Opening Story (Cerita Pembuka - ID)</label>
                                <textarea name="opening_story" class="custom-textarea" rows="6" placeholder="Ceritakan sejarah atau latar belakang...">{{ old('opening_story', $setting->getRawOriginal('opening_story') ?? $setting->opening_story) }}</textarea>
                            </div>

                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Teks Misi (Mission Text - ID)</label>
                                <textarea name="mission_text" class="custom-textarea" rows="4" placeholder="Jelaskan misi perusahaan Anda...">{{ old('mission_text', $setting->getRawOriginal('mission_text') ?? $setting->mission_text) }}</textarea>
                            </div>
                        </div>

                        <div id="about-en" class="tab-content">
                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Heading Utama (EN)</label>
                                <input type="text" name="heading_en" class="custom-input" value="{{ old('heading_en', $setting->heading_en) }}" placeholder="About Page Heading">
                            </div>

                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Quote / Slogan (EN)</label>
                                <input type="text" name="quote_en" class="custom-input" value="{{ old('quote_en', $setting->quote_en) }}" placeholder="Enter inspiring quote...">
                            </div>

                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Opening Story (Cerita Pembuka - EN)</label>
                                <textarea name="opening_story_en" class="custom-textarea" rows="6" placeholder="Tell the history or background...">{{ old('opening_story_en', $setting->opening_story_en) }}</textarea>
                            </div>

                            <div class="form-floating-group mb-4">
                                <label class="custom-label">Teks Misi (Mission Text - EN)</label>
                                <textarea name="mission_text_en" class="custom-textarea" rows="4" placeholder="Explain your company mission...">{{ old('mission_text_en', $setting->mission_text_en) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sisi Kanan: Upload Foto & Actions -->
            <div class="col-lg-4">
                <div class="custom-card shadow-sm mb-4">
                    <div class="card-header-simple">Profil Founder</div>
                    <div class="card-body-content text-center">
                        <div class="image-preview-container mb-3">
                            @if($setting->image_path)
                                <img src="{{ asset('storage/' . $setting->image_path) }}" id="preview-img" class="img-preview">
                            @else
                                <div class="no-image" id="no-image">
                                    <span class="icon">📷</span>
                                    <p>Belum ada foto</p>
                                </div>
                                <img src="" id="preview-img" class="img-preview d-none">
                            @endif
                        </div>
                        <div class="custom-file-upload">
                            <input type="file" name="image" id="image-input" class="file-input">
                            <label for="image-input" class="btn-outline-custom">Ganti Foto Profil</label>
                            <small class="text-muted d-block mt-2">JPG, PNG. Max 2MB.</small>
                        </div>
                    </div>
                </div>

                <div class="action-card mt-4">
                    <button type="submit" class="btn-save-primary">
                        <span class="btn-text">Simpan Perubahan</span>
                        <span class="btn-icon">💾</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    /* Global Wrapper */
    .admin-about-wrapper {
        padding: 20px;
        background-color: #f8f9fc;
    }

    .header-section .title {
        font-weight: 800;
        color: #2e384d;
        letter-spacing: -0.5px;
    }

    .header-section .subtitle {
        color: #707a89;
        font-size: 0.95rem;
    }

    /* Custom Card Style */
    .custom-card {
        background: #ffffff;
        border-radius: 15px;
        border: 1px solid #edf2f9;
        overflow: hidden;
    }

    .card-header-simple {
        padding: 15px 25px;
        font-weight: 700;
        color: #4e73df;
        border-bottom: 1px solid #edf2f9;
        background-color: #fcfdfe;
    }

    .card-body-content {
        padding: 25px;
    }

    /* Input & Textarea Styling */
    .custom-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #4a5568;
        margin-bottom: 8px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .custom-input, .custom-textarea {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        background-color: #fdfdfd;
        color: #2d3748;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .custom-input:focus, .custom-textarea:focus {
        outline: none;
        border-color: #4e73df;
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
    }

    /* Image Preview Styling */
    .image-preview-container {
        width: 100%;
        height: 250px;
        background: #f7fafc;
        border-radius: 12px;
        border: 2px dashed #cbd5e0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .img-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .no-image {
        text-align: center;
        color: #a0aec0;
    }

    .no-image .icon { font-size: 3rem; margin-bottom: 10px; display: block; }

    /* Button Styling */
    .btn-save-primary {
        width: 100%;
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: white;
        border: none;
        padding: 16px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3);
    }

    .btn-save-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(78, 115, 223, 0.4);
    }

    .btn-outline-custom {
        display: inline-block;
        padding: 8px 20px;
        border: 2px solid #4e73df;
        color: #4e73df;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-outline-custom:hover {
        background: #4e73df;
        color: white;
    }

    .file-input { display: none; }

    /* Alert Styling */
    .custom-alert-success {
        background-color: #c6f6d5;
        border-left: 5px solid #38a169;
        color: #22543d;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 25px;
        font-weight: 600;
    }
</style>

<script>
    // Preview gambar sebelum diupload
    document.getElementById('image-input').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            const preview = document.getElementById('preview-img');
            const noImage = document.getElementById('no-image');

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            if(noImage) noImage.classList.add('d-none');
        }
    };
</script>
@endsection
