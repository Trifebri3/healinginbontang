<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Eco-Tourism Bontang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <style>
        :root {
            --sidebar-width: 260px;
            --admin-bg: #f8fafc;
            --dark-sidebar: #0f172a;
            --accent-green: #10b981;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--admin-bg); display: flex; min-height: 100vh; overflow-x: hidden; }

        /* Sidebar Style */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark-sidebar);
            color: white;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            transition: 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 10px 12px 16px;
        }

        .sidebar-scroll::-webkit-scrollbar { width: 5px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.16); border-radius: 99px; }

        .nav-group-label {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(148,163,184,0.75);
            padding: 12px 12px 4px;
        }

        .nav-links { list-style: none; padding: 0; margin: 0; }
        .nav-links li { margin-bottom: 3px; }
        .nav-links a,
        .nav-accordion-btn {
            width: 100%;
            color: rgba(255,255,255,0.82);
            text-decoration: none;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 9px;
            font-size: 0.88rem;
            font-weight: 600;
            border-radius: 9px;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
            transition: 0.15s;
        }
        .nav-accordion-left {
            display: inline-flex;
            align-items: center;
            gap: 9px;
        }
        .nav-chevron {
            transition: transform 0.2s ease;
            opacity: 0.7;
            flex-shrink: 0;
        }
        .nav-group.open .nav-chevron { transform: rotate(180deg); opacity: 1; }
        .nav-submenu {
            list-style: none;
            padding: 4px 0 6px 14px;
            margin: 0;
            display: none;
            border-left: 2px solid rgba(56,189,248,0.22);
            margin-left: 18px;
        }
        .nav-group.open .nav-submenu { display: block; }
        .nav-submenu a {
            padding: 7px 11px;
            font-size: 0.82rem;
            font-weight: 500;
            color: rgba(226,232,240,0.75);
        }
        .nav-links a:hover,
        .nav-links a.active,
        .nav-accordion-btn:hover,
        .nav-group.open .nav-accordion-btn {
            background: rgba(56,189,248,0.12);
            color: #ffffff;
        }
        .nav-links a.active {
            background: rgba(56,189,248,0.18);
            font-weight: 700;
            box-shadow: inset 3px 0 0 #38bdf8;
        }

        .sidebar-footer {
            flex-shrink: 0;
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 10px 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            background: rgba(2,6,23,0.45);
        }

        .sidebar-btn-site,
        .sidebar-btn-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: 0.15s;
        }
        .sidebar-btn-site {
            background: rgba(56,189,248,0.14);
            color: #7dd3fc;
        }
        .sidebar-btn-site:hover { background: rgba(56,189,248,0.24); color: #ffffff; }
        .sidebar-btn-logout {
            background: rgba(239,68,68,0.16);
            color: #fca5a5;
        }
        .sidebar-btn-logout:hover { background: #dc2626; color: #ffffff; }

        /* Main Content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            display: flex;
            flex-direction: column;
            transition: 0.3s ease;
        }

        /* Mobile Adjustments */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-wrapper { margin-left: 0; width: 100%; }
        }

        /* Language Tabs style */
        .form-tabs { display: flex; list-style: none; padding: 0; margin: 0 0 24px 0; border-bottom: 2px solid #e2e8f0; gap: 8px; }
        .tab-item { padding: 10px 20px; cursor: pointer; font-weight: 700; color: #64748b; border-bottom: 2px solid transparent; margin-bottom: -2px; transition: all 0.2s ease; font-size: 14px; user-select: none; }
        .tab-item:hover { color: #3b82f6; }
        .tab-item.active { color: #3b82f6; border-bottom: 2px solid #3b82f6; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body>

    <!-- Sidebar Included -->
    @include('admin.layouts.sidebar')

    <div class="main-wrapper">
        <!-- Header Included -->
        @include('admin.layouts.header')

        <main style="padding: 30px; flex: 1;">
            @if(session('success'))
                <div style="background-color: #ecfdf5; border: 1px solid #10b981; border-radius: 8px; padding: 16px; margin-bottom: 24px; color: #065f46; display: flex; align-items: center; gap: 12px; font-weight: 500; font-size: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="flex-shrink: 0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div style="background-color: #fef2f2; border: 1px solid #ef4444; border-radius: 8px; padding: 16px; margin-bottom: 24px; color: #991b1b; font-size: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; gap: 12px; font-weight: 700; margin-bottom: 8px;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="flex-shrink: 0; color: #ef4444;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Terdapat beberapa kesalahan pengisian data:</span>
                    </div>
                    <ul style="margin: 0; padding-left: 32px; line-height: 1.6;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(View::hasSection('admin_content'))
                @yield('admin_content')
            @else
                @yield('content')
            @endif
        </main>

        <!-- Footer Included -->
        @include('admin.layouts.footer')
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
        AOS.init();

        // Global Form Language Tabs switcher
        document.addEventListener('DOMContentLoaded', function() {
            document.body.addEventListener('click', function(e) {
                if (e.target.classList.contains('tab-item')) {
                    const tabBtn = e.target;
                    const tabId = tabBtn.getAttribute('data-tab');
                    const tabContainer = tabBtn.closest('.form-tabs').parentElement;
                    
                    if (tabContainer && tabId) {
                        // Remove active class from other buttons in the same tab list
                        tabBtn.closest('.form-tabs').querySelectorAll('.tab-item').forEach(btn => {
                            btn.classList.remove('active');
                        });
                        // Add active class to clicked button
                        tabBtn.classList.add('active');

                        // Hide other content tabs
                        tabContainer.querySelectorAll(':scope > .tab-content').forEach(content => {
                            content.classList.remove('active');
                        });
                        // Show targeted content tab
                        const targetContent = tabContainer.querySelector('#' + tabId);
                        if (targetContent) {
                            targetContent.classList.add('active');
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
