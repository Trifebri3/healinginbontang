<aside class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('images/eco.png') }}" alt="Logo" style="width: 40px;">
        <span style="font-weight: 800; letter-spacing: 1px;">ECO ADMIN</span>
    </div>

    <ul class="nav-links">
<li>
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        Dashboard
    </a>
</li>
                <li><a href="{{ route('admin.packages.index') }}">Paket Wisata</a></li>
                <li><a href="{{ route('admin.features.index') }}">Fitur & Layanan</a></li>
                <li><a href="{{ route('admin.posts.index') }}">Artikel</a></li>
                <li><a href="{{ route('admin.galleries.index') }}">Galeri</a></li>
                <li><a href="{{ route('admin.destinations.index') }}">Destinasi</a></li>
                <li><a href="{{ route('admin.promos.index') }}">Promosi</a></li>
                <li><a href="{{ route('admin.ads.index') }}">Iklan</a></li>
                <li><a href="{{ route('admin.clients.index') }}">Client</a></li>


        <li style="margin-top: auto;"><a href="/" style="color: #ef4444;">Logout</a></li>
    </ul>
</aside>
