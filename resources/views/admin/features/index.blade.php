@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section">
        <div class="header-left">
            <h2 class="title">Manajemen Fitur Utama</h2>
            <p class="subtitle">Kelola layanan dan keunggulan yang ditampilkan di halaman beranda.</p>
        </div>
        <a href="{{ route('admin.features.create') }}" class="btn-primary">
            <span class="btn-icon">+</span>
            Tambah Fitur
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
                        <th width="80">Urutan</th>
                        <th>Fitur / Layanan</th>
                        <th>Ikon</th>
                        <th>Gambar</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($features as $item)
                    <tr>
                        <td class="text-center">
                            <span class="order-badge">{{ $item->order ?? 0 }}</span>
                        </td>
                        <td>
                            <div class="feature-title">{{ $item->title }}</div>
                            <div class="feature-description">{{ Str::limit($item->description, 60) }}</div>
                        </td>
                        <td>
                            <code class="icon-code">{{ $item->icon }}</code>
                        </td>
                        <td>
                            @if($item->image)
                                <div class="img-preview-mini">
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}">
                                </div>
                            @else
                                <span class="empty-image">Tidak ada foto</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.features.edit', $item->id) }}" class="btn-action edit" title="Edit Fitur">
                                    Edit
                                </a>
                                <form action="{{ route('admin.features.destroy', $item->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Apakah Anda yakin ingin menghapus fitur ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action delete" title="Hapus Fitur">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            <div class="empty-state-content">
                                <div class="empty-state-icon"></div>
                                <p>Belum ada fitur yang ditambahkan</p>
                                <a href="{{ route('admin.features.create') }}" class="btn-primary-small">Tambah Fitur Sekarang</a>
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
/* ============================================
   VARIABLES
============================================ */
:root {
    --primary: #3b82f6;
    --primary-dark: #2563eb;
    --primary-light: #eff6ff;
    --success: #10b981;
    --success-light: #ecfdf5;
    --danger: #dc2626;
    --danger-light: #fef2f2;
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

/* ============================================
   BUTTONS
============================================ */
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
    border: none;
    cursor: pointer;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
}

.btn-icon {
    font-size: 18px;
    font-weight: 700;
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
    transition: var(--transition);
}

.btn-primary-small:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

/* ============================================
   ALERT SUCCESS
============================================ */
.alert-success-custom {
    background: var(--success-light);
    border-left: 4px solid var(--success);
    padding: 16px 20px;
    border-radius: var(--radius);
    margin-bottom: 24px;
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
    font-size: 14px;
}

/* ============================================
   CUSTOM CARD & TABLE
============================================ */
.custom-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    transition: var(--transition);
}

.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.custom-table {
    width: 100%;
    border-collapse: collapse;
    background: var(--white);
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
    letter-spacing: 0.05em;
    color: var(--gray);
    border-bottom: 2px solid var(--border);
}

.custom-table td {
    padding: 16px 20px;
    vertical-align: middle;
    border-bottom: 1px solid var(--border);
    transition: var(--transition);
}

.custom-table tbody tr {
    transition: var(--transition);
}

.custom-table tbody tr:hover {
    background: linear-gradient(90deg, var(--light) 0%, var(--white) 100%);
}

/* ============================================
   TABLE CONTENT STYLES
============================================ */
.order-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
    color: #0369a1;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 13px;
}

.feature-title {
    font-weight: 700;
    color: var(--dark);
    font-size: 15px;
    margin-bottom: 6px;
}

.feature-description {
    font-size: 12px;
    color: var(--gray);
    line-height: 1.4;
}

.icon-code {
    background: var(--light);
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
    color: var(--primary);
    font-weight: 600;
    font-family: monospace;
}

/* Image Preview */
.img-preview-mini {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid var(--primary);
    background: var(--light);
    transition: var(--transition);
}

.img-preview-mini:hover {
    transform: scale(1.1);
    box-shadow: var(--shadow-md);
}

.img-preview-mini img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.empty-image {
    font-size: 12px;
    color: var(--gray-light);
    font-style: italic;
}

/* ============================================
   ACTION BUTTONS
============================================ */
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
    display: inline-flex;
    align-items: center;
    gap: 4px;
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

/* ============================================
   EMPTY STATE
============================================ */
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
    content: "⚙️";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 40px;
    opacity: 0.5;
}

.empty-state-content p {
    color: var(--gray);
    font-size: 14px;
    margin: 0;
}

/* ============================================
   RESPONSIVE DESIGN
============================================ */
@media (max-width: 1024px) {
    .admin-about-wrapper {
        padding: 20px 24px;
    }

    .title {
        font-size: 24px;
    }

    .custom-table th,
    .custom-table td {
        padding: 12px 16px;
    }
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

    .title {
        font-size: 22px;
    }

    .subtitle {
        font-size: 13px;
    }

    /* Table menjadi card layout di mobile */
    .custom-table thead {
        display: none;
    }

    .custom-table,
    .custom-table tbody,
    .custom-table tr,
    .custom-table td {
        display: block;
        width: 100%;
    }

    .custom-table tr {
        margin-bottom: 16px;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        background: var(--white);
        padding: 12px;
    }

    .custom-table td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border: none;
        border-bottom: 1px solid var(--border);
    }

    .custom-table td:last-child {
        border-bottom: none;
    }

    .custom-table td::before {
        content: attr(data-label);
        font-weight: 700;
        font-size: 11px;
        text-transform: uppercase;
        color: var(--gray);
        min-width: 100px;
    }
}

@media (max-width: 576px) {
    .admin-about-wrapper {
        padding: 12px 16px;
    }

    .action-buttons {
        flex-direction: column;
        width: 100%;
    }

    .btn-action {
        justify-content: center;
        width: 100%;
    }
}

/* ============================================
   UTILITY CLASSES
============================================ */
.text-center {
    text-align: center;
}

.mb-4 {
    margin-bottom: 16px;
}

.shadow-sm {
    box-shadow: var(--shadow-sm);
}

/* ============================================
   ANIMATIONS
============================================ */
@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Custom scrollbar */
.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: var(--border);
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: var(--primary);
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: var(--primary-dark);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto hide alert after 3 seconds
    const alert = document.querySelector('.alert-success-custom');
    if (alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 500);
        }, 3000);
    }

    // Add data-label attributes for responsive table
    const tableHeaders = document.querySelectorAll('.custom-table thead th');
    const tableRows = document.querySelectorAll('.custom-table tbody tr');

    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                const headerText = tableHeaders[index].innerText;
                cell.setAttribute('data-label', headerText);
            }
        });
    });
});
</script>
@endsection
