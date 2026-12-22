@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
        <div>
            <h2 class="title">Manajemen Paket Wisata</h2>
            <p class="subtitle">Total terdapat <strong>{{ $packages->count() }}</strong> paket yang terdaftar.</p>
        </div>
        <a href="{{ route('admin.packages.create') }}" class="btn-save-primary" style="width: auto; padding: 12px 25px; text-decoration: none;">
            <span style="margin-right: 8px;">+</span> Tambah Paket Baru
        </a>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
    <div class="alert-success-custom mb-4" data-aos="zoom-in">
        <div class="d-flex align-items-center">
            <span class="alert-icon">✓</span>
            <p>{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @php
        $totalPkgViews = $packages->sum('views');
        $totalPkgClicks = $packages->sum('booking_clicks');
        $topPkg = $packages->sortByDesc(fn ($p) => ($p->booking_clicks * 3) + $p->views)->first();
        $topPkgId = ($topPkg && ($topPkg->views > 0 || $topPkg->booking_clicks > 0)) ? $topPkg->id : null;
    @endphp
    @include('admin.partials.content_stats_bar', ['cards' => [
        ['label' => 'Total Dilihat (Views)', 'value' => number_format($totalPkgViews), 'sub' => 'Semua paket wisata', 'color' => '#0284c7'],
        ['label' => 'Klik Booking WA', 'value' => number_format($totalPkgClicks), 'sub' => 'Minat pemesanan langsung', 'color' => '#10b981'],
        ['label' => 'Paket Paling Favorit', 'value' => $topPkg->name ?? '-', 'sub' => $topPkg ? number_format($topPkg->views) . ' views • ' . number_format($topPkg->booking_clicks) . ' klik WA' : 'Belum ada data', 'color' => '#f59e0b', 'highlight' => true, 'small_value' => true],
    ]])

    <!-- Table Card -->
    <div class="custom-card shadow-sm overflow-hidden" data-aos="fade-up">
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Paket</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th>Statistik</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $package)
                    <tr>
                        <td data-label="Paket" class="pkg-main-cell">
                            <div class="d-flex align-items-center pkg-flex-cell">
                                <div class="img-wrapper mr-3">
                                    <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}">
                                </div>
                                <div style="min-width:0;">
                                    <div class="package-name">
                                        {{ $package->name }}
                                        @if($package->is_pinned)
                                            <span class="pinned-badge">Pin</span>
                                        @endif
                                        @if($topPkgId === $package->id)
                                            <span style="padding:2px 8px;border-radius:99px;background:#fef3c7;color:#b45309;font-size:0.62rem;font-weight:800;white-space:nowrap;">FAVORIT</span>
                                        @endif
                                    </div>
                                    <small class="text-muted">Slug: {{ $package->slug }}</small>
                                </div>
                            </div>
                        </td>
                        <td data-label="Durasi" style="white-space: nowrap;">
                            <span class="badge-duration">{{ $package->duration }}</span>
                        </td>
                        <td data-label="Harga" style="white-space: nowrap;">
                            <div class="price-info">
                                @if($package->old_price)
                                <span class="old-price">Rp {{ number_format($package->old_price, 0, ',', '.') }}</span>
                                @endif
                                <div class="current-price">Rp {{ number_format($package->current_price, 0, ',', '.') }}</div>
                            </div>
                        </td>
                        <td data-label="Statistik" style="white-space: nowrap;">
                            <div style="font-size:0.78rem;font-weight:800;color:#0369a1;">{{ number_format($package->views ?? 0) }} views</div>
                            <div style="font-size:0.74rem;font-weight:700;color:#047857;">{{ number_format($package->booking_clicks ?? 0) }} klik WA</div>
                        </td>
                        <td data-label="Status" style="white-space: nowrap;">
                            @if($package->promo_badge)
                                <span class="promo-badge-text">{{ $package->promo_badge }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td data-label="Prioritas" style="white-space: nowrap;">
                            <div class="priority-info">
                                @if($package->is_pinned)
                                    <span class="priority-pinned">Pin Paling Atas</span>
                                @endif
                                <span class="sort-order-badge">Urutan: {{ $package->sort_order ?? 0 }}</span>
                            </div>
                        </td>
                        <td data-label="Aksi" style="white-space: nowrap;">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn-action edit" title="Edit Data">
                                    ✏️
                                </a>
                                <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action delete" title="Hapus Data">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <p style="font-size: 3rem;">🏝️</p>
                                <p class="text-muted">Belum ada paket wisata yang dibuat.</p>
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
       ROOT VARIABLES
    ============================================ */
    :root {
        --primary: #3b82f6;
        --primary-dark: #2563eb;
        --primary-light: #eff6ff;
        --success: #10b981;
        --success-dark: #059669;
        --success-light: #ecfdf5;
        --warning: #f59e0b;
        --warning-light: #fffbeb;
        --danger: #ef4444;
        --danger-light: #fef2f2;
        --dark: #1e293b;
        --gray-dark: #475569;
        --gray: #64748b;
        --gray-light: #94a3b8;
        --light: #f8fafc;
        --border: #e2e8f0;
        --white: #ffffff;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ============================================
       MAIN CONTAINER
    ============================================ */
    .admin-about-wrapper {
        padding: 0;
        background: transparent;
        min-height: 0;
    }

    /* ============================================
       HEADER SECTION
    ============================================ */
    .d-flex {
        display: flex;
    }

    .justify-content-between {
        justify-content: space-between;
    }

    .align-items-center {
        align-items: center;
    }

    .title {
        font-size: 28px;
        font-weight: 800;
        background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0 0 4px 0;
        letter-spacing: -0.5px;
    }

    .subtitle {
        color: var(--gray);
        font-size: 14px;
        margin: 0;
    }

    .subtitle strong {
        color: var(--primary);
        font-weight: 700;
        background: var(--primary-light);
        padding: 2px 8px;
        border-radius: 20px;
        display: inline-block;
    }

    /* ============================================
       BUTTON PRIMARY
    ============================================ */
    .btn-save-primary {
        background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
        color: var(--white);
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        position: relative;
        overflow: hidden;
        text-decoration: none;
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

    /* ============================================
       ALERT SUCCESS
    ============================================ */
    .alert-success-custom {
        background: var(--success-light);
        border-left: 4px solid var(--success);
        padding: 16px 20px;
        border-radius: var(--radius-sm);
        color: var(--success-dark);
        font-weight: 500;
        animation: slideInDown 0.5s ease;
    }

    .alert-success-custom .alert-icon {
        font-size: 18px;
        margin-right: 12px;
    }

    .alert-success-custom p {
        margin: 0;
        font-size: 14px;
    }

    /* ============================================
       CUSTOM CARD & TABLE
    ============================================ */
    .custom-card {
        background: var(--white);
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: var(--transition);
        box-shadow: var(--shadow-md);
    }

    .custom-card:hover {
        box-shadow: var(--shadow-xl);
        transform: translateY(-2px);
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
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--gray-dark);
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
        background: var(--light);
    }
    .pkg-main-cell { min-width: 240px; }
    .img-wrapper { flex-shrink: 0; }
    .badge-duration,
    .current-price,
    .promo-badge-text,
    .priority-pinned,
    .sort-order-badge { white-space: nowrap; }

    /* ============================================
       IMAGE WRAPPER
    ============================================ */
    .img-wrapper {
        width: 60px;
        height: 45px;
        border-radius: var(--radius-sm);
        overflow: hidden;
        background: linear-gradient(135deg, var(--border) 0%, var(--light) 100%);
        margin-right: 15px;
        position: relative;
        transition: var(--transition);
    }

    .img-wrapper:hover {
        transform: scale(1.05);
        box-shadow: var(--shadow-md);
    }

    .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    /* ============================================
       TYPOGRAPHY & BADGES
    ============================================ */
    .package-name {
        font-weight: 700;
        color: var(--dark);
        font-size: 0.95rem;
        margin-bottom: 4px;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .package-name:hover {
        color: var(--primary);
    }

    .pinned-badge {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        font-size: 0.6rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        letter-spacing: 0.5px;
    }

    .text-muted {
        color: var(--gray-light);
        font-size: 0.7rem;
    }

    .badge-duration {
        background: linear-gradient(135deg, var(--light) 0%, var(--border) 100%);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--gray-dark);
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: var(--transition);
    }

    .badge-duration:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    /* ============================================
       PRICE SECTION
    ============================================ */
    .price-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .old-price {
        font-size: 0.7rem;
        text-decoration: line-through;
        color: var(--gray-light);
    }

    .current-price {
        font-weight: 800;
        color: var(--success);
        font-size: 1rem;
        letter-spacing: -0.3px;
    }

    /* Promo Badge */
    .promo-badge-text {
        color: var(--warning);
        background: var(--warning-light);
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        border: 1px solid #fde68a;
        display: inline-block;
        transition: var(--transition);
    }

    .promo-badge-text:hover {
        transform: scale(1.05);
        background: var(--warning);
        color: white;
    }

    /* ============================================
       PRIORITY INFO
    ============================================ */
    .priority-info {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .priority-pinned {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        display: inline-block;
        text-align: center;
    }

    .sort-order-badge {
        background: var(--light);
        color: var(--gray-dark);
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 600;
        display: inline-block;
        text-align: center;
        border: 1px solid var(--border);
    }

    /* ============================================
       ACTION BUTTONS
    ============================================ */
    .gap-2 {
        gap: 8px;
    }

    .justify-content-center {
        justify-content: center;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--radius-sm);
        border: none;
        transition: var(--transition);
        text-decoration: none;
        font-size: 1rem;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .btn-action::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.1);
        transform: translate(-50%, -50%);
        transition: width 0.4s, height 0.4s;
    }

    .btn-action:hover::before {
        width: 100px;
        height: 100px;
    }

    .btn-action.edit {
        background: var(--primary-light);
        color: var(--primary);
    }

    .btn-action.edit:hover {
        background: var(--primary);
        color: var(--white);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .btn-action.delete {
        background: var(--danger-light);
        color: var(--danger);
    }

    .btn-action.delete:hover {
        background: var(--danger);
        color: var(--white);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    button.btn-action.delete {
        background: var(--danger-light);
        border: none;
        cursor: pointer;
    }

    /* ============================================
       EMPTY STATE
    ============================================ */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        animation: fadeInUp 0.5s ease;
    }

    .empty-state p:first-child {
        font-size: 4rem;
        margin: 0;
        animation: float 3s ease-in-out infinite;
    }

    .empty-state .text-muted {
        font-size: 0.9rem;
        margin-top: 12px;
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

        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 16px;
            align-items: flex-start !important;
        }

        .btn-save-primary {
            width: 100%;
            padding: 12px !important;
        }

        .title {
            font-size: 22px;
        }

        .subtitle {
            font-size: 13px;
        }

        .custom-table th,
        .custom-table td {
            padding: 10px 12px;
        }

        .package-name {
            font-size: 0.85rem;
            flex-direction: column;
            align-items: flex-start;
        }

        .img-wrapper {
            width: 50px;
            height: 38px;
            margin-right: 10px;
        }

        .badge-duration {
            font-size: 0.65rem;
            padding: 4px 8px;
        }

        .current-price {
            font-size: 0.85rem;
        }

        .priority-info {
            flex-direction: row;
            flex-wrap: wrap;
        }
    }

    @media (max-width: 640px) {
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
            border-radius: var(--radius-md);
            background: var(--white);
            padding: 12px;
        }

        .custom-table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border: none;
            border-bottom: 1px solid var(--border);
        }

        .custom-table td:last-child {
            border-bottom: none;
        }

        .custom-table td::before {
            content: attr(data-label);
            font-weight: 700;
            font-size: 0.7rem;
            text-transform: uppercase;
            color: var(--gray);
            min-width: 96px;
            flex-shrink: 0;
        }
        .pkg-main-cell { min-width: 0 !important; display: block !important; }
        .pkg-main-cell::before { display: none; }
        .pkg-flex-cell { width: 100%; }

        .d-flex.align-items-center {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 8px;
        }

        .img-wrapper {
            width: 100%;
            height: 120px;
            margin-right: 0;
            margin-bottom: 8px;
        }

        .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .priority-info {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    /* ============================================
       UTILITY CLASSES
    ============================================ */
    .mr-3 {
        margin-right: 12px;
    }

    .mb-4 {
        margin-bottom: 16px;
    }

    .py-5 {
        padding-top: 48px;
        padding-bottom: 48px;
    }

    .text-center {
        text-align: center;
    }

    .shadow-sm {
        box-shadow: var(--shadow-sm);
    }

    .overflow-hidden {
        overflow: hidden;
    }

    /* ============================================
       ANIMATIONS
    ============================================ */
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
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

    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    /* Scrollbar styling */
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

    /* Zebra striping */
    .custom-table tbody tr:nth-child(even) {
        background-color: rgba(248, 250, 252, 0.5);
    }

    /* Focus states */
    .btn-action:focus,
    .btn-save-primary:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
    }
</style>

<script>
    // Add data-label attributes for responsive table
    document.addEventListener('DOMContentLoaded', function() {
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