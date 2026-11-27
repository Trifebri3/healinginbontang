@extends('layouts.admin')

@section('admin_content')
<style>
    .admin-container { padding: 40px 5%; background: #f8fafc; min-height: 100vh; font-family: 'Inter', sans-serif; }
    .grid-layout { display: grid; grid-template-columns: 350px 1fr; gap: 30px; }

    /* Form Card */
    .card { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); height: fit-content; }
    .card h3 { margin-top: 0; margin-bottom: 20px; font-size: 1.2rem; color: #0f172a; }

    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-size: 0.85rem; font-weight: 700; color: #64748b; margin-bottom: 5px; }
    .form-group input { width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; }

    .btn-save { width: 100%; padding: 12px; background: #1a4f8b; color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; margin-top: 10px; transition: 0.3s; }
    .btn-save:hover { background: #3b82f6; }

    /* Table Styling */
    .table-card { background: white; border-radius: 20px; padding: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; padding: 12px; color: #64748b; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; }
    td { padding: 15px 12px; border-bottom: 1px solid #f8fafc; vertical-align: middle; }

    .logo-preview { width: 80px; height: 40px; object-fit: contain; background: #f1f5f9; border-radius: 6px; padding: 5px; }
    .btn-delete { color: #ef4444; background: #fef2f2; border: none; padding: 8px; border-radius: 6px; cursor: pointer; transition: 0.2s; }
    .btn-delete:hover { background: #ef4444; color: white; }
</style>

<div class="admin-container">
    <h1 style="margin-bottom: 30px; font-weight: 800;">Management Client / Brand</h1>

    <div class="grid-layout">
        <!-- Kolom Kiri: Form Tambah -->
        <div class="card">
            <h3>Tambah Client Baru</h3>
            <form action="{{ route('admin.clients.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Nama Perusahaan</label>
                    <input type="text" name="name" placeholder="Misal: PT. Pertamina" required>
                </div>

                <div class="form-group">
                    <label>Logo Brand (PNG/SVG)</label>
                    <input type="file" name="logo" accept="image/*" required>
                    <small style="color: #94a3b8; font-size: 0.7rem;">Gunakan background transparan.</small>
                </div>

                <div class="form-group">
                    <label>Link Website (Opsional)</label>
                    <input type="url" name="website_link" placeholder="https://client-site.com">
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="is_active" checked style="width: auto;">
                    <label style="margin: 0;">Tampilkan di Web</label>
                </div>

                <button type="submit" class="btn-save">Simpan Client</button>
            </form>
        </div>

        <!-- Kolom Kanan: Daftar Client -->
        <div class="table-card">
            @if(session('success'))
                <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 10px; margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Nama Client</th>
                        <th>Link</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/' . $client->logo) }}" class="logo-preview">
                        </td>
                        <td><strong>{{ $client->name }}</strong></td>
                        <td>
                            <small class="text-muted">{{ $client->website_link ?? '-' }}</small>
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('admin.clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Hapus client ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #94a3b8; padding: 40px;">Belum ada data client.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
