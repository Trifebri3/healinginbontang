<aside class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 34px; height: auto; border-radius: 6px;">
        <div>
            <div style="font-weight: 800; letter-spacing: 0.4px; font-size: 14px; line-height: 1.15;">HEALING ADMIN</div>
            <div style="font-size: 10.5px; color: #94a3b8;">Panel Kelola Website</div>
        </div>
    </div>

    <div class="sidebar-scroll">
        <div class="nav-group-label">Utama</div>
        <ul class="nav-links">
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
        </ul>

        <div class="nav-group-label">Konten Beranda (Sesuai Urutan)</div>
        <ul class="nav-links">
            <li><a href="{{ route('admin.hero.index') }}" class="{{ request()->routeIs('admin.hero.*') ? 'active' : '' }}">1. Hero &amp; Video</a></li>
            <li><a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">2. Paket Wisata &amp; Harga</a></li>
            <li><a href="{{ route('admin.destinations.index') }}" class="{{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">3. Destinasi Pilihan</a></li>
            <li><a href="{{ url('/admin/testimonials') }}" class="{{ request()->is('admin/testimonials*') ? 'active' : '' }}">4. Testimoni</a></li>
            <li><a href="{{ route('admin.fleets.index') }}" class="{{ request()->routeIs('admin.fleets.*') ? 'active' : '' }}">5. Armada Kapal</a></li>
            <li><a href="{{ route('admin.features.index') }}" class="{{ request()->routeIs('admin.features.*') ? 'active' : '' }}">6. Fitur &amp; Keunggulan</a></li>
            <li><a href="{{ route('admin.galleries.index') }}" class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">7. Galeri Foto</a></li>
            <li><a href="{{ route('admin.recommendations.index') }}" class="{{ request()->routeIs('admin.recommendations.*') ? 'active' : '' }}">8. Rekomendasi Wisata</a></li>
            <li><a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">9. Artikel &amp; Blog</a></li>
            <li><a href="{{ route('admin.clients.index') }}" class="{{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">10. Mitra &amp; Client</a></li>
        </ul>

        <div class="nav-group-label">Pengaturan &amp; Lainnya</div>
        <ul class="nav-links">
            <li><a href="{{ route('admin.site-settings.index') }}" class="{{ request()->routeIs('admin.site-settings.*') ? 'active' : '' }}">Pengaturan Situs &amp; Kontak</a></li>
            <li><a href="{{ route('admin.about.index') }}" class="{{ request()->routeIs('admin.about.*') ? 'active' : '' }}">Tentang &amp; Cerita</a></li>
            <li><a href="{{ route('admin.promos.index') }}" class="{{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">Promosi</a></li>
            <li><a href="{{ route('admin.ads.index') }}" class="{{ request()->routeIs('admin.ads.*') ? 'active' : '' }}">Banner Iklan</a></li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="sidebar-btn-site">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            <span>Lihat Website</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="sidebar-btn-logout">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span>Keluar (Logout)</span>
            </button>
        </form>
    </div>
</aside>
