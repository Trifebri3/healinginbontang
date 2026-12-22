@php
    $adminUser = auth()->user();
    $adminName = $adminUser->name ?? 'Admin';
    $adminInitial = strtoupper(mb_substr($adminName, 0, 1));
@endphp
<header style="background: #ffffff; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 900; gap: 12px;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <button onclick="toggleSidebar()" aria-label="Buka Menu" style="background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; padding: 6px 8px; cursor: pointer; display: none; color: #0f172a;" class="mobile-toggle">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div style="font-weight: 800; color: #0f172a; font-size: 0.96rem;">Admin Panel</div>
    </div>

    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <a href="{{ url('/') }}" target="_blank" rel="noopener" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 8px; background: #f0f9ff; border: 1px solid #bae6fd; color: #0369a1; font-size: 0.82rem; font-weight: 700; text-decoration: none;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            <span class="hide-xs">Lihat Website</span>
        </a>

        <a href="{{ route('admin.account.index') }}" title="Pengaturan Akun & Password" style="display: inline-flex; align-items: center; gap: 8px; padding: 4px 10px 4px 4px; border-radius: 50px; background: #f8fafc; border: 1px solid #e2e8f0; text-decoration: none;">
            <div style="width: 28px; height: 28px; background: #0284c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 0.8rem;">
                {{ $adminInitial }}
            </div>
            <span class="hide-xs" style="font-size: 0.82rem; font-weight: 600; color: #334155;">{{ $adminName }}</span>
        </a>

        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 13px; border-radius: 8px; background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; font-size: 0.82rem; font-weight: 700; cursor: pointer;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
</header>

<style>
    @media (max-width: 992px) { .mobile-toggle { display: inline-flex !important; } }
    @media (max-width: 640px) { .hide-xs { display: none; } }
</style>
