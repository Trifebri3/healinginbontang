@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section">
        <div class="header-left">
            <h2 class="title">Manajemen Galeri</h2>
            <p class="subtitle">Kelola foto dan video galeri dengan tampilan Bento Grid.</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn-primary">
            <span class="btn-icon">+</span>
            Tambah Foto
        </a>
    </div>

    @if(session('success'))
    <div class="alert-success-custom mb-4">
        <div class="alert-content">
            <span class="alert-icon">✓</span>
            <p>{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @php
        $totalGalViews = \App\Models\Gallery::sum('views');
        $topGal = \App\Models\Gallery::orderByDesc('views')->first();
        $topGalId = ($topGal && $topGal->views > 0) ? $topGal->id : null;
    @endphp
    @include('admin.partials.content_stats_bar', ['cards' => [
        ['label' => 'Total Foto Galeri', 'value' => number_format(\App\Models\Gallery::count()), 'sub' => 'Foto terunggah', 'color' => '#0284c7'],
        ['label' => 'Total Dilihat (Views)', 'value' => number_format($totalGalViews), 'sub' => 'Halaman detail galeri', 'color' => '#10b981'],
        ['label' => 'Foto Paling Favorit', 'value' => $topGal->title ?? '-', 'sub' => $topGal ? number_format($topGal->views) . ' views' : 'Belum ada views', 'color' => '#f59e0b', 'highlight' => true, 'small_value' => true],
    ]])

    <div class="custom-card shadow-sm">
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th width="100">Tipe</th>
                        <th width="90">Dilihat</th>
                        <th width="80">Urutan</th>
                        <th width="80">Status</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($galleries as $index => $item)
                    <tr>
                        <td class="text-center">
                            <span class="number-badge">{{ $galleries->firstItem() + $index }}</span>
                        </td>
                        <td>
                            <div class="image-preview-mini">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}">
                            </div>
                        </td>
                        <td>
                            <div class="gallery-title">
                                {{ $item->title }}
                                @if($topGalId === $item->id)
                                    <span style="display:inline-block;margin-left:6px;padding:2px 7px;border-radius:99px;background:#fef3c7;color:#b45309;font-size:0.65rem;font-weight:800;">FAVORIT</span>
                                @endif
                            </div>
                            @if($item->description)
                                <div class="gallery-desc">{{ Str::limit($item->description, 50) }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="type-badge type-{{ $item->type }}">
                                @if($item->type == 'normal') Normal
                                @elseif($item->type == 'large') Large (2x2)
                                @else Wide (2x1)
                                @endif
                            </span>
                        </td>
                        <td class="text-center">
                            <span style="display:inline-block;padding:4px 9px;border-radius:99px;background:#f0f9ff;color:#0369a1;font-weight:800;font-size:0.75rem;">
                                {{ number_format($item->views ?? 0) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="order-badge">{{ $item->order }}</span>
                        </td>
                        <td class="text-center">
                            @if($item->is_active)
                                <span class="status-badge active">Aktif</span>
                            @else
                                <span class="status-badge inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.galleries.edit', $item->id) }}" class="btn-action edit" title="Edit">Edit</a>
                                <form action="{{ route('admin.galleries.destroy', $item->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action delete" title="Hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            <div class="empty-state-content">
                                <div class="empty-state-icon"></div>
                                <p>Belum ada foto galeri</p>
                                <a href="{{ route('admin.galleries.create') }}" class="btn-primary-small">Tambah Foto Sekarang</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($galleries->hasPages())
        <div class="pagination-wrapper">
            {{ $galleries->links() }}
        </div>
        @endif
    </div>
</div>

<style>
:root {
    --primary: #3b82f6;
    --primary-dark: #2563eb;
    --primary-light: #eff6ff;
    --success: #10b981;
    --success-light: #ecfdf5;
    --danger: #dc2626;
    --danger-light: #fef2f2;
    --warning: #f59e0b;
    --warning-light: #fffbeb;
    --dark: #1e293b;
    --gray: #64748b;
    --gray-light: #94a3b8;
    --border: #e2e8f0;
    --light: #f8fafc;
    --white: #ffffff;
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --radius: 8px;
    --radius-lg: 12px;
    --transition: all 0.3s ease;
}

.admin-about-wrapper {
    padding: 28px 32px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    min-height: calc(100vh - 70px);
}

.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    flex-wrap: wrap;
    gap: 16px;
}

.header-left {
    flex: 1;
}

.title {
    font-size: 28px;
    font-weight: 800;
    background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0 0 8px 0;
    letter-spacing: -0.5px;
}

.subtitle {
    color: var(--gray);
    font-size: 14px;
    margin: 0;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: var(--white);
    padding: 12px 24px;
    border-radius: var(--radius);
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
}

.btn-icon {
    font-size: 18px;
    font-weight: 700;
}

.alert-success-custom {
    background: var(--success-light);
    border-left: 4px solid var(--success);
    padding: 16px 20px;
    border-radius: var(--radius);
    animation: slideInDown 0.5s ease;
}

.alert-content {
    display: flex;
    align-items: center;
    gap: 12px;
}

.alert-icon {
    width: 24px;
    height: 24px;
    background: var(--success);
    color: var(--white);
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
}

.alert-content p {
    margin: 0;
    color: #065f46;
    font-weight: 500;
}

.custom-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
}

.table-responsive {
    overflow-x: auto;
}

.custom-table {
    width: 100%;
    border-collapse: collapse;
}

.custom-table thead {
    background: linear-gradient(135deg, var(--light) 0%, #f1f5f9 100%);
}

.custom-table th {
    padding: 16px 20px;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--gray);
    border-bottom: 2px solid var(--border);
}

.custom-table td {
    padding: 16px 20px;
    vertical-align: middle;
    border-bottom: 1px solid var(--border);
}

.custom-table tbody tr:hover {
    background: linear-gradient(90deg, var(--light) 0%, var(--white) 100%);
}

.number-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    background: var(--light);
    color: var(--gray);
    border-radius: 50%;
    font-weight: 600;
    font-size: 13px;
}

