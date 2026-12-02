<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EngLearn CBT')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,500&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('css/englearn-theme.css') }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
    <style>html,body{overflow-x:hidden}</style>
    @stack('styles')
</head>
<body>
    <div class="app-shell flex min-h-screen">
        <x-sidebar />
        <main class="app-main">
            <header class="app-topbar">
                <div class="flex items-center gap-3">
                    <button class="mobile-menu" type="button" id="sidebar-toggle" aria-label="Sembunyikan navigasi" aria-controls="primary-sidebar" aria-expanded="true"><i class="fas fa-bars"></i></button>
                    <div>
                        <div class="eyebrow">English Learning Space</div>
                        <div class="top-title">EngLearn <span class="slash">/</span> Classroom &amp; CBT</div>
                    </div>
                </div>
                <div class="user-chip">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="user-meta">
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">{{ auth()->user()->role === 'teacher' ? 'Teacher account' : 'Student account' }}</div>
                    </div>
                </div>
            </header>
            @if ($errors->any())
                <div role="alert" class="alert alert-danger mb-5"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><span>{{ $errors->first() }}</span></div>
            @endif
            @if (session('success'))
                <div role="status" class="alert alert-success mb-5"><i class="fas fa-circle-check" aria-hidden="true"></i><span>{{ session('success') }}</span></div>
            @endif
            <div class="page-content" data-animate>
                @yield('content')
            </div>
        </main>
    </div>
    @stack('scripts')
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('js/englearn-motion.js') }}"></script>
    <script>
        const appShell = document.querySelector('.app-shell');
        const sidebar = document.querySelector('.app-sidebar');
        const toggles = [document.getElementById('sidebar-toggle')].filter(Boolean);
        const sidebarBreakpoint = window.matchMedia('(max-width: 900px)');
        const sidebarPreferenceKey = 'englearn-sidebar-collapsed';
        const updateSidebarToggle = () => {
            const isExpanded = sidebarBreakpoint.matches
                ? sidebar.classList.contains('sidebar-open')
                : !appShell.classList.contains('sidebar-collapsed');
            toggles.forEach(toggle => {
                toggle.setAttribute('aria-expanded', String(isExpanded));
                toggle.setAttribute('aria-label', isExpanded ? 'Sembunyikan navigasi' : 'Tampilkan navigasi');
                const icon = toggle.querySelector('i');
                if (icon) icon.className = sidebarBreakpoint.matches && isExpanded ? 'fas fa-xmark' : 'fas fa-bars';
            });
        };
        if (toggles.length && sidebar && appShell) {
            if (!sidebarBreakpoint.matches && localStorage.getItem(sidebarPreferenceKey) === 'true') {
                appShell.classList.add('sidebar-collapsed');
            }
            updateSidebarToggle();
            toggles.forEach(toggle => toggle.addEventListener('click', () => {
                if (sidebarBreakpoint.matches) {
                    sidebar.classList.toggle('sidebar-open');
                } else {
                    appShell.classList.toggle('sidebar-collapsed');
                    localStorage.setItem(sidebarPreferenceKey, String(appShell.classList.contains('sidebar-collapsed')));
                }
                updateSidebarToggle();
            }));
            sidebarBreakpoint.addEventListener('change', () => {
                sidebar.classList.remove('sidebar-open');
                updateSidebarToggle();
            });
        }
        document.addEventListener('click', event => {
            if (window.innerWidth <= 900 && sidebar && sidebar.classList.contains('sidebar-open') &&
                !sidebar.contains(event.target) && !event.target.closest('#sidebar-toggle')) {
                sidebar.classList.remove('sidebar-open');
                updateSidebarToggle();
            }
        });
        const currentPath = window.location.pathname.replace(/\/$/, '');
        document.querySelectorAll('.app-sidebar nav a').forEach(link => {
            const linkPath = new URL(link.href).pathname.replace(/\/$/, '');
            if (linkPath === currentPath || (linkPath !== '' && currentPath.startsWith(linkPath + '/'))) {
                link.classList.add('active-link');
                link.setAttribute('aria-current', 'page');
            }
        });
        if (window.DataTable) {
            document.querySelectorAll('main table').forEach(function (table) {
                const header = table.tHead && table.tHead.rows[table.tHead.rows.length - 1];
                if (!header) return;
                const columnCount = header.cells.length;
                const hasMergedCells = Array.from(table.rows).some(row => Array.from(row.cells).some(cell => cell.colSpan !== 1 || cell.rowSpan !== 1));
                const hasMismatchedRows = Array.from(table.tBodies).some(body => Array.from(body.rows).some(row => row.cells.length !== columnCount));
                if (hasMergedCells || hasMismatchedRows) return;
                new DataTable(table, {pageLength: 10, language: {url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/id.json'}});
            });
        }
    </script>
</body>
</html>
