@extends('layouts.admin')

@section('admin_content')
@php
    if (request()->boolean('refresh')) {
        \Illuminate\Support\Facades\Cache::forget('admin_dashboard_analytics_v1');
    }

    $dash = \Illuminate\Support\Facades\Cache::remember('admin_dashboard_analytics_v1', 120, function () {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        $days14Start = now()->subDays(13)->toDateString();
        $days30Start = now()->subDays(29)->toDateString();

        $publicVisitorQuery = fn () => \App\Models\Visitor::where('page_url', 'not like', '%/admin%')
            ->where('page_url', 'not like', '%/dashboard%')
            ->where('page_url', 'not like', '%/login%');

        $totalVisits = $publicVisitorQuery()->count();
        $uniqueVisitors = $publicVisitorQuery()->distinct('ip_address')->count('ip_address');
        $todayVisits = $publicVisitorQuery()->where('visit_date', $today)->count();
        $yesterdayVisits = $publicVisitorQuery()->where('visit_date', $yesterday)->count();
        $weekVisits = $publicVisitorQuery()->where('visit_date', '>=', now()->subDays(6)->toDateString())->count();
        $monthVisits = $publicVisitorQuery()->where('visit_date', '>=', $days30Start)->count();
        $avgDaily7 = round($weekVisits / 7, 1);

        if ($yesterdayVisits > 0) {
            $todayTrend = round((($todayVisits - $yesterdayVisits) / $yesterdayVisits) * 100, 1);
        } else {
            $todayTrend = $todayVisits > 0 ? 100 : 0;
        }

        $rawChart = $publicVisitorQuery()
            ->selectRaw('visit_date, count(*) as total, count(distinct ip_address) as uniq')
            ->where('visit_date', '>=', $days14Start)
            ->groupBy('visit_date')
            ->orderBy('visit_date', 'asc')
            ->get()
            ->keyBy(fn ($row) => \Carbon\Carbon::parse($row->visit_date)->toDateString());

        $chartLabels = [];
        $chartTotals = [];
        $chartUniques = [];
        for ($i = 13; $i >= 0; $i--) {
            $dateKey = now()->subDays($i)->toDateString();
            $chartLabels[] = now()->subDays($i)->format('d M');
            $chartTotals[] = (int) ($rawChart[$dateKey]->total ?? 0);
            $chartUniques[] = (int) ($rawChart[$dateKey]->uniq ?? 0);
        }

        $deviceStats = $publicVisitorQuery()
            ->selectRaw("COALESCE(NULLIF(device, ''), 'Lainnya') as label, count(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $topDevice = $deviceStats->first();
        $topDevicePct = ($totalVisits > 0 && $topDevice) ? round(($topDevice->total / $totalVisits) * 100, 1) : 0;

        $browserStats = $publicVisitorQuery()
            ->selectRaw("CASE WHEN browser IS NULL OR browser = '' OR browser = '0' THEN 'Tidak diketahui' ELSE browser END as label, count(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $platformStats = $publicVisitorQuery()
            ->selectRaw("CASE WHEN platform IS NULL OR platform = '' OR platform = '0' THEN 'Tidak diketahui' ELSE platform END as label, count(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $topPagesRaw = $publicVisitorQuery()
            ->selectRaw('page_url, count(*) as total')
            ->groupBy('page_url')
            ->orderByDesc('total')
            ->take(40)
            ->get();

        $topPagesAgg = [];
        foreach ($topPagesRaw as $row) {
            $path = parse_url($row->page_url, PHP_URL_PATH) ?: '/';
            $path = $path === '' ? '/' : rtrim($path, '/');
            if ($path === '') $path = '/';
            $topPagesAgg[$path] = ($topPagesAgg[$path] ?? 0) + (int) $row->total;
        }
        arsort($topPagesAgg);
        $topPages = array_slice($topPagesAgg, 0, 7, true);
        $maxPageHits = !empty($topPages) ? max($topPages) : 1;

        $recentLogs = $publicVisitorQuery()->latest('id')->take(8)->get();

        return compact(
            'totalVisits', 'uniqueVisitors', 'todayVisits', 'yesterdayVisits',
            'weekVisits', 'monthVisits', 'avgDaily7', 'todayTrend',
            'chartLabels', 'chartTotals', 'chartUniques',
            'deviceStats', 'topDevice', 'topDevicePct',
            'browserStats', 'platformStats', 'topPages', 'maxPageHits', 'recentLogs'
        );
    });

    extract($dash);

    // Ringkasan Konten & Status Metadata SEO
    $pkgCount = \App\Models\TravelPackage::count();
    $destCount = \App\Models\PopularDestination::where('is_active', true)->count();
    $fleetCount = \App\Models\Fleet::where('is_active', true)->count();
    $postCount = \App\Models\Post::count();
    $galleryCount = \App\Models\Gallery::count();
    $pendingTesti = \App\Models\Testimonial::where('is_active', false)->count();
    $siteSetting = \App\Models\SiteSetting::current();
    $heroSetting = \App\Models\HeroSetting::first();

    $seoChecks = [
        ['label' => 'llms.txt', 'ok' => file_exists(public_path('llms.txt'))],
        ['label' => 'llms-full.txt', 'ok' => file_exists(public_path('llms-full.txt'))],
        ['label' => 'robots.txt', 'ok' => file_exists(public_path('robots.txt'))],
        ['label' => 'ard.json', 'ok' => file_exists(public_path('.well-known/ard.json'))],
        ['label' => 'Video Hero', 'ok' => !empty($heroSetting?->video_url)],
        ['label' => 'Kontak Email', 'ok' => !empty($siteSetting?->email)],
    ];

    $maskIp = function (?string $ip): string {
        if (empty($ip)) return '-';
        if (str_contains($ip, '.')) {
            $parts = explode('.', $ip);
            if (count($parts) === 4) {
                return "{$parts[0]}.{$parts[1]}.{$parts[2]}.***";
            }
        }
        return strlen($ip) > 10 ? substr($ip, 0, 10) . '***' : $ip;
    };

    // Ranking Berita & Konten Paling Favorit
    $favPosts = \App\Models\Post::orderByDesc('views')->take(5)->get();
    $favPackages = \App\Models\TravelPackage::orderByRaw('(booking_clicks * 3 + views) DESC')->take(5)->get();
    $favDestinations = \App\Models\PopularDestination::orderByDesc('views')->take(5)->get();
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .dash-wrap { display: flex; flex-direction: column; gap: 18px; width: 100%; max-width: 100%; min-width: 0; }
    .dash-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 12px; }
    .dash-title { font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.02em; }
    .dash-sub { font-size: 0.86rem; color: #64748b; margin: 4px 0 0; }
    .dash-chip-live { display: inline-flex; align-items: center; gap: 7px; padding: 6px 12px; border-radius: 99px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.78rem; font-weight: 700; white-space: nowrap; }
    .dash-chip-dot { width: 8px; height: 8px; border-radius: 50%; background: #10b981; flex-shrink: 0; }

    .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 160px), 1fr)); gap: 12px; width: 100%; min-width: 0; }
    .kpi-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; display: flex; flex-direction: column; gap: 5px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03); min-width: 0; overflow: hidden; }
    .kpi-label { font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; }
    .kpi-value { font-size: 1.55rem; font-weight: 800; color: #0f172a; line-height: 1.15; font-variant-numeric: tabular-nums; }
    .kpi-foot { font-size: 0.74rem; font-weight: 600; color: #64748b; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .trend-up { background: #dcfce7; color: #15803d; padding: 2px 7px; border-radius: 99px; font-weight: 700; font-size: 0.72rem; }
    .trend-down { background: #fee2e2; color: #b91c1c; padding: 2px 7px; border-radius: 99px; font-weight: 700; font-size: 0.72rem; }
    .trend-flat { background: #f1f5f9; color: #475569; padding: 2px 7px; border-radius: 99px; font-weight: 700; font-size: 0.72rem; }

    .dash-charts-grid { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap: 16px; width: 100%; min-width: 0; }
    .dash-meta-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; width: 100%; min-width: 0; }
    .dash-bottom-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); gap: 16px; width: 100%; min-width: 0; }

    .panel-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03); min-width: 0; max-width: 100%; overflow: hidden; }
    .panel-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 14px; flex-wrap: wrap; }
    .panel-title { font-size: 0.94rem; font-weight: 800; color: #0f172a; margin: 0; }
    .panel-note { font-size: 0.74rem; color: #64748b; font-weight: 600; white-space: nowrap; }

    .chart-box { position: relative; height: 250px; width: 100%; min-width: 0; }
    .chart-box canvas { max-width: 100% !important; }

    .bar-list { display: flex; flex-direction: column; gap: 11px; min-width: 0; width: 100%; }
    .bar-row { display: flex; flex-direction: column; gap: 5px; min-width: 0; width: 100%; }
    .bar-row-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; font-size: 0.8rem; min-width: 0; }
    .bar-name { color: #1e293b; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; min-width: 0; flex: 1 1 auto; }
    .bar-count { color: #475569; font-weight: 700; font-variant-numeric: tabular-nums; flex-shrink: 0; white-space: nowrap; }
    .bar-track { height: 7px; border-radius: 99px; background: #f1f5f9; overflow: hidden; }
    .bar-fill { height: 100%; border-radius: 99px; background: linear-gradient(90deg, #0284c7, #38bdf8); }
    .bar-fill.green { background: linear-gradient(90deg, #059669, #34d399); }
    .bar-fill.indigo { background: linear-gradient(90deg, #4f46e5, #818cf8); }

    .seo-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-bottom: 14px; }
    .seo-pill { display: flex; justify-content: space-between; align-items: center; padding: 8px 11px; border-radius: 10px; font-size: 0.78rem; font-weight: 700; border: 1px solid #e2e8f0; background: #f8fafc; color: #334155; }
    .seo-ok { color: #15803d; }
    .seo-miss { color: #b91c1c; }

    .mini-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 14px; }
    .mini-stat { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px; text-align: center; }
    .mini-stat strong { display: block; font-size: 1.15rem; font-weight: 800; color: #0f172a; }
    .mini-stat span { font-size: 0.72rem; color: #64748b; font-weight: 600; }

    .quick-links { display: flex; flex-wrap: wrap; gap: 8px; }
    .quick-btn { padding: 7px 12px; border-radius: 8px; background: #f0f9ff; border: 1px solid #bae6fd; color: #0369a1; font-size: 0.78rem; font-weight: 700; text-decoration: none; }
    .quick-btn:hover { background: #0284c7; color: #ffffff; border-color: #0284c7; }

    .dash-table-wrap { overflow-x: auto; }
    .dash-table { width: 100%; border-collapse: collapse; min-width: 580px; }
    .dash-table th { text-align: left; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; padding: 10px 12px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
    .dash-table td { font-size: 0.82rem; color: #334155; padding: 11px 12px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .dash-table tr:last-child td { border-bottom: none; }
    .pill-tag { display: inline-block; padding: 3px 9px; border-radius: 99px; font-size: 0.72rem; font-weight: 700; }
    .pill-blue { background: #e0f2fe; color: #0369a1; }
    .pill-green { background: #dcfce7; color: #15803d; }
    .pill-amber { background: #fef3c7; color: #b45309; }
    .pill-red { background: #fee2e2; color: #b91c1c; }

    .act-btn { display: inline-block; padding: 5px 11px; border-radius: 7px; font-size: 0.75rem; font-weight: 700; text-decoration: none; }
    .act-approve { background: #0284c7; color: #ffffff; }
    .act-reject { background: #fee2e2; color: #b91c1c; }

    @media (max-width: 1280px) {
        .dash-meta-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 1080px) {
        .dash-charts-grid, .dash-bottom-grid { grid-template-columns: minmax(0, 1fr); }
    }
    @media (max-width: 720px) {
        .dash-meta-grid { grid-template-columns: minmax(0, 1fr); }
        .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .panel-card { padding: 14px; }
        .seo-grid { grid-template-columns: 1fr; }
        .chart-box { height: 220px; }
    }
    @media (max-width: 400px) {
        .kpi-grid { grid-template-columns: minmax(0, 1fr); }
    }
</style>

<div class="dash-wrap">
    {{-- Header --}}
    <div class="dash-header">
        <div>
            <h2 class="dash-title">Statistik &amp; Metadata Pengunjung</h2>
            <p class="dash-sub">Ringkasan kunjungan publik (tanpa trafik admin/bot), perangkat, browser, halaman populer, dan status SEO website.</p>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <div class="dash-chip-live">
                <span class="dash-chip-dot"></span>
                <span>Update tiap 2 menit • {{ now()->format('d M Y') }}</span>
            </div>
            <a href="{{ route('dashboard', ['refresh' => 1]) }}" style="padding:6px 11px;border-radius:99px;background:#ffffff;border:1px solid #cbd5e1;color:#334155;font-size:0.76rem;font-weight:700;text-decoration:none;">
                Refresh
            </a>
        </div>
    </div>

    {{-- 6 KPI Cards --}}
    <div class="kpi-grid">
        <div class="kpi-card" style="border-top: 3px solid #0284c7;">
            <span class="kpi-label">Total Kunjungan</span>
            <div class="kpi-value">{{ number_format($totalVisits) }}</div>
            <div class="kpi-foot">Sepanjang waktu (publik)</div>
        </div>

        <div class="kpi-card" style="border-top: 3px solid #10b981;">
            <span class="kpi-label">Pengunjung Unik</span>
            <div class="kpi-value">{{ number_format($uniqueVisitors) }}</div>
            <div class="kpi-foot">Berdasarkan IP unik</div>
        </div>

        <div class="kpi-card" style="border-top: 3px solid #3b82f6;">
            <span class="kpi-label">Hari Ini</span>
            <div class="kpi-value">{{ number_format($todayVisits) }}</div>
            <div class="kpi-foot">
                @if($todayTrend > 0)
                    <span class="trend-up">+{{ $todayTrend }}%</span>
                @elseif($todayTrend < 0)
                    <span class="trend-down">{{ $todayTrend }}%</span>
                @else
                    <span class="trend-flat">0%</span>
                @endif
                <span>vs kemarin ({{ number_format($yesterdayVisits) }})</span>
            </div>
        </div>

        <div class="kpi-card" style="border-top: 3px solid #6366f1;">
            <span class="kpi-label">7 Hari Terakhir</span>
            <div class="kpi-value">{{ number_format($weekVisits) }}</div>
            <div class="kpi-foot">Rata-rata {{ $avgDaily7 }}/hari</div>
        </div>

        <div class="kpi-card" style="border-top: 3px solid #0ea5e9;">
            <span class="kpi-label">30 Hari Terakhir</span>
            <div class="kpi-value">{{ number_format($monthVisits) }}</div>
            <div class="kpi-foot">Trafik bulanan publik</div>
        </div>

        <div class="kpi-card" style="border-top: 3px solid #f59e0b;">
            <span class="kpi-label">Perangkat Utama</span>
            <div class="kpi-value" style="font-size: 1.35rem;">{{ $topDevice->label ?? '-' }}</div>
            <div class="kpi-foot">{{ $topDevicePct }}% dari total kunjungan</div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="dash-charts-grid">
        <div class="panel-card">
            <div class="panel-head">
                <h3 class="panel-title">Tren Kunjungan (14 Hari Terakhir)</h3>
                <span class="panel-note">Total vs Pengunjung Unik</span>
            </div>
            <div class="chart-box">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-head">
                <h3 class="panel-title">Distribusi Perangkat</h3>
                <span class="panel-note">{{ number_format($totalVisits) }} hits</span>
            </div>
            <div class="chart-box" style="display: flex; align-items: center; justify-content: center;">
                <canvas id="deviceChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Metadata Breakdown: Top Pages, Browser, OS --}}
    <div class="dash-meta-grid">
        <div class="panel-card">
            <div class="panel-head">
                <h3 class="panel-title">Halaman Paling Populer</h3>
                <span class="panel-note">Top 7 URL</span>
            </div>
            <div class="bar-list">
                @forelse($topPages as $path => $hits)
                    @php $pct = $maxPageHits > 0 ? round(($hits / $maxPageHits) * 100) : 0; @endphp
                    <div class="bar-row">
                        <div class="bar-row-top">
                            <span class="bar-name" title="{{ $path }}">{{ $path === '/' ? '/ (Beranda)' : $path }}</span>
                            <span class="bar-count">{{ number_format($hits) }}</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill" style="width: {{ $pct }}%;"></div></div>
                    </div>
                @empty
                    <p style="font-size: 0.84rem; color: #94a3b8; margin: 0;">Belum ada data halaman.</p>
                @endforelse
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-head">
                <h3 class="panel-title">Metadata Browser</h3>
                <span class="panel-note">Top 6</span>
            </div>
            <div class="bar-list">
                @forelse($browserStats as $b)
                    @php $pct = $totalVisits > 0 ? round(($b->total / $totalVisits) * 100, 1) : 0; @endphp
                    <div class="bar-row">
                        <div class="bar-row-top">
                            <span class="bar-name">{{ $b->label }}</span>
                            <span class="bar-count">{{ number_format($b->total) }} ({{ $pct }}%)</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill green" style="width: {{ max($pct, 2) }}%;"></div></div>
                    </div>
                @empty
                    <p style="font-size: 0.84rem; color: #94a3b8; margin: 0;">Belum ada data browser.</p>
                @endforelse
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-head">
                <h3 class="panel-title">Sistem Operasi (OS)</h3>
                <span class="panel-note">Top 6</span>
            </div>
            <div class="bar-list">
                @forelse($platformStats as $p)
                    @php $pct = $totalVisits > 0 ? round(($p->total / $totalVisits) * 100, 1) : 0; @endphp
                    <div class="bar-row">
                        <div class="bar-row-top">
                            <span class="bar-name">{{ $p->label }}</span>
                            <span class="bar-count">{{ number_format($p->total) }} ({{ $pct }}%)</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill indigo" style="width: {{ max($pct, 2) }}%;"></div></div>
                    </div>
                @empty
                    <p style="font-size: 0.84rem; color: #94a3b8; margin: 0;">Belum ada data OS.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Berita & Konten Paling Favorit --}}
    <div class="dash-meta-grid">
        <div class="panel-card">
            <div class="panel-head">
                <h3 class="panel-title">Berita Paling Favorit</h3>
                <a href="{{ route('admin.posts.index') }}" class="panel-note" style="color:#0284c7;text-decoration:none;">Lihat semua &rarr;</a>
            </div>
            <div class="bar-list">
                @php $maxFavPost = max((int) ($favPosts->first()->views ?? 0), 1); @endphp
                @forelse($favPosts as $idx => $fp)
                    <div class="bar-row">
                        <div class="bar-row-top">
                            <span class="bar-name" title="{{ $fp->title }}">#{{ $idx + 1 }} {{ $fp->title }}</span>
                            <span class="bar-count">{{ number_format($fp->views ?? 0) }} views</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill" style="width: {{ round((($fp->views ?? 0) / $maxFavPost) * 100) }}%;"></div></div>
                    </div>
                @empty
                    <p style="font-size:0.84rem;color:#94a3b8;margin:0;">Belum ada data berita.</p>
                @endforelse
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-head">
                <h3 class="panel-title">Paket Wisata Terfavorit</h3>
                <a href="{{ route('admin.packages.index') }}" class="panel-note" style="color:#0284c7;text-decoration:none;">Lihat semua &rarr;</a>
            </div>
            <div class="bar-list">
                @php $maxFavPkg = max((int) ($favPackages->first()->views ?? 0), (int) ($favPackages->first()->booking_clicks ?? 0), 1); @endphp
                @forelse($favPackages as $idx => $pkg)
                    <div class="bar-row">
                        <div class="bar-row-top">
                            <span class="bar-name" title="{{ $pkg->name }}">#{{ $idx + 1 }} {{ $pkg->name }}</span>
                            <span class="bar-count">{{ number_format($pkg->views ?? 0) }} views • {{ number_format($pkg->booking_clicks ?? 0) }} WA</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill green" style="width: {{ round(((max($pkg->views ?? 0, $pkg->booking_clicks ?? 0)) / $maxFavPkg) * 100) }}%;"></div></div>
                    </div>
                @empty
                    <p style="font-size:0.84rem;color:#94a3b8;margin:0;">Belum ada data paket.</p>
                @endforelse
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-head">
                <h3 class="panel-title">Destinasi Terfavorit</h3>
                <a href="{{ route('admin.destinations.index') }}" class="panel-note" style="color:#0284c7;text-decoration:none;">Lihat semua &rarr;</a>
            </div>
            <div class="bar-list">
                @php $maxFavDest = max((int) ($favDestinations->first()->views ?? 0), 1); @endphp
                @forelse($favDestinations as $idx => $fd)
                    <div class="bar-row">
                        <div class="bar-row-top">
                            <span class="bar-name" title="{{ $fd->name }}">#{{ $idx + 1 }} {{ $fd->name }}</span>
                            <span class="bar-count">{{ number_format($fd->views ?? 0) }} views</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill indigo" style="width: {{ round((($fd->views ?? 0) / $maxFavDest) * 100) }}%;"></div></div>
                    </div>
                @empty
                    <p style="font-size:0.84rem;color:#94a3b8;margin:0;">Belum ada data destinasi.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Bottom Row: Moderasi Testimoni & Metadata SEO/Konten --}}
    <div class="dash-bottom-grid">
        <div class="panel-card">
            <div class="panel-head">
                <h3 class="panel-title">Moderasi Testimoni Terbaru</h3>
                <span class="pill-tag {{ $pendingTesti > 0 ? 'pill-amber' : 'pill-green' }}">
                    {{ $pendingTesti }} Menunggu
                </span>
            </div>
            <div class="dash-table-wrap">
                <table class="dash-table">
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
                                <td style="font-weight: 700; color: #0f172a;">{{ $testi->name }}</td>
                                <td>{{ Str::limit($testi->message, 48) }}</td>
                                <td>
                                    @if($testi->is_active)
                                        <span class="pill-tag pill-green">Aktif</span>
                                    @else
                                        <span class="pill-tag pill-amber">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$testi->is_active)
                                        <form action="{{ route('admin.testimonials.approve', ['id' => $testi->id, 'status' => 1]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Setujui testimoni ini?')">
                                            @csrf
                                            <button type="submit" class="act-btn act-approve" style="border:none;cursor:pointer;">Approve</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.testimonials.approve', ['id' => $testi->id, 'status' => 0]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Nonaktifkan testimoni ini?')">
                                            @csrf
                                            <button type="submit" class="act-btn act-reject" style="border:none;cursor:pointer;">Nonaktifkan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: #94a3b8; padding: 24px;">Belum ada testimoni.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-head">
                <h3 class="panel-title">Status Konten &amp; Metadata SEO</h3>
                <span class="panel-note">Cek Cepat</span>
            </div>

            <div class="mini-stats">
                <div class="mini-stat"><strong>{{ $pkgCount }}</strong><span>Paket</span></div>
                <div class="mini-stat"><strong>{{ $destCount }}</strong><span>Destinasi</span></div>
                <div class="mini-stat"><strong>{{ $fleetCount }}</strong><span>Armada</span></div>
                <div class="mini-stat"><strong>{{ $galleryCount }}</strong><span>Galeri</span></div>
                <div class="mini-stat"><strong>{{ $postCount }}</strong><span>Artikel</span></div>
                <div class="mini-stat"><strong>{{ $pendingTesti }}</strong><span>Pending</span></div>
            </div>

            <div class="seo-grid">
                @foreach($seoChecks as $chk)
                    <div class="seo-pill">
                        <span>{{ $chk['label'] }}</span>
                        <span class="{{ $chk['ok'] ? 'seo-ok' : 'seo-miss' }}">{{ $chk['ok'] ? 'OK' : 'Kosong' }}</span>
                    </div>
                @endforeach
            </div>

            <div style="font-size: 0.78rem; color: #475569; margin-bottom: 12px; line-height: 1.5;">
                <strong>Brand:</strong> {{ $siteSetting->site_name ?? 'Healing in Bontang' }}<br>
                <strong>Email:</strong> {{ $siteSetting->email ?? '-' }}
            </div>

            <div class="quick-links">
                <a href="{{ route('admin.site-settings.index') }}" class="quick-btn">Edit Kontak &amp; Teks</a>
                <a href="{{ route('admin.hero.index') }}" class="quick-btn">Edit Hero &amp; Video</a>
                <a href="{{ route('admin.packages.index') }}" class="quick-btn">Kelola Paket</a>
                <a href="{{ route('admin.fleets.index') }}" class="quick-btn">Kelola Armada</a>
            </div>
        </div>
    </div>

    {{-- Recent Visitor Metadata Log --}}
    <div class="panel-card">
        <div class="panel-head">
            <h3 class="panel-title">Log Kunjungan Terbaru (Metadata Detail)</h3>
            <span class="panel-note">8 kunjungan publik terakhir</span>
        </div>
        <div class="dash-table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Halaman</th>
                        <th>Perangkat</th>
                        <th>OS</th>
                        <th>Browser</th>
                        <th>IP (Anonim)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentLogs as $log)
                        @php
                            $logPath = parse_url($log->page_url, PHP_URL_PATH) ?: '/';
                        @endphp
                        <tr>
                            <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($log->visit_date)->format('d M Y') }}</td>
                            <td style="max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $log->page_url }}">{{ $logPath === '/' ? '/ (Beranda)' : $logPath }}</td>
                            <td>
                                <span class="pill-tag {{ $log->device === 'Mobile' ? 'pill-blue' : ($log->device === 'Tablet' ? 'pill-amber' : 'pill-green') }}">
                                    {{ $log->device ?: 'Lainnya' }}
                                </span>
                            </td>
                            <td>{{ $log->platform ?: 'Lainnya' }}</td>
                            <td>{{ $log->browser ?: 'Lainnya' }}</td>
                            <td style="font-family: ui-monospace, monospace; font-size: 0.78rem; color: #64748b;">{{ $maskIp($log->ip_address) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #94a3b8; padding: 24px;">Belum ada log kunjungan publik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const visitCtx = document.getElementById('visitorChart').getContext('2d');
    new Chart(visitCtx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Total Kunjungan',
                    data: @json($chartTotals),
                    borderColor: '#0284c7',
                    backgroundColor: 'rgba(2, 132, 199, 0.10)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3.5,
                    pointBackgroundColor: '#0284c7'
                },
                {
                    label: 'Pengunjung Unik',
                    data: @json($chartUniques),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.08)',
                    borderWidth: 2,
                    borderDash: [5, 4],
                    fill: false,
                    tension: 0.35,
                    pointRadius: 3,
                    pointBackgroundColor: '#10b981'
                }
            ]
        },
        options: {
            animation: false,
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 8 } }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }
            }
        }
    });

    const deviceCtx = document.getElementById('deviceChart').getContext('2d');
    new Chart(deviceCtx, {
        type: 'doughnut',
        data: {
            labels: @json($deviceStats->pluck('label')),
            datasets: [{
                data: @json($deviceStats->pluck('total')),
                backgroundColor: ['#0284c7', '#10b981', '#f59e0b', '#6366f1', '#94a3b8'],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 6
            }]
        },
        options: {
            animation: false,
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 14 } }
            }
        }
    });
</script>
@endsection