.image-preview-mini {
    width: 60px;
    height: 60px;
    border-radius: var(--radius);
    overflow: hidden;
    background: var(--light);
    border: 1px solid var(--border);
}

.image-preview-mini img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-title {
    font-weight: 700;
    color: var(--dark);
    font-size: 14px;
    margin-bottom: 4px;
}

.gallery-desc {
    font-size: 12px;
    color: var(--gray);
}

.type-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.type-normal {
    background: var(--light);
    color: var(--gray);
}

.type-large {
    background: var(--primary-light);
    color: var(--primary);
}

.type-wide {
    background: var(--warning-light);
    color: var(--warning);
}

.order-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    background: var(--light);
    color: var(--gray);
    padding: 4px 8px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 12px;
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.status-badge.active {
    background: var(--success-light);
    color: var(--success);
}

.status-badge.inactive {
    background: var(--danger-light);
    color: var(--danger);
}

.action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
}

.btn-action {
    padding: 6px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: var(--transition);
}

.btn-action.edit {
    background: var(--primary-light);
    color: var(--primary);
}

.btn-action.edit:hover {
    background: var(--primary);
    color: var(--white);
    transform: translateY(-2px);
}

.btn-action.delete {
    background: var(--danger-light);
    color: var(--danger);
}

.btn-action.delete:hover {
    background: var(--danger);
    color: var(--white);
    transform: translateY(-2px);
}

.delete-form {
    display: inline-block;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state-content {
    max-width: 300px;
    margin: 0 auto;
}

.empty-state-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, var(--light) 0%, var(--border) 100%);
    border-radius: 50%;
    position: relative;
}

.empty-state-icon::before {
    content: "🖼️";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 40px;
    opacity: 0.5;
}

.btn-primary-small {
    display: inline-block;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: var(--white);
    padding: 8px 16px;
    border-radius: var(--radius);
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    margin-top: 16px;
}

.pagination-wrapper {
    padding: 20px;
    display: flex;
    justify-content: center;
    border-top: 1px solid var(--border);
}

@media (max-width: 768px) {
    .admin-about-wrapper {
        padding: 16px 20px;
    }
    .header-section {
        flex-direction: column;
        align-items: flex-start;
    }
    .btn-primary {
        width: 100%;
        justify-content: center;
    }
}

@keyframes slideInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.text-center { text-align: center; }
.mb-4 { margin-bottom: 16px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const alert = document.querySelector('.alert-success-custom');
    if (alert) {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    }
});
</script>
@endsection
