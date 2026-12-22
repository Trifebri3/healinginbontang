@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper" style="max-width: 960px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0;">Pengaturan Situs & Teks Section</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 4px 0 0;">Ubah seluruh teks judul section beranda, kontak footer, media sosial, gambar keunggulan, dan tombol CTA langsung dari database.</p>
    </div>

    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #10b981; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; color: #065f46; font-size: 0.9rem; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div style="background: #fef2f2; border: 1px solid #ef4444; border-radius: 10px; padding: 14px 18px; margin-bottom: 20px; color: #991b1b; font-size: 0.88rem;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.site-settings.update') }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 20px;">
        @csrf

        {{-- 1. Identitas, Kontak & Footer --}}
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px;">
            <h3 style="margin: 0 0 16px; font-size: 1.05rem; font-weight: 800; color: #0369a1;">Identitas, Kontak & Footer</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Nama Brand</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $setting->site_name) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">No. Telepon Tampilan</label>
                    <input type="text" name="phone_display" value="{{ old('phone_display', $setting->phone_display) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Email</label>
                    <input type="email" name="email" value="{{ old('email', $setting->email) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Alamat / Lokasi</label>
                    <input type="text" name="address" value="{{ old('address', $setting->address) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Tagline Footer</label>
                    <textarea name="tagline" rows="2" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">{{ old('tagline', $setting->tagline) }}</textarea>
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">URL Instagram</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">URL TikTok</label>
                    <input type="url" name="tiktok_url" value="{{ old('tiktok_url', $setting->tiktok_url) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">URL Facebook</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $setting->facebook_url) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
            </div>
        </div>

        {{-- 2. Hero Trust Pills --}}
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px;">
            <h3 style="margin: 0 0 16px; font-size: 1.05rem; font-weight: 800; color: #0369a1;">Badge & Trust Bar Hero</h3>
            <div style="display: grid; gap: 14px;">
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Label Tanpa Minimal Peserta</label>
                    <input type="text" name="hero_no_min_label" value="{{ old('hero_no_min_label', $setting->hero_no_min_label) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Daftar Trust Pills <small style="color:#64748b;font-weight:400;">(1 pill per baris)</small></label>
                    <textarea name="hero_trust_pills" data-plain="true" rows="3" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">{{ old('hero_trust_pills', $setting->hero_trust_pills) }}</textarea>
                </div>
            </div>
        </div>

        {{-- 3. Judul Section Paket, Destinasi & Armada --}}
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px;">
            <h3 style="margin: 0 0 16px; font-size: 1.05rem; font-weight: 800; color: #0369a1;">Header Section Beranda</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                {{-- Paket --}}
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Paket — Eyebrow</label>
                    <input type="text" name="pkg_eyebrow" value="{{ old('pkg_eyebrow', $setting->pkg_eyebrow) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Paket — Judul</label>
                    <input type="text" name="pkg_title" value="{{ old('pkg_title', $setting->pkg_title) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Paket — Subjudul</label>
                    <input type="text" name="pkg_subtitle" value="{{ old('pkg_subtitle', $setting->pkg_subtitle) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Paket — Banner Tanpa Minimal Peserta</label>
                    <input type="text" name="pkg_banner_text" value="{{ old('pkg_banner_text', $setting->pkg_banner_text) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>

                {{-- Destinasi --}}
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Destinasi — Eyebrow</label>
                    <input type="text" name="desti_eyebrow" value="{{ old('desti_eyebrow', $setting->desti_eyebrow) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Destinasi — Judul</label>
                    <input type="text" name="desti_title" value="{{ old('desti_title', $setting->desti_title) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Destinasi — Subjudul</label>
                    <input type="text" name="desti_subtitle" value="{{ old('desti_subtitle', $setting->desti_subtitle) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>

                {{-- Armada --}}
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Armada — Eyebrow</label>
                    <input type="text" name="armada_eyebrow" value="{{ old('armada_eyebrow', $setting->armada_eyebrow) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Armada — Judul</label>
                    <input type="text" name="armada_title" value="{{ old('armada_title', $setting->armada_title) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Armada — Subjudul</label>
                    <input type="text" name="armada_subtitle" value="{{ old('armada_subtitle', $setting->armada_subtitle) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>

                {{-- Keunggulan --}}
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Keunggulan — Badge</label>
                    <input type="text" name="why_badge" value="{{ old('why_badge', $setting->why_badge) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Keunggulan — Judul</label>
                    <input type="text" name="why_title" value="{{ old('why_title', $setting->why_title) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Keunggulan — Subjudul</label>
                    <input type="text" name="why_subtitle" value="{{ old('why_subtitle', $setting->why_subtitle) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Keunggulan — Foto Samping</label>
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
                        <img src="{{ $setting->why_image ? asset('storage/' . $setting->why_image) : asset('images/kapal.jpg') }}" style="width:90px;height:60px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" alt="Why Us">
                        <input type="file" name="why_image" accept="image/*">
                    </div>
                </div>

                {{-- Testimoni, Galeri, Artikel --}}
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Testimoni — Eyebrow</label>
                    <input type="text" name="testi_eyebrow" value="{{ old('testi_eyebrow', $setting->testi_eyebrow) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Testimoni — Judul</label>
                    <input type="text" name="testi_title" value="{{ old('testi_title', $setting->testi_title) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Testimoni — Subjudul</label>
                    <input type="text" name="testi_subtitle" value="{{ old('testi_subtitle', $setting->testi_subtitle) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>

                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Galeri — Eyebrow</label>
                    <input type="text" name="galeri_eyebrow" value="{{ old('galeri_eyebrow', $setting->galeri_eyebrow) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Galeri — Judul</label>
                    <input type="text" name="galeri_title" value="{{ old('galeri_title', $setting->galeri_title) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Galeri — Subjudul</label>
                    <input type="text" name="galeri_subtitle" value="{{ old('galeri_subtitle', $setting->galeri_subtitle) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>

                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Artikel — Eyebrow</label>
                    <input type="text" name="artikel_eyebrow" value="{{ old('artikel_eyebrow', $setting->artikel_eyebrow) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Artikel — Judul</label>
                    <input type="text" name="artikel_title" value="{{ old('artikel_title', $setting->artikel_title) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Artikel — Subjudul</label>
                    <input type="text" name="artikel_subtitle" value="{{ old('artikel_subtitle', $setting->artikel_subtitle) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
            </div>
        </div>

        {{-- 4. CTA Kontak Closing --}}
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px;">
            <h3 style="margin: 0 0 16px; font-size: 1.05rem; font-weight: 800; color: #0369a1;">Section CTA Kontak (Bawah)</h3>
            <div style="display: grid; gap: 14px;">
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Judul CTA</label>
                    <input type="text" name="cta_title" value="{{ old('cta_title', $setting->cta_title) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Subjudul CTA</label>
                    <textarea name="cta_subtitle" rows="2" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">{{ old('cta_subtitle', $setting->cta_subtitle) }}</textarea>
                </div>
                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Teks Tombol WA</label>
                    <input type="text" name="cta_button_text" value="{{ old('cta_button_text', $setting->cta_button_text) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end;">
            <button type="submit" style="padding: 12px 28px; background: #0284c7; color: #ffffff; border: none; border-radius: 10px; font-size: 0.95rem; font-weight: 700; cursor: pointer;">
                Simpan Semua Pengaturan Situs
            </button>
        </div>
    </form>
</div>
@endsection
