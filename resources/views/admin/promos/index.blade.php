@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section">
        <div class="header-left">
            <h2 class="title">Manajemen Promo</h2>
            <p class="subtitle">Kelola promo spesial dan tiket diskon untuk menarik wisatawan.</p>
        </div>
        <a href="{{ route('admin.promos.create') }}" class="btn-primary">
            <span class="btn-icon">+</span>
            Tambah Promo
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

    <div class="custom-card shadow-sm">
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Judul Promo</th>
                        <th>Label</th>
                        <th>Berakhir</th>
                        <th>Tiket</th>
                        <th width="80">Status</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promos as $index => $promo)
                    <tr>
                        <td class="text-center">
                            <span class="number-badge">{{ $loop->iteration }}</span>
                        </td>
                        <td>
                            <div class="promo-title">{{ $promo->title }}</div>
                            <div class="promo-desc">{{ Str::limit($promo->description, 60) }}</div>
                        </td>
                        <td>
                            <span class="label-badge">{{ $promo->label }}</span>
                        </td>
                        <td>
                            <div class="date-info">
                                <div>{{ \Carbon\Carbon::parse($promo->end_date)->format('d M Y') }}</div>
                                <small class="time-info">{{ \Carbon\Carbon::parse($promo->end_date)->format('H:i') }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="items-count">{{ $promo->items_count ?? $promo->items->count() }} tiket</span>
                        </td>
                        <td class="text-center">
                            @if($promo->is_active)
                                <span class="status-badge active">Aktif</span>
                            @else
                                <span class="status-badge inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.promos.edit', $promo->id) }}" class="btn-action edit" title="Edit Promo">Edit</a>
                                <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Yakin ingin menghapus promo ini? Semua tiket akan terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action delete" title="Hapus Promo">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            <div class="empty-state-content">
                                <div class="empty-state-icon"></div>
                                <p>Belum ada promo yang dibuat</p>
                                <a href="{{ route('admin.promos.create') }}" class="btn-primary-small">Buat Promo Sekarang</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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

.promo-title {
    font-weight: 700;
    color: var(--dark);
    font-size: 14px;
    margin-bottom: 4px;
}

.promo-desc {
    font-size: 12px;
    color: var(--gray);
}

.label-badge {
    display: inline-block;
    padding: 4px 12px;
    background: var(--warning-light);
    color: var(--warning);
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.date-info {
    font-size: 13px;
    color: var(--gray);
}

.time-info {
    font-size: 10px;
    color: var(--gray-light);
}

.items-count {
    display: inline-block;
    padding: 4px 10px;
    background: var(--primary-light);
    color: var(--primary);
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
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
    content: "🏷️";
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
