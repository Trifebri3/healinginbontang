<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Healing in Bontang</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --admin-bg: #f8fafc;
            --dark-sidebar: #0f172a;
            --accent-green: #10b981;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        html, body { max-width: 100%; overflow-x: hidden; }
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
            min-width: 0;
            max-width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: 0.3s ease;
        }

        .admin-main {
            padding: 24px 28px;
            flex: 1;
            min-width: 0;
            max-width: 100%;
        }

        /* Mobile Sidebar Backdrop (no heavy blur for smooth 60fps) */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 999;
        }
        .sidebar-backdrop.active { display: block; }
        .sidebar-close-btn {
            display: none;
            margin-left: auto;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.16);
            color: #ffffff;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
        }

        /* Global Responsive Admin Safeguards */
        .table-responsive,
        .table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .admin-main img { max-width: 100%; }
        .admin-main input[type="text"],
        .admin-main input[type="email"],
        .admin-main input[type="password"],
        .admin-main input[type="url"],
        .admin-main input[type="number"],
        .admin-main input[type="date"],
        .admin-main input[type="file"],
        .admin-main select,
        .admin-main textarea {
            max-width: 100%;
        }

        /* Responsive Adjustments (Tablet & Mobile) */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: 0 20px 50px rgba(2, 6, 23, 0.45);
                width: min(280px, 84vw);
            }
            .sidebar.active { transform: translateX(0); }
            .sidebar-close-btn { display: inline-flex; }
            .main-wrapper { margin-left: 0; width: 100%; }
            .admin-main { padding: 18px 16px; }
        }

        @media (max-width: 768px) {
            .admin-main { padding: 14px 12px; }
            /* Collapse inline 2-column grids cleanly on phones/small tablets */
            .admin-main div[style*="grid-template-columns: 1fr 1fr"],
            .admin-main div[style*="grid-template-columns: 350px 1fr"],
            .admin-main div[style*="grid-template-columns: repeat(2"],
            .admin-main .grid-layout,
            .admin-main .input-grid {
                grid-template-columns: 1fr !important;
            }
            .admin-main .card-header-gradient,
            .admin-main .form-body,
            .admin-main .custom-card {
                border-radius: 12px;
            }
            .admin-main h2,
            .admin-main .title,
            .admin-main .header-title {
                font-size: 1.3rem !important;
                line-height: 1.25;
            }
            .form-tabs {
                overflow-x: auto;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: thin;
            }
            .tab-item {
                padding: 9px 14px;
                font-size: 13px;
                flex-shrink: 0;
            }
            /* Avoid nested extra padding from inner wrappers on mobile */
            .admin-main > .admin-about-wrapper,
            .admin-main > .admin-container {
                padding: 0 !important;
            }
        }

        @media (max-width: 640px) {
            .note-editor.note-frame .note-toolbar {
                padding: 4px !important;
                display: flex;
                flex-wrap: wrap;
                gap: 2px;
            }
            .note-editor.note-frame .note-btn-group {
                margin: 2px !important;
            }
            .note-editor.note-frame .note-btn {
                padding: 5px 7px !important;
                font-size: 12px !important;
            }
            .note-editor.note-frame .note-editable {
                padding: 12px !important;
                font-size: 0.92rem !important;
            }
            .note-modal-content {
                width: calc(100vw - 24px) !important;
                max-width: 480px !important;
                margin: 20px auto !important;
            }
            .admin-main input[type="text"],
            .admin-main input[type="email"],
            .admin-main input[type="password"],
            .admin-main input[type="url"],
            .admin-main input[type="number"],
            .admin-main input[type="date"],
            .admin-main select {
                font-size: 16px !important;
            }
        }

        /* Language Tabs style */
        .form-tabs { display: flex; list-style: none; padding: 0; margin: 0 0 24px 0; border-bottom: 2px solid #e2e8f0; gap: 8px; }
        .tab-item { padding: 10px 20px; cursor: pointer; font-weight: 700; color: #64748b; border-bottom: 2px solid transparent; margin-bottom: -2px; transition: all 0.2s ease; font-size: 14px; user-select: none; }
        .tab-item:hover { color: #3b82f6; }
        .tab-item.active { color: #3b82f6; border-bottom: 2px solid #3b82f6; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        /* Summernote Rich Text Editor Styling */
        .note-editor.note-frame {
            border: 1.5px solid #cbd5e1 !important;
            border-radius: 10px !important;
            overflow: hidden;
            background: #ffffff;
            margin-top: 2px;
            max-width: 100%;
            width: 100% !important;
        }
        .note-editor.note-frame .note-toolbar {
            background: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 6px 8px !important;
        }
        .note-editor.note-frame .note-editable {
            background: #ffffff !important;
            color: #1e293b !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 0.94rem !important;
            line-height: 1.7 !important;
            padding: 14px 16px !important;
        }
        .note-editor.note-frame .note-editable img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 8px 0;
        }
        .note-editor.note-frame .note-btn {
            border-radius: 6px !important;
            border-color: #e2e8f0 !important;
            color: #334155 !important;
        }
        .note-editor.note-frame .note-btn:hover {
            background: #e0f2fe !important;
            color: #0369a1 !important;
        }
    </style>
</head>
<body>

    <!-- Mobile Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

    <!-- Sidebar Included -->
    @include('admin.layouts.sidebar')

    <div class="main-wrapper">
        <!-- Header Included -->
        @include('admin.layouts.header')

        <main class="admin-main">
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

    <script>
        function toggleSidebar() {
            const sb = document.querySelector('.sidebar');
            const bd = document.getElementById('sidebarBackdrop');
            const open = sb.classList.toggle('active');
            if (bd) bd.classList.toggle('active', open);
            document.body.style.overflow = open ? 'hidden' : '';
        }
        function closeSidebar() {
            const sb = document.querySelector('.sidebar');
            const bd = document.getElementById('sidebarBackdrop');
            if (sb) sb.classList.remove('active');
            if (bd) bd.classList.remove('active');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeSidebar();
        });
        window.addEventListener('resize', function() {
            if (window.innerWidth > 992) closeSidebar();
        });

        // Global Form Language Tabs switcher (instant, zero dependency)
        document.addEventListener('click', function(e) {
            const tabBtn = e.target.closest ? e.target.closest('.tab-item') : null;
            if (!tabBtn) return;
            const tabId = tabBtn.getAttribute('data-tab');
            const tabsBar = tabBtn.closest('.form-tabs');
            const tabContainer = tabsBar ? tabsBar.parentElement : null;
            if (!tabContainer || !tabId) return;

            tabsBar.querySelectorAll('.tab-item').forEach(btn => btn.classList.remove('active'));
            tabBtn.classList.add('active');

            tabContainer.querySelectorAll(':scope > .tab-content').forEach(content => content.classList.remove('active'));
            const targetContent = tabContainer.querySelector('#' + tabId);
            if (targetContent) {
                targetContent.classList.add('active');
                if (typeof window.__initRichEditors === 'function') {
                    window.__initRichEditors(targetContent);
                }
            }
        });

        // Lazy-load jQuery + Summernote ONLY on pages that actually contain a <textarea>
        (function () {
            function hasTargetTextarea() {
                return document.querySelector('textarea:not([data-plain="true"])') !== null;
            }

            function loadScript(src) {
                return new Promise(function (resolve, reject) {
                    const s = document.createElement('script');
                    s.src = src;
                    s.async = false;
                    s.onload = resolve;
                    s.onerror = reject;
                    document.head.appendChild(s);
                });
            }

            function loadCss(href) {
                const l = document.createElement('link');
                l.rel = 'stylesheet';
                l.href = href;
                document.head.appendChild(l);
            }

            function uploadEditorImage(file, editorEl) {
                const formData = new FormData();
                formData.append('image', file);
                const tokenMeta = document.querySelector('meta[name="csrf-token"]');
                fetch("{{ route('admin.editor.upload') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': tokenMeta ? tokenMeta.getAttribute('content') : ''
                    },
                    body: formData
                })
                .then(async res => {
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.url) {
                        throw new Error(data.message || 'Gagal mengunggah gambar (maks 4MB, JPG/PNG/WebP/GIF).');
                    }
                    window.jQuery(editorEl).summernote('insertImage', data.url);
                })
                .catch(err => {
                    alert(err.message || 'Upload gambar gagal.');
                });
            }

            function initRichEditors(root) {
                const $ = window.jQuery;
                if (!$ || !$.fn || !$.fn.summernote) return;
                const scope = root || document;
                const nodes = [];
                if (scope.matches && scope.matches('textarea:not([data-plain="true"]):not([data-editor-ready="1"])')) {
                    nodes.push(scope);
                }
                if (scope.querySelectorAll) {
                    scope.querySelectorAll('textarea:not([data-plain="true"]):not([data-editor-ready="1"])').forEach(el => nodes.push(el));
                }
                nodes.forEach(function (el) {
                    if (el.closest('.note-editor')) return;
                    el.setAttribute('data-editor-ready', '1');
                    const rows = parseInt(el.getAttribute('rows') || '4', 10);
                    const name = el.getAttribute('name') || '';
                    const isMainBody = /content|opening_story/.test(name) || el.id === 'editor-id' || el.id === 'editor-en' || rows >= 8;
                    const height = isMainBody ? 340 : (rows >= 4 ? 180 : 120);
                    const placeholder = el.getAttribute('placeholder') || 'Tulis teks di sini...';

                    if (el.hasAttribute('required')) {
                        el.setAttribute('data-was-required', '1');
                        el.removeAttribute('required');
                    }

                    const toolbar = isMainBody
                        ? [
                            ['style', ['style']],
                            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                            ['fontsize', ['fontsize']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['table', ['table']],
                            ['insert', ['link', 'picture', 'video', 'hr']],
                            ['view', ['fullscreen', 'codeview']]
                        ]
                        : [
                            ['style', ['bold', 'italic', 'underline', 'clear']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['insert', ['link', 'picture']],
                            ['view', ['codeview']]
                        ];

                    $(el).summernote({
                        height: height,
                        placeholder: placeholder,
                        toolbar: toolbar,
                        dialogsInBody: true,
                        callbacks: {
                            onImageUpload: function (files) {
                                for (let i = 0; i < files.length; i++) {
                                    uploadEditorImage(files[i], el);
                                }
                            }
                        }
                    });
                });
            }

            let editorBooted = false;
            function bootEditorsIfNeeded() {
                if (editorBooted || !hasTargetTextarea()) return;
                editorBooted = true;
                loadCss('https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css');
                loadScript('https://code.jquery.com/jquery-3.7.1.min.js')
                    .then(() => loadScript('https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js'))
                    .then(() => {
                        window.__initRichEditors = initRichEditors;
                        initRichEditors(document);

                        document.body.addEventListener('submit', function (e) {
                            const form = e.target;
                            if (!form || !form.querySelectorAll) return;
                            let invalidMsg = null;
                            form.querySelectorAll('textarea[data-editor-ready="1"]').forEach(function (el) {
                                const code = window.jQuery(el).summernote('code');
                                el.value = code;
                                if (el.getAttribute('data-was-required') === '1') {
                                    const tmp = document.createElement('div');
                                    tmp.innerHTML = code;
                                    const hasText = tmp.textContent.trim().length > 0;
                                    const hasMedia = tmp.querySelector('img, iframe') !== null;
                                    if (!hasText && !hasMedia) {
                                        invalidMsg = 'Mohon isi semua kolom wajib terlebih dahulu.';
                                    }
                                }
                            });
                            if (invalidMsg) {
                                e.preventDefault();
                                alert(invalidMsg);
                            }
                        });

                        // Lightweight observer only for dynamically added form fields (ignores Summernote internals)
                        if (typeof MutationObserver !== 'undefined') {
                            let rafQueued = false;
                            const pendingRoots = new Set();
                            new MutationObserver(function (mutations) {
                                for (let i = 0; i < mutations.length; i++) {
                                    const added = mutations[i].addedNodes;
                                    for (let j = 0; j < added.length; j++) {
                                        const node = added[j];
                                        if (node.nodeType !== 1) continue;
                                        if (node.closest && node.closest('.note-editor, .note-modal, .note-popover')) continue;
                                        if (node.tagName === 'TEXTAREA' || (node.querySelector && node.querySelector('textarea:not([data-plain="true"]):not([data-editor-ready="1"])'))) {
                                            pendingRoots.add(node);
                                        }
                                    }
                                }
                                if (pendingRoots.size && !rafQueued) {
                                    rafQueued = true;
                                    requestAnimationFrame(function () {
                                        rafQueued = false;
                                        pendingRoots.forEach(r => initRichEditors(r));
                                        pendingRoots.clear();
                                    });
                                }
                            }).observe(document.querySelector('.admin-main') || document.body, { childList: true, subtree: true });
                        }
                    })
                    .catch(() => {});
            }

            document.addEventListener('DOMContentLoaded', bootEditorsIfNeeded);
        })();
    </script>
</body>
</html>
