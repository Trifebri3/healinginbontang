@extends('layouts.admin')

@section('admin_content')
@php
    // Ambil Statistik Dasar
    $totalVisits = \App\Models\Visitor::count();
    $todayVisits = \App\Models\Visitor::where('visit_date', now()->toDateString())->count();

    // Data Grafik (7 Hari Terakhir)
    $chartData = \App\Models\Visitor::selectRaw('visit_date, count(*) as total')
        ->where('visit_date', '>=', now()->subDays(7))
        ->groupBy('visit_date')
        ->orderBy('visit_date', 'asc')
        ->get();

    // Statistik Perangkat
    $deviceStats = \App\Models\Visitor::selectRaw('device, count(*) as total')
        ->groupBy('device')
        ->get();
@endphp

<!-- Tambahkan Library Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div data-aos="fade-up">
    <h2 style="margin-bottom: 20px; font-weight: 800; color: #0f172a;">Dashboard Analitik</h2>

    <!-- Statistik Sederhana -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 4px solid #10b981;">
            <p style="color: #64748b; font-size: 0.8rem; margin: 0;">Total Kunjungan</p>
            <h3 style="font-size: 1.8rem; color: #1e293b; margin: 10px 0;">{{ number_format($totalVisits) }}</h3>
            <small style="color: #10b981; font-weight: 600;">Lifetime</small>
        </div>

        <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 4px solid #3b82f6;">
            <p style="color: #64748b; font-size: 0.8rem; margin: 0;">Kunjungan Hari Ini</p>
            <h3 style="font-size: 1.8rem; color: #1e293b; margin: 10px 0;">{{ number_format($todayVisits) }}</h3>
            <small style="color: #64748b;">Live Update</small>
        </div>

        <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 4px solid #f59e0b;">
            <p style="color: #64748b; font-size: 0.8rem; margin: 0;">Top Device</p>
            <h3 style="font-size: 1.5rem; color: #1e293b; margin: 10px 0;">
                {{ $deviceStats->sortByDesc('total')->first()->device ?? 'N/A' }}
            </h3>
        </div>
    </div>

    <!-- Grafik Utama -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
        <!-- Grafik Kunjungan -->
        <div style="background: white; padding: 25px; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);">
            <h4 style="margin-bottom: 20px; color: #0f172a;">Tren Kunjungan (7 Hari Terakhir)</h4>
            <canvas id="visitorChart" height="120"></canvas>
        </div>

        <!-- Grafik Perangkat -->
        <div style="background: white; padding: 25px; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);">
            <h4 style="margin-bottom: 20px; color: #0f172a;">Perangkat</h4>
            <canvas id="deviceChart"></canvas>
        </div>
    </div>
</div>

<script>
    // Konfigurasi Grafik Kunjungan
    const visitCtx = document.getElementById('visitorChart').getContext('2d');
    new Chart(visitCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData->pluck('visit_date')->map(fn($d) => date('d M', strtotime($d)))) !!},
            datasets: [{
                label: 'Kunjungan',
                data: {!! json_encode($chartData->pluck('total')) !!},
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { display: false } } }
        }
    });

    // Konfigurasi Grafik Perangkat
    const deviceCtx = document.getElementById('deviceChart').getContext('2d');
    new Chart(deviceCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($deviceStats->pluck('device')) !!},
            datasets: [{
                data: {!! json_encode($deviceStats->pluck('total')) !!},
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            }
        }
    });
</script>

