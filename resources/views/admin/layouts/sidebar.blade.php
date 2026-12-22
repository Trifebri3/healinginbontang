<aside class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 38px; height: auto;">
        <span style="font-weight: 800; letter-spacing: 0.5px; font-size: 15px;">HEALING ADMIN</span>
    </div>

    <ul class="nav-links">
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.hero.index') }}" class="{{ request()->routeIs('admin.hero.*') ? 'active' : '' }}">
                Hero & Video
            </a>
        </li>
        <li>
            <a href="{{ route('admin.about.index') }}" class="{{ request()->routeIs('admin.about.*') ? 'active' : '' }}">
                Tentang & Cerita
            </a>
        </li>
        <li>
            <a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                Paket Wisata
            </a>
        </li>
        <li>
            <a href="{{ route('admin.fleets.index') }}" class="{{ request()->routeIs('admin.fleets.*') ? 'active' : '' }}">
                Armada Kapal
            </a>
        </li>
        <li>
            <a href="{{ route('admin.features.index') }}" class="{{ request()->routeIs('admin.features.*') ? 'active' : '' }}">
                Fitur & Keunggulan
            </a>
        </li>
        <li>
            <a href="{{ route('admin.destinations.index') }}" class="{{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
                Destinasi Populer
            </a>
        </li>
        <li>
            <a href="{{ route('admin.recommendations.index') }}" class="{{ request()->routeIs('admin.recommendations.*') ? 'active' : '' }}">
                Rekomendasi Wisata
            </a>
        </li>
        <li>
            <a href="{{ route('admin.galleries.index') }}" class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                Galeri Foto
            </a>
        </li>
        <li>
            <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                Artikel & Blog
            </a>
        </li>
        <li>
            <a href="{{ route('admin.promos.index') }}" class="{{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">
                Promosi
            </a>
        </li>
        <li>
            <a href="{{ route('admin.clients.index') }}" class="{{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                Mitra & Client
            </a>
        </li>
        <li>
            <a href="{{ route('admin.ads.index') }}" class="{{ request()->routeIs('admin.ads.*') ? 'active' : '' }}">
                Banner Iklan
            </a>
        </li>
        <li>
            <a href="{{ url('/admin/testimonials') }}" class="{{ request()->is('admin/testimonials*') ? 'active' : '' }}">
                Moderasi Testimoni
            </a>
        </li>
        <li>
            <a href="{{ route('admin.site-settings.index') }}" class="{{ request()->routeIs('admin.site-settings.*') ? 'active' : '' }}">
                Pengaturan Situs
            </a>
        </li>

        <li style="margin-top: auto; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.08);">
            <a href="{{ url('/') }}" target="_blank" style="color: #38bdf8;">
                Lihat Website
            </a>
        </li>
        <li>
            <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                @csrf
            </form>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #ef4444;">
                Keluar (Logout)
            </a>
        </li>
    </ul>
</aside>
