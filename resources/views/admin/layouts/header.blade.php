<header style="background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; sticky: top;">
    <button onclick="toggleSidebar()" style="background: none; border: none; cursor: pointer; display: none;" class="mobile-toggle">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <div style="font-weight: 700; color: #1e293b;">Dashboard Overview</div>

    <div style="display: flex; align-items: center; gap: 20px;">
        <span style="font-size: 0.9rem; color: #64748b;">Admin</span>
        <div style="width: 35px; height: 35px; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
            T
        </div>
    </div>
</header>

<style>
    @media (max-width: 992px) { .mobile-toggle { display: block !important; } }
</style>