<div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Moderasi Testimoni Baru</h5>
            <span class="badge bg-light text-dark">
                {{ \App\Models\Testimonial::where('is_active', false)->count() }} Menunggu Approval
            </span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Pesan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Testimonial::latest()->take(5)->get() as $testi)
                        <tr>
                            <td>{{ $testi->name }}</td>
                            <td>{{ Str::limit($testi->message, 40) }}</td>
                            <td>
                                @if($testi->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if(!$testi->is_active)
                                    <a href="{{ url('/admin/testimonial/approve/'.$testi->id.'/1') }}" 
                                       class="btn btn-sm btn-primary">Approve</a>
                                @else
                                    <a href="{{ url('/admin/testimonial/approve/'.$testi->id.'/0') }}" 
                                       class="btn btn-sm btn-danger">Tolak</a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada testimoni.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<style>
    /* ============================================
       ADMIN TESTIMONIAL MODERATION STYLES
    ============================================ */
    
    /* Container */
    .container-fluid {
        padding: 0 20px;
    }
    
    .mt-4 {
        margin-top: 1.5rem;
    }
    
    /* Card Styling */
    .card {
        background: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    }
    
    .card-header {
        background: linear-gradient(135deg, #1a4f8b 0%, #3b82f6 100%) !important;
        padding: 18px 24px;
        border-bottom: none;
    }
    
    .card-header h5 {
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .card-header h5::before {
        content: '📋';
        font-size: 1.3rem;
    }
    
    .badge {
        padding: 6px 14px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    
    .bg-light.text-dark {
        background: rgba(255, 255, 255, 0.2) !important;
        color: white !important;
        backdrop-filter: blur(5px);
    }
    
    .card-body {
        padding: 24px;
    }
    
    /* Table Styling */
    .table-responsive {
        overflow-x: auto;
        border-radius: 16px;
    }
    
    .table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table thead th {
        background: #f8fafc;
        color: #1e293b;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px 16px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }
    
    .table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .table tbody tr:hover {
        background: #f8fafc;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    .table tbody td {
        padding: 16px;
        color: #334155;
        font-size: 0.9rem;
        vertical-align: middle;
    }
    
    /* Badge Status */
    .badge.bg-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        padding: 6px 14px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    
    .badge.bg-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
        color: white !important;
        padding: 6px 14px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    
    /* Button Styling */
    .btn-sm {
        padding: 6px 16px;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 30px;
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }
    
    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    }
    
    /* Empty State */
    .text-center {
        text-align: center;
    }
    
    .table tbody tr td[colspan="4"] {
        padding: 60px 20px;
        color: #94a3b8;
        font-size: 0.95rem;
    }
    
    .table tbody tr td[colspan="4"]::before {
        content: '💬';
        display: block;
        font-size: 3rem;
        margin-bottom: 10px;
        opacity: 0.5;
    }
    
    /* Message Preview */
    .table tbody td:nth-child(2) {
        max-width: 300px;
        white-space: normal;
        word-break: break-word;
    }
    
    /* Action Buttons Container */
    .table tbody td:last-child {
        white-space: nowrap;
    }
    
    /* Animation for new rows */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .table tbody tr {
        animation: fadeIn 0.3s ease-out;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 0 12px;
        }
        
        .card-header {
            padding: 15px 20px;
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }
        
        .card-header h5 {
            font-size: 1.1rem;
        }
        
        .card-body {
            padding: 16px;
        }
        
        .table thead th {
            font-size: 0.75rem;
            padding: 12px 8px;
        }
        
        .table tbody td {
            padding: 12px 8px;
            font-size: 0.85rem;
        }
        
        .btn-sm {
            padding: 4px 12px;
            font-size: 0.75rem;
        }
        
        .badge {
            padding: 4px 10px;
            font-size: 0.7rem;
        }
    }
    
    /* Modal Confirmation (Optional) */
    .modal-confirm {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .modal-confirm.active {
        opacity: 1;
        visibility: visible;
    }
    
    .modal-content-custom {
        background: white;
        border-radius: 24px;
        padding: 30px;
        max-width: 400px;
        text-align: center;
        animation: modalFadeIn 0.3s ease;
    }
    
    @keyframes modalFadeIn {
        from {
            transform: scale(0.9);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }
    
    /* Tooltip */
    [data-tooltip] {
        position: relative;
        cursor: pointer;
    }
    
    [data-tooltip]:before {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: #1e293b;
        color: white;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.7rem;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        margin-bottom: 8px;
    }
    
    [data-tooltip]:hover:before {
        opacity: 1;
        visibility: visible;
    }
    
    /* Scrollbar Styling */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Loading State for Buttons */
    .btn-loading {
        opacity: 0.7;
        cursor: not-allowed;
        pointer-events: none;
    }
    
    .btn-loading::after {
        content: '';
        display: inline-block;
        width: 12px;
        height: 12px;
        margin-left: 8px;
        border: 2px solid white;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.6s linear infinite;
    }
    
    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
    
    /* Filter Section (Optional) */
    .filter-section {
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .filter-btn {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .filter-btn:hover,
    .filter-btn.active {
        background: linear-gradient(135deg, #1a4f8b 0%, #3b82f6 100%);
        color: white;
        border-color: transparent;
    }
    
    /* Search Box */
    .search-box {
        margin-bottom: 20px;
        position: relative;
    }
    
    .search-box input {
        width: 100%;
        max-width: 300px;
        padding: 10px 16px 10px 40px;
        border: 1.5px solid #e2e8f0;
        border-radius: 40px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }
    
    .search-box input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .search-box::before {
        content: '🔍';
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1rem;
        pointer-events: none;
    }
    
    /* Pagination (Optional) */
    .pagination {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 8px;
    }
    
    .pagination .page-item {
        list-style: none;
    }
    
    .pagination .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f1f5f9;
        color: #64748b;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .pagination .page-link:hover,
    .pagination .active .page-link {
        background: linear-gradient(135deg, #1a4f8b 0%, #3b82f6 100%);
        color: white;
    }
</style>
<script>
// Konfirmasi sebelum approve atau tolak
document.querySelectorAll('.btn-primary, .btn-danger').forEach(button => {
    button.addEventListener('click', function(e) {
        const isApprove = this.classList.contains('btn-primary');
        const action = isApprove ? 'menyetujui' : 'menolak';
        const message = isApprove ? 'Setujui testimoni ini?' : 'Tolak testimoni ini?';
        
        if (!confirm(`Apakah Anda yakin ingin ${action} testimoni ini?\n\n${message}`)) {
            e.preventDefault();
        }
    });
});

// Tampilkan toast notifikasi (jika ada session success/error)
@if(session('success'))
    showToast('success', "{{ session('success') }}");
@endif

@if(session('error'))
    showToast('error', "{{ session('error') }}");
@endif

function showToast(type, message) {
    // Buat elemen toast
    const toast = document.createElement('div');
    toast.className = `toast-notification ${type}`;
    toast.innerHTML = `
        <div class="toast-icon">${type === 'success' ? '✓' : '✗'}</div>
        <div class="toast-message">${message}</div>
    `;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : '#ef4444'};
        color: white;
        padding: 12px 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 9999;
        animation: slideIn 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Tambahkan CSS untuk toast animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Auto-refresh data setiap 30 detik (opsional)
let autoRefreshInterval;
if (document.querySelector('.table')) {
    autoRefreshInterval = setInterval(() => {
        location.reload();
    }, 30000);
}

// Hentikan auto-refresh saat halaman tidak aktif
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        clearInterval(autoRefreshInterval);
    } else {
        autoRefreshInterval = setInterval(() => {
            location.reload();
        }, 30000);
    }
});
</script>
@endsection
