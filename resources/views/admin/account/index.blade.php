@extends('layouts.admin')

@section('admin_content')
<div style="max-width: 960px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px;">
    <div>
        <h2 style="font-size: 1.55rem; font-weight: 800; color: #0f172a; margin: 0;">Pengaturan Akun &amp; Keamanan</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 4px 0 0;">Ubah nama, email login, ganti password admin, dan pantau status keamanan website.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 20px;">
        {{-- Card 1: Edit Nama & Email --}}
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);">
            <h3 style="margin: 0 0 6px; font-size: 1.05rem; font-weight: 800; color: #0f172a;">Profil &amp; Email Login</h3>
            <p style="margin: 0 0 18px; font-size: 0.82rem; color: #64748b;">Jika mengganti email, wajib memasukkan password saat ini untuk verifikasi.</p>

            <form action="{{ route('admin.account.profile') }}" method="POST" style="display: flex; flex-direction: column; gap: 14px;">
                @csrf
                @method('PATCH')

                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width:100%;padding:10px 13px;border:1.5px solid #cbd5e1;border-radius:9px;font-size:0.9rem;">
                </div>

                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Email Login Admin</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width:100%;padding:10px 13px;border:1.5px solid #cbd5e1;border-radius:9px;font-size:0.9rem;">
                </div>

                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Password Saat Ini <small style="color:#64748b;font-weight:400;">(wajib jika ubah email)</small></label>
                    <input type="password" name="current_password" autocomplete="current-password" placeholder="Masukkan password saat ini" style="width:100%;padding:10px 13px;border:1.5px solid #cbd5e1;border-radius:9px;font-size:0.9rem;">
                </div>

                <div style="padding-top: 4px;">
                    <button type="submit" style="width:100%;padding:11px 16px;background:#0284c7;color:#ffffff;border:none;border-radius:10px;font-size:0.9rem;font-weight:700;cursor:pointer;">
                        Simpan Profil &amp; Email
                    </button>
                </div>
            </form>
        </div>

        {{-- Card 2: Ganti Password --}}
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);">
            <h3 style="margin: 0 0 6px; font-size: 1.05rem; font-weight: 800; color: #0f172a;">Ganti Password</h3>
            <p style="margin: 0 0 18px; font-size: 0.82rem; color: #64748b;">Minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, dan angka. Perangkat lain otomatis logout.</p>

            <form action="{{ route('admin.account.password') }}" method="POST" style="display: flex; flex-direction: column; gap: 14px;">
                @csrf
                @method('PUT')

                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Password Lama</label>
                    <input type="password" name="current_password" required autocomplete="current-password" placeholder="Masukkan password lama" style="width:100%;padding:10px 13px;border:1.5px solid #cbd5e1;border-radius:9px;font-size:0.9rem;">
                </div>

                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Password Baru</label>
                    <input type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter (huruf besar, kecil & angka)" style="width:100%;padding:10px 13px;border:1.5px solid #cbd5e1;border-radius:9px;font-size:0.9rem;">
                </div>

                <div>
                    <label style="display:block;font-size:0.82rem;font-weight:700;color:#334155;margin-bottom:5px;">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password baru" style="width:100%;padding:10px 13px;border:1.5px solid #cbd5e1;border-radius:9px;font-size:0.9rem;">
                </div>

                <div style="padding-top: 4px;">
                    <button type="submit" style="width:100%;padding:11px 16px;background:#0f172a;color:#ffffff;border:none;border-radius:10px;font-size:0.9rem;font-weight:700;cursor:pointer;">
                        Perbarui Password &amp; Amankan Sesi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Card 3: Status Keamanan Sistem --}}
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;">
            <h3 style="margin:0;font-size:1.05rem;font-weight:800;color:#0f172a;">Status Keamanan Sistem</h3>
            <span style="padding:4px 10px;border-radius:99px;background:#f0f9ff;color:#0369a1;font-size:0.78rem;font-weight:700;">Total Akun Admin: {{ $totalAdmins }}</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 10px;">
            @foreach($securityChecks as $chk)
                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;background:{{ $chk['ok'] ? '#f0fdf4' : '#fef2f2' }};border:1px solid {{ $chk['ok'] ? '#bbf7d0' : '#fecaca' }};font-size:0.82rem;font-weight:700;color:{{ $chk['ok'] ? '#166534' : '#991b1b' }};">
                    <span>{{ $chk['label'] }}</span>
                    <span>{{ $chk['ok'] ? 'AMAN' : 'PERLU CEK' }}</span>
                </div>
            @endforeach
        </div>

        <p style="margin: 14px 0 0; font-size: 0.78rem; color: #64748b; line-height: 1.5;">
            Tips keamanan server production: pastikan di file <code>.env</code> hosting diset <code>APP_ENV=production</code>, <code>APP_DEBUG=false</code>, <code>SESSION_ENCRYPT=true</code>, dan <code>SESSION_SECURE_COOKIE=true</code>.
        </p>
    </div>
</div>
@endsection
