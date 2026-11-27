@extends('layouts.admin')

@section('admin_content')
<div class="admin-container">
    <div class="card-hero-config">
        <!-- Header Section -->
        <div class="card-header-gradient">
            <h2 class="header-title">Konfigurasi Hero Section</h2>
            <p class="header-subtitle">Update tampilan utama website Anda di sini.</p>
        </div>

        <!-- Form Section -->
        <form action="{{ route('admin.hero.store') }}" method="POST" class="form-body" id="heroForm">
            @csrf

            <!-- Alert Success -->
            @if(session('success'))
                <div class="alert alert-success">
                    <span class="icon">✅</span>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Language Tabs -->
            <ul class="form-tabs">
                <li class="tab-item active" data-tab="hero-id">Bahasa Indonesia</li>
                <li class="tab-item" data-tab="hero-en">English (EN)</li>
            </ul>

            <div id="hero-id" class="tab-content active">
                <div class="input-grid">
                    <!-- Title -->
                    <div class="form-group">
                        <label for="title">Judul Utama (Title) <span class="required" style="color: #ef4444;">*</span></label>
                        <input type="text" name="title" id="title"
                               class="custom-input"
                               value="{{ old('title', $hero->getRawOriginal('title') ?? $hero->title) }}"
                               placeholder="Contoh: Jelajahi Keindahan Bontang" required>
                    </div>

                    <!-- Subtitle -->
                    <div class="form-group">
                        <label for="subtitle">Sub Judul (Subtitle) <span class="required" style="color: #ef4444;">*</span></label>
                        <input type="text" name="subtitle" id="subtitle"
                               class="custom-input"
                               value="{{ old('subtitle', $hero->getRawOriginal('subtitle') ?? $hero->subtitle) }}"
                               placeholder="Contoh: Paket Wisata Terbaik" required>
                    </div>
                </div>
            </div>

            <div id="hero-en" class="tab-content">
                <div class="input-grid">
                    <!-- Title EN -->
                    <div class="form-group">
                        <label for="title_en">Judul Utama (Title) - EN</label>
                        <input type="text" name="title_en" id="title_en"
                               class="custom-input"
                               value="{{ old('title_en', $hero->title_en) }}"
                               placeholder="Example: Explore the Beauty of Bontang">
                    </div>

                    <!-- Subtitle EN -->
                    <div class="form-group">
                        <label for="subtitle_en">Sub Judul (Subtitle) - EN</label>
                        <input type="text" name="subtitle_en" id="subtitle_en"
                               class="custom-input"
                               value="{{ old('subtitle_en', $hero->subtitle_en) }}"
                               placeholder="Example: Best Tour Packages">
                    </div>
                </div>
            </div>

            <div class="input-grid mt-4" style="margin-top: 1.5rem;">
                <!-- Video URL -->
                <div class="form-group">
                    <label for="video_url">URL Video YouTube</label>
                    <input type="url" name="video_url" id="video_url"
                           class="custom-input"
                           value="{{ old('video_url', $hero->video_url) }}"
                           placeholder="https://www.youtube.com/watch?v=...">
                </div>

                <!-- WA Link -->
                <div class="form-group">
                    <label for="wa_link">Link WhatsApp</label>
                    <input type="text" name="wa_link" id="wa_link"
                           class="custom-input"
                           value="{{ old('wa_link', $hero->wa_link) }}"
                           placeholder="https://wa.me/628123456789">
                </div>
            </div>

            <!-- Footer Action -->
            <div class="form-actions">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* 1. Layout Base */
    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* 2. Card Styling */
    .card-hero-config {
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        border: 1px solid #f1f5f9;
    }

    .card-header-gradient {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        padding: 2rem;
        color: white;
    }

    .header-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .header-subtitle {
        color: #dbeafe;
        font-size: 0.875rem;
    }

    /* 3. Form & Grid */
    .form-body {
        padding: 2rem;
    }

    .input-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 1.5rem;
    }

    @media (min-width: 768px) {
        .input-grid { grid-template-columns: repeat(2, 1fr); }
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-group label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #334155;
    }

    /* 4. Inputs */
    .custom-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.6rem;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background-color: #f8fafc;
    }

    .custom-input:focus {
        background-color: #ffffff;
        border-color: #3b82f6;
        outline: none;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    /* 5. Buttons */
    .form-actions {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: flex-end;
    }

    .btn-submit {
        background-color: #2563eb;
        color: white;
        font-weight: 600;
        padding: 0.8rem 2rem;
        border-radius: 0.6rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-submit:hover {
        background-color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    .btn-submit:active { transform: translateY(0); }

    /* 6. Alerts & Toasts */
    .alert {
        padding: 1rem;
        border-radius: 0.6rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.9rem;
    }

    .alert-success {
        background-color: #ecfdf5;
        border: 1px solid #10b981;
        color: #065f46;
    }

    /* 7. Extra Animations */
    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .btn-loading {
        opacity: 0.7;
        pointer-events: none;
        position: relative;
    }

    .btn-loading::after {
        content: "";
        width: 16px;
        height: 16px;
        border: 2px solid transparent;
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.6s linear infinite;
        margin-left: 10px;
    }
</style>

<script>
    // JS Logic tetap sama, disesuaikan dengan class/id baru
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('heroForm');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function() {
            submitBtn.classList.add('btn-loading');
            submitBtn.querySelector('span').innerText = 'Sedang Menyimpan...';
        });

        // Auto-hide alert
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 4000);
        }
    });
</script>
@endsection
