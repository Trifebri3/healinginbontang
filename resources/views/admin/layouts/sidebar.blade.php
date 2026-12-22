@php
    $isSetupOpen = request()->routeIs('admin.hero.*', 'admin.site-settings.*', 'admin.about.*', 'admin.features.*', 'admin.ads.*', 'admin.promos.*', 'admin.account.*');
    $isKontenOpen = request()->routeIs('admin.packages.*', 'admin.destinations.*', 'admin.fleets.*', 'admin.galleries.*', 'admin.recommendations.*', 'admin.clients.*') || request()->is('admin/testimonials*');
@endphp

<aside class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 34px; height: auto; border-radius: 6px;">
        <div>
            <div style="font-weight: 800; letter-spacing: 0.4px; font-size: 14px; line-height: 1.15;">HEALING ADMIN</div>
            <div style="font-size: 10.5px; color: #94a3b8;">Panel Kelola Website</div>
        </div>
        <button type="button" class="sidebar-close-btn" onclick="closeSidebar()" aria-label="Tutup Menu">&times;</button>
    </div>

    <div class="sidebar-scroll">
        <div class="nav-group-label">Menu Utama</div>
        <ul class="nav-links">
            {{-- 1. SET UP TAMPILAN --}}
            <li class="nav-group {{ $isSetupOpen ? 'open' : '' }}">
                <button type="button" class="nav-accordion-btn" onclick="this.parentElement.classList.toggle('open')">
                    <span class="nav-accordion-left">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.01a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.01a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                        <span>1. Set Up Tampilan</span>
                    </span>
                    <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <ul class="nav-submenu">
                    <li><a href="{{ route('admin.hero.index') }}" class="{{ request()->routeIs('admin.hero.*') ? 'active' : '' }}">Hero &amp; Video</a></li>
                    <li><a href="{{ route('admin.site-settings.index') }}" class="{{ request()->routeIs('admin.site-settings.*') ? 'active' : '' }}">Judul, Kontak &amp; Footer</a></li>
                    <li><a href="{{ route('admin.features.index') }}" class="{{ request()->routeIs('admin.features.*') ? 'active' : '' }}">Fitur &amp; Keunggulan</a></li>
                    <li><a href="{{ route('admin.about.index') }}" class="{{ request()->routeIs('admin.about.*') ? 'active' : '' }}">Tentang &amp; Cerita</a></li>
                    <li><a href="{{ route('admin.promos.index') }}" class="{{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">Promosi</a></li>
                    <li><a href="{{ route('admin.ads.index') }}" class="{{ request()->routeIs('admin.ads.*') ? 'active' : '' }}">Banner Iklan</a></li>
                    <li><a href="{{ route('admin.account.index') }}" class="{{ request()->routeIs('admin.account.*') ? 'active' : '' }}">Akun &amp; Password</a></li>
                </ul>
            </li>

            {{-- 2. KONTEN (UPLOAD & DATA) --}}
            <li class="nav-group {{ $isKontenOpen ? 'open' : '' }}">
                <button type="button" class="nav-accordion-btn" onclick="this.parentElement.classList.toggle('open')">
                    <span class="nav-accordion-left">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <span>2. Konten</span>
                    </span>
                    <svg class="nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <ul class="nav-submenu">
                    <li><a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">Paket Wisata &amp; Harga</a></li>
                    <li><a href="{{ route('admin.destinations.index') }}" class="{{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">Destinasi Pilihan</a></li>
                    <li><a href="{{ route('admin.fleets.index') }}" class="{{ request()->routeIs('admin.fleets.*') ? 'active' : '' }}">Armada Kapal</a></li>
                    <li><a href="{{ route('admin.galleries.index') }}" class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">Galeri Foto</a></li>
                    <li><a href="{{ route('admin.recommendations.index') }}" class="{{ request()->routeIs('admin.recommendations.*') ? 'active' : '' }}">Rekomendasi Wisata</a></li>
                    <li><a href="{{ url('/admin/testimonials') }}" class="{{ request()->is('admin/testimonials*') ? 'active' : '' }}">Testimoni</a></li>
                    <li><a href="{{ route('admin.clients.index') }}" class="{{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">Mitra &amp; Client</a></li>
                </ul>
            </li>

            {{-- 3. BERITA --}}
            <li>
                <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                    <span class="nav-accordion-left">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        <span>3. Berita</span>
                    </span>
                </a>
            </li>

            {{-- 4. ANALISIS --}}
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="nav-accordion-left">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                        <span>4. Analisis</span>
                    </span>
                </a>
            </li>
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
