@extends('layouts.admin')

@section('admin_content')
<div class="admin-about-wrapper">
    <div class="header-section">
        <div class="header-left">
            <h2 class="title">Manajemen Artikel</h2>
            <p class="subtitle">Kelola semua artikel dan konten berita wisata Bontang.</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn-primary">
            <span class="btn-icon">+</span>
            Tambah Artikel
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
        $totalPostCount = \App\Models\Post::count();
        $totalPostViews = \App\Models\Post::sum('views');
        $topPost = \App\Models\Post::orderByDesc('views')->first();
        $topPostId = ($topPost && $topPost->views > 0) ? $topPost->id : null;
    @endphp
    @include('admin.partials.content_stats_bar', ['cards' => [
        ['label' => 'Total Berita / Artikel', 'value' => number_format($totalPostCount), 'sub' => 'Artikel terdaftar', 'color' => '#0284c7'],
        ['label' => 'Total Dilihat (Views)', 'value' => number_format($totalPostViews), 'sub' => 'Akumulasi pembaca', 'color' => '#10b981'],
        ['label' => 'Artikel Paling Favorit', 'value' => $topPost->title ?? '-', 'sub' => $topPost ? number_format($topPost->views) . ' views' : 'Belum ada views', 'color' => '#f59e0b', 'highlight' => true, 'small_value' => true],
    ]])

    <div class="custom-card shadow-sm">
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Artikel</th>
                        <th>Kategori</th>
                        <th>Tanggal Terbit</th>
                        <th>Dilihat</th>
                        <th>Baca</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $index => $post)
                    <tr>
                        <td class="text-center">
                            <span class="number-badge">{{ $posts->firstItem() + $index }}</span>
                        </td>
                        <td>
                            <div class="post-info">
                                @if($post->image)
                                <div class="post-image-mini">
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                                </div>
                                @endif
                                <div class="post-details">
                                    <div class="post-title">
                                        {{ Str::limit($post->title, 50) }}
                                        @if($topPostId === $post->id)
                                            <span style="display:inline-block;margin-left:6px;padding:2px 7px;border-radius:99px;background:#fef3c7;color:#b45309;font-size:0.68rem;font-weight:800;">FAVORIT</span>
                                        @endif
                                    </div>
                                    <div class="post-excerpt">{{ Str::limit($post->excerpt, 60) }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="category-badge">{{ $post->category }}</span>
                        </td>
                        <td>
                            <div class="date-info">
                                {{ $post->published_at->format('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <span style="display:inline-block;padding:4px 10px;border-radius:99px;background:#f0f9ff;color:#0369a1;font-weight:800;font-size:0.78rem;">
                                {{ number_format($post->views ?? 0) }} views
                            </span>
                        </td>
                        <td>
                            <span class="read-time-badge">
                                {{ $post->read_time ?? 3 }} menit
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn-action edit" title="Edit Artikel">
                                    Edit
                                </a>
                                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action delete" title="Hapus Artikel">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            <div class="empty-state-content">
                                <div class="empty-state-icon"></div>
                                <p>Belum ada artikel yang dibuat</p>
                                <a href="{{ route('admin.posts.create') }}" class="btn-primary-small">Tulis Artikel Sekarang</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($posts->hasPages())
        <div class="pagination-wrapper">
            {{ $posts->links() }}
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
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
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

.post-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.post-image-mini {
    width: 50px;
    height: 50px;
    border-radius: var(--radius);
    overflow: hidden;
    background: var(--light);
}

.post-image-mini img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.post-details {
    flex: 1;
}

.post-title {
    font-weight: 700;
    color: var(--dark);
    font-size: 14px;
    margin-bottom: 4px;
}

.post-excerpt {
    font-size: 12px;
    color: var(--gray);
}

.category-badge {
    display: inline-block;
    padding: 4px 12px;
    background: var(--primary-light);
    color: var(--primary);
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.date-info {
    font-size: 13px;
    color: var(--gray);
}

.read-time-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    background: var(--warning-light);
    color: var(--warning);
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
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
    content: "📝";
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

/* Responsive */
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

    .custom-table thead {
        display: none;
    }

    .custom-table tbody tr {
        display: block;
        margin-bottom: 16px;
        border: 1px solid var(--border);
        border-radius: var(--radius);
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

.text-center {
    text-align: center;
}

.mb-4 {
    margin-bottom: 16px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto hide alert
    const alert = document.querySelector('.alert-success-custom');
    if (alert) {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    }

    // Add data labels for responsive
    const headers = document.querySelectorAll('.custom-table thead th');
    document.querySelectorAll('.custom-table tbody tr').forEach(row => {
        row.querySelectorAll('td').forEach((cell, i) => {
            if (headers[i]) cell.setAttribute('data-label', headers[i].innerText);
        });
    });
});
</script>
@endsection
